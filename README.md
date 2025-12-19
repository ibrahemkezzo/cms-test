# Laravel Multi-Author Blog CMS

**A production-ready, multi-author blog content management system** built with modern Laravel best practices. This project demonstrates a complete separation of concerns between a public-facing responsive website (Tailwind CSS) and a powerful admin dashboard (Bootstrap), with full CRUD operations, RBAC, caching, repositories, services, policies, traits, observers, helpers, and realistic seeding.

Perfect as a portfolio piece or test project for senior Laravel positions.

## Features

### Public Website (Tailwind CSS)
- **Home page** with featured/latest articles
- **Article listing** with AJAX-powered category filtering, pagination, and full-text search (title, content, category name, tags)
- **Single article view** with approved comments and related articles (tag priority → category fallback)
- **Contact form** with admin management
- **Author profile** with tabs:
  - Profile info + published articles grid
  - Settings (update profile, password, delete account – powered by Laravel Breeze routes)
- **Fully responsive** modern design using Tailwind CSS
- **Rich UI** with Font Awesome icons, Swiper sliders, Jarallax parallax, TinySlider, Particles.js, etc.

### Admin Dashboard (Bootstrap)
- **Dashboard overview** with cached statistics cards (users, articles, published, categories, pending comments, unread contacts, total views, monthly growth)
- **Articles management** (CRUD, publish workflow) with **CKEditor 5** for rich text editing
- **Categories & Tags** management
- **Comments moderation** (approve/reject/delete, show details)
- **Contact messages** management (mark as read, delete, show details)
- **Users, Roles & Permissions** management (full RBAC using Spatie Laravel-Permission)
- **Settings** management (general, SEO, appearance, payments, email)
- **Quick actions** and recent activity widgets
- Clean, professional Bootstrap-based design

## Technical Highlights & Laravel Best Practices Applied

- **Repository Pattern** (`EloquentArticleRepository` implementing `ArticleRepositoryInterface`) with caching and advanced filtering
- **Service Layer** (`CommentService`, `ContactService`, `DashboardStatsService`, `UploadService`, `WebsiteSettingsService`) – thin controllers, SOLID compliance
- **Policies** for fine-grained authorization (Article, Comment, Contact, Permission) with custom `Response::deny()` messages
- **Form Requests** for validation
- **Traits**:
  - `HasSlug` trait for automatic slug generation on Article & Category
  - Custom `HasMedia` trait for file/image management (featured images, profile photos, article banners)
- **Observers**:
  - ArticleObserver for media handling and cache clearing on save/delete
- **Helpers**:
  - `setting_get($key, $default)` – retrieve cached settings
  - `setting_set($key, $value)` – update and cache settings
  - `upload_file($file, $model, $collection)` – centralized file upload via UploadService
- **Interfaces**:
  - `ArticleRepositoryInterface` – for dependency injection and testability
  - `UploadServiceInterface` – abstraction for custom file upload logic
- **Rich Text Editing**:
  - **CKEditor 5** integrated in article creation/editing for professional content authoring
- **Custom Media Management**:
  - Built from scratch using `HasMedia` trait + `UploadService` + `upload_file()` helper (no Spatie MediaLibrary used)
- **RBAC**:
  - **Spatie Laravel-Permission** package for roles & permissions management
- **Caching**:
  - Dashboard stats (1 hour TTL)
  - Article queries, related articles, settings (via helpers)
- **Blade Components** for reusable UI (Hero, Header, Footer, CategoryFilter, ArticleCard, Pagination)
- **Realistic seeding** with factories and ordered seeders (users → categories → tags → articles → comments → contacts)
- **Editor role** assignment – articles authored only by editors
- **Laravel Breeze** integration for authentication & profile management with custom design override

## Tech Stack

- **Laravel 11.x** (or latest)
- **PHP 8.2+**
- **MySQL**
- **Tailwind CSS** (public website – compiled)
- **Bootstrap 5** (admin dashboard)
- **Font Awesome** icons
- **CKEditor 5** (article content editor)
- **Spatie Laravel-Permission** (RBAC)
- **JavaScript libraries**: Swiper, TinySlider, Jarallax, Choices.js, Particles.js, Tobii lightbox, etc.
- **Best Practices**: SOLID, Clean Code, Repository Pattern, Service Layer, Policies, Traits, Observers, Helpers, Thin Controllers, Caching, Eloquent Scopes, Dependency Injection

## Asset Structure

- **Public Website**: `public/website/` (Tailwind CSS build, images, JS libraries)
- **Admin Dashboard**: `public/dashboard/` (Bootstrap CSS/JS, custom dashboard assets)

## Default Roles & Permissions (Seeded via PermissionSeeder)

### Roles
- **super-admin** – Full access to everything (all permissions)
- **editor** – Content management (articles, categories, comments, profile, basic settings)
- **moderator** – Comments and contact messages moderation

### Default Users (password: `password`)
- `admin@gmail.com` → super-admin
- `editor@gmail.com` → editor
- `moderator@gmail.com` → moderator

### Granular Permissions
Detailed permissions such as:
- `view-articles`, `create-articles`, `publish-articles`, `unpublish-articles`
- `approve-comments`, `reject-comments`
- `manage-settings`, `edit-website-settings`
- Full RBAC control (`assign-roles`, `assign-permissions`, etc.)

## Requirements

- PHP ≥ 8.2
- Composer
- Node.js & NPM (for Tailwind compilation)
- MySQL or compatible database
- Laravel Breeze (installed)
- Spatie Laravel-Permission package

## Installation & Setup

```bash
# Clone the repository
git clone https://github.com/yourusername/laravel-blog-cms.git
cd laravel-blog-cms

# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Spatie Laravel-Permission
composer require spatie/laravel-permission

# Install NPM dependencies and build assets
npm install
npm run build   # or npm run dev for development

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env (DB_* variables)

# Publish Spatie Permission migrations
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider" --tag="migrations"

# Run migrations and seed database
php artisan migrate --seed

# Create symbolic link for uploaded files
php artisan storage:link

# Optional: Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Serve the application
php artisan serve

Email,                  Password,          Role
admin@gmail.com,        password,      super-admin
editor@gmail.com,       password,         editor
moderator@gmail.com,    password,       moderator


markdown
Project Structure Highlights

Here is the detailed and accurate project structure with professional explanations for each directory/path (as presented by a Senior Laravel Developer for a production-ready application or job interview showcase):

app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/               # Controllers for the Admin Dashboard (Bootstrap-based views)
│   │   │   └── RBAC/            # Sub-namespace for Roles, Permissions, and Users management (RBAC-specific controllers)
│   │   └── Website/             # Controllers for the Public Website (Tailwind-based views)
│   └── Requests/                # Form Request classes for validation (e.g., StoreArticleRequest,      UpdateWebsiteSettingsRequest)
├── Models/                      # Eloquent models (Article, Category, Tag, Comment, Contact, User, Role, Permission, Setting, etc.)
│                                # Includes traits (HasSlug, HasMedia), relationships, scopes, accessors/mutators
├── Policies/                    # Authorization policies (ArticlePolicy, CommentPolicy, ContactPolicy, PermissionPolicy, etc.)
├── Repositories/                # Repository pattern implementation (EloquentArticleRepository implementing ArticleRepositoryInterface)
├── Observers/                   # Model observers (e.g., ArticleObserver for media handling and cache clearing on save/delete)
├── Interfaces/                  # Interfaces for dependency injection (ArticleRepositoryInterface, UploadServiceInterface, etc.)
├── Services/                    # Business logic layer (UploadService, WebsiteSettingsService, DashboardStatsService, CommentService, ContactService, etc.)
├── Traits/                      # Reusable traits:
│                                # - HasSlug: Automatic slug generation on model save
│                                # - HasMedia: Custom media/image management trait (no Spatie MediaLibrary)
└── Helpers/                     # Global helper functions (helpers.php containing setting_get(), setting_set(), upload(), etc.)

database/
├── factories/                   # Model factories for generating realistic fake data (ArticleFactory, CategoryFactory, CommentFactory, ContactFactory, TagFactory, etc.)
├── migrations/                  # All database migrations (articles, categories, tags, comments, contacts, settings, Spatie permission tables, etc.)
└── seeders/                     # Ordered seeders execution:
                                 # DatabaseSeeder → UserSeeder → PermissionSeeder → CategorySeeder → TagSeeder → ArticleSeeder → CommentSeeder → ContactSeeder → SettingSeeder

resources/
├── views/
│   ├── admin/                   # Views for the Admin Dashboard (Bootstrap 5 + CKEditor 5 for article rich text editing)
│   ├── website/                 # Views for the Public Website (Tailwind CSS)
│   ├── layouts/                 # Main layout files:
│   │   ├── dashboard.blade.php  # Dashboard layout (header, sidebar, footer)
│   │   └── website.blade.php    # Public website base layout
│   └── components/              # Reusable Blade components:
│       ├── layouts/             # Dashboard-specific layout components (header, sidebar, breadcrumbs, etc.)
│       ├── layouts/website/     # Website-specific layout components (hero, header, footer, category filter, etc.)
│       ├── partials/            # Partial components (article-card, pagination, alert-message, recent-articles-widget, etc.)
│       └── form/                # Form-related components (input, textarea, select, action-button, CKEditor integration, etc.

public/
├── website/                     # Assets for the Public Website:
                                 # Tailwind CSS build, extensive image library, JS libraries (Swiper, Jarallax, TinySlider, Particles.js, Tobii lightbox, etc.)
└── dashboard/                   # Assets for the Admin Dashboard:
                                 # Bootstrap 5 CSS/JS, Font Awesome, CKEditor 5 build, custom dashboard scripts/icons

routes/
├── web.php                      # Routes for the Public Website + Laravel Breeze authentication routes
└── admin.php                    # Routes for the Admin Dashboard (protected by auth middleware + role/permission checks)
```

### Additional Notes on Architecture (Senior-Level Best Practices)

- **Clear separation between Frontend and Backend**:
  - **Website** → Tailwind CSS + Vanilla JS + AJAX (fast and modern)
  - **Dashboard** → Bootstrap 5 + CKEditor 5 (rich text editor used exclusively in the dashboard for article creation/editing)
- **Layered Architecture** strictly following SOLID principles:
  - Controllers → thin (orchestration only)
  - Services → business logic
  - Repositories → data access + caching
  - Policies → authorization
  - Traits/Observers → model behavior enhancements
  - Helpers → utility functions
- **Scalability & Maintainability**:
  - Everything is testable (repositories + interfaces)
  - Easy to extend with new features (multi-language, API, Livewire components, etc.)
  - Centralized RBAC in `app/Http/Controllers/Admin/RBAC`
  - Custom, flexible media upload system (HasMedia trait + UploadService + upload_file helper)
- **Performance**:
  - Extensive caching (stats, settings, queries)
  - Safe, repeatable seeding process

This structure reflects a mature, production-ready Laravel application suitable for enterprise-level projects or senior developer interviews.

If you need further adjustments or additions, let me know!


Contributing
Feel free to fork and submit pull requests. Follow Laravel coding standards and maintain the clean architecture.

License
MIT License – feel free to use for portfolios or commercial projects.
