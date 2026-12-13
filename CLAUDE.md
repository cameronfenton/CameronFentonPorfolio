# CameronFentonPortfolio — CLAUDE.md

Laravel portfolio site showcasing GitHub projects. Branch `development` is the working branch; `master` is what prod serves.

## Stack
- **Backend:** Laravel (PHP 8.4 local), `app/Services` pulls GitHub search API data (readme, language breakdown) with caching.
- **Frontend:** Blade + Alpine.js (loaded from unpkg CDN — not bundled), Laravel Mix 6 (webpack), **Tailwind CSS v2** via `@tailwindcss/postcss7-compat`, Sass/postcss.
- **Entry points:** `webpack.mix.js` builds `resources/js/{app,theme-toggle}.js` and `resources/css/{app,custom,project}.css` into `public/`, with `.version()` cache busting (`public/mix-manifest.json`). Views reference assets via `{{ mix(...) }}`.
- **Vite config (`vite.config.js`) exists but is NOT used** — the build pipeline is Mix.

## Critical rules
- **Tailwind is v2:** the purge key in `tailwind.config.js` must be `purge:` — NOT `content:` (v3 key). With `content` the purge step is silently skipped and `app.css` ships every utility (~3 MB instead of ~6 KB).
- **Committed build output:** `public/css/*`, `public/js/*`, and `public/mix-manifest.json` are tracked in git. Always run `npm run production` and commit the rebuilt assets together with source changes — prod's `deploy.sh` only does `git pull` + cache clears, it never runs npm.
- **Dark/light theme:** driven by `body.light-mode` class + `data-theme` attribute. `resources/js/theme-toggle.js` reads `localStorage.theme`, falls back to `prefers-color-scheme`, and follows OS changes until the user explicitly toggles.
- **Alpine dropdowns** use `x-cloak`; the `[x-cloak]{display:none!important}` rule lives in `resources/css/custom.css` — don't remove it.
- **`public/js/app.js` is built but not referenced by any view** (pre-existing). Navbar interactivity is Alpine-on-CDN + `theme-toggle.js`.

## Deploy
- Prod path: `/var/www/CameronFentonPorfolio`. `deploy.sh` = stash → git pull → chown/chmod → `artisan cache/route/view:clear` → restart nginx. No asset build, no `artisan migrate`, no composer install.
- **CI auto-deploy:** `.github/workflows/deploy.yml` runs on every push to `master` (plus manual `workflow_dispatch`): checks out the repo, loads `DEPLOY_SSH_KEY` via webfactory/ssh-agent, and pipes `deploy.sh` over SSH (`DEPLOY_HOST`, `DEPLOY_USER` secrets). Concurrency group `production-deploy` prevents overlapping deploys.
- **Required GitHub secrets:** `DEPLOY_SSH_KEY` (private key whose public half is in the server's `authorized_keys`), `DEPLOY_HOST`, `DEPLOY_USER`. The SSH user needs passwordless `sudo` (deploy.sh runs `chown`/`chmod`/`systemctl` via sudo) and ownership of `/var/www/CameronFentonPorfolio`.
- To ship: merge/push `development` → `master` — CI deploys automatically once secrets are set. Manual fallback: run `deploy.sh` on the server.

## Testing
- `php artisan test` (2 passing tests: Unit + Feature example). `.phpunit.result.cache` is gitignored.

## Status (2026-12-13)
- Fixed Tailwind purge (v2 `purge` key) — `app.css` 3 MB → 5.5 KB; rebuilt all assets.
- Implemented device-preference theme support (was claimed in commit `bab70e6` but missing from code).
- Added missing `[x-cloak]` CSS to stop mobile hamburger dropdown flash.
- Removed stray `console.log` from theme-toggle.
- Reconciled local `master`/`development` with `origin/master` (merged the 4 GitHub PR merge commits, no content changes) and pushed both branches; the `master` push triggers the first CI auto-deploy run — verify it succeeds in the Actions tab (requires `DEPLOY_*` secrets to be set).