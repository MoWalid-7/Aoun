# Aoun Project

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

**Aoun** is a platform built with the Laravel framework designed to facilitate and organize donation and support processes.

---

## Requirements

To run this project on your machine, ensure you have the following:

- **PHP**: Version 8.3 or newer.
- **Composer**: For PHP dependency management.
- **Node.js & NPM**: For processing frontend assets (Vite/Tailwind).
- **Database**: The project uses SQLite by default, but you can use MySQL or PostgreSQL.
- **PHP Extensions**: Ensure extensions like `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `session`, `tokenizer`, `xml` are enabled.

---

## Getting Started

Follow these steps to set up and run the project locally:

### 1. Install Dependencies
Install PHP and Node.js packages:
```bash
composer install
npm install
```

### 2. Environment Configuration
Copy `.env.example` to a new file named `.env`:
```bash
cp .env.example .env
```
Then, generate the application key:
```bash
php artisan key:generate
```

### 3. Database Setup
The project is configured for SQLite. Create the database file (if it doesn't exist) and run migrations:
```bash
touch database/database.sqlite
php artisan migrate
```

### 4. Running the Project
You need to run both the Laravel server and the Vite dev server. You can use the built-in command from `composer.json`:
```bash
npm run dev
# In a second terminal window
php artisan serve
```

Alternatively, use the concurrent command (if `concurrently` is installed):
```bash
composer run dev
```

---

## Using Ngrok with the Project

Ngrok is used to make your local project accessible over the internet temporarily, which is useful for testing external webhooks or sharing your work.

### Steps to connect with Ngrok:

1. **Run Ngrok**:
   Assuming your Laravel server is running on port 8000:
   ```bash
   ngrok http 8000
   ```

2. **Update Configuration (`.env`)**:
   Copy the URL provided by Ngrok (e.g., `https://abcd-123.ngrok-free.app`) and set it as your `APP_URL`:
   ```env
   APP_URL=https://abcd-123.ngrok-free.app
   ```

3. **Trust Proxies**:
   The project is already configured to handle external URLs. `bootstrap/app.php` is set up to trust all proxies, ensuring that assets and links work correctly over HTTPS when using Ngrok:
   ```php
   // This is already configured in bootstrap/app.php
   $middleware->trustProxies(at: '*');
   ```

### Important Note:
When using Ngrok, always make sure to run `npm run dev` or `npm run build` so that styles and scripts load correctly.

---

## License
The project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
