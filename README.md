# Eventify - Event Ticket Booking Website

This is my Laravel project for booking tickets for events. Customers can see events, select a ticket type, book tickets and pay using Razorpay test mode. Admin can manage events, ticket types, bookings, refunds and sales.

## 1. Project Details

- Project name: Eventify
- Backend: Laravel 13 / PHP 8.3+
- Database: MySQL
- Frontend: Blade and JavaScript
- Payment: Razorpay Test Mode
- Currency: INR

## 2. Main Features

### Customer

- Register and log in.
- View published events.
- Search events and filter by category.
- View event details.
- Select General, VIP or another ticket type.
- Select ticket quantity.
- Create a booking.
- Pay through Razorpay test mode.
- View booking details and ticket codes in My Bookings.

### Admin

- Admin pages are protected by role middleware.
- Create, edit and manage events.
- Add ticket types such as General and VIP.
- Set ticket price, quantity and maximum tickets per order.
- View customer bookings and booking details.
- Search and filter bookings.
- Manage refunds.
- View sales summary for each event.

### Booking and Payment

- Ticket price is taken from the database. The price sent by the browser is not used for payment calculation.
- Ticket availability is checked on the server.
- Database transactions and row locking are used when booking tickets.
- A booking is held for 15 minutes.
- Razorpay order and payment verification are handled by the Laravel application.
- Payment signature, amount and currency are checked.
- Webhook signature is checked before using the webhook data.
- Tickets are created after successful payment. Each ticket has its own ticket code.
- Expired bookings are handled by a scheduled command and the ticket quantity is released.

## 3. Requirements

Please install these before starting:

- PHP 8.3 or newer
- Composer
- MySQL
- XAMPP or another local PHP server
- Razorpay test account and test API keys

## 4. Installation

1. Download or clone this project and open the project folder in the terminal.
2. Install PHP packages:

   ```bash
   composer install
   ```

3. Create the environment file. On Windows use:

   ```bat
   copy .env.example .env
   ```

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Create a MySQL database in phpMyAdmin and add the database details in `.env`.
6. Run database migrations:

   ```bash
   php artisan migrate
   ```

7. Run the demo seeder to create the admin account, customer account and sample events:

   ```bash
   php artisan db:seed --class=AdminUserSeeder
   php artisan db:seed --class=EventSeeder
   ```

8. Create the storage link:

   ```bash
   php artisan storage:link
   ```

9. Start the website:

   ```bash
   php artisan serve
   ```

Open `http://127.0.0.1:8000` in your browser.

For the queue worker, open another terminal in the project folder and run:

```bash
php artisan queue:work database --tries=5 --timeout=60
```

Keep this terminal open while testing queued emails.

### Demo Seeder

Run this command after migrations:

```bash
php artisan db:seed --class=DemoDataSeeder
```

The seeder creates:

- One admin user.
- One customer user.
- Three published demo events.
- General and VIP/Premium ticket types for the demo events.

The seeder can be run again. It uses fixed demo emails and event slugs, and it does not delete existing bookings or reset the inventory of existing demo ticket types. It sets the demo account passwords each time it runs.

In this project, the `users.is_admin` column controls admin access:

- `is_admin = 1`: Admin user.
- `is_admin = 0`: Customer user.

## 5. Environment Settings

Add your own local values in `.env`. Do not upload real keys or passwords to GitHub.

Example settings:

```env
APP_NAME=Eventify
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_ticket_booking_system
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@eventify.test"
MAIL_FROM_NAME="Eventify"

RAZORPAY_KEY=rzp_test_your_key
RAZORPAY_SECRET=your_test_secret
RAZORPAY_WEBHOOK_SECRET=your_webhook_secret
```

The values above are examples. Use your own test keys. Never put live Razorpay keys in this file when sharing the project.

If the `jobs` table is not present, create the queue table using Laravel's queue migration command and then run migrations. Do not create the same table again if it already exists.

## 6. Razorpay Test Payment

This project uses Razorpay, so Stripe CLI is not used.

1. Open Razorpay Dashboard and switch to Test Mode.
2. Copy the Test Key ID and Test Key Secret into `.env`.
3. Create a webhook in the Razorpay Dashboard.
4. Set the webhook URL to your public test URL followed by `/api/razorpay/webhook` (check the route in `routes/api.php` before using this path).
5. Enter the same webhook secret in `.env` as `RAZORPAY_WEBHOOK_SECRET`.
6. Enable the payment events handled by the project, such as `payment.captured` and `payment.failed`.
7. For local testing, use a public HTTPS tunnel so Razorpay can reach your local application. A `127.0.0.1` URL cannot be reached by Razorpay.

### Test Card

Use Razorpay Test Mode only. One current domestic Visa test card shown in Razorpay's test integration guide is:

- Card number: `4100 2800 0000 1007`
- Expiry: Any future date
- CVV: Any random CVV
- On the mock bank page, choose the success option to complete the test payment.

Razorpay also supports test UPI IDs such as `success@razorpay` for a successful test and `failure@razorpay` for a failed test, where UPI test mode is available.

No real money is taken in Test Mode. Use the details from the official Razorpay test guide if the available test methods change:
https://razorpay.com/docs/payments/payment-gateway/quick-integration/integration-steps/

## 7. Queue Email

The booking confirmation email is handled by a queued job. The queue worker must be running:

```bash
php artisan queue:work database --tries=5 --timeout=60
```

For local testing, `MAIL_MAILER=log` writes the email output to the Laravel log file:

`storage/logs/laravel.log`

This setting does not send a real email to the customer's inbox. To send real emails, configure a mail provider in `.env`.

## 8. Scheduled Booking Expiry

Pending bookings are held for 15 minutes. The expiry command releases the held ticket quantity when a booking is not paid in time.

Run the scheduler during local testing using:

```bash
php artisan schedule:work
```

If the project uses a different expiry command name, check the commands registered by the application before running it manually.

## 9. Test Accounts

Run the demo seeder from Section 4 before using these accounts.

**Admin account**

- Email: `admin@eventify.test`
- Password: `password`
- Admin flag: `is_admin = 1`

**Customer account**

- Email: `customer@eventify.test`
- Password: `password`
- Admin flag: `is_admin = 0`

These are local demo accounts only. Do not use these passwords on a live website. Running the demo seeder sets these demo account passwords again.

## 10. Run Tests

Run the Laravel tests with:

```bash
php artisan test
```

Please run the tests before submission and add the final test result here:

- Tests passed: `[add number]`
- Tests failed: `[add number]`


