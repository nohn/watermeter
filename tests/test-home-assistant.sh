#!/usr/bin/env bash
# Simulate Supervisor's /data mount using disposable local files.
set -euo pipefail
cd "$(dirname "$0")/.."
runtime=${CONTAINER_RUNTIME:-podman}
image=${WATERMETER_TEST_IMAGE:-}
config=/usr/src/watermeter/src/config
work=$(mktemp -d)
data=$work/data
server=

cleanup() {
    if [[ -n "$server" ]]; then
        "$runtime" logs "$server" >&2 || true
        "$runtime" rm -f "$server" >/dev/null || true
    fi
    rm -rf -- "$work"
}
trap cleanup EXIT
trap 'exit 1' INT TERM
trap 'echo "Failed at line $LINENO" >&2' ERR

if [[ -z "$image" ]]; then
    image=localhost/watermeter-local-test
    "$runtime" build -t "$image" .
fi
mkdir "$data"
mount=(-v "$data:/data:Z")

echo "Checking standalone startup without options.json"
"$runtime" run --pull=never --rm "${mount[@]}" "$image" sh -ec '
    test ! -L "$1"
    test ! -e /data/config.php
    test ! -e /data/lastValue.txt
    php index.php
' sh "$config" | grep -F 1189.3858

printf '{}\n' > "$data/options.json"
start_app() {
    "$runtime" run --pull=never --rm "${mount[@]}" "$image" sh -ec '
        test "$(readlink "$1")" = /data
        test -s "$1/config.php"
        test -s "$1/lastValue.txt"
    ' sh "$config"
}

echo "Checking first start"
start_app
cmp src/config/config.php "$data/config.php"
# The Dockerfile smoke test can update the packaged reading.
"$runtime" run --pull=never --rm "$image" cat "$config/lastValue.txt" > "$work/default-value"
cmp "$work/default-value" "$data/lastValue.txt"

echo "Checking HTTP response and restart"
server=$("$runtime" run --pull=never -d "${mount[@]}" -p 127.0.0.1::3000 "$image")
address=$("$runtime" port "$server" 3000/tcp)
check_http() {
    curl -fsS --retry 5 --retry-connrefused --retry-delay 1 --max-time 15 \
        "http://$address/" | grep -F 1189.3858
}
check_http
"$runtime" restart -t 1 "$server" >/dev/null
address=$("$runtime" port "$server" 3000/tcp)
check_http
"$runtime" rm -f "$server" >/dev/null
server=

echo "Checking persistence across container replacement"
# Docker may create root-owned files. Replace them in our writable directory.
cp "$data/config.php" "$work/config.php"
rm "$data/config.php" "$data/lastValue.txt"
cp "$work/config.php" "$data/"
printf '\n// Local test marker\n' >> "$data/config.php"
printf '1189.3000' > "$data/lastValue.txt"
cp "$data/config.php" "$data/lastValue.txt" "$work/"
start_app
cmp "$work/config.php" "$data/config.php"
cmp "$work/lastValue.txt" "$data/lastValue.txt"

echo "Checking partial restores"
rm "$data/config.php"
start_app
cmp src/config/config.php "$data/config.php"
cmp "$work/lastValue.txt" "$data/lastValue.txt"
rm "$data/config.php" "$data/lastValue.txt"
cp "$work/config.php" "$data/"
start_app
cmp "$work/config.php" "$data/config.php"
cmp "$work/default-value" "$data/lastValue.txt"
echo "All local Home Assistant app checks passed."
