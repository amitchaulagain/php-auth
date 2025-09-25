# Auth Bot API

A Laravel-based authentication API for bot applications with comprehensive user management features.


















## Running the Server

Start the development server:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

The API will be accessible at `http://170.64.143.1:8000/auth-test`



















## Features

- User registration with email validation
- User login with JWT-like token authentication
- Password reset functionality
- Protected routes with Sanctum middleware
- User profile retrieval
- Token-based logout

## API Endpoints

### Authentication Routes
All authentication routes are prefixed with `/api/auth`

#### Public Endpoints
- `POST /api/auth/register` - Register a new user
- `POST /api/auth/login` - Login user
- `POST /api/auth/forgot-password` - Request password reset
- `POST /api/auth/reset-password` - Reset password with token

#### Protected Endpoints (require Bearer token)
- `GET /api/auth/me` - Get current user profile
- `POST /api/auth/logout` - Logout and revoke token

## Setup

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   ```

3. Configure environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure database in `.env`:
   ```
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=your_database
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. Run migrations:
   ```bash
   php artisan migrate
   ```


## Testing the API

Visit `http://170.64.143.1:8000/auth-test` for a web interface to test all authentication endpoints.

## API Usage Examples

### Register User
```bash
POST /api/auth/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

### Login User
```bash
POST /api/auth/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

### Get User Profile (Protected)
```bash
GET /api/auth/me
Authorization: Bearer your-token-here
```

### Logout (Protected)
```bash
POST /api/auth/logout
Authorization: Bearer your-token-here
```

## Authentication

This API uses Laravel Sanctum for token-based authentication. After successful login or registration, you'll receive a token that should be included in the `Authorization` header as `Bearer {token}` for protected endpoints.

## Configuration

- **Session Lifetime**: 12 hours (43200 minutes)
- **Token Expiration**: Never expires (null)
- **Password Rules**: Laravel default password validation

## Requirements

- PHP 8.1+
- Laravel 10+
- PostgreSQL
- Composer
