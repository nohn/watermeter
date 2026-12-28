The release and stable CVE jobs maintain one PR from the reserved branch
`automation/home-assistant-version`. Each update replaces that branch from
`main` and requests auto-merge after required checks pass. Keep manual changes
off this branch.

Enable auto-merge and merge commits in the repository settings. For unattended
CI, set the Actions secret `ADDON_PR_TOKEN` to a fine-grained personal access
token scoped to this repository with read/write access to Contents and Pull
requests. The token owner needs permission to merge PRs.

Without the secret, enable “Allow GitHub Actions to create and approve pull
requests” in Actions settings and approve the PR workflow runs when prompted.
See [GitHub token behavior](https://docs.github.com/en/actions/concepts/security/github_token).
