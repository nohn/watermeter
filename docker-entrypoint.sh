#!/bin/sh
set -eu

CONFIG_DIR=/usr/src/watermeter/src/config
DEFAULTS_DIR=/usr/src/watermeter/src/config.defaults
DATA_DIR=/data

# Supervisor supplies options.json even when no options are configured.
if [ -f "$DATA_DIR/options.json" ]; then
    if [ -d "$CONFIG_DIR" ] && [ ! -L "$CONFIG_DIR" ]; then
        mv "$CONFIG_DIR" "$DEFAULTS_DIR"
    fi

    # Restore missing files independently, preserving partial backups.
    for file in config.php lastValue.txt; do
        if [ ! -e "$DATA_DIR/$file" ]; then
            cp "$DEFAULTS_DIR/$file" "$DATA_DIR/$file"
        fi
    done

    if [ ! -L "$CONFIG_DIR" ]; then
        ln -s "$DATA_DIR" "$CONFIG_DIR"
    fi
fi

exec "$@"
