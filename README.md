<
# SkyBook ✈️

**A Flight Booking and Management System built with Laravel.**

SkyBook is a web-based flight booking application that allows passengers to search for available flights, select seats, enter passenger details and make payments through M-Pesa. It also features an administrative dashboard for managing flights and bookings.

## Features

- Flight search by origin, destination and departure date.
- Flight availability checking.
- Seat selection across Economy, Business and First Class.
- Passenger details management.
- M-Pesa STK Push payment integration.
- Booking references and payment status tracking.
- Administrative dashboard.
- Flight management and booking administration.
- Automatic expiry of pending payments.

## Technologies Used

- Laravel 13
- PHP 8.3
- MySQL
- Tailwind CSS
- JavaScript
- Redis
- Safaricom Daraja API
- Git and GitHub

## Database Design

SkyBook uses a relational MySQL database to manage flights, bookings, passengers, seats, fares and payment transactions.

### Entity Relationship Diagram (ERD)

![SkyBook Database ERD](database/skybook.erd.png)

The editable database diagram source is available in:

`database/skybook.dbml`

## Payment Integration

SkyBook integrates Safaricom Daraja API to support M-Pesa STK Push payments.

The payment workflow includes:

- Initiating STK Push requests.
- Receiving payment callbacks.
- Processing transaction responses.
- Updating booking and payment statuses.
- Handling failed and expired payment attempts.

## Installation and Setup

### Requirements

- PHP 8.3+
- Composer
- MySQL
- Node.js and npm
- Redis

### Installation

1. Clone the repository:

```bash
git clone  https://github.com/MianChelimo/skybook
```

2. Navigate into the project directory:

```bash
cd skybook
```

3. Install PHP dependencies:

```bash
composer install
```

4. Install frontend dependencies:

```bash
npm install
```

5. Create your environment file:

```bash
copy .env.example .env
```

6. Generate the application key:

```bash
php artisan key:generate
```

7. Configure your database credentials and other environment variables in `.env`.

8. Run database migrations:

```bash
php artisan migrate
```

9. Build frontend assets:

```bash
npm run build
```

10. Start the Laravel development server:

```bash
php artisan serve
```

Configure your Daraja API credentials and callback URL before testing M-Pesa payments.

## Security

- Environment credentials and API secrets are excluded from version control.
- Administrative functionality is protected by authentication and authorization.
- Payment callbacks are processed on the backend.

## Author

**Mirriam Chelimo**

Computer Science Graduate | Software Developer

## License

Developed for educational and portfolio purposes.
