<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Payment Gateway Integration

A Laravel-based payment application that integrates with popular payment gateways, including **Stripe** and **PayPal**.

The project provides payment processing endpoints, webhook handling, and a simple interface for initiating and viewing payment transactions.

## Features

- Integration with Stripe payment gateway.
- Integration with PayPal payment gateway.
- Payment creation through API endpoints.
- Webhook endpoint for receiving payment gateway notifications.
- Payment processing through a web interface.
- Payment transactions listing.
- Laravel Sanctum support for API authentication.

## Technologies Used

- **Backend:** PHP 8.2+, Laravel 12
- **Payment Gateways:** Stripe, PayPal
- **Database:** Laravel Eloquent ORM
- **Authentication:** Laravel Sanctum
- **Frontend Tools:** Vite, Tailwind CSS, Axios
- **Testing:** PHPUnit

## Requirements

Before running the project, make sure you have installed:

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL or another supported database
- Stripe and PayPal developer accounts for payment gateway testing

## Installation

1. Clone the repository:

```bash
git clone https://github.com/shimaa67/payment.git
```

2. Navigate to the project directory:

```bash
cd payment
```

3. Install PHP dependencies:

```bash
composer install
```

4. Create the environment file:

```bash
cp .env.example .env
```

5. Generate the application key:

```bash
php artisan key:generate
```

6. Configure your database connection and payment gateway credentials in the `.env` file.

7. Run database migrations:

```bash
php artisan migrate
```

8. Install frontend dependencies:

```bash
npm install
```

9. Build frontend assets:

```bash
npm run build
```

10. Start the development server:

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/payment/create` | Create a payment |
| POST | `/api/payment/webhook` | Handle payment gateway webhooks |
| GET | `/api/user` | Retrieve authenticated user information |

## Web Routes

| Method | Endpoint | Description |
|---|---|---|
| GET | `/` | Display the payment interface |
| POST | `/pay` | Process a payment |
| POST | `/paypal/js-handler` | Handle PayPal JavaScript payment requests |
| GET | `/payments` | Display payment records |

## Environment Configuration

Update your `.env` file with your database settings and payment gateway credentials.

Never commit your actual API keys or secrets to the repository.

## Testing

Run the test suite using:

```bash
php artisan test
```

## License

This project is open-source and available under the MIT License.
