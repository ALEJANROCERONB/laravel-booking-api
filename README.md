# Laravel Booking API 🏨

Hostel/hotel reservation management system built with Laravel 11 and MySQL.

## Features

- 🔐 Authentication with Laravel Sanctum
- 📅 Booking CRUD with date conflict detection (database-level locking)
- 🏨 Room availability search by dates and guest count
- ✅ Pagination and filtering
- 🛡️ Request validation with Form Requests

## Tech Stack

PHP · Laravel 11 · MySQL · Laravel Sanctum · Eloquent ORM

## Getting Started

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## API Endpoints

| Method | Route | Auth |
|--------|-------|------|
| POST | /api/auth/register | No |
| POST | /api/auth/login | No |
| GET | /api/rooms/availability?check_in=&check_out= | No |
| GET | /api/rooms | No |
| GET | /api/bookings | Yes |
| POST | /api/bookings | Yes |
| PATCH | /api/bookings/{id} | Yes |
| DELETE | /api/bookings/{id} | Yes |
