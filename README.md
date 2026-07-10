# er-der-rundstykker

WordPress theme/plugin code for the site, hosted on Simply.com. Managed with Claude Code + GitHub Actions.

## Structure

- `wp-content/themes/er-der-rundstykker-extendable-child/` — the active theme (tracked), a child theme of the pre-installed Extendable block theme
- `wp-content/themes/er-der-rundstykker/` — an earlier, now-inactive theme attempt (tracked, unused)
- `wp-content/plugins/` — custom plugins (tracked; only our own, not third-party ones)
- WordPress core, uploads, and third-party themes/plugins are **not** tracked (see `.gitignore`)

## Deploy

Pushing to `main` triggers `.github/workflows/deploy.yml`, which uses `rsync`
over SSH (key-based auth) to sync `wp-content/themes/er-der-rundstykker-extendable-child/`
to the server.

FTP on this host turned out to be unreliable for automation: `mkdir`/`cd` into
the target directory intermittently failed (likely the host's WAF flagging
automated-looking commands), and once caused a stale `mirror --delete` to run
from the wrong directory, deleting live wp-core files (`wp-config.php`,
`wp-admin/`) before a job timeout stopped it — recovered via a Simply.com
backup restore. SSH/SFTP is available on this host and doesn't hit the same
issue. Note: `curl`'s SFTP support (via libssh2/WinCNG on Windows) fails to
authenticate with ed25519 keys — use the native `ssh`/`rsync`/`scp` CLI tools
instead, which work fine.

`rsync --delete` here is scoped only to our own theme folder, so it can only
ever affect files we own — never `wp-admin`, `wp-config.php`, or anything
outside that one directory.

If a custom plugin is added later, deploy it the same way, scoped to that
plugin's own subfolder (`wp-content/plugins/<plugin-name>/`) — never sync the
whole `plugins/` directory, since that also holds third-party plugins we
don't track.

Required GitHub Actions secrets (Settings → Secrets and variables → Actions):

- `SSH_HOST`
- `SSH_USERNAME`
- `SSH_PRIVATE_KEY` — private key whose public half is registered in Simply.com's SSH-nøgler panel
- `SSH_REMOTE_DIR` — path to `wp-content` on the server (e.g. `/var/www/erderrundstykker.dk/public_html/wp-content`)

(`FTP_HOST`/`FTP_USERNAME`/`FTP_PASSWORD`/`FTP_SERVER_DIR` secrets still exist
from the earlier FTP approach but are unused by the current workflow.)

## Local workflow

1. Make changes with Claude Code.
2. Commit and push to `main` (or open a PR and merge).
3. GitHub Actions deploys automatically.
