import io
import runpy
import unittest
from contextlib import redirect_stdout
from pathlib import Path
from unittest.mock import patch

script = runpy.run_path(str(Path(__file__).with_name("image-tags.py")))
plan = script["plan"]


update = runpy.run_path(str(Path(__file__).with_name("update-addon.py")))["update"]


class AddonTest(unittest.TestCase):
    def test_published_versions(self):
        config = 'version: "1.4.9"\nslug: "watermeter"\n'
        for version in ("1.4.10", "1.4.10.1", "1.4.10.10", "1.4.11"):
            config = update(config, version)
            self.assertEqual(config, f'version: "{version}"\nslug: "watermeter"\n')

    def test_pending_release(self):
        main = 'version: "1.4.7"'
        pending = 'version: "1.4.7.2"'
        self.assertEqual(update(main, "1.4.7.1", pending), main)
        self.assertEqual(update(main, "1.4.7.2", pending), pending)
        self.assertEqual(update(main, "1.4.8", pending), 'version: "1.4.8"')

    def test_no_rollback(self):
        config = 'version: "1.4.10.2"\n'
        for version in ("1.4.9.9", "1.4.10", "1.4.10.2"):
            self.assertEqual(update(config, version), config)
        with self.assertRaises(ValueError):
            update(config, "develop")


class ImageTagsTest(unittest.TestCase):
    def test_release(self):
        self.assertEqual(plan("release", "v1.4.6", set()), ["1.4.6", "1.4", "1"])

    def test_immutable_release(self):
        with self.assertRaises(SystemExit):
            plan("release", "v1.4.6", {"1.4.6"})

    def test_new_release_restarts_counter(self):
        tags = plan("security", "v1.4.6", {"1.4.5.9", "1.4.6", "develop"})
        self.assertEqual(tags, ["1.4.6.1", "1.4", "latest", "1"])

    def test_late_release_preserves_aliases(self):
        for newer in ("1.4.7", "v1.4.7.1", "1.4.6.1"):
            self.assertEqual(plan("release", "v1.4.6", {newer}), ["1.4.6"])

    def test_registry_union(self):
        out = io.StringIO()
        responses = ['{"Tags":["1.4.6.9"]}', '{"Tags":["v1.4.6.10"]}', "newer-tip\nrelease\n"]
        with patch("subprocess.check_output", side_effect=responses), redirect_stdout(out):
            with patch("sys.argv", ["image-tags.py", "security", "v1.4.6"]):
                script["main"]()
        self.assertNotIn(":latest", out.getvalue())
        self.assertNotIn("watermeter:v", out.getvalue())
        for registry in ("docker.io", "ghcr.io"):
            self.assertIn(f"{registry}/nohn/watermeter:1.4.6.11\n", out.getvalue())

    def test_stable_source(self):
        with patch("subprocess.check_output", return_value="v1.4.9\nv1.4.10\nv1.4.11-rc1\n"):
            self.assertEqual(script["stable_release"](), "v1.4.10")


if __name__ == "__main__":
    unittest.main()
