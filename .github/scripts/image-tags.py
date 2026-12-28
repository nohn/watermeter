"""Plan release and security image tags across both registries."""
import json
import re
import subprocess
import sys

IMAGES = ("docker.io/nohn/watermeter", "ghcr.io/nohn/watermeter")
RELEASE = re.compile(r"v?(0|[1-9]\d*)\.(0|[1-9]\d*)\.(0|[1-9]\d*)")


def versions(tags):
    for tag in tags:
        if match := RELEASE.fullmatch(tag):
            yield tuple(map(int, match.groups()))


def stable_release():
    tags = subprocess.check_output(
        ["git", "tag", "--merged", "origin/v1.4", "--list", "v1.4.*"], text=True
    ).splitlines()
    return "v" + ".".join(map(str, max(versions(tags))))


def plan(mode, release, existing):
    (version,) = versions([release])
    major, minor, _ = version
    base = release.removeprefix("v")
    name = base
    if mode == "security":
        pattern = re.compile(r"v?" + re.escape(base) + r"\.(\d+)")
        builds = [int(m[1]) for tag in existing if (m := pattern.fullmatch(tag))]
        name += f".{max(builds, default=0) + 1}"
    elif mode != "release":
        raise ValueError(f"Unknown mode {mode}")

    tags = [name, "v" + name]
    if existing.intersection(tags):
        raise SystemExit(f"Refusing to overwrite published release {release}")

    # A late release on an older line must not roll back a newer alias.
    published = {tag.rsplit(".", 1)[0] if tag.count(".") == 3 else tag for tag in existing}
    newer = [v for v in versions(published) if v > version]
    if mode == "release" and (base in published or release in published):
        return tags
    if not any(v[:2] == version[:2] for v in newer):
        tags.append(f"{major}.{minor}")
        if mode == "security":
            tags.append("latest")
    if not any(v[0] == major for v in newer):
        tags.append(str(major))
    return tags


def main():
    if sys.argv[1:] == ["stable"]:
        print(stable_release())
        return
    mode, release = sys.argv[1:]
    existing = set()
    for image in IMAGES:
        result = subprocess.check_output(["skopeo", "list-tags", "docker://" + image])
        existing.update(json.loads(result)["Tags"])
    tags = plan(mode, release, existing)
    if "latest" in tags:
        # Keep untagged stable branch changes when rebuilding an older release.
        tip = subprocess.check_output(["git", "rev-parse", "origin/v1.4", "HEAD"], text=True)
        stable, source = tip.splitlines()
        if stable != source:
            tags.remove("latest")
    print(f"version={tags[0]}")
    print("tags<<END")
    for image in IMAGES:
        for tag in tags:
            print(f"{image}:{tag}")
    print("END")


if __name__ == "__main__":
    main()
