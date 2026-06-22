# Transport Reservation API

Backend API for searching flights and trains with JWT authentication.

## Features

* JWT Authentication

  * Register
  * Login
  * Protected Routes
* Flight Search
* Train Search
* Transport Details
* JSON Data Seeder
* Swagger API Documentation
* MySQL/PostgreSQL Support
* Laravel 12

---

## Requirements

* PHP >= 8.2
* Composer
* MySQL or PostgreSQL
* Laravel 12

---

## Installation

Clone repository:

```bash
git clone https://github.com/your-username/transport-reservation-api.git

cd transport-reservation-api
```

Install dependencies:

```bash
composer install
```

Create environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Configure database connection in `.env`.

Example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=transport_reservation
DB_USERNAME=root
DB_PASSWORD=
```

---


## Database Migration

Run migrations:

```bash
php artisan migrate
```

---

## Database Seeding

The project loads transport data from JSON files located in:

```text
database/data/
├── flights.json
├── trains.json
├── train_details.json
├── airports.json
└── airlines.json
```

Run seeders:

```bash
php artisan db:seed
```

Or:

```bash
php artisan migrate:fresh --seed
```

Seeders import:

* Cities
* Airlines
* Flights
* Trains
* Train Wagons

---

## Running Application

Development server:

```bash
php artisan serve
```

Default URL:

```text
http://127.0.0.1:8000
```
---

## Project Structure

```text
app/
├── Http/
├── Models/
├── Services/
├── Strategies/
├── Repositories/
└── Console/

database/
├── migrations/
├── seeders/
└── data/
```

---

## Seeder Architecture

### CitiesSeeder

Imports airport/city data.

### AirlinesSeeder

Imports airline data.

### FlightsSeeder

Imports flight schedules.

### TrainsSeeder

Imports trains and wagon details.

---
---

## License

MIT License
