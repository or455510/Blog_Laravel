# Blog Platform (Laravel)

A blog application built with Laravel 9. Authors can publish and manage
articles, readers can comment, and a dashboard gives an overview of the
content. Authentication and profile management are included.

## Features

- Article CRUD with a public article list and detail pages
- Comments on articles
- User registration, login, and profile management
- Author dashboard
- Blade templates with reusable layout components

## Tech Stack

- Laravel 9, PHP 8
- MySQL with Eloquent ORM
- Blade, Laravel Sanctum

## Getting Started

```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env
php artisan migrate
php artisan serve
```

## Main Routes

- `/` home with the latest articles
- `/login`, `/register` authentication
- `/dashboard` author dashboard
