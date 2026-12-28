# Ride-hailing backend

API for a ride-hailing service. It connects the [passenger app](https://github.com/nahomjim91/flutter_Passenger_ride_app) and the [driver app](https://github.com/nahomjim91/flutter_Driver_ride_app), both built with Flutter.

## What it does

- Registers passengers and drivers, including driver documents and profile photos
- Finds drivers near a passenger
- Handles a ride from request to accepted, started, ended or cancelled
- Passes a request on to another driver
- Includes a Pusher event for sending new ride requests to drivers in real time
- Stores each passenger's saved places

## Main routes

All routes start with `/api`.

| Route | Purpose |
| --- | --- |
| `POST /passenger` | Create a passenger |
| `POST /driver/register-driver` | Register a driver |
| `POST /driver/get_driver` | Find nearby drivers |
| `POST /ride-requests` | Request a ride |
| `POST /ride-requests/{id}/reassign` | Pass the request to another driver |
| `PUT /ride-requests/start/{id}` | Start the ride |
| `PUT /ride-requests/end/{id}` | End the ride |
| `GET /passengers/{id}/saveplaces` | List saved places |

The full list is in `routes/api.php`.

## Built with

PHP 8.2, Laravel 11, MySQL and Pusher.

## Run it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Set your database details in `.env` first. For real-time ride requests, add your own Pusher keys there too.
