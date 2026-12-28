"""Advance the Home Assistant add-on to a published image version."""

import re
import sys
from pathlib import Path


def version_key(value):
    if not re.fullmatch(r"[0-9]+(?:\.[0-9]+){2,3}", value):
        raise ValueError(f"Invalid image version: {value}")
    return tuple(map(int, value.split(".")))


def update(config, version):
    (current,) = re.findall(r'^version: "([^"]+)"$', config, re.MULTILINE)
    if version_key(version) <= version_key(current):
        return config
    return re.sub(r'^version: .*$', f'version: "{version}"', config, flags=re.MULTILINE)


if __name__ == "__main__":
    path = Path("config.yml")
    path.write_text(update(path.read_text(), sys.argv[1]))
