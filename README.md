# Pozi-Fyndar

PoziFynda — A web app that helps South African students find verified student accommodation near their campus. Features listing search by campus and price, an owner portal for managing properties, and an admin panel for moderation.

## Tech Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Blade Templates, TailwindCSS
- **Authentication**: Laravel Fortify
- **Database**: MySQL / MariaDB
- **Maps**: Leaflet.js

## Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL or MariaDB (XAMPP recommended for local development)
- Node.js & npm (for asset compilation if needed)

## Setup Instructions

### 1. Clone the Repository

```bash
git clone <repository-url>
cd Pozi-Fyndar
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Configuration

Copy the example environment file:

```bash
cp .env.example .env
```

Generate an application key:

```bash
php artisan key:generate
```

### 4. Database Setup

#### Option A: Using Laravel Migrations (Recommended)

1. Create a MySQL database named `pozifynda` (or update `.env` with your database name)

2. Configure your database connection in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pozifynda
DB_USERNAME=root
DB_PASSWORD=
```

3. Run the migrations:

```bash
php artisan migrate
```

4. Run the seeders to populate campuses:

```bash
php artisan db:seed
```

#### Option B: Using SQL Files (Alternative)

If you prefer to use the SQL files directly:

1. Import the SQL files in this order using phpMyAdmin:
   - `database/sql/schema.sql`
   - `database/sql/seed.sql`

2. Configure your database connection in `.env` (same as Option A)

### 5. Verify Database Connection

Start the development server:

```bash
php artisan serve
```

Visit `http://127.0.0.1:8000/db-health` - it should return JSON with `ok: true` when the database connection is working.

### 6. Clear Caches

After setup, clear your caches:

```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

## Development

### Running the Application

```bash
php artisan serve
```

The application will be available at `http://127.0.0.1:8000`

### Authentication

The application uses Laravel Fortify for authentication. Users can:

- **Sign up** with role selection (Student, Owner, Admin)
- **Login** with email and password
- **Logout** from the home page

### Role-Based Access Control (RBAC)

The system implements RBAC with three roles:

- **STUDENT**: Property search with map interface
- **OWNER**: Property management console
- **ADMIN**: Platform analytics and verification queue

Users select their role during registration, and the system serves appropriate dashboards based on their role.

### Database Schema

The application uses the following main tables:

- `users` - User accounts with roles
- `campuses` - Campus locations
- `listings` - Property listings
- `listing_photos` - Property images
- `verification_requests` - Property verification workflow
- `enquiries` - Student-owner communication
- `favourites` - Student saved listings
- `reviews` - Property reviews
- `notifications` - User notifications

### Adding New Migrations

When modifying the database schema:

1. Create a new migration:

```bash
php artisan make:migration create_new_table
```

2. Edit the migration file in `database/migrations/`

3. Run the migration:

```bash
php artisan migrate
```

### Rolling Back Migrations

To rollback the last migration:

```bash
php artisan migrate:rollback
```

To rollback all migrations:

```bash
php artisan migrate:reset
```

### Troubleshooting

#### Route Not Found Errors

If you encounter route errors, clear the route cache:

```bash
php artisan route:clear
php artisan config:clear
```

#### Database Connection Errors

1. Verify MySQL/MariaDB is running
2. Check your `.env` database credentials
3. Test connection via `/db-health` endpoint

#### Permission Errors

Ensure the following directories are writable:

- `storage/`
- `bootstrap/cache/`

On Linux/Mac:

```bash
chmod -R 775 storage bootstrap/cache
```

## Production Deployment

For production deployment:

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Ensure your web server points to the `public/` directory
7. Set up a proper database with strong credentials
8. Configure HTTPS and security headers

## License

[Your License Here]

