# er-der-rundstykker

WordPress theme/plugin code for the site, hosted on Simply.com. Managed with Claude Code + GitHub Actions.

## Structure

- `wp-content/themes/er-der-rundstykker/` — the site's custom theme (tracked)
- `wp-content/plugins/` — custom plugins (tracked; only our own, not third-party ones)
- WordPress core, uploads, and third-party themes/plugins are **not** tracked (see `.gitignore`)

## Deploy

Pushing to `main` triggers `.github/workflows/deploy.yml`, which uses `lftp` to
upload `wp-content/themes/er-der-rundstykker/` over FTPS to the server.

**This is upload-only — it never deletes remote files.** `cd`/`mkdir` into the
target directory has intermittently failed silently on this host; combined
with `mirror --delete` that once caused wp-core files (including
`wp-config.php` and `wp-admin/`) to be deleted, requiring a full restore from
a Simply.com backup. `set cmd:fail-exit true` now aborts the whole script the
moment `cd`/`mkdir` fails, and `--delete` is not used at all, so stale files
may accumulate on the server over time but a repeat of that bug can only add
files, never destroy the site.

If a custom plugin is added later, deploy it upload-only too, scoped to that
plugin's own subfolder (`wp-content/plugins/<plugin-name>/`) — never mirror
the whole `plugins/` directory, since that also holds third-party plugins we
don't track.

Required GitHub Actions secrets (Settings → Secrets and variables → Actions):

- `FTP_HOST`
- `FTP_USERNAME`
- `FTP_PASSWORD`
- `FTP_SERVER_DIR` — path to `wp-content` on the server

## Local workflow

1. Make changes with Claude Code.
2. Commit and push to `main` (or open a PR and merge).
3. GitHub Actions deploys automatically.
