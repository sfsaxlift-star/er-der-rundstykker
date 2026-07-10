# er-der-rundstykker

WordPress theme/plugin code for the site, hosted on Simply.com. Managed with Claude Code + GitHub Actions.

## Structure

- `wp-content/themes/er-der-rundstykker/` — the site's custom theme (tracked)
- `wp-content/plugins/` — custom plugins (tracked; only our own, not third-party ones)
- WordPress core, uploads, and third-party themes/plugins are **not** tracked (see `.gitignore`)

## Deploy

Pushing to `main` triggers `.github/workflows/deploy.yml`, which FTPS-uploads
`wp-content/themes/er-der-rundstykker/` and `wp-content/plugins/` to the server.

Required GitHub Actions secrets (Settings → Secrets and variables → Actions):

- `FTP_HOST`
- `FTP_USERNAME`
- `FTP_PASSWORD`
- `FTP_SERVER_DIR` — path to `wp-content` on the server (e.g. `/wp-content`)

## Local workflow

1. Make changes with Claude Code.
2. Commit and push to `main` (or open a PR and merge).
3. GitHub Actions deploys automatically.
