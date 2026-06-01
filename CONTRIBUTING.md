# Contributing to Pozi-Fyndar

Thank you for your interest in contributing to Pozi-Fyndar! This document provides guidelines for contributing to the project.

## Development Workflow

### 1. Fork and Clone

Fork the repository and clone your fork:

```bash
git clone <your-fork-url>
cd Pozi-Fyndar
```

### 2. Create a Feature Branch

Create a new branch for your feature or bugfix:

```bash
git checkout -b feature/your-feature-name
# or
git checkout -b fix/your-bugfix-name
```

### 3. Make Your Changes

- Follow the existing code style
- Write clean, readable code
- Add comments for complex logic
- Update documentation if needed

### 4. Test Your Changes

- Run the application: `php artisan serve`
- Test the specific feature you're working on
- Ensure existing features still work
- Run tests if available: `php artisan test`

### 5. Database Changes

If you modify the database schema:

1. Create a migration:

```bash
php artisan make:migration describe_your_change
```

2. Edit the migration file in `database/migrations/`

3. Test the migration:

```bash
php artisan migrate
```

4. If you need to rollback during testing:

```bash
php artisan migrate:rollback
```

5. Update the README if the schema change affects documentation

### 6. Commit Your Changes

Use clear, descriptive commit messages:

```bash
git add .
git commit -m "Add feature: describe what you did"
```

### 7. Push and Create Pull Request

Push your branch and create a pull request:

```bash
git push origin feature/your-feature-name
```

## Code Style Guidelines

### PHP/Laravel

- Follow PSR-12 coding standards
- Use meaningful variable and function names
- Keep methods focused and short
- Use type hints where possible
- Add docblocks for complex functions

### Blade Templates

- Use component-based structure
- Keep logic in controllers, not views
- Use Blade directives instead of PHP tags where possible
- Follow the existing naming conventions

### JavaScript

- Use modern ES6+ syntax
- Keep functions small and focused
- Add comments for complex logic
- Follow the existing code style in `public/js/app.js`

## Project Structure

```
Pozi-Fyndar/
├── app/
│   ├── Http/
│   │   └── Controllers/     # Application controllers
│   ├── Models/             # Eloquent models
│   ├── Actions/            # Fortify actions
│   └── Providers/          # Service providers
├── database/
│   ├── migrations/         # Database migrations
│   ├── seeders/           # Database seeders
│   └── sql/               # SQL files (alternative to migrations)
├── resources/
│   └── views/
│       └── pozifynda/      # Blade templates
├── public/
│   ├── assets/            # CSS, images
│   └── js/                # JavaScript files
├── routes/
│   └── web.php            # Web routes
└── config/                # Configuration files
```

## Common Tasks

### Adding a New Route

Edit `routes/web.php`:

```php
Route::get('/new-page', [NewController::class, 'method'])->name('new.page');
```

### Creating a New Controller

```bash
php artisan make:controller NewController
```

### Creating a New Model

```bash
php artisan make:model NewModel
```

### Creating a New Migration

```bash
php artisan make:migration create_new_table
```

### Clearing Caches

```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan view:clear
```

## Testing

Before submitting a pull request, ensure:

- The application runs without errors
- Your changes don't break existing features
- Database migrations work correctly
- The code follows project style guidelines
- Documentation is updated if needed

## Reporting Issues

When reporting bugs:

1. Use descriptive titles
2. Provide steps to reproduce
3. Include error messages
4. Specify your environment (PHP version, Laravel version, OS)
5. Add screenshots if applicable

## Feature Requests

When requesting features:

1. Describe the use case clearly
2. Explain why it's needed
3. Suggest a possible implementation
4. Consider if it fits the project scope

## Questions

If you have questions:

1. Check existing documentation
2. Search for similar issues
3. Ask in the issue tracker
4. Be specific and provide context

## License

By contributing, you agree that your contributions will be licensed under the project's license.
