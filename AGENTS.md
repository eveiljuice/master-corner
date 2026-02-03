# AGENTS.md

## Project Overview

**Уголок Мастера** — маркетплейс изделий ручной работы. PHP 8.1+, MySQL 8.0+, чистый HTML5/CSS3 без JavaScript.

### Tech Stack

- Backend: PHP 8.1+ (vanilla, no frameworks)
- Database: MySQL 8.0+ with PDO
- Frontend: HTML5, CSS3 only (JS forbidden by design)
- Architecture: MVC with Front Controller pattern

### Key Directories

```
/public         → Document root (index.php, assets, uploads)
/src/Core       → Framework classes (Router, Database, Session, Auth, Validator, etc.)
/src/Controllers → Request handlers
/src/Models     → Database models
/src/Views      → PHP templates (layouts, partials, pages)
/config         → Configuration files
/sql            → Database schema
```

## Dev Environment Tips

### Prerequisites

- PHP 8.1+ with extensions: pdo, pdo_mysql, fileinfo, mbstring
- MySQL 8.0+
- Apache with mod_rewrite or Nginx

### Setup

```bash
# Create database
mysql -e "CREATE DATABASE master_corner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"

# Import schema
mysql master_corner < sql/schema.sql

# Set permissions
chmod -R 755 public/assets/uploads cache logs
```

### Environment Variables

```
DB_HOST=localhost
DB_NAME=master_corner
DB_USER=root
DB_PASSWORD=
```

## Build & Run Commands

```bash
# Start PHP built-in server (development)
php -S localhost:8000 -t public

# Clear cache
rm -rf cache/*.cache

# Check PHP syntax
php -l public/index.php
```

## Testing Instructions

### Manual Testing Checklist

1. **Auth**: Register as buyer, register as artisan, login, logout
2. **Catalog**: Browse products, filter by category, sort, pagination
3. **Product**: View product, image gallery, add to cart
4. **Cart**: Add/remove items, update quantities
5. **Checkout**: Complete order with valid delivery data
6. **Workshop**: Add product with images, manage orders
7. **Admin**: Manage users, categories, moderate content

### Default Admin

- Email: `admin@example.com`
- Password: `admin123`

## Code Style Guidelines

### PHP

- PSR-4 autoloading under `App\` namespace
- Type hints for parameters and return types
- `use` statements at top of files
- Static methods preferred for Models

### Naming Conventions

- Classes: PascalCase (`ProductController`)
- Methods: camelCase (`getByArtisan`)
- Variables: camelCase (`$productId`)
- Database columns: snake_case (`created_at`)
- Routes: kebab-case (`/workshop/products`)

### Views

- Use `e()` helper for ALL output escaping
- Include `<?= csrf() ?>` in ALL forms
- Use partials for reusable components

### Security Rules

- NEVER output raw user data → always `e($var)`
- NEVER build SQL with string concatenation → use prepared statements
- ALWAYS validate CSRF on POST requests → `$this->validateCsrf()`
- ALWAYS validate file uploads → use `FileUploader` class

## Git & PR Instructions

### Branch Naming

- `feature/feature-name`
- `fix/bug-description`
- `refactor/area-name`

### Commit Message Format

```
type: short description

Longer description if needed.
```

Types: `feat`, `fix`, `refactor`, `docs`, `style`, `test`

### Pre-commit Checklist

- [ ] No PHP syntax errors (`php -l`)
- [ ] All forms have CSRF tokens
- [ ] All output is escaped
- [ ] No hardcoded credentials
- [ ] Routes defined in `public/index.php`

## Security & Best Practices

### Authentication

- Passwords hashed with `password_hash(PASSWORD_DEFAULT)`
- Session regeneration on login
- Block status checked on each protected request

### Authorization

- Role-based: `buyer`, `artisan`, `admin`
- Use `Auth::require()`, `Auth::requireArtisan()`, `Auth::requireAdmin()`

### File Uploads

- Validate MIME type with `finfo`
- Check extension whitelist
- Generate unique filenames
- Store outside document root when possible

### Caching

- Use `Cache::remember()` for expensive queries
- Clear cache on data modifications
- TTL: 5 minutes for categories, 10 minutes for homepage data

## Architecture Notes

### No JavaScript Policy

This project explicitly forbids JavaScript. All interactivity is CSS-only:

- Image galleries: `input[type="radio"]:checked + img`
- Mobile menu: `checkbox + :checked`
- Dropdowns: `:focus-within`
- Accordions: `<details>/<summary>`
- Tabs: Radio buttons with `:checked`

### CSS Organization (single file)

```
styles.css
├── Variables
├── Reset & Base
├── Typography
├── Components (buttons, forms, alerts)
├── Layout (header, footer, container)
├── Pages (home, catalog, product, cart, etc.)
├── Admin Panel
└── Media Queries
```
