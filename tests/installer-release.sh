#!/usr/bin/env bash

set -Eeuo pipefail

channel="${1:-stable}"
[[ "$channel" == stable || "$channel" == edge ]] || {
    printf 'Usage: %s [stable|edge]\n' "$0" >&2
    exit 2
}

source_sha="0123456789012345678901234567890123456789"
previous_source_sha="1111111111111111111111111111111111111111"
repository_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
temporary_directory="$(mktemp -d)"
state_directory="$temporary_directory/state"
release_directory="$temporary_directory/release"
bootstrap_directory="$temporary_directory/bootstrap"
fixture_bin="$temporary_directory/bin"

cleanup() {
    rm -rf -- "$temporary_directory"
}
trap cleanup EXIT

mkdir -p "$release_directory" "$bootstrap_directory" "$fixture_bin"
cp "$repository_root/scripts/install.sh" "$bootstrap_directory/install.sh"
cp "$repository_root/compose.production.yaml" \
    "$repository_root/scripts/install.sh" \
    "$repository_root/scripts/bduhub" \
    "$repository_root/scripts/swarm-stack.yml" \
    "$repository_root/scripts/swarm-stack-direct.yml" \
    "$repository_root/scripts/Caddyfile" \
    "$repository_root/scripts/bduhub-app-entrypoint.sh" \
    "$release_directory/"
cp "$repository_root/.env.production.example" \
    "$release_directory/default.env.production.example"

printf '%s\n' '{' \
    '  "version": "1.0.0",' \
    '  "image": "ghcr.io/dawud-muhammed/bduhub:sha-0123456789012345678901234567890123456789"' \
    '}' \
    >"$release_directory/version.json"

(cd "$release_directory" && sha256sum \
    default.env.production.example compose.production.yaml install.sh bduhub \
    swarm-stack.yml swarm-stack-direct.yml Caddyfile bduhub-app-entrypoint.sh version.json \
    >SHA256SUMS)

bash "$repository_root/scripts/check-release-assets.sh" "$release_directory"

ln -s "$repository_root/tests/Fixtures/installer/docker" "$fixture_bin/docker"
ln -s "$repository_root/tests/Fixtures/installer/curl" "$fixture_bin/curl"
# Bootstrap port checks must not inspect services on the test runner's host.
ln -s "$repository_root/tests/Fixtures/installer/ss" "$fixture_bin/ss"
if [[ "$(BDUHUB_INSTALLER_TEST_PORT_CONFLICT=80 "$fixture_bin/ss" -ltn)" != *"0.0.0.0:80"* ]]; then
    printf 'Installer port fixture must preserve explicit conflict simulation.\n' >&2
    exit 1
fi

export BDUHUB_INSTALLER_TEST_STATE="$state_directory"
export BDUHUB_INSTALLER_TEST_RELEASE_DIR="$release_directory"
export BDUHUB_INSTALLER_TEST_RELEASE_TAG="v1.0.0"
export BDUHUB_INSTALLER_TEST_SOURCE_SHA="$source_sha"
export BDUHUB_ROOT="$state_directory/runtime"
export PATH="$fixture_bin:$PATH"
base_path="$PATH"

if [[ "$channel" == stable ]]; then
    export BDUHUB_DOMAIN=school.example
    bash "$bootstrap_directory/install.sh"

    # The explicit --domain form must remain equivalent to the environment
    # form used by the no-argument one-line installer.
    flag_state="$temporary_directory/flag-state"
    unset BDUHUB_DOMAIN
    export BDUHUB_INSTALLER_TEST_STATE="$flag_state"
    export BDUHUB_ROOT="$flag_state/runtime"
    export BDUHUB_INSTALLER_TEST_SWARM_STATE=inactive

    # Mask the host Docker binary so the fixture exercises the official Docker
    # bootstrap path before the test fixture becomes available again.
    minimal_bin="$temporary_directory/minimal-bin"
    mkdir -p "$minimal_bin"
    for utility in bash sh env ln mkdir rm cp chmod sed sha256sum grep head awk \
        cut tr date openssl install stat sleep base64 dirname find mv mktemp cat; do
        utility_path="$(type -P "$utility")"
        ln -s "$utility_path" "$minimal_bin/$utility"
    done
    ln -s "$fixture_bin/curl" "$minimal_bin/curl"
    rm "$fixture_bin/docker"
    export BDUHUB_INSTALLER_TEST_DOCKER_SOURCE="$repository_root/tests/Fixtures/installer/docker"
    export BDUHUB_INSTALLER_TEST_DOCKER_TARGET="$minimal_bin/docker"
    export PATH="$minimal_bin"
    bash "$bootstrap_directory/install.sh" --domain flag.example --advertise-addr 198.51.100.10
    export PATH="$base_path"
    ln -s "$repository_root/tests/Fixtures/installer/docker" "$fixture_bin/docker"
    unset BDUHUB_INSTALLER_TEST_DOCKER_SOURCE BDUHUB_INSTALLER_TEST_DOCKER_TARGET
    grep -Fq 'BDUHUB_DOMAIN=flag.example' "$flag_state/runtime/runtime.env"
    grep -Fq 'swarm init --advertise-addr 198.51.100.10' "$flag_state/docker.log"
    unset BDUHUB_INSTALLER_TEST_SWARM_STATE

    # A piped, non-interactive stable install without a domain must succeed
    # with direct self-hosted HTTP access instead of requiring a domain.
    missing_state="$temporary_directory/missing-state"
    unset BDUHUB_DOMAIN
    export BDUHUB_INSTALLER_TEST_STATE="$missing_state"
    export BDUHUB_ROOT="$missing_state/runtime"
    export BDUHUB_INSTALLER_TEST_NONINTERACTIVE=1
    bash "$bootstrap_directory/install.sh"
    unset BDUHUB_INSTALLER_TEST_NONINTERACTIVE
    grep -Fq 'BDUHUB_DIRECT_ACCESS=true' "$missing_state/runtime/runtime.env"
    grep -Fq 'BDUHUB_PUBLIC_PORT=8000' "$missing_state/runtime/runtime.env"
    grep -Fq 'APP_URL=http://127.0.0.1:8000' "$missing_state/runtime/runtime.env"
    grep -Fq 'swarm-stack-direct.yml' "$missing_state/docker.log"
    grep -Fq 'INSTALLATION_COMPLETE=true' "$missing_state/runtime/runtime.env"

    # Unattended configuration commands must accept options without prompting.
    bash "$missing_state/runtime/bin/bduhub" configure storage s3 \
        --endpoint https://s3.example.com --bucket test-bucket --region us-east-1 \
        --access-key KEY123 --secret-key SECRET123 --unattended
    grep -Fq 'FILESYSTEM_DISK=s3' "$missing_state/runtime/runtime.env"
    grep -Fq 'AWS_BUCKET=test-bucket' "$missing_state/runtime/runtime.env"

    bash "$missing_state/runtime/bin/bduhub" configure mail smtp \
        --host smtp.example.com --port 587 --username mailuser --password mailpass \
        --from-address test@school.example --unattended
    grep -Fq 'MAIL_MAILER=smtp' "$missing_state/runtime/runtime.env"
    grep -Fq 'MAIL_HOST=smtp.example.com' "$missing_state/runtime/runtime.env"

    bash "$missing_state/runtime/bin/bduhub" configure search enable \
        --endpoint https://search.example.com --api-key SEARCHKEY --unattended
    grep -Fq 'SCOUT_DRIVER=meilisearch' "$missing_state/runtime/runtime.env"
    grep -Fq 'MEILISEARCH_HOST=https://search.example.com' "$missing_state/runtime/runtime.env"

    # An unattended install with pre-configured admin options must run automated setup.
    unattended_state="$temporary_directory/unattended-state"
    export BDUHUB_INSTALLER_TEST_STATE="$unattended_state"
    export BDUHUB_ROOT="$unattended_state/runtime"
    bash "$bootstrap_directory/install.sh" --unattended --direct \
        --admin-email admin@unattended.example --admin-password secretpass123 \
        --school-name "Automated School" --school-code "AUTO"
    grep -Fq 'BDUHUB_DIRECT_ACCESS=true' "$unattended_state/runtime/runtime.env"
    grep -Fq 'INSTALLATION_COMPLETE=true' "$unattended_state/runtime/runtime.env"
    grep -Fq 'php artisan app:setup --unattended' "$unattended_state/docker.log"
    grep -Fq -- '--admin-email=admin@unattended.example' "$unattended_state/docker.log"
    grep -Fq -- '--school-name=Automated School' "$unattended_state/docker.log"
    grep -Fq -- '--env BDUHUB_ADMIN_PASSWORD=secretpass123' "$unattended_state/docker.log"
    if grep -Fq -- '--admin-password=' "$unattended_state/docker.log"; then
        printf 'Admin password must not be passed as a CLI argument to app:setup.\n' >&2
        exit 1
    fi

    # Restore the primary fixture state for the update lifecycle assertions.
    export BDUHUB_INSTALLER_TEST_STATE="$state_directory"
    export BDUHUB_ROOT="$state_directory/runtime"
    export BDUHUB_DOMAIN=school.example
    if grep -Fq 'swarm init' "$state_directory/docker.log"; then
        printf 'The active Swarm installation must not reinitialize the manager.\n' >&2
        exit 1
    fi
    sed -i 's/^MODULE_REGISTRY_PUBLIC_KEY=.*/MODULE_REGISTRY_PUBLIC_KEY=gnGm74yPDu7umv6sF0lzepJnEVEx7b9_HYDrAxjxYYs/' \
        "$state_directory/runtime/runtime.env"
    export BDUHUB_INSTALLER_TEST_IMAGE="ghcr.io/dawud-muhammed/bduhub:sha-1111111111111111111111111111111111111111"
    bash "$state_directory/runtime/bin/bduhub" update --stable
    unset BDUHUB_INSTALLER_TEST_IMAGE
    grep -Fq 'MODULE_REGISTRY_PUBLIC_KEY=KCJJ_FC2iE_wABYvTlN9mAe-ShCj4bIN4CCcTqIKM8U' \
        "$state_directory/runtime/runtime.env"

    # A resumed install must adopt the image the current operator resolves
    # instead of redeploying the stale recorded reference.
    sed -i 's/^INSTALLATION_COMPLETE=true$/INSTALLATION_COMPLETE=false/' \
        "$state_directory/runtime/runtime.env"
    sed -i 's|^BDUHUB_IMAGE=.*|BDUHUB_IMAGE=ghcr.io/dawud-muhammed/bduhub:sha-0123456789012345678901234567890123456789|' \
        "$state_directory/runtime/runtime.env"
    bash "$bootstrap_directory/install.sh"
    grep -Fq 'BDUHUB_IMAGE=ghcr.io/dawud-muhammed/bduhub:sha-0123456789012345678901234567890123456789-franken' \
        "$state_directory/runtime/runtime.env"
    grep -Fq 'INSTALLATION_COMPLETE=true' "$state_directory/runtime/runtime.env"
else
    export BDUHUB_INSTALLER_TEST_NONINTERACTIVE=1
    export BDUHUB_INSTALLER_TEST_SOURCE_SHA="$previous_source_sha"
    export BDUHUB_INSTALLER_TEST_FAIL_FIRST_STACK=1
    if bash "$bootstrap_directory/install.sh" edge; then
        printf 'Expected the first edge deployment to be interrupted.\n' >&2
        exit 1
    fi
    sed -i 's/^MAIL_FROM_ADDRESS=.*/MAIL_FROM_ADDRESS=no-reply@localhost/' \
        "$state_directory/runtime/runtime.env"
    unset BDUHUB_INSTALLER_TEST_FAIL_FIRST_STACK
    export BDUHUB_INSTALLER_TEST_SOURCE_SHA="$source_sha"
    bash "$bootstrap_directory/install.sh" edge

    # Edge update must fetch the newest main commit and roll it out even
    # though the image is a moving alias whose value never changes.
    new_source_sha="2222222222222222222222222222222222222222"
    export BDUHUB_INSTALLER_TEST_SOURCE_SHA="$new_source_sha"
    bash "$state_directory/runtime/bin/bduhub" update --edge
    grep -Fq "RELEASE_TAG=edge-$new_source_sha" "$state_directory/runtime/runtime.env"
    grep -Fq 'service update --force' "$state_directory/docker.log"
    grep -Fq 'pull ghcr.io/dawud-muhammed/bduhub:edge-frankenphp' "$state_directory/docker.log"
    source_sha="$new_source_sha"

    # Re-running edge update with no new commit must be a clean no-op.
    bash "$state_directory/runtime/bin/bduhub" update --edge 2>&1 | grep -Fq 'already deployed'
fi

[[ -f "$state_directory/runtime/runtime.env" ]]
[[ -f "$state_directory/runtime/bin/bduhub" ]]
grep -Fq 'INSTALLATION_COMPLETE=true' "$state_directory/runtime/runtime.env"
grep -Fq "RELEASE_CHANNEL=$channel" "$state_directory/runtime/runtime.env"
grep -Fq -- '--env DB_CONNECTION=pgsql' "$state_directory/docker.log"
grep -Fq -- '--env DB_HOST=postgres' "$state_directory/docker.log"
grep -Fq -- '--env REDIS_HOST=redis' "$state_directory/docker.log"
grep -Fq -- '--env TELESCOPE_ENABLED=false' "$state_directory/docker.log"
grep -Fq 'BDUHUB_NETWORK=bduhub_private' "$state_directory/runtime/runtime.env"
grep -Fq 'AUTO_MIGRATE=false' "$state_directory/runtime/runtime.env"
# Migrations run in the release step, as a dedicated job before the
# application rollout, and not while the application container boots.
grep -Fq 'bduhub-migrate-' "$state_directory/docker.log"
grep -Fq 'artisan migrate --force' "$state_directory/docker.log"
test -f "$state_directory/networks/bduhub_private"
if [[ "$channel" == edge ]]; then
    grep -Fq "RELEASE_TAG=edge-$source_sha" "$state_directory/runtime/runtime.env"
    grep -Fq 'BDUHUB_DIRECT_ACCESS=true' "$state_directory/runtime/runtime.env"
    grep -Fq 'BDUHUB_PUBLIC_PORT=8000' "$state_directory/runtime/runtime.env"
    grep -Fq 'APP_URL=http://127.0.0.1:8000' "$state_directory/runtime/runtime.env"
    grep -Fq 'MAIL_FROM_ADDRESS=no-reply@bduhub.localhost' \
        "$state_directory/runtime/runtime.env"
    grep -Fq 'BDUHUB_IMAGE=ghcr.io/dawud-muhammed/bduhub:edge-frankenphp' \
        "$state_directory/runtime/runtime.env"
    grep -Fq 'swarm-stack-direct.yml' "$state_directory/docker.log"
    grep -Fq "releases/edge-$source_sha/swarm-stack-direct.yml" \
        "$state_directory/docker.log"
else
    compgen -G "$state_directory/runtime/backups/*.dump" >/dev/null
fi

if [[ "$channel" == stable ]]; then
    # Uninstall without confirmation must fail outside a terminal and change
    # nothing.
    export BDUHUB_INSTALLER_TEST_STATE="$flag_state"
    export BDUHUB_ROOT="$flag_state/runtime"
    if bash "$flag_state/runtime/bin/bduhub" uninstall </dev/null; then
        printf 'Uninstall without confirmation must fail.\n' >&2
        exit 1
    fi
    [[ -f "$flag_state/runtime/runtime.env" ]]

    # Full uninstall (including volumes) through the bootstrap on the
    # domain-less install.
    export BDUHUB_INSTALLER_TEST_STATE="$missing_state"
    export BDUHUB_ROOT="$missing_state/runtime"
    bash "$bootstrap_directory/install.sh" uninstall --yes
    [[ ! -e "$missing_state/runtime" ]]
    grep -Fq 'stack rm bduhub' "$missing_state/docker.log"
    grep -Fq 'secret rm bduhub_' "$missing_state/docker.log"
    grep -Fq 'config rm bduhub_' "$missing_state/docker.log"
    grep -Fq 'volume rm bduhub_postgres-data' "$missing_state/docker.log"
    grep -Fq 'volume rm bduhub_app-storage' "$missing_state/docker.log"
    grep -Fq 'network rm bduhub_private' "$missing_state/docker.log"

    # Preserved volumes must survive uninstall.
    export BDUHUB_INSTALLER_TEST_STATE="$flag_state"
    export BDUHUB_ROOT="$flag_state/runtime"
    bash "$flag_state/runtime/bin/bduhub" uninstall --yes --preserve-volumes
    [[ ! -e "$flag_state/runtime" ]]
    grep -Fq 'stack rm bduhub' "$flag_state/docker.log"
    if grep -Fq 'volume rm' "$flag_state/docker.log"; then
        printf 'Preserved volumes must not be removed.\n' >&2
        exit 1
    fi

    # Uninstalling nothing must fail instead of removing anything.
    empty_state="$temporary_directory/empty-state"
    export BDUHUB_INSTALLER_TEST_STATE="$empty_state"
    export BDUHUB_ROOT="$empty_state/runtime"
    if bash "$bootstrap_directory/install.sh" uninstall --yes; then
        printf 'Uninstall without an installation must fail.\n' >&2
        exit 1
    fi
fi

printf '%s installer fixture passed.\n' "$channel"
