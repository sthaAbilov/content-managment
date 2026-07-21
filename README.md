# Social Media Content Platform

Multi-platform video content creation & publishing tool (TikTok, YouTube, Instagram, Facebook).
Plan: see `SOCIAL-MEDIA-CONTENT-PLATFORM-PLAN-V2.md` (Downloads) — currently at **Phase 1: Foundation**.

## Projects

| Directory | Stack | Dev URL |
|---|---|---|
| `social-content-api/` | Laravel 13, PHP 8.4, MySQL (`social_content`) | http://localhost:8000 |
| `social-content-app/` | React 19 + TypeScript + Vite, Tailwind 4, Redux Toolkit/RTK Query, React Router 7 | http://localhost:5180 |

## Running locally (Laragon)

```powershell
# API (terminal 1)
cd social-content-api
php artisan serve --port=8000

# Frontend (terminal 2) — pinned to port 5180 (strictPort)
cd social-content-app
npm run dev

# Queue worker (terminal 3, needed for token-refresh jobs & notifications)
cd social-content-api
php artisan queue:work

# Scheduler (terminal 4, runs tokens:check-health hourly)
cd social-content-api
php artisan schedule:work
```

> Horizon requires `pcntl` (Linux-only) — local dev uses the `database` queue driver
> with `queue:work`; Horizon + Redis is for deployment.

The Vite dev server proxies `/api`, `/sanctum`, `/auth`, `/login`, `/logout` to the API,
so the whole app is same-origin in dev — open **http://localhost:5180**.

## Login (single-user mode)

The owner account is seeded from `.env` (`OWNER_EMAIL` / `OWNER_PASSWORD`).
Defaults: `bipushrestha@yunige.email` / `password`. Re-seed after changing: `php artisan db:seed`.

## Connecting platforms

Fill these in `social-content-api/.env`, from each developer console:

```
GOOGLE_CLIENT_ID=        # https://console.cloud.google.com — enable YouTube Data API v3
GOOGLE_CLIENT_SECRET=
TIKTOK_CLIENT_ID=        # https://developers.tiktok.com
TIKTOK_CLIENT_SECRET=
```

Authorized redirect URIs to register:
- Google: `http://localhost:8000/auth/youtube/callback`
- TikTok: `http://localhost:8000/auth/tiktok/callback`

OAuth scopes and token endpoints live in `social-content-api/config/platforms.php`.

## What Phase 1 includes

- Sanctum cookie-based SPA auth (no tokens in the browser)
- OAuth connect/reconnect/disconnect for YouTube & TikTok (Socialite; Instagram/Facebook in Phase 7)
- `TokenVault` service: tokens encrypted at rest, hidden from all API output
- Proactive refresh: hourly `tokens:check-health` dispatches `RefreshTokenJob` for tokens
  expiring within 24h; handles Google `invalid_grant` and TikTok rotating refresh tokens
- `ReconnectNeededNotification` (mail + database) when silent refresh isn't possible
- Frontend: login, dashboard (connection/token-health cards), accounts page with
  connect buttons and status badges (`connected` / `expiring_soon` / `expired` / `revoked`)

## Phase 0 checklist (external clocks — start now)

- [ ] Register TikTok developer app; prepare integration demo video for review
- [ ] Google Cloud project + YouTube Data API; **submit quota extension request** (default = ~6 uploads/day)
- [ ] Meta developer app; host privacy policy; data-deletion callback (Phase 7 target)
