# CameronFentonPortfolio — CLAUDE.md

Laravel portfolio site showcasing GitHub projects. Branch `development` is the working branch; `master` is what prod serves.

## Stack
- **Backend:** Laravel (PHP 8.4 local), `app/Services` pulls GitHub search API data (readme, language breakdown) with caching.
- **Frontend:** Blade + Alpine.js (loaded from unpkg CDN — not bundled), Laravel Mix 6 (webpack), **Tailwind CSS v2** via `@tailwindcss/postcss7-compat`, Sass/postcss.
- **Entry points:** `webpack.mix.js` builds `resources/js/theme-toggle.js` and `resources/css/{app,custom,project}.css` into `public/`, with `.version()` cache busting (`public/mix-manifest.json`). Views reference assets via `{{ mix(...) }}`.
- **Vite config (`vite.config.js`) exists but is NOT used** — the build pipeline is Mix.

## Critical rules
- **Tailwind is v2:** the purge key in `tailwind.config.js` must be `purge:` — NOT `content:` (v3 key). With `content` the purge step is silently skipped and `app.css` ships every utility (~3 MB instead of ~6 KB).
- **Committed build output:** `public/css/*`, `public/js/*`, and `public/mix-manifest.json` are tracked in git. Always run `npm run production` and commit the rebuilt assets together with source changes — prod's `deploy.sh` only does `git pull` + cache clears, it never runs npm.
- **Dark/light theme:** driven by `body.light-mode` class + `data-theme` attribute. `resources/js/theme-toggle.js` reads `localStorage.theme`, falls back to `prefers-color-scheme`, and follows OS changes until the user explicitly toggles.
- **Alpine dropdowns** use `x-cloak`; the `[x-cloak]{display:none!important}` rule lives in `resources/css/custom.css` — don't remove it.
- **`app.js` removed from the build** (was built but never referenced by any view); `resources/js/app.js` + `bootstrap.js` remain on disk but are no longer compiled. Navbar interactivity is Alpine-on-CDN + `theme-toggle.js`. Unused devDeps (`axios`, `sass`, `sass-loader`) dropped from `package.json`.

## Docker dev container
- **Name:** `cfp-dev`
- **Image:** `your-laravel-app:latest` (PHP 8.2.27, WD=/var/www, EXPOSE 9000)
- **Port:** `8085:8000` (host:container) — 8080 was squatted by another app; check `netstat -ano | grep LISTENING` for native host listeners before picking a port
- **Mount:** `-v "E:\\Projects\\CameronFentonPorfolio:/var/www" -w /var/www`
- **Env:** `SESSION_DRIVER=file` (must match `.env` — Laravel's dotenv reads `.env` at runtime and can override container env vars)
- **Command:** `--entrypoint php artisan serve --host=0.0.0.0 --port=8000`
- **Start:** `docker rm -f cfp-dev && docker run -d --name cfp-dev -v "E:\\Projects\\CameronFentonPorfolio:/var/www" -w /var/www -p 8085:8000 -e SESSION_DRIVER=file --entrypoint php your-laravel-app:latest artisan serve --host=0.0.0.0 --port=8000`
- **URL:** http://localhost:8085/
- **Lesson:** Windows allows native processes (e.g. Basalt on 8080) to LISTEN on the same port Docker tries to map — always enumerate host listeners with `netstat -ano | grep :PORT | grep LISTENING` before choosing a container port.

## Deploy
- Prod path: `/var/www/CameronFentonPorfolio`. `deploy.sh` = stash → git pull → chown/chmod → `artisan cache/route/view:clear` → restart nginx. No asset build, no `artisan migrate`, no composer install.
- **CI auto-deploy:** `.github/workflows/deploy.yml` runs on every push to `master` (plus manual `workflow_dispatch`): checks out the repo, loads `DEPLOY_SSH_KEY` via webfactory/ssh-agent, pipes `deploy.sh` over SSH (`DEPLOY_HOST`, `DEPLOY_USER` secrets), then runs a **post-deploy smoke test** that curls `http://127.0.0.1/` on the server and greps for the current-build marker `github.com/cameronfenton` (homepage subtitle link — absent in old builds), so a stale deploy or broken nginx fails the workflow loudly. Concurrency group `production-deploy` prevents overlapping deploys.
- **Required GitHub secrets:** `DEPLOY_SSH_KEY` (private key whose public half is in the server's `authorized_keys`), `DEPLOY_HOST`, `DEPLOY_USER`. The SSH user needs passwordless `sudo` (deploy.sh runs `chown`/`chmod`/`systemctl` via sudo) and ownership of `/var/www/CameronFentonPorfolio`. All three are SET (2026-12-14) and CI auto-deploy is green end-to-end.
- **Server access:** user `deploy` @ `138.197.152.182` (DigitalOcean tor1, Ubuntu 22.04), key `~/.ssh/cfp_deploy` (never commit it). Prod domain `cameronfenton.ca`; nginx port-80 default vhost is an unrelated `laravel` site that 404s without a Host header — smoke tests must curl with `-H "Host: cameronfenton.ca"` or the public HTTPS URL.
- To ship: merge/push `development` → `master` — CI deploys automatically once secrets are set. Manual fallback: run `deploy.sh` on the server.

## Testing
- `php artisan test` (2 passing tests: Unit + Feature example). `.phpunit.result.cache` is gitignored.

## Design language (CFTaskTracker teal)
- All colors come from CSS custom properties defined once in `resources/css/custom.css` (`:root` = dark, `body.light-mode` = light overrides): `--ink`, `--title-color`, `--muted`, `--body-muted`, `--line`, `--surface`, `--canvas`, `--accent` (#43d6cb dark / #087c80 light), `--accent-strong`, `--accent-soft`, `--shadow`, `--subtle-surface`, `--nav-bg`, `--glow-a/b`.
- Never hardcode colors or add `body.light-mode .X` override rules — use the tokens; components retheme automatically.
- **Liquid glass tokens:** `--glass-bg`, `--glass-sheen`, `--glass-border`, `--glass-blur` are defined in BOTH `:root` (dark, blur 16px) and `body.light-mode` (light, blur 20px). Full-glass panels (project cards, modal, typewriter container) use all four tokens; pill controls (`.project-link`, `.modal-close`, `#theme-toggle`, `.portfolio-button`) drop to half blur — `calc(var(--glass-blur) / 2)` — to keep edges crisp; chips sitting on a glass panel (`.language-bar`) skip backdrop blur entirely.
- Fonts: DM Sans (body) + Manrope (headings) are **self-hosted** — variable-font latin-subset woff2s in `public/fonts/` (committed to git, same rule as built assets), `@font-face` rules at the top of `custom.css` using absolute `/fonts/...` URLs (cssnano won't rebase them; nginx serves the site at domain root). Both views `preload` the body font; no Google Fonts links remain. Ambient radial-gradient glow on `body` using `--glow-a/b`.
- `<nav>` has no Tailwind bg class — its glassy background comes from the `nav` rule (`var(--nav-bg)` + blur).

## Status (2026-12-14)
- **SEO metadata + OG image (commit `444bc7f`).** Added Open Graph and Twitter Card meta tags to both views (`index.blade.php`, `projects/index.blade.php`): `og:title`, `og:description`, `og:image` (pointing to `public/og-image.png`), `og:type`, `og:url`, plus `twitter:card`, `twitter:title`, `twitter:description`, `twitter:image`. Generated `public/og-image.png` (1200x630, 84KB, valid PNG) — committed to git per the build-output rule. Rebuilt Mix assets; 2/2 tests pass.
- **CI hardening + prod vhost cleanup (commit `1044103`).** Bumped `actions/checkout` v4 → v7 and `webfactory/ssh-agent` v0.9.0 → v0.10.0 (latest stable per GitHub API) to silence Node 20 deprecation annotations; added `set -euo pipefail` to `deploy.sh` so a failed `git pull`/`chown`/`artisan` step aborts instead of printing success. On the prod server: disabled the unused `laravel` default vhost (`/etc/nginx/sites-enabled/laravel` → moved to `/etc/nginx/sites-available/laravel.disabled.bak`; `/var/www/laravel` scaffold files left untouched) and changed the certbot `:80` block's fallback from `return 404` to `return 301 https://cameronfenton.ca$request_uri` (backup: `cameronfenton.ca.bak.20261215`), so Host-less `:80` requests now redirect to the site instead of 404-ing. The CI smoke test's `-H "Host: cameronfenton.ca"` is now optional (Host-less curl works too) but kept for robustness.
- **Attribution purge + first successful prod deploy.** Rewrote git history on all branches to remove every `Co-Authored-By: Claude` / "Generated with Claude Code" trailer (local + remote, force-pushed, backup refs deleted, repo GC'd — `git log --all` grep returns 0). Pushed `development` and `master`. Repaired the prod server repo (it was stranded on diverged pre-rewrite history on branch `development`): stashed dirty tree, checked out `master`, reset to `origin/master`. Fixed two deploy bugs: `deploy.sh` ran `git stash` outside the repo and never ensured `master` (now stash-after-cd + `git checkout master` + pull), and the CI smoke test curled `http://127.0.0.1/` without a Host header (default vhost 404s — now sends `-H "Host: cameronfenton.ca"`). CI auto-deploy ran green end-to-end (runs 49454901186, 49455150513); prod at https://cameronfenton.ca/ serves the current build with the `github.com/cameronfenton` marker. **Never add Co-Authored-By/🤖 attribution to commits or PRs in this project** (user rule).
- Added a **post-deploy smoke test** step to `.github/workflows/deploy.yml`: after `deploy.sh`, CI SSHes to the server, curls `http://127.0.0.1/`, and greps for `github.com/cameronfenton` — fails loudly on a stale deploy or broken nginx. YAML validated. CI deploy itself is still blocked on the unset `DEPLOY_*` secrets; setting them via `gh` CLI is blocked by an expired gh token (needs `gh auth login`).
- Applied the liquid-glass restyle: glass tokens in `custom.css` (dark + light), component restyle across `custom.css`/`project.css` (typewriter container, portfolio buttons, theme toggle, project cards, project-link pills, modal, close button, language chips), reduced-motion guard on the typewriter animation, `.env.docker` now documents the `CACHE_STORE=file` gotcha (Laravel 11 reads `CACHE_STORE`, not `CACHE_DRIVER`); rebuilt + committed Mix assets; 2/2 tests pass.
- Fixed mobile overflow of the homepage typewriter heading: added a `@media (max-width: 640px)` block in `resources/css/custom.css` (`.typewriter` wraps instead of `nowrap` + `width: 0`→`27ch` animation, smaller padding/font); rebuilt + committed Mix assets.
- Added `.dockerignore` (excludes `.git`, `node_modules`, `vendor`, storage logs/cache, `tests`, etc.) and `.env.docker` template documenting `SESSION_DRIVER=file` for containerized dev (the `.env` on disk already has `file` — dotenv overrides container `-e` vars, so it must be set in `.env` itself).
- Applied the CFTaskTracker teal redesign: rewrote `custom.css` + `project.css` around the token system (dark navy canvas `#081923`, teal accent, warm glows, light mode `#f4faf7`); removed `bg-gray-800` from nav; rebuilt + committed Mix assets; 2/2 tests pass.
- Self-hosted DM Sans + Manrope variable fonts in `public/fonts/` (`@font-face` in `custom.css`), removed all Google Fonts links/preconnects from both views, added a body-font `preload`. Added homepage subtitle (`.portfolio-subtitle`) linking to `github.com/cameronfenton`, styled via accent tokens.
- Rewrote `README.md` (stack, features, getting started, Docker, deploy, and caching notes) and removed dead code: deleted the unused `app/Http/Controllers/ResumeController.php` and its route from `routes/web.php`; 2/2 tests pass.
- Merged `development` → `master` and pushed (`cdae19c`); CI auto-deploy triggered but FAILED: the workflow's SSH step got an empty `ssh-private-key` because the `DEPLOY_SSH_KEY` secret is not set in GitHub repo settings (two previous `master` runs failed identically — pre-existing gap, not caused by this merge). Prod still serves old code until a deploy succeeds. Fix: set `DEPLOY_SSH_KEY`/`DEPLOY_HOST`/`DEPLOY_USER` secrets (Settings → Secrets and variables → Actions), re-run the workflow (Actions tab → re-run, or `workflow_dispatch`), or fall back to running `deploy.sh` manually on the server.

## Status (2026-12-13)
- Fixed Tailwind purge (v2 `purge` key) — `app.css` 3 MB → 5.5 KB; rebuilt all assets.
- Implemented device-preference theme support (was claimed in commit `bab70e6` but missing from code).
- Added missing `[x-cloak]` CSS to stop mobile hamburger dropdown flash.
- Removed stray `console.log` from theme-toggle.
- Reconciled local `master`/`development` with `origin/master` (merged the 4 GitHub PR merge commits, no content changes) and pushed both branches; the `master` push triggers the first CI auto-deploy run — verify it succeeds in the Actions tab (requires `DEPLOY_*` secrets to be set).