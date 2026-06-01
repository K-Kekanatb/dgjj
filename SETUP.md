# Quick Setup Guide

This is a quick reference for setting up the Pozi-Fyndar project. For detailed instructions, see [README.md](README.md).

## Prerequisites

- PHP 8.2+
- Composer
- MySQL/MariaDB
- Node.js & npm

## One-Line Setup

```bash
# Clone and install
git clone <repo-url> && cd Pozi-Fyndar
composer install
npm install

# Configure
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate
php artisan db:seed

# Run
php artisan serve
```

Visit `http://127.0.0.1:8000`

## Database Setup

### Using Migrations (Recommended)

```bash
php artisan migrate
php artisan db:seed
```

### Using SQL Files

Import via phpMyAdmin:
1. `database/sql/schema.sql`
2. `database/sql/seed.sql`

## Common Commands

```bash
# Run development server
php artisan serve

# Clear caches
php artisan config:clear
php artisan route:clear
php artisan cache:clear

# Create migration
php artisan make:migration table_name

# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Seed database
php artisan db:seed

# Create controller
php artisan make:controller ControllerName

# Create model
php artisan make:model ModelName
```

## Troubleshooting

### Database Connection Error

1. Check MySQL is running
2. Verify `.env` database credentials
3. Visit `/db-health` to test connection

### Route Not Found

```bash
php artisan route:clear
php artisan config:clear
```

### Permission Errors

```bash
chmod -R 775 storage bootstrap/cache
```

## Verification

After setup, verify:
- [ ] Application runs at `http://127.0.0.1:8000`
- [ ] `/db-health` returns `{"ok":true}`
- [ ] Can access login page
- [ ] Can access signup page
- [ ] Database has campuses table populated

## Next Steps

- Read [README.md](README.md) for detailed documentation
- Read [CONTRIBUTING.md](CONTRIBUTING.md) for contribution guidelines
- Check the codebase structure and start building!
