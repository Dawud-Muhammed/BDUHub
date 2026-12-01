#!/bin/sh
set -eu

placeholder='__BDUHUB_NOT_CONFIGURED__'

load_required_secret() {
    variable_name="$1"
    secret_path="$2"
    value="$(cat "$secret_path")"

    if [ -z "$value" ] || [ "$value" = "$placeholder" ]; then
        printf 'Required Docker secret %s is not configured.\n' "$variable_name" >&2
        exit 1
    fi

    export "$variable_name=$value"
}

load_optional_secret() {
    variable_name="$1"
    secret_path="$2"

    [ -f "$secret_path" ] || return 0
    value="$(cat "$secret_path")"
    [ -n "$value" ] && [ "$value" != "$placeholder" ] || return 0
    export "$variable_name=$value"
}

load_required_secret APP_KEY /run/secrets/bduhub-app-key
load_required_secret DB_PASSWORD /run/secrets/bduhub-db-password
load_required_secret REDIS_PASSWORD /run/secrets/bduhub-redis-password
load_optional_secret AWS_ACCESS_KEY_ID /run/secrets/bduhub-s3-access-key
load_optional_secret AWS_SECRET_ACCESS_KEY /run/secrets/bduhub-s3-secret-key
load_optional_secret LIBRARY_R2_ACCESS_KEY_ID /run/secrets/bduhub-library-access-key
load_optional_secret LIBRARY_R2_SECRET_ACCESS_KEY /run/secrets/bduhub-library-secret-key
load_optional_secret MAIL_PASSWORD /run/secrets/bduhub-smtp-password
load_optional_secret SEQUENZY_API_KEY /run/secrets/bduhub-sequenzy-api-key
load_optional_secret MEILISEARCH_KEY /run/secrets/bduhub-meilisearch-key
load_optional_secret MODULE_REGISTRY_PUBLIC_KEY /run/secrets/bduhub-module-registry-public-key

exec /usr/local/bin/start-container "$@"
