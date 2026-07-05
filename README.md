# Office Workspace Inventory & Matching System

A Laravel web application for managing office workspace inventory and matching client requirements with available cabins.

## Features

- **Authentication**: Session-based login and admin access via Laravel Breeze
- **Dynamic inventory hierarchy**: Buildings → Floors → Cabins with full CRUD
- **Structured building addresses**: `door_number`, `street_name`, `city`, `state`, `pincode`
- **Auto-computed statuses**: Floor and Building statuses update from cabin statuses
- **Client requirement matching engine**: scores cabins by capacity, budget, city/building preference, and amenities
- **Tokenized client view**: secure public access to client-specific cabin recommendations
- **Booking workflow**: visit scheduled, reserved, booked, and cancelled transitions tied to requirements and cabins

## Tech Stack

- **Backend**: Laravel 13+ with Eloquent ORM
- **Frontend**: Blade templates and Tailwind CSS
- **Database**: MySQL (recommended), but SQLite is supported for local development

## Setup Instructions

### Prerequisites

- PHP 8.3 or higher
- Composer
- Node.js & NPM
- MySQL database

### Local Setup

1. Install PHP dependencies
   ```bash
   composer install
   ```

2. Install frontend dependencies
   ```bash
   npm install
   ```

3. Copy example env and generate app key
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure database in `.env`
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=office_inventory
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. Run migrations and seed the database
   ```bash
   php artisan migrate:fresh --seed
   ```

6. Build frontend assets
   ```bash
   npm run build
   ```

7. Start the development server
   ```bash
   php artisan serve
   ```

Visit `http://localhost:8000`.

## Default Admin Login

- **Email**: `admin@example.com`
- **Password**: `password`

## Seeded Demo Data

The seeded application includes:

- 3 buildings across multiple cities
- 3-4 floors per building
- 5-6 cabins per floor with mixed status and amenities
- 5-6 sample client requirements
- 2-3 sample bookings with different statuses

## Core Functionality

### Inventory Management

- Buildings, floors, and cabins are all editable from the admin UI
- Building addresses are stored as structured fields for better filtering and display
- Cabin statuses drive floor/building availability automatically

### Matching Engine

Cabins are scored based on:

- seat capacity
- budget fit
- preferred building
- preferred city
- required amenities: meeting room, parking, furnished

Matching results are shown per requirement and available to clients via tokenized links.

### Booking Workflow

Requirements can create bookings for cabins with actions:
- `Visit Scheduled`
- `Reserved`
- `Booked`
- `Cancelled`

Cabin statuses update automatically as bookings progress.

## Deployment Notes

This project is ready for deployment to Railway or similar platforms and requires:

- A MySQL database
- standard Laravel environment variables in `.env`
- `php artisan migrate --seed` on deployment

## Security Notes

- `.env` should never be committed
- `.env.example` contains safe placeholders only
- `vendor/`, `node_modules/`, `public/build/`, `public/storage/`, and `storage/*.key` are ignored

## Project Structure

```
app/
  Http/
    Controllers/
    Requests/
  Models/
  Services/

database/
  migrations/
  seeders/
resources/views/
public/

.gitignore
.env.example
README.md
```

## License

MIT
