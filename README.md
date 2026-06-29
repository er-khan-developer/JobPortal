# JobPortal

JobPortal is a Laravel + Vue/Inertia application for discovering, viewing, and applying to job listings. It includes job scraping/sync flow, a dashboard experience, and dedicated job detail pages.

## Features

- Laravel backend with Inertia + Vue frontend
- Job listing sync from external sources
- Paginated job listings on the dashboard
- Job detail page with application links

## Tech Stack

- PHP 8+
- Laravel
- Vue 3
- Inertia.js
- Vite
- MySQL

## Requirements

- PHP 8+
- Composer
- Node.js and npm/pnpm
- MySQL database

## Installation

1. Clone the repository
   ```bash
   git clone <repository-url>
   cd JobPortal
   ```

2. Install PHP dependencies
   ```bash
   composer install
   ```

3. Install frontend dependencies
   ```bash
   npm install
   ```

4. Copy the environment file and configure your database/API settings
   ```bash
   cp .env.example .env
   ```

5. Generate the application key
   ```bash
   php artisan key:generate
   ```

6. Run database migrations
   ```bash
   php artisan migrate
   ```

## Development

Start the Laravel development server:
```bash
php artisan serve
```

Start the Vite frontend dev server:
```bash
npm run dev
```

## Build

```bash
npm run build
```

## Testing

```bash
php artisan test
```
