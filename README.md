<div align="center">

# 🏨 Booking API — Laravel 11

**Hostel booking system with conflict detection, availability search and Sanctum auth**

[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)

<img src="https://raw.githubusercontent.com/andreasbm/readme/master/assets/lines/rainbow.png" alt="-----------------------------------------------------" />

</div>

## ✨ Features

- 📅 **Conflict detection** — DB transaction + `lockForUpdate` to prevent double bookings
- 🔍 **Availability search** — query by date range, room type, capacity
- 🔐 **Sanctum auth** — token-based API authentication
- 🗃️ **Full CRUD** — create, read, update, cancel bookings

## 📡 API Reference

All endpoints require `Authorization: Bearer {token}` (except `/login` and `/register`).

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/api/bookings` | List user's bookings |
| GET | `/api/bookings/{id}` | Get one booking |
| POST | `/api/bookings` | Create booking (conflict-safe) |
| PUT | `/api/bookings/{id}` | Update booking |
| DELETE | `/api/bookings/{id}` | Cancel booking |
| GET | `/api/rooms/available` | Search available rooms by dates |

### Create Booking Body
```json
{
  "room_id": 1,
  "check_in": "2025-03-01",
  "check_out": "2025-03-05",
  "guests": 2
}
```

## 🛡️ Conflict Detection

The booking creation uses a database-level lock to prevent race conditions:

```php
DB::transaction(function () use ($data) {
    $room = Room::lockForUpdate()->find($data['room_id']);
    // Check overlapping bookings before inserting
});
```

## 🛠️ Tech Stack

PHP 8.3 · Laravel 11 · MySQL · Laravel Sanctum · Eloquent ORM

## 🚀 Getting Started

```bash
composer install
cp .env.example .env
php artisan key:generate

# Configure DB in .env, then:
php artisan migrate --seed
php artisan serve
```

---

<div align="center">
Made with ❤️ by <a href="https://alejandrocerondev.com">Alejandro Cerón</a>
</div>
