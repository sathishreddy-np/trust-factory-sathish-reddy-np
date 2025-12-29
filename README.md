# Shopping Cart System

A complete shopping cart system built with Laravel 12, Livewire Volt, and Flux UI.

## Features

- Product listing and management
- Shopping cart functionality
- Low stock notifications (automated email alerts)
- Daily sales reports (scheduled at 23:00)
- Authorization policies for cart management
- Database seeders for sample products

## Setup Instructions

### 1. Environment Configuration

Add the following to your `.env` file:

```env
# Mail Configuration (Mailtrap)
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=a03f49cedec7d3
MAIL_PASSWORD=5ecbdf4f3ef999
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=hello@example.com
MAIL_FROM_NAME="${APP_NAME}"

# Admin Email for Notifications
MAIL_ADMIN_ADDRESS=sathishreddy.np@gmail.com

# Queue Configuration (for background jobs)
QUEUE_CONNECTION=database
```

### 2. Database Setup

```bash
# Run migrations
php artisan migrate

# Seed the database with sample products
php artisan db:seed
```

### 3. Queue Worker (for background email jobs)

Start the queue worker to process email notifications:

```bash
php artisan queue:work
```

Or use Laravel Herd's built-in queue processing.

### 4. Testing

Run the test suite:

```bash
php artisan test
```

## Usage

### Products

- Visit `/products` to view all available products
- Click "Add to Cart" to add products to your cart
- Products with stock quantity < 5 will trigger low stock notifications

### Shopping Cart

- Visit `/cart` to view and manage your cart
- Update quantities using the +/- buttons
- Remove items or clear the entire cart

### Low Stock Notifications

When a product's stock quantity falls below 5, an automated email notification is sent to the admin email address (`sathishreddy.np@gmail.com`).

### Daily Sales Reports

Daily sales reports are automatically sent at 23:00 (11:00 PM) each day. You can also manually trigger the report:

```bash
php artisan app:send-daily-sales-report
```

## Architecture

- **Models**: `Product`, `CartItem`, `User`
- **Services**: `CartService` (business logic)
- **Policies**: `CartItemPolicy` (authorization)
- **Jobs**: `NotifyLowStock` (queued email notifications)
- **Notifications**: `LowStockNotification` (email template)
- **Commands**: `SendDailySalesReport` (scheduled daily)
- **Components**: Livewire Volt components for products and cart pages

## Testing

The application includes comprehensive tests for:
- Product listing and authorization
- Cart operations (add, update, remove)
- CartService business logic
- Low stock job notifications
- Daily sales report command

Run specific test suites:

```bash
php artisan test --filter=ProductTest
php artisan test --filter=CartTest
php artisan test --filter=CartServiceTest
```

