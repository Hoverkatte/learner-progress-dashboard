# Learner Progress Dashboard - Coding Challenge

## Overview

This project implements a learner progress dashboard that allows users to view learners,
their enrolled courses, and progress percentages. The dashboard supports filtering by course
and sorting by progress, backed by a Laravel application using a SQLite data source.

---

## Getting Started

The following instructions will get the project running locally on a Linux machine.

### Prerequisites

Ensure the following are installed:

- PHP 8.2+
- Composer
- Node.js 18+
- npm
- SQLite

You can verify your versions with:

    php -v
    composer --version
    node -v
    npm -v

---

### Setup

1. Install PHP dependencies

    composer install

2. Create the environment file

    cp .env.example .env

3. Create the SQLite database

    touch database/learner_progress.sqlite

4. Configure the database

Ensure the following configuration exists in `.env`:

    DB_CONNECTION=sqlite
    DB_DATABASE=./database/learner_progress.sqlite

5. Generate the application key

    php artisan key:generate

6. Run migrations and seeders

    php artisan migrate --seed

7. Install frontend dependencies

    npm install

8. Start the development servers

In one terminal window:

    npm run dev

In another terminal window:

    php artisan serve

The application will be available at:

    http://127.0.0.1:8000

---

## Learner Progress Dashboard

The learner progress dashboard can be accessed at:

    /learner-progress

The dashboard allows users to:

- View learners and their enrolled courses with progress percentages
- Filter learners by course
- Sort learners by progress percentage

---

## Testing

The project includes feature tests covering the learner progress dashboard.

Tests run against an in-memory SQLite database and require no additional setup.

Run the test suite with:

    php artisan test

---

## Notes

- The application does not require authentication.
- All data is read-only and sourced from the provided seed data.
- The implementation favors server-side rendering with Blade templates for simplicity
  and maintainability.
- The architecture allows for future enhancement with a richer client-side framework
  if requirements evolve.
