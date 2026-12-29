"""Advance the Home Assistant add-on to a published image version."""

import json
import re
import sys
from pathlib import Path


def version_key(value):
    if not re.fullmatch(r"[0-9]+(?:\.[0-9]+){2,3}", value):
        raise ValueError(f"Invalid image version: {value}")
    return tuple(map(int, value.split(".")))


def current_version(config):
    (current,) = re.findall(r'^version: "([^"]+)"$', config, re.MULTILINE)
    return version_key(current)


def update(config, version, pending=None):
    target = version_key(version)
    if target <= current_version(config) or (pending and target < current_version(pending)):
        return config
    return re.sub(r'^version: .*$', f'version: "{version}"', config, flags=re.MULTILINE)


if __name__ == "__main__":
    pending = Path(sys.argv[2]).read_text() if len(sys.argv) == 3 else None
    path = Path("config.yml")
    config = path.read_text()
    version = sys.argv[1]
    updated = update(config, version, pending)
    if updated != config:
        composer = Path("composer.json")
        manifest = json.loads(composer.read_text())
        manifest["version"] = version
        composer.write_text(json.dumps(manifest, indent=2, ensure_ascii=False) + "\n")
        path.write_text(updated)
