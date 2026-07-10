# er-der-rundstykker

WordPress theme/plugin code for the site, hosted on Simply.com. Managed with Claude Code + GitHub Actions.

## Structure

- `wp-content/themes/er-der-rundstykker/` — the site's custom theme (tracked)
- `wp-content/plugins/` — custom plugins (tracked; only our own, not third-party ones)
- WordPress core, uploads, and third-party themes/plugins are **not** tracked (see `.gitignore`)

## Deploy

Pushing to `main` triggers `.github/workflows/deploy.yml`, which uses `lftp` to
mirror `wp-content/themes/er-der-rundstykker/` over FTPS to the server, deleting
anything remote that isn't in the repo. This mirror is scoped to our own theme
folder only — it never touches the plugins directory or anything else in
`wp-content`, so other production plugins/themes are never at risk.

If a custom plugin is added later, deploy it the same way: a `mirror --delete`
step scoped only to that plugin's own subfolder
(`wp-content/plugins/<plugin-name>/`), never the whole `plugins/` directory,
since that also holds third-party plugins we don't track.

Required GitHub Actions secrets (Settings → Secrets and variables → Actions):

- `FTP_HOST`
- `FTP_USERNAME`
- `FTP_PASSWORD`
- `FTP_SERVER_DIR` — path to `wp-content` on the server

## Local workflow

1. Make changes with Claude Code.
2. Commit and push to `main` (or open a PR and merge).
3. GitHub Actions deploys automatically.
