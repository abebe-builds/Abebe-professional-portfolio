# Development Guide — Abebe Getachew Personal Portfolio

## 1. Project Overview & Purpose

This repository (`abebe-portfolio`) is the personal portfolio web application for **Abebe Getachew** (Aspiring Software Engineer & Full-Stack Developer).

### Current State
- **Implemented:** Full **Architectural Monograph** experience built on Laravel 13, Inertia.js v3, Vue 3, TypeScript, Tailwind CSS v4, Vite 8, and lazy-loaded Three.js (with an isometric SVG progressive-enhancement fallback).
- **Standby Data Layer:** The `projects` table, `Project` model, `/projects`, and `/projects/{slug}` routes are ready to render case studies automatically as soon as published records are added—with no fictional projects seeded.

---

## 2. Installed Technology Stack

Verified against `composer.json`, `composer.lock`, `package.json`, and `package-lock.json`:

### Backend
- **PHP:** `^8.3` (local environment verified on `8.4.27`)
- **Framework:** `laravel/framework` `^13.17` (`v13.47.0`)
- **Inertia Server Adapter:** `inertiajs/inertia-laravel` `^3.8` (`v3.8.0`)
- **Database (Local Default):** SQLite (`database/database.sqlite`, configured in `.env.example` / `.env`)
- **Backend Tooling:** `laravel/tinker` (`^3.0`), `laravel/pint` (`^1.27`), `phpunit/phpunit` (`^12.5.12`), `laravel/pail` (`^1.2.5`), `laravel/pao` (`^1.0.6`), `nunomaduro/collision` (`^8.6`), `fakerphp/faker` (`^1.23`), `mockery/mockery` (`^1.6`)

### Frontend
- **UI Framework:** `vue` (`^3.5.47`)
- **Inertia Client & Vite Plugin:** `@inertiajs/vue3` (`^3.11.0`), `@inertiajs/vite` (`^3.11.0`)
- **3D & Icons:** `three` + `@types/three` (async-loaded for the hero Stack Monolith), `@lucide/vue` (`^1.93.0`)
- **Language & Type Checking:** `typescript` (`^5.9.3`), `vue-tsc` (`^3.4.2`), `@vue/tsconfig` (`^0.9.1`), `@types/node` (`^26.6.12`)
- **Styling & Fonts:** `tailwindcss` (`^4.0.0` / `4.3.5`) with `@tailwindcss/vite` (`4.3.5`), plus `Space Grotesk`, `Plus Jakarta Sans`, and `JetBrains Mono` bundled via `laravel-vite-plugin/fonts`
- **Bundler & Plugins:** `vite` (`^8.0.0` / `8.4.4`), `laravel-vite-plugin` (`^3.1` / `3.2.1`), `@vitejs/plugin-vue` (`^6.1.1`)

---

## 3. Prerequisites & Dependency Installation

Ensure **PHP (`>= 8.3`)**, **Composer**, **Node.js**, and **npm** are installed:
```sh
php -v
composer -V
node -v
npm -v
```

First-time setup via Composer:
```sh
composer setup
```
This installs PHP dependencies, creates `.env` from `.env.example` if missing, generates an app key, runs database migrations, installs npm packages with `--ignore-scripts` (matching `.npmrc`: `ignore-scripts=true`, `audit=true`), and runs `npm run build`.

> **Optional Reference:** `LARAVEL_BOOST_SETUP_REFERENCE.md` is kept in the repository root solely as an optional technical reference and is not required for development.

---

## 4. Running the Development Servers

### Unified Dev Command
```sh
composer dev
```
Runs `php artisan dev`, launching `php artisan serve`, `php artisan queue:listen --tries=1 --timeout=0`, and `npm run dev` concurrently.

### Separate Terminals (Recommended for Clean `Ctrl+C` Exits on Windows)
```sh
# Terminal 1 — Laravel HTTP server
php artisan serve

# Terminal 2 — Vite HMR dev server
npm run dev
```
*(Note: On Windows, stopping `composer dev` via `Ctrl+C` commonly reports `error code 1` from `concurrently` termination and may leave `public/hot` on disk. Remove `public/hot` if previewing compiled `public/build/` assets without Vite running.)*

---

## 5. Project Folder Structure

```text
abebe-portfolio/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AboutController.php
│   │   │   ├── ContactController.php
│   │   │   ├── Controller.php
│   │   │   ├── HomeController.php
│   │   │   ├── ProjectController.php
│   │   │   └── SitemapController.php
│   │   ├── Middleware/HandleInertiaRequests.php
│   │   └── Requests/StoreContactRequest.php
│   ├── Mail/ContactInquiryMail.php
│   ├── Models/
│   │   ├── ContactMessage.php
│   │   ├── Project.php
│   │   └── User.php
│   └── Providers/AppServiceProvider.php        # Defines `contact` rate limiter
├── bootstrap/app.php                           # Routing, middleware & exception setup
├── config/portfolio.php                        # Verified owner, education, stack, socials & CV config
├── database/migrations/                        # Core tables + `projects` & `contact_messages`
├── public/
│   ├── cv/abebe-getachew-cv.pdf                # Public CV download
│   ├── images/                                 # Portrait, workspace photo & trimmed Blaze logo
│   ├── favicon.svg                             # Architectural Three-Strata SVG favicon
│   └── robots.txt
├── resources/
│   ├── css/app.css                             # Tailwind v4 tokens, light/dark CSS vars & motion rules
│   ├── js/
│   │   ├── Components/
│   │   │   ├── layout/                         # SiteHeader, SiteFooter, MobileNavDock, IndexOverlay
│   │   │   ├── portfolio/                      # StackMonolith (WebGL/SVG), TechGravityStage
│   │   │   └── ui/                             # StaggeredText, ArchitecturalImage, CursorCompanion, ActionArrow, etc.
│   │   ├── Layouts/AppLayout.vue
│   │   ├── Pages/                              # Home, About, Contact, Projects/{Index,Show}
│   │   ├── composables/                        # useTheme, useClipboard, useNavigation, useScrollProgress, usePointerGlow
│   │   ├── data/                               # stackLayers.ts, techNodes.ts
│   │   ├── directives/reveal.ts                # v-reveal IntersectionObserver directive
│   │   ├── types/index.ts
│   │   ├── app.ts
│   │   └── env.d.ts
│   └── views/
│       ├── app.blade.php                       # Inertia root shell + FOUC-free theme script + OG meta
│       ├── mail/contact-inquiry.blade.php
│       └── sitemap.blade.php
├── routes/web.php                              # Named web, contact, standby project & sitemap routes
└── tests/Feature/                              # ExampleTest, PortfolioRoutesTest, ContactSubmissionTest, SitemapTest
```

---

## 6. How Laravel, Inertia, and Vue Work Together

1. **Profile & Shared State:** `config/portfolio.php` acts as the single source of truth for profile details, verified social URLs, capabilities, and CV path. `HandleInertiaRequests::share()` passes `appName`, `flash`, and `portfolio` (including lazy `hasProjects`, `cvUrl`, and image asset URLs) to all Inertia pages.
2. **Routing & Controllers:** `routes/web.php` maps `/`, `/about`, `/contact`, `POST /contact` (`throttle:contact`), standby `/projects` routes, and `/sitemap.xml` to single-purpose controllers.
3. **Contact Pipeline:** `StoreContactRequest` validates inputs and includes an invisible `website` honeypot field. `ContactController::store()` ignores bot hits silently, stores real inquiries in `contact_messages`, and sends `ContactInquiryMail` with visitor `replyTo`.
4. **Frontend Shell & Code Splitting:** `resources/js/app.ts` resolves pages under `resources/js/Pages/`, wrapped persistently by `AppLayout.vue`. `StackMonolith.vue` renders `StackMonolithSvg.vue` immediately and asynchronously loads `StackMonolithWebGL.vue` (Three.js) only when WebGL is supported and `prefers-reduced-motion` is off.

---

## 7. Available Commands

```sh
# Development & Asset Bundling
npm run dev
npm run typecheck    # vue-tsc --noEmit
npm run build        # Production build into public/build/

# Backend Testing & Formatting
composer test        # Clears config cache and runs php artisan test
php artisan test
php vendor/bin/pint --test
php vendor/bin/pint
```

---

## 8. Development Conventions

- **Data Integrity:** Keep `config/portfolio.php` strictly aligned with verified personal details; keep `linkedin.url` as `null` until an exact URL is verified.
- **TypeScript & Vue:** Use `<script setup lang="ts">`, import via `@/`, and keep `resources/js/types/index.ts` synchronized with Inertia props.
- **Styling & Accessibility:** Use semantic CSS custom properties (`bg-canvas`, `bg-surface`, `text-ink`, `text-ink-muted`, `border-hairline`, `bg-signal`) in `resources/css/app.css` so light and dark themes stay consistent, and preserve `prefers-reduced-motion` and keyboard focus behavior.
- **Pre-Commit Verification:** Run `npm run typecheck`, `npm run build`, `php vendor/bin/pint --test`, and `php artisan test` after any change.

---

## 9. Adding Real Projects Later

The `/projects`, `/projects/{slug}`, homepage **Selected Systems** band, `Work` navigation link, and `/sitemap.xml` project entries activate automatically as soon as at least one `Project` record has `is_published = true` (`featured = true` to display on the homepage).

You can create a published project via a Laravel seeder or `php artisan tinker`:

```php
App\Models\Project::create([
    'slug' => 'your-project-slug',
    'title' => 'Your Project Title',
    'summary' => 'Concise one-sentence summary of what the system does.',
    'context' => 'Academic Project · KIOT', // or Personal Build / Blaze Technology
    'year' => 2026,
    'layer_focus' => 'application', // interface | application | persistence
    'problem' => 'What problem this software solved.',
    'architecture' => 'How Laravel, Vue.js, and MySQL responsibilities were structured.',
    'challenge' => 'A key engineering challenge and how you resolved it.',
    'outcome' => 'Current state and what you learned.',
    'stack' => ['PHP', 'Laravel', 'Vue.js', 'MySQL'],
    'repo_url' => 'https://github.com/abebe-builds/...',
    'live_url' => null,
    'featured' => true,
    'is_published' => true,
    'sort_order' => 1,
]);
```
