# AW-Academy

> A comprehensive Learning Management System (LMS) built with Laravel, Livewire, and Filament — powering the Albert and Wand Consultancy online academy.

## 🧭 Overview

AW-Academy is a full-featured online learning platform that enables students to browse, register for, and pay for courses, participate in live training sessions, take quizzes, earn certificates, and track their learning progress. The platform includes a powerful admin panel for managing content, users, enrollments, payments, and more.

## ✨ Features

### 🎓 Student-Facing

- **Course Catalog** — Browse and view available courses with detailed descriptions
- **Course Registration & Payment** — Register for courses with Paystack payment integration
- **Online Learning** — Take lessons with structured course content and materials
- **Quiz System** — Attempt quizzes and track performance
- **Certificate Generation & Verification** — Earn certificates upon completion and verify them via unique codes
- **Live Training** — Register for live instructor-led training sessions
- **Invoice Management** — View and download course invoices
- **Student Dashboard** — Personalized dashboard with learning progress
- **Services** — Explore bespoke learning, consultancy, and procurement services
- **User Settings** — Profile management, password changes, two-factor authentication, appearance preferences

### 🛠️ Admin Panel (Filament)

- **Course Management** — Create and manage courses, modules, lessons, and content
- **User & Student Management** — Manage students and platform users
- **Enrollment Management** — Track and manage student enrollments
- **Payment & Invoice Management** — View payment history and invoices
- **Quiz Management** — Create quizzes and questions
- **Certificate Management** — Issue and manage certificates
- **Live Training Management** — Schedule and manage live training sessions
- **Content Management** — Manage about us, home hero sections, testimonials, services, materials, etc.

### 💳 Payments

- **Paystack Integration** — Secure payment processing with Paystack
- **Automatic Payment Callbacks** — Handle payment confirmations via webhooks
- **Bank Transfer Support** — List banks and resolve account numbers for offline payments

### 📧 Email & Notifications

- **Resend API** — Modern email delivery via Resend
- **Course Invoice Emails** — Automated invoice delivery to students
- **Admin Notifications** — Alerts for new course registrations
- **Payment Confirmations** — Transaction confirmation emails

## 🧱 Tech Stack

| Layer           | Technology                                             |
| --------------- | ------------------------------------------------------ |
| **Framework**   | Laravel 12.x                                           |
| **Admin Panel** | Filament PHP v3                                        |
| **Frontend**    | Livewire + Flux UI + Tailwind CSS v4                   |
| **Build Tool**  | Vite + Laravel Vite Plugin                             |
| **Auth**        | Laravel Fortify (with two-factor auth)                 |
| **Payments**    | Paystack                                               |
| **Email**       | Resend                                                 |
| **Charts**      | Filament Apex Charts (leandrocfe/filament-apex-charts) |
| **Testing**     | Pest PHP                                               |
| **Database**    | SQLite (default) / MySQL / PostgreSQL                  |

## 📦 Requirements

- PHP ^8.2
- Composer
- Node.js & npm
- SQLite, MySQL, or PostgreSQL

## 🚀 Getting Started

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/aw-academy.git
cd aw-academy
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Configure your `.env` file with:

- **Database** — Set your database connection details (SQLite works out of the box)
- **Paystack** — Add your Paystack public and secret keys
- **Resend** — Add your Resend API key for email (see [RESEND_SETUP.md](RESEND_SETUP.md) for details)

### 4. Database Migration

```bash
php artisan migrate
```

### 5. Build Frontend Assets

```bash
npm run build
```

### 6. Start the Development Server

```bash
php artisan serve
```

Or use the convenience command to run the server, queue worker, logs, and Vite simultaneously:

```bash
npm run dev
```

_(This uses the concurrently script defined in composer.json.)_

## 🧪 Testing

```bash
composer test
```

Runs Pest PHP test suite with optimized configuration.

## 📁 Project Structure

| Directory          | Description                    |
| ------------------ | ------------------------------ |
| `app/Filament/`    | Filament admin panel resources |
| `app/Livewire/`    | Livewire components            |
| `app/Models/`      | Eloquent models                |
| `app/Mail/`        | Mail classes                   |
| `app/Services/`    | Business logic services        |
| `app/Actions/`     | Reusable action classes        |
| `database/`        | Migrations, factories, seeders |
| `resources/views/` | Blade views and components     |
| `routes/`          | Web, API, console routes       |
| `tests/`           | Pest / PHPUnit tests           |

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a pull request.

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is open-sourced under the [MIT license](LICENSE).

## 🆘 Support

For issues related to:

- **Application Setup** — Check logs in `storage/logs/laravel.log`
- **Email Configuration** — See [RESEND_SETUP.md](RESEND_SETUP.md)
- **Paystack Integration** — Refer to the [Paystack documentation](https://paystack.com/docs/)
- **Filament Admin** — Visit [Filament documentation](https://filamentphp.com/docs)

---

Built with ❤️ by [Albert and Wand Consultancy](https://albertandwandconsultancy.com)
