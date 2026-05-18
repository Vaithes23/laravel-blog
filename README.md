# Laravel Blog

A simple blog application built with Laravel. Includes admin authentication to manage posts with full AJAX-based CRUD operations. Unauthenticated users can browse and read published posts.

---

## Tech Stack

- Laravel 10.x
- PHP 8.2
- MySQL 8.0
- Bootstrap 5.3
- Laravel Breeze
- JavaScript (Fetch API)
- AJAX
- SweetAlert2

---

## Features

- View all published posts
- Read single post
- Admin login / logout
- Create, edit, and delete posts
- AJAX-based CRUD operations
- Image upload with preview
- Default image fallback
- Draft / Published status
- Form validation
- Pagination
- SweetAlert popups
- Published and Draft counters
- CSRF protection

---

## Setup

```bash
git clone https://github.com/Vaithes23/laravel-blog.git
cd laravel-blog
composer install
npm install
cp .env.example .env
php artisan key:generate
```

## Update .env with your database credentials, then:

php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve

---

## Demo Login

| Email             | Password    |
| ----------------- | ----------- |
| admin345@blog.com | bloguser@26 |

---

## Author

Vaitheswari K
