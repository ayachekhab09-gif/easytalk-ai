# EasyTalk AI — Backend (Laravel)

Backend REST API for **EasyTalk AI**, built with **Laravel** and **MySQL**.

## Local Setup
- `composer install`
- `cp .env.example .env`
- `php artisan key:generate`
- `php artisan migrate`
- `php artisan serve --port=8080`

## Endpoints
- `GET /api/lessons`
- `POST /api/lessons`
