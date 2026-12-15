# Cameron Fenton's Portfolio

Personal portfolio site showcasing my GitHub projects, built with Laravel and Blade. Projects, language breakdowns, and READMEs are pulled live from the GitHub API and cached server-side.

## Stack

- **Backend:** Laravel (PHP 8.2+), plain Blade views, no frontend framework
- **Frontend:** Tailwind CSS v2 (`@tailwindcss/postcss7-compat`), custom CSS token system, Alpine.js (CDN) for dropdowns/modals
- **Build:** Laravel Mix 6 (webpack) — `resources/css/*` and `resources/js/theme-toggle.js` compile into `public/`
- **Data:** GitHub search + repo API via `app/Services/GitHubService.php`, cached with a 1-hour TTL and a cache fallback if the API is unreachable

## Features

- Dark/light theme driven by OS preference, with a manual toggle that remembers your choice (`localStorage.theme`)
- Self-hosted DM Sans + Manrope variable fonts (no external font CDNs)
- Responsive liquid-glass design system built on CSS custom properties
- Project cards with per-repo language breakdowns and rendered READMEs in a modal
- Mobile-friendly layout with reduced-motion support

## Getting started

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set `GITHUB_USERNAME` in `.env` (a `GITHUB_TOKEN` helps avoid search-API rate limits). Then build assets and serve:

```bash
npm run production   # or: npm run dev
php artisan serve
```

> **Caching note:** Laravel 11 reads `CACHE_STORE` (not the old `CACHE_DRIVER`). For local dev, set `CACHE_STORE=file` in `.env` itself — the database driver requires migrations you may not have run.

### Docker (optional)

```bash
docker build -t your-laravel-app .
docker rm -f cfp-dev && docker run -d --name cfp-dev \
  -v "$(pwd):/var/www" -w /var/www -p 8085:8000 \
  -e SESSION_DRIVER=file \
  --entrypoint php your-laravel-app:latest artisan serve --host=0.0.0.0 --port=8000
```

The `.env` on disk overrides container `-e` vars (Laravel dotenv wins), so keep `SESSION_DRIVER`/`CACHE_STORE` set in `.env` — see `.env.docker` for a template.

## Building assets

**Important:** compiled assets (`public/css/*`, `public/js/*`, `public/mix-manifest.json`, `public/fonts/*`) are committed to git. Production deploys only run `git pull` — they never execute npm. Any source change under `resources/` must be followed by:

```bash
npm run production
```

and the rebuilt assets committed alongside the source change.

## Deployment

`master` is what production serves. Pushing to `master` triggers a GitHub Actions workflow (`.github/workflows/deploy.yml`) that SSHes into the server and runs `deploy.sh`: stash → `git pull` → permissions fix → `artisan cache/route/view:clear` → nginx restart. Requires the `DEPLOY_SSH_KEY`, `DEPLOY_HOST`, and `DEPLOY_USER` repository secrets.

Work happens on the `development` branch; merge to `master` to ship.

## Tests

```bash
php artisan test
```