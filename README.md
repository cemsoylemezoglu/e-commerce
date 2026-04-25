# E-Commerce Platform (Laravel 10)

A full-stack e-commerce application built with Laravel, featuring a public storefront and a custom admin panel for catalog and content management.

This project is a strong portfolio case for a software engineer candidate because it demonstrates:
- end-to-end MVC architecture,
- relational database modeling with Eloquent,
- authentication and role-aware flows,
- session-based cart behavior and AJAX interactions,
- CRUD-driven admin workflows.

## Project Purpose

The goal of this project is to deliver a practical online shopping experience with:
- category-based product discovery,
- product detail and filtering capabilities,
- a session-based shopping cart and checkout preview,
- favorites (wishlist) functionality for authenticated users,
- contact form handling and basic CMS-style content pages,
- a dedicated admin panel to manage products, categories, sliders, users, and settings.

## Technology Stack

### Backend
- PHP 8.1+
- Laravel 10
- Eloquent ORM
- Laravel Sanctum (installed)
- Laravel UI authentication scaffolding
- Custom middleware for storefront and admin route control

### Frontend
- Blade templating
- Vite build pipeline
- Bootstrap 5 + Sass
- Axios for client-side HTTP interactions

### Database
- MySQL (configured via `.env`)
- Laravel migrations and seeders

### Supporting Libraries
- `intervention/image` for image-related workflows
- `guzzlehttp/guzzle` for HTTP client support

## Laravel Architecture Highlights

- **Routing structure**
  - `routes/web.php`: storefront routes, auth routes, cart/favorites/contact endpoints
  - `routes/panel.php`: admin panel routes under `/panel`
  - `RouteServiceProvider` explicitly loads both route files

- **Controllers**
  - Public side: homepage, product listing/detail, contact, cart, favorites
  - Admin side: dashboard, users, products, categories, sliders, contact messages, settings, about page

- **Middleware usage**
  - `siteayar`: shares site settings and active categories globally with views
  - `panelsetting`: protects admin panel routes via admin session checks

- **ORM and relationships**
  - Category tree (parent/child categories)
  - Product-to-category relation
  - User-to-favorites many-to-many relation through pivot table
  - Contact-to-user relation for authenticated contact submissions

## Core Features

### Storefront
- Category and subcategory browsing (`erkek`, `kadin`, `cocuk`)
- Filtered product listing (size, color, min/max price, sorting)
- Product detail with related products
- Session-based cart (add, remove, quantity update, total calculation)
- Checkout summary screen
- Favorites management (add/remove/check/count) via authenticated AJAX flows
- Contact form submission linked to authenticated users

### Admin Panel
- Custom admin login flow
- Product CRUD with image upload and status toggling
- Category CRUD with hierarchy support
- Slider content management
- User management with status update
- Contact message listing and deletion
- Site settings and About page content management

## Database Design

The schema includes both default Laravel tables and domain-specific tables.

### Core Domain Tables
- `uruns`: product data (`isim`, `slug`, `resim`, `kategori_id`, `price`, `beden`, `renk`, `adet`, `status`, `icerik`)
- `kategoris`: category data with hierarchy (`cat_ust` as parent reference)
- `favoriler`: pivot table between `users` and `uruns` (`user_id`, `urun_id`)
- `contacts`: contact requests (`isim`, `email`, `konu`, `mesaj`, `ip`, `durum`, `user_id`)
- `sliders`: homepage slider content
- `hakkimizdas`: About page content blocks
- `site_ayars`: key-value style site settings

### Laravel Default/System Tables
- `users`
- `password_reset_tokens` / `password_resets`
- `personal_access_tokens`
- `failed_jobs`

## Seed Data

Seeders are provided for:
- categories (`KategoriSeeder`),
- slider (`SliderSeeder`),
- about content (`HakkimizdaSeeder`),
- site settings (`SiteAyarSeeder`).

`UrunSeeder` exists but is currently not enabled in `DatabaseSeeder` by default.

## Installation and Setup

### 1) Clone and enter the project
```bash
git clone <your-repo-url>
cd e-commerce
```

### 2) Install dependencies
```bash
composer install
npm install
```

### 3) Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` values for your local MySQL instance:
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=<your_database_name>`
- `DB_USERNAME=<your_username>`
- `DB_PASSWORD=<your_password>`

### 4) Run migrations and seeders
```bash
php artisan migrate --seed
```

### 5) Build frontend assets
For development:
```bash
npm run dev
```

For production build:
```bash
npm run build
```

### 6) Start the application
```bash
php artisan serve
```

Application URL: `http://127.0.0.1:8000`

## Optional Developer Commands

```bash
php artisan test
php artisan route:list
php artisan optimize:clear
```

## Demo Access Notes

- Admin panel login page: `/admin/login`
- Admin panel base URL: `/panel`

> Important: The current admin login controller contains a hardcoded demo credential flow (`admin` / `admin`). For production or public deployment, replace this with secure authentication and proper authorization.

## Suggested Portfolio Talking Points

When presenting this project in interviews, emphasize:
- designing a modular Laravel MVC structure,
- modeling real e-commerce entities and relationships,
- implementing route middleware strategy for shared data and admin isolation,
- balancing server-rendered Blade pages with AJAX interactions for UX improvements,
- building practical CRUD/admin tooling beyond a basic tutorial scope.

## License

This project is open-source and follows the MIT license model.
