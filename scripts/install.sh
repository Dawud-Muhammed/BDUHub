#!/bin/sh
# BDUHub seamless one-line installer bootstrap (Dokploy-style UX).
#
# The installed `bduhub` operator contains the Swarm lifecycle; this file
# only resolves the release to install, runs fast pre-flight checks, downloads
# the matching versioned operator, verifies its checksum, and hands control
# to it.
#
# Seamless usage (mirrors https://dokploy.com/install.sh):
#   curl -fsSL https://github.com/Dawud-Muhammed/BDUHub/releases/latest/download/install.sh | bash
#   curl -fsSL https://github.com/Dawud-Muhammed/BDUHub/releases/latest/download/install.sh | sh
#   curl -fsSL https://github.com/Dawud-Muhammed/BDUHub/releases/latest/download/install.sh | env BDUHUB_DOMAIN=school.example bash
#   curl -fsSL https://raw.githubusercontent.com/Dawud-Muhammed/BDUHub/main/scripts/install.sh | bash -s -- edge
#   BDUHUB_VERSION=vX.Y.Z bash install.sh [--domain school.example] [--port 8000]
#   DOKPLOY_VERSION-style pin: BDUHUB_VERSION=vX.Y.Z (exact stable tag)
#
# Channels:
#   stable (default) - latest published GitHub Release.
#   edge             - current main commit.
# Access (both channels): with --domain/BDUHUB_DOMAIN you get HTTPS via
# Caddy; without one you get direct self-hosted http://server-ip:PORT access.
set -eu

repository="${BDUHUB_REPOSITORY:-Dawud-Muhammed/BDUHub}"
requested_tag="${BDUHUB_VERSION:-}"
channel="stable"
channel_explicit=""
command="install"
domain="${BDUHUB_DOMAIN:-}"
public_port="${BDUHUB_PUBLIC_PORT:-8000}"
port_explicit=""
unattended="${BDUHUB_UNATTENDED:-}"
release_flag=""
source_sha_flag=""
temporary_directory=""
# Args forwarded to the versioned operator (domain/port/channel normalized).
forward_args=""

append_forward_arg() {
    escaped="$(printf '%s' "$1" | sed "s/'/'\\\\''/g")"
    forward_args="${forward_args} '${escaped}'"
}

# Dokploy parity: ADVERTISE_ADDR is the documented public-IP override there.
# Map it onto the operator's BDUHUB_ADVERTISE_ADDR when the native knob is
# unset so both spellings behave identically through sudo re-exec.
if [ -z "${BDUHUB_ADVERTISE_ADDR:-}" ] && [ -n "${ADVERTISE_ADDR:-}" ]; then
    BDUHUB_ADVERTISE_ADDR="${ADVERTISE_ADDR}"
    export BDUHUB_ADVERTISE_ADDR
fi

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
RED='\033[0;31m'
NC='\033[0m'

log_info() { printf "${GREEN}==> %s${NC}\n" "$*"; }
log_step() { printf "${BLUE}==> %s${NC}\n" "$*"; }
log_warn() { printf "${YELLOW}WARN: %s${NC}\n" "$*" >&2; }
log_error() { printf "${RED}ERROR: %s${NC}\n" "$*" >&2; }
fail() { log_error "$*"; exit 1; }

is_test() { test -n "${BDUHUB_INSTALLER_TEST_STATE:-}"; }
command_exists() { command -v "$1" >/dev/null 2>&1; }

usage() {
    cat <<EOF
BDUHub seamless installer

Usage:
  curl -fsSL https://github.com/${repository}/releases/latest/download/install.sh | bash
  curl -fsSL https://github.com/${repository}/releases/latest/download/install.sh | env BDUHUB_DOMAIN=school.example bash
  bash install.sh [--domain school.example] [--port 8000] [--channel stable|edge]
  bash install.sh edge [--port 8000]
  bash install.sh update [--channel stable|edge]

Options:
  edge, --edge            Install the current main commit (direct HTTP port access)
  --stable                Install the latest stable release (default, HTTPS + domain)
  --channel stable|edge   Explicit channel selection
  --domain HOST           Optional HTTPS hostname (or BDUHUB_DOMAIN).
                          Without one, installs use direct http://server-ip:PORT access.
  --port PORT             Direct-access public port (default: 8000)
  --release vX.Y.Z        Pin an exact stable release (or BDUHUB_VERSION)
  --source-sha SHA        Pin an exact 40-char main commit for edge installs
  install                 Default command (optional, for Dokploy-style parity)
  update                  Download the operator then run 'bduhub update'
  uninstall [--preserve-volumes] [--yes]
                          Remove the installation via the operator
  --unattended            Run non-interactively without user prompts
  --direct                Use direct http://server-ip:PORT access without asking for a domain
  -y, --yes               Automatic yes to confirmation prompts
  --advertise-addr IP     Swarm advertise address override
  --admin-email EMAIL     Pre-configure administrator email for automated setup
  --admin-password PASS   Pre-configure administrator password for automated setup
  --admin-name NAME       Pre-configure administrator name
  --school-name NAME      Pre-configure institution display name
  --school-code CODE      Pre-configure institution code
  --country-code CC       Two-letter ISO country code (e.g. US, PH)
  --school-level LEVEL    Institution level
  --currency CODE         Three-letter ISO currency code
  --no-wait               Return once services are deployed; the app warms up
                          in the background (forwarded to the operator)
  -h, --help              Show this help
  -V, --version           Show the resolved release without installing

Environment:
  BDUHUB_VERSION       Exact stable tag (vX.Y.Z) to install instead of latest
  BDUHUB_REPOSITORY    GitHub owner/name (default: Dawud-Muhammed/BDUHub)
  BDUHUB_DOMAIN        Optional HTTPS hostname for non-interactive installs.
                          When empty, installs use direct http://server-ip:PORT access.
  BDUHUB_ROOT          Install prefix (default: /opt/bduhub)
  BDUHUB_ADVERTISE_ADDR  Swarm advertise address override
  DOCKER_SWARM_INIT_ARGS  Extra args appended to 'docker swarm init'
  ADVERTISE_ADDR          Public-IP fallback override (Dokploy parity)
  ENDPOINT_MODE           Set to 'dnsrr' on kernels without IPVS (Proxmox LXC)
EOF
}

# Dokploy-style version detection: follow the /releases/latest redirect so we
# never touch the rate-limited api.github.com endpoint for the common case.
detect_stable_tag() {
    version_tag=""
    if [ -n "${requested_tag}" ]; then
        version_tag="${requested_tag}"
        printf '%s\n' "${version_tag}"
        return
    fi
    if [ -n "${release_flag}" ]; then
        printf '%s\n' "${release_flag}"
        return
    fi

    effective_url=""
    if command_exists curl; then
        effective_url="$(curl -fsSL --connect-timeout 10 -o /dev/null -w '%{url_effective}\n' \
            "https://github.com/${repository}/releases/latest" 2>/dev/null || true)"
    fi
    case "${effective_url}" in
        */tag/v[0-9]*)
            version_tag="${effective_url##*/tag/}"
            ;;
        *) version_tag="" ;;
    esac

    # Fallback to the GitHub API when the redirect probe fails (offline mirror,
    # curl fixture, or network hiccup). The fixture used by the installer tests
    # answers this endpoint without touching the network.
    if [ -z "${version_tag}" ]; then
        api_response=""
        api_response="$(curl --fail --location --silent --show-error \
            "https://api.github.com/repos/${repository}/releases/latest" 2>/dev/null || true)"
        version_tag="$(printf '%s' "${api_response}" \
            | sed -nE 's/^[[:space:]]*"tag_name":[[:space:]]*"([^"]+)".*/\1/p' \
            | head -n 1 || true)"
    fi

    printf '%s\n' "${version_tag}"
}

resolve_edge_source_sha() {
    if [ -n "${source_sha_flag}" ]; then
        printf '%s\n' "${source_sha_flag}"
        return
    fi
    commit=""
    commit="$(curl --fail --location --silent --show-error \
        "https://api.github.com/repos/${repository}/commits/main")" \
        || fail "Could not resolve the current BDUHub main commit."
    sha="$(printf '%s' "${commit}" \
        | sed -nE 's/^[[:space:]]*"sha":[[:space:]]*"([0-9a-f]{40})".*/\1/p' \
        | head -n 1)"
    case "${sha}" in
        *[!0-9a-f]* | "") fail "GitHub returned an invalid BDUHub main commit." ;;
    esac
    if [ "${#sha}" -ne 40 ]; then
        fail "GitHub returned an invalid BDUHub main commit."
    fi
    printf '%s\n' "${sha}"
}

download_raw_asset() {
    src_sha="$1"
    asset="$2"
    destination="$3"
    curl --fail --location --silent --show-error \
        "https://raw.githubusercontent.com/${repository}/${src_sha}/scripts/${asset}" \
        --output "${destination}" \
        || fail "Could not download edge asset ${asset} for ${src_sha}."
}

is_proxmox_lxc() {
    if [ -n "${container:-}" ] && [ "${container}" = "lxc" ]; then
        return 0
    fi
    if grep -q "container=lxc" /proc/1/environ 2>/dev/null; then
        return 0
    fi
    return 1
}

check_port_free() {
    port="$1"
    hint="$2"
    if ! command_exists ss; then
        return 0
    fi
    if ss -ltn 2>/dev/null | awk '{print $4}' | grep -Eq "(:|\\.)${port}\$"; then
        fail "Port ${port} is already in use. ${hint}"
    fi
}

# ---- Argument parsing (POSIX; unknown flags are forwarded to the operator) ----
while [ $# -gt 0 ]; do
    case "$1" in
        -h | --help)
            usage
            exit 0
            ;;
        -V | --version)
            # Resolve and print only; useful for pinning checks in CI.
            if [ "${channel}" = "edge" ]; then
                resolve_edge_source_sha
            else
                detect_stable_tag
            fi
            exit 0
            ;;
        edge | --edge)
            if [ -n "${channel_explicit}" ] && [ "${channel}" != "edge" ]; then
                fail "Choose either edge or --stable, not both."
            fi
            channel="edge"
            channel_explicit="edge"
            shift
            ;;
        --stable)
            if [ -n "${channel_explicit}" ] && [ "${channel}" != "stable" ]; then
                fail "Choose either edge or --stable, not both."
            fi
            channel="stable"
            channel_explicit="stable"
            shift
            ;;
        --channel)
            [ $# -ge 2 ] || fail "--channel requires stable or edge."
            case "$2" in
                stable | edge) channel="$2" ;;
                *) fail "Channel must be stable or edge." ;;
            esac
            channel_explicit="${channel}"
            append_forward_arg "--channel"
            append_forward_arg "$2"
            shift 2
            ;;
        --channel=*)
            value="${1#--channel=}"
            case "${value}" in
                stable | edge) channel="${value}" ;;
                *) fail "Channel must be stable or edge." ;;
            esac
            channel_explicit="${channel}"
            append_forward_arg "$1"
            shift
            ;;
        --domain)
            [ $# -ge 2 ] || fail "--domain requires a hostname."
            domain="$2"
            append_forward_arg "--domain"
            append_forward_arg "$2"
            shift 2
            ;;
        --domain=*)
            domain="${1#--domain=}"
            append_forward_arg "$1"
            shift
            ;;
        --port)
            [ $# -ge 2 ] || fail "--port requires a number."
            public_port="$2"
            port_explicit="flag"
            append_forward_arg "--port"
            append_forward_arg "$2"
            shift 2
            ;;
        --port=*)
            public_port="${1#--port=}"
            port_explicit="flag"
            append_forward_arg "$1"
            shift
            ;;
        --release)
            [ $# -ge 2 ] || fail "--release requires a tag."
            release_flag="$2"
            append_forward_arg "--release"
            append_forward_arg "$2"
            shift 2
            ;;
        --release=*)
            release_flag="${1#--release=}"
            append_forward_arg "$1"
            shift
            ;;
        --source-sha)
            [ $# -ge 2 ] || fail "--source-sha requires a Git SHA."
            source_sha_flag="$2"
            append_forward_arg "--source-sha"
            append_forward_arg "$2"
            shift 2
            ;;
        --source-sha=*)
            source_sha_flag="${1#--source-sha=}"
            append_forward_arg "$1"
            shift
            ;;
        install)
            command="install"
            shift
            ;;
        uninstall)
            # Uninstall needs no channel or release flags; remaining args
            # (--preserve-volumes, --yes) fall through to the generic
            # collector below and are forwarded to the operator.
            command="uninstall"
            shift
            break
            ;;        update)
            # 'update' replaces the default install command; the verb itself is
            # carried by $command so it must not also land in forward_args.
            command="update"
            shift
            # Remaining args after 'update' are operator update flags.
            while [ $# -gt 0 ]; do
                case "$1" in
                    --channel)
                        [ $# -ge 2 ] || fail "--channel requires stable or edge."
                        case "$2" in
                            stable | edge) channel="$2" ;;
                            *) fail "Channel must be stable or edge." ;;
                        esac
                        channel_explicit="${channel}"
                        append_forward_arg "--channel"
                        append_forward_arg "$2"
                        shift 2
                        ;;
                    --release | --port | --source-sha | --image)
                        [ $# -ge 2 ] || fail "$1 requires a value."
                        if [ "$1" = "--release" ]; then release_flag="$2"; fi
                        if [ "$1" = "--source-sha" ]; then source_sha_flag="$2"; fi
                        if [ "$1" = "--port" ]; then public_port="$2"; port_explicit="flag"; fi
                        append_forward_arg "$1"
                        append_forward_arg "$2"
                        shift 2
                        ;;
                    --release=* | --port=* | --source-sha=* | --image=* | --stable | --edge)
                        case "$1" in
                            --stable) channel="stable"; channel_explicit="stable" ;;
                            --edge) channel="edge"; channel_explicit="edge" ;;
                            --release=*) release_flag="${1#--release=}" ;;
                            --source-sha=*) source_sha_flag="${1#--source-sha=}" ;;
                            --port=*) public_port="${1#--port=}"; port_explicit="flag" ;;
                        esac
                        append_forward_arg "$1"
                        shift
                        ;;
                    --domain)
                        [ $# -ge 2 ] || fail "--domain requires a hostname."
                        domain="$2"
                        append_forward_arg "--domain"
                        append_forward_arg "$2"
                        shift 2
                        ;;
                    --domain=*)
                        domain="${1#--domain=}"
                        append_forward_arg "$1"
                        shift
                        ;;
                    *)
                        append_forward_arg "$1"
                        shift
                        ;;
                esac
            done
            break
            ;;
        -y | --yes)
            append_forward_arg "--yes"
            shift
            ;;
        --unattended | --non-interactive)
            unattended="true"
            append_forward_arg "--unattended"
            shift
            ;;
        --direct | --direct-access)
            domain=""
            append_forward_arg "--direct"
            shift
            ;;
        --advertise-addr)
            [ $# -ge 2 ] || fail "--advertise-addr requires an IP address."
            BDUHUB_ADVERTISE_ADDR="$2"
            export BDUHUB_ADVERTISE_ADDR
            append_forward_arg "--advertise-addr"
            append_forward_arg "$2"
            shift 2
            ;;
        --advertise-addr=*)
            BDUHUB_ADVERTISE_ADDR="${1#--advertise-addr=}"
            export BDUHUB_ADVERTISE_ADDR
            append_forward_arg "$1"
            shift
            ;;
        --admin-name | --admin-email | --admin-password | \
        --school-name | --school-code | --country-code | \
        --school-level | --currency | --image)
            [ $# -ge 2 ] || fail "$1 requires an argument."
            append_forward_arg "$1"
            append_forward_arg "$2"
            shift 2
            ;;
        --admin-name=* | --admin-email=* | --admin-password=* | \
        --school-name=* | --school-code=* | --country-code=* | \
        --school-level=* | --currency=* | --image=*)
            append_forward_arg "$1"
            shift
            ;;
        --wait | --no-wait)
            append_forward_arg "$1"
            shift
            ;;
        --) shift; break ;;
        -*) fail "Unknown option: $1 (see --help)." ;;
        *) break ;;
    esac
done
# Any remaining positional args belong to the operator (e.g. extra flags).
while [ $# -gt 0 ]; do
    append_forward_arg "$1"
    shift
done

# Make BDUHUB_PUBLIC_PORT effective on direct-access installs: the operator
# only accepts --port, so promote the env value when no explicit flag was
# given. Direct access is decided by the absence of a domain on every channel.
if [ -z "${domain}" ] && [ -z "${port_explicit}" ] && [ -n "${BDUHUB_PUBLIC_PORT:-}" ]; then
    case "${forward_args}" in
        *"--port"*) ;;
        *)
            append_forward_arg "--port"
            append_forward_arg "${public_port}"
            ;;
    esac
fi

# ---- Seamless pre-flight checks (Dokploy parity, fail fast) ----
if ! is_test && [ "$(id -u 2>/dev/null || printf '0')" -ne 0 ]; then
    # Capture the invoking user before re-executing as root so the operator can
    # grant docker-group access, exactly like the previous bootstrap.
    if [ -z "${BDUHUB_INSTALLER_USER:-${SUDO_USER:-}}" ]; then
        if command_exists id; then
            BDUHUB_INSTALLER_USER="$(id -un)"
            export BDUHUB_INSTALLER_USER
        fi
    else
        BDUHUB_INSTALLER_USER="${BDUHUB_INSTALLER_USER:-${SUDO_USER:-}}"
        export BDUHUB_INSTALLER_USER
    fi
fi
if [ -n "${BDUHUB_INSTALLER_USER:-${SUDO_USER:-}}" ]; then
    export BDUHUB_INSTALLER_USER="${BDUHUB_INSTALLER_USER:-${SUDO_USER:-}}"
fi

# macOS / container guards (same wording family as Dokploy).
if command_exists uname && [ "$(uname)" = "Darwin" ]; then
    fail "This script must be run on Linux."
fi
if [ -f /.dockerenv ] && ! is_test; then
    fail "This script must be run on a Linux host, not inside a container."
fi
if is_proxmox_lxc && ! is_test; then
    log_warn "Detected Proxmox LXC container. If Swarm services fail with overlay networking errors, re-run with ENDPOINT_MODE=dnsrr."
    sleep 2
fi
if [ -n "${ENDPOINT_MODE:-}" ] && [ "${ENDPOINT_MODE}" != "dnsrr" ] && [ "${ENDPOINT_MODE}" != "" ]; then
    log_warn "Ignoring unknown ENDPOINT_MODE='${ENDPOINT_MODE}' (expected 'dnsrr' or empty)."
fi

# Validate the public port early so edge installs fail before downloading.
case "${public_port}" in
    '' | *[!0-9]* | 0*) fail "Public ports must be between 1 and 65535." ;;
esac
if [ "${public_port}" -lt 1 ] || [ "${public_port}" -gt 65535 ]; then
    fail "Public ports must be between 1 and 65535."
fi

# Port availability: a domain means Caddy HTTPS on 80/443; without one the
# install uses direct self-hosted HTTP access on the public port. The domain
# is optional, so decide by what is known up front (flag or environment).
if [ "${command}" = "install" ]; then
    if [ -n "${domain}" ]; then
        check_port_free 80 "Caddy needs ports 80 and 443."
        check_port_free 443 "Caddy needs ports 80 and 443."
    else
        # shellcheck disable=SC2086
        check_port_free "${public_port}" "Choose another port with --port."
    fi
fi

for required in curl sha256sum; do
    command_exists "${required}" || fail "Missing required command: ${required}"
done

# ---- Resolve the release (Dokploy-style "Installing version: X" output) ----
tag=""
source_sha=""
if [ "${channel}" = "stable" ]; then
    tag="$(detect_stable_tag)"
    # Strict vX.Y.Z check (POSIX case cannot express full semver, so verify).
    if ! printf '%s' "${tag}" | grep -Eq '^v[0-9]+\.[0-9]+\.[0-9]+$'; then
        fail "BDUHub requires an exact stable vX.Y.Z release tag (got '${tag}'). Set BDUHUB_VERSION=vX.Y.Z or pass --release vX.Y.Z."
    fi
    log_info "Installing BDUHub ${tag} (${channel})"
else
    source_sha="$(resolve_edge_source_sha)"
    log_info "Installing BDUHub edge (${source_sha})"
fi

# Test hook: run the checked-in operator directly without network downloads.
# Uses $0 (POSIX) instead of BASH_SOURCE so 'sh install.sh' also works.
script_dir="$(dirname "$0")"
if is_test && [ -f "${script_dir}/bduhub" ]; then
    if [ "${command}" = "uninstall" ]; then
        eval "exec bash \"\${script_dir}/bduhub\" uninstall ${forward_args}"
    fi
    if [ "${channel}" = "stable" ]; then
        eval "exec bash \"\${script_dir}/bduhub\" \"\${command}\" --channel stable --release \"\${tag}\" ${forward_args}"
    fi
    eval "exec bash \"\${script_dir}/bduhub\" \"\${command}\" --channel edge --source-sha \"\${source_sha}\" ${forward_args}"
fi

cleanup() {
    if [ -n "${temporary_directory}" ]; then
        rm -rf -- "${temporary_directory}"
    fi
}
trap cleanup EXIT

temporary_directory="$(mktemp -d)"
command_path="${temporary_directory}/bduhub"

if [ "${channel}" = "stable" ]; then
    checksums_path="${temporary_directory}/SHA256SUMS"
    log_step "Downloading BDUHub ${tag} operator..."
    curl --fail --location --silent --show-error \
        "https://github.com/${repository}/releases/download/${tag}/bduhub" \
        --output "${command_path}" \
        || fail "Could not download the BDUHub installer for ${tag}."
    curl --fail --location --silent --show-error \
        "https://github.com/${repository}/releases/download/${tag}/SHA256SUMS" \
        --output "${checksums_path}" \
        || fail "Could not download release checksums for ${tag}."
    (
        cd "${temporary_directory}"
        grep -E '[[:space:]]bduhub$' SHA256SUMS | sha256sum --check
    ) || fail "The BDUHub installer checksum did not match ${tag}."
else
    log_step "Downloading BDUHub edge operator (${source_sha})..."
    download_raw_asset "${source_sha}" bduhub "${command_path}"
fi
chmod 0755 "${command_path}"

run_operator() {
    eval "set -- \"\$@\" ${forward_args}"

    # Preserve the full installer environment across the sudo boundary so a
    # non-root one-liner ('curl ... | bash') behaves identically to root.
    # Dokploy simply requires root; we auto-elevate but keep every knob.
    if is_test || [ "$(id -u 2>/dev/null || printf '0')" -eq 0 ]; then
        exec "${command_path}" "$@"
    fi

    command_exists sudo ||
        fail "Root privileges are required to configure Docker and Swarm. Install sudo or run this command as root."

    # Build 'sudo env K=V ... operator args' without bash arrays (POSIX).
    set -- "$command_path" "$@"
    exec sudo env \
        "BDUHUB_INSTALLER_USER=${BDUHUB_INSTALLER_USER:-}" \
        ${BDUHUB_DOMAIN:+BDUHUB_DOMAIN="${BDUHUB_DOMAIN}"} \
        ${BDUHUB_ROOT:+BDUHUB_ROOT="${BDUHUB_ROOT}"} \
        ${BDUHUB_ADVERTISE_ADDR:+BDUHUB_ADVERTISE_ADDR="${BDUHUB_ADVERTISE_ADDR}"} \
        ${BDUHUB_VERSION:+BDUHUB_VERSION="${BDUHUB_VERSION}"} \
        ${BDUHUB_REPOSITORY:+BDUHUB_REPOSITORY="${BDUHUB_REPOSITORY}"} \
        ${BDUHUB_PUBLIC_PORT:+BDUHUB_PUBLIC_PORT="${BDUHUB_PUBLIC_PORT}"} \
        ${ADVERTISE_ADDR:+ADVERTISE_ADDR="${ADVERTISE_ADDR}"} \
        ${DOCKER_SWARM_INIT_ARGS:+DOCKER_SWARM_INIT_ARGS="${DOCKER_SWARM_INIT_ARGS}"} \
        ${ENDPOINT_MODE:+ENDPOINT_MODE="${ENDPOINT_MODE}"} \
        ${BDUHUB_DIRECT_ACCESS:+BDUHUB_DIRECT_ACCESS="${BDUHUB_DIRECT_ACCESS}"} \
        ${BDUHUB_CUSTOM_IMAGE:+BDUHUB_CUSTOM_IMAGE="${BDUHUB_CUSTOM_IMAGE}"} \
        ${BDUHUB_ADMIN_PASSWORD:+BDUHUB_ADMIN_PASSWORD="${BDUHUB_ADMIN_PASSWORD}"} \
        ${unattended:+BDUHUB_UNATTENDED="${unattended}"} \
        "$@"
}

if [ "${command}" = "uninstall" ]; then
    run_operator uninstall
fi
if [ "${channel}" = "stable" ]; then
    run_operator "${command}" --channel stable --release "${tag}"
fi
run_operator "${command}" --channel edge --source-sha "${source_sha}"
