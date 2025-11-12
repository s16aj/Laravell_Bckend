# Contributing guidelines

Thank you for contributing. To keep the `master` branch stable and to ensure
that only the repository owner controls direct pushes, please follow these rules:

- Do not push directly to `master` (or the default branch).
- Create a feature branch for your changes: `git checkout -b feature/brief-description`.
- Commit locally and push your branch: `git push origin feature/brief-description`.
- Open a Pull Request (PR) targeting `master` and request a review from the code owner.

Code ownership and reviews:
- This repo includes a `.github/CODEOWNERS` file. Replace the placeholder
  `@your-github-username` in that file with the repository owner's GitHub username.
- Changes to files matching the CODEOWNERS rules will require approval from that owner.

How the repo owner (you) should complete final lock steps:
1. Go to GitHub → `Settings` → `Branches` → `Add rule` and add a protection rule for `master`.
2. Enable **Require pull request reviews before merging** and set required approvers to 1 (or more).
3. Enable **Include administrators** to prevent admins from bypassing protection.
4. Enable **Restrict who can push to matching branches** and add only your username.

If you prefer API usage, you can call the GitHub API or use `gh` CLI to configure branch protection.
Example `gh` (after `gh auth login`):

```powershell
gh api --method PUT repos/OWNER/REPO/branches/master/protection -f required_status_checks=null -f enforce_admins=true -f required_pull_request_reviews='{"required_approving_review_count":1}' -f restrictions='{"users":["your-username"]}'
```

Replace `OWNER`, `REPO` and `your-username` with the correct values.

If you want me to apply branch protection automatically I can generate the exact
API call — you'll need to run it (or provide a token) because it requires authentication.
