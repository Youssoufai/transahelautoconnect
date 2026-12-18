# CI/CD

- **CI** (`.github/workflows/ci.yml`) runs on every push and pull request to `main`. It checks code style with Pint, builds the Vite assets, and runs the Pest test suite on PHP 8.3 and 8.4.
- **Deploy** (`.github/workflows/deploy.yml`) runs only after CI succeeds on a push to `main`. You can also start it by hand from the Actions tab. It builds the production `vendor/` and assets in GitHub Actions, rsyncs them to the Namecheap server over SSH, and then runs migrations and the Laravel caches.

## One-time setup on Namecheap (cPanel)

1. **Enable SSH**: open cPanel → *SSH Access* → *Manage SSH Keys* and import a public key. Then authorize it. Keep the private key for GitHub. Namecheap's SSH port is `21098`.
2. **PHP version**: in cPanel → *Select PHP Version*, choose 8.3 or newer. Enable `pdo_mysql`, `mbstring`, `bcmath`, `intl`, `fileinfo`, `openssl` and `tokenizer`.
3. **Database**: create a MySQL database and user in cPanel.
4. **App folder**: the app lives *outside* `public_html`, for example `/home/<cpanel-user>/transahelautoconnect`. Create `.env` there from `.env.example`. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` and the `DB_*` values, plus an `APP_KEY` (run `php artisan key:generate --show` locally).
5. **Point the domain at `public/`**, using one of these:
   - addon domain or subdomain: set its document root to `transahelautoconnect/public`;
   - main domain: replace `public_html` with a symlink. Back it up first:
     `mv ~/public_html ~/public_html.bak && ln -s ~/transahelautoconnect/public ~/public_html`

## GitHub configuration

Go to *Settings → Secrets and variables → Actions*:

| Secret | Example |
| --- | --- |
| `SSH_HOST` | `server123.web-hosting.com` (shown in cPanel) |
| `SSH_USER` | your cPanel username |
| `SSH_PORT` | `21098` (this is the default if you leave it unset) |
| `SSH_PRIVATE_KEY` | the private key that matches the key authorized in cPanel |
| `DEPLOY_PATH` | `/home/<cpanel-user>/transahelautoconnect` |

Optional **variables**: `PHP_VERSION` (CI build PHP, default `8.3`, so it should match the server) and `PHP_BIN` (the server's PHP CLI, default `php`, e.g. `/opt/alt/php83/usr/bin/php` if `php -v` over SSH shows an old version).

The deploy job uses the `production` environment. Under *Settings → Environments → production* you can add required reviewers if you want to approve each deploy by hand.

## What a deploy does

1. Puts the site in maintenance mode (`artisan down`).
2. Rsyncs the release. `.env`, `storage/` and `public/storage` on the server are never touched.
3. Runs `migrate --force`, `storage:link`, `optimize`, then `artisan up`. If anything fails, the site is brought back up.
