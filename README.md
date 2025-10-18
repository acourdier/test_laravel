# Laravel 2FA Authentication App

A simple Laravel application with login functionality and Two-Factor Authentication (2FA) using TOTP (Time-based One-Time Password). Works with any authenticator app like Google Authenticator, Authy, Microsoft Authenticator, etc.

## Features

- User registration and login (Laravel Breeze)
- Two-Factor Authentication (2FA) with QR code scanning
- Support for any TOTP-compatible authenticator app
- Recovery codes for account access
- Easy enable/disable 2FA functionality
- Clean and responsive UI

## Prerequisites

Before running this application, make sure you have the following installed:

- **Docker** (recommended) - [Install Docker](https://docs.docker.com/get-docker/)
- **Docker Compose** (optional, for easier setup)

OR

- **PHP** >= 8.2
- **Composer**
- **Node.js** and npm (for frontend assets)
- **SQLite** or **MySQL/PostgreSQL** database

## Installation & Setup

### Method 1: Using Docker (Recommended)

1. **Clone or navigate to the project directory:**
   ```bash
   cd /path/to/project
   ```

2. **Install dependencies using Docker:**
   ```bash
   docker run --rm -v $(pwd):/app composer install
   ```

3. **Set up environment file:**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key:**
   ```bash
   docker run --rm -v $(pwd):/app composer exec -- php /app/artisan key:generate
   ```

5. **Run migrations:**
   ```bash
   docker run --rm -v $(pwd):/app composer exec -- php /app/artisan migrate
   ```

6. **Start the development server:**
   ```bash
   docker run --rm -v $(pwd):/app -p 8000:8000 composer exec -- php /app/artisan serve --host=0.0.0.0
   ```

7. **Access the application:**
   Open your browser and visit: `http://localhost:8000`

### Method 2: Using Local PHP Installation

1. **Install dependencies:**
   ```bash
   composer install
   ```

2. **Set up environment file:**
   ```bash
   cp .env.example .env
   ```

3. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

4. **Configure database in `.env`:**
   ```
   DB_CONNECTION=sqlite
   DB_DATABASE=/absolute/path/to/database/database.sqlite
   ```

5. **Create SQLite database (if using SQLite):**
   ```bash
   touch database/database.sqlite
   ```

6. **Run migrations:**
   ```bash
   php artisan migrate
   ```

7. **Start the development server:**
   ```bash
   php artisan serve
   ```

8. **Access the application:**
   Open your browser and visit: `http://localhost:8000`

## How to Use

### 1. Register a New Account

1. Visit the application homepage
2. Click on "Register"
3. Fill in your details (name, email, password)
4. Click "Register" to create your account

### 2. Enable Two-Factor Authentication

1. After logging in, click on your username in the top right corner
2. Select "Two-Factor Auth" from the dropdown menu
3. You'll see a QR code and a secret key
4. Open your authenticator app (Google Authenticator, Authy, etc.)
5. Scan the QR code OR manually enter the secret key
6. Enter the 6-digit code from your authenticator app
7. Click "Enable Two-Factor Authentication"
8. **IMPORTANT:** Save the recovery codes shown - you'll need these if you lose access to your authenticator app

### 3. Login with 2FA

1. Enter your email and password on the login page
2. After successful login, you'll be redirected to the 2FA verification page
3. Enter the 6-digit code from your authenticator app
4. Click "Verify" to access your dashboard

### 4. Using Recovery Codes

If you lose access to your authenticator app:

1. On the 2FA verification page, enter one of your recovery codes instead of the 6-digit code
2. Click "Verify"
3. Each recovery code can only be used once

### 5. Disable Two-Factor Authentication

1. Go to "Two-Factor Auth" in the user menu
2. Enter your password
3. Click "Disable Two-Factor Authentication"

## Project Structure

```
.
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── TwoFactorController.php    # Handles 2FA logic
│   │   └── Middleware/
│   │       └── TwoFactorMiddleware.php    # Checks 2FA verification
│   └── Models/
│       └── User.php                        # User model with 2FA fields
├── database/
│   └── migrations/
│       └── *_add_two_factor_to_users_table.php  # 2FA database fields
├── resources/
│   └── views/
│       └── two-factor/
│           ├── setup.blade.php            # 2FA setup page
│           └── verify.blade.php           # 2FA verification page
└── routes/
    └── web.php                            # Application routes
```

## Security Features

- **TOTP-based authentication** - Industry standard time-based one-time passwords
- **Encrypted storage** - Recovery codes are encrypted in the database
- **Session management** - 2FA verification is tied to user sessions
- **Password protection** - Disabling 2FA requires password confirmation
- **Recovery codes** - 8 one-time use codes for emergency access

## Troubleshooting

### "Permission denied" errors

If you encounter permission errors, fix file permissions:

```bash
docker run --rm -v $(pwd):/app alpine chown -R $(id -u):$(id -g) /app
```

### Database issues

If migrations fail, ensure:
- Database connection is properly configured in `.env`
- Database file exists (for SQLite)
- Database server is running (for MySQL/PostgreSQL)

### 2FA codes not working

- Ensure your device's time is synchronized correctly
- Time-based codes depend on accurate system time
- Try closing and reopening your authenticator app

### Can't access the application

- Check if port 8000 is already in use
- Try using a different port: `php artisan serve --port=8080`
- Ensure Docker is running (if using Docker method)

## Technologies Used

- **Laravel 12** - PHP framework
- **Laravel Breeze** - Authentication scaffolding
- **pragmarx/google2fa-laravel** - 2FA implementation
- **SQLite** - Default database (can be changed to MySQL/PostgreSQL)
- **Tailwind CSS** - UI styling

## Supported Authenticator Apps

This app works with any TOTP-compatible authenticator app:

- Google Authenticator (iOS/Android)
- Microsoft Authenticator (iOS/Android)
- Authy (iOS/Android/Desktop)
- 1Password
- LastPass Authenticator
- Duo Mobile
- Any other RFC 6238 compliant app

## License

This is a demonstration project. Feel free to use and modify as needed.

## Additional Notes

- The application uses SQLite by default for simplicity
- You can switch to MySQL or PostgreSQL by updating `.env`
- For production use, ensure you:
  - Set `APP_DEBUG=false` in `.env`
  - Use a secure `APP_KEY`
  - Configure a production-ready database
  - Set up proper SSL certificates
  - Enable proper session and cache drivers

## Support

For issues or questions:
1. Check the troubleshooting section above
2. Review Laravel documentation: https://laravel.com/docs
3. Check the package documentation: https://github.com/antonioribeiro/google2fa
