# Sandipan Bhunia — Dynamic Laravel Portfolio

A modern, database-driven **Laravel** multipage portfolio featuring a real-time **Dynamic UI & Theme Engine**, **56 Google Font presets**, **13 ready-to-use theme presets**, a dedicated **Admin Panel**, and a **PostgreSQL-backed Contact Messages inbox** — deployed on **Render** with **Docker + Apache**.

---

## ✨ Key Features

### 🎨 Dynamic UI & Theme Engine
- **Database-Driven Theme Presets (`themes` table)**: 13 built-in presets including:
  - **Obsidian Glass** *(default)*, **Minimal Editorial**, **Cyber Bento**
  - **Complete Preset 1–10** (*Obsidian Lavender, Midnight Aurora, Sunset Ember, Royal Velvet, Nordic Frost, Matrix Terminal, Neubrutalism Pop, Crimson Noir, Matcha Zen, Oceanic Depth*)
- **Live Preview Customizer**: Edit Light/Dark palettes, border radius, blur/glassmorphism, border width, opacity, shadows, and hover transforms with instant live preview.
- **Card Variant Engine**: Switch module-level (and per-item `ui_config` override) styles between `glass`, `neo` (neubrutalist ink border + hard offset shadow), `minimal`, `glow`, and `elevated`.
- **56 Google Font Presets**: Curated **Sans**, **Display**, **Rounded**, **Serif**, **Mono**, **Handwritten**, **Script**, and **Typographic** fonts with **hover-to-preview** and dynamic on-demand loading.
- **Dark / Light Mode Toggle**: Persisted in `localStorage` with instant theme-variable overrides and zero flash.
- **Page-Switch Loader & Custom Favicon**: Minimalist thin 6-arm rotary pinwheel loader with mirror glass backdrop + custom `public/favicon.svg`.

### 🌐 Multipage Public Portfolio
| Route | Page |
|---|---|
| `/` | Home — Hero grid with sparkles, dynamic tech stack marquee, process timeline, featured projects, lab WIP progress bars, QA bento grid, CTA & CV modal |
| `/about` | Profile, dynamic Education cards & semester SGPA breakdowns, services, resume downloads |
| `/projects` | Searchable & tech-filterable project showcase |
| `/projects/{project}` | Detailed project case study page |
| `/lab` | Upcoming / "In the Lab" roadmap with progress bars & milestones |
| `/skills` | Category-filterable skills matrix with proficiency bars & Font Awesome / emoji icons |
| `/achievements` | QA achievements & metrics summary with theme-aware impact callouts |
| `/contact` | Direct contact info + AJAX contact form (persists every submission to DB) |

### 🔐 Admin Panel (`/secret-gateway/login`)
Protected by `AdminAuth` middleware with timing-safe `hash_equals()` validation against `ADMIN_USER` / `ADMIN_PASS`:
- **Dashboard**: Portfolio counts & visit analytics (`TrackVisits` middleware).
- **Projects / In the Lab / Skills / QA Achievements**: Full CRUD with collapsible **Custom Card Design** (`ui_config`) overrides.
- **Education**: Manage degrees and add further education cards with dynamic **Add / Remove Semester** SGPA rows (auto-calculates average SGPA).
- **CVs / Resumes**: Google Drive URL support (safe for Render's ephemeral filesystem) with inline preview modal & download.
- **Messages Inbox**: Database-backed contact form inbox with live **unread badge**, mark read/unread, mark all read, `mailto:` reply, and delete.
- **UI & Theme Builder**: Create, duplicate, customize, activate, delete, and reset theme presets.
- **General Settings**: Site metadata, hero copy, contact details, social links, and profile photo.

---

## 🛠️ Tech Stack
- **Backend**: PHP `^8.2`, Laravel `^12.0`
- **Frontend**: Blade Components, Bootstrap 5, Tailwind CSS (CDN), Vanilla JavaScript, Font Awesome 6
- **Database**: PostgreSQL (Render production) / SQLite (local development)
- **Deployment**: Docker, Apache, Render (`Dockerfile`, `docker/startup.sh`, `render.yaml`)

---

## 🚀 Local Setup

1. **Clone & install dependencies**
   ```bash
   git clone https://github.com/Sandip-2005/Sandipan_Bhunia.git
   cd Sandipan_Bhunia
   composer install
   ```

2. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Set your admin credentials in `.env`:
   ```env
   DB_CONNECTION=sqlite
   ADMIN_USER=your_admin_username
   ADMIN_PASS=your_strong_password
   ```

3. **Run migrations & seeders**
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   php artisan db:seed --class=PdfPortfolioDataSeeder --force
   ```

4. **Start the dev server**
   ```bash
   php artisan serve
   ```
   - Public site: `http://127.0.0.1:8000`
   - Admin panel: `http://127.0.0.1:8000/secret-gateway/login`

---

## ☁️ Deploying on Render

1. Connect this GitHub repository to Render using `render.yaml` / `Dockerfile`.
2. In **Render Dashboard → Environment**, set:
   - `APP_KEY` (generated via `php artisan key:generate --show`)
   - `DATABASE_URL` (your Render PostgreSQL connection string)
   - `ADMIN_USER` (your chosen admin username)
   - `ADMIN_PASS` (a strong private password)
3. Deploy — `docker/startup.sh` automatically runs migrations, seeds default data/themes/education, clears stale caches, caches config/routes/views, and starts Apache.

> **Security**: Never commit `.env` or `.env.render`. Only `.env.example` should be tracked in Git.

---

## 📂 Key Project Paths
- `app/Services/ThemeService.php` — Singleton theme & CSS variable compiler with forever caching and automatic invalidation.
- `config/fonts.php` — 56 curated Google Font presets.
- `config/portfolio.php` — Config-cached `ADMIN_USER` / `ADMIN_PASS` bindings.
- `database/seeders/ThemeSeeder.php` — 13 theme presets.
- `database/seeders/EducationSeeder.php` — Default BCA education record & semester SGPAs.
- `database/seeders/PdfPortfolioDataSeeder.php` — Non-duplicating portfolio data seeder.
- `resources/views/layout.blade.php` — Flagship Obsidian + Lavender/Peach design system, dynamic theme injection, loader, navbar, CV modal, footer.
- `resources/views/pages/` — Dedicated multipage Blade views.
- `resources/views/admin/` — Admin dashboard, CRUD forms, Education manager, Messages inbox, and UI & Theme Builder.

---

## 📝 License
Built and maintained by **Sandipan Bhunia**.
