#!/bin/sh
set -eu

storage_path=/var/www/html/storage

if [ ! -d "$storage_path" ]; then
    echo "Expected Laravel storage directory at $storage_path" >&2
    exit 1
fi

ownership=$(stat -c '%u:%g' "$storage_path")
case "$ownership" in
    *[!0-9:]*|:*|*:)
        echo "Could not determine numeric owner of $storage_path: $ownership" >&2
        exit 1
        ;;
esac

host_uid=${ownership%%:*}
host_gid=${ownership##*:}

if [ "$host_uid" -eq 0 ]; then
    echo "$storage_path is owned by root; refusing to run PHP-FPM workers as root" >&2
    exit 1
fi

groupmod -o -g "$host_gid" www-data
usermod -o -u "$host_uid" -g "$host_gid" www-data

exec "$@"
