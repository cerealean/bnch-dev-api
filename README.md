# PHP REST API with Slim Framework

A simple, lightweight REST API built with Slim Framework 4 and PHP 8.4.

## Features

- ✅ RESTful API endpoints with UUID primary keys
- ✅ JSON request/response handling with validation
- ✅ JSON Body Parser Middleware for automatic request parsing
- ✅ CORS middleware for cross-origin requests
- ✅ Comprehensive input validation and sanitization
- ✅ Error handling and JSON parsing protection
- ✅ PSR-7 HTTP message interfaces
- ✅ Modern PHP 8.4 features
- ✅ Composer autoloading
- ✅ Development server ready
- ✅ Comprehensive test suite

## Requirements

- PHP 8.4 or higher
- Composer

## Installation

### Install PHP 8.4 and Composer

**Windows:**
1. Download PHP 8.4 from [php.net/downloads](https://www.php.net/downloads)
2. Extract to `C:\php` and add to your PATH environment variable
3. Download Composer from [getcomposer.org](https://getcomposer.org/download/)
4. Install Composer globally

**Alternative (using Chocolatey):**
```powershell
choco install php composer
```

**Alternative (using Scoop):**
```powershell
scoop install php composer
```

### Project Setup

1. Install dependencies:
   ```bash
   composer install
   ```

2. Start the development server:
   ```bash
   composer start
   ```

   Or manually:
   ```bash
   php -S localhost:8080 -t public
   ```

3. The API will be available at `http://localhost:8080`

## API Endpoints

### Health Check
- `GET /health` - API health status

### Users
- `GET /api/v1/users` - Get all users
- `GET /api/v1/users/{uuid}` - Get user by UUID
- `POST /api/v1/users` - Create new user (requires name and email)
- `PUT /api/v1/users/{uuid}` - Update user (partial updates supported)
- `DELETE /api/v1/users/{uuid}` - Delete user

## Example Usage

### Get all users
```bash
curl http://localhost:8080/api/v1/users
```

### Create a new user
```bash
curl -X POST http://localhost:8080/api/v1/users \
  -H "Content-Type: application/json" \
  -d '{"name": "Alice Cooper", "email": "alice@example.com"}'
```

### Update a user
```bash
curl -X PUT http://localhost:8080/api/v1/users/550e8400-e29b-41d4-a716-446655440001 \
  -H "Content-Type: application/json" \
  -d '{"name": "John Updated", "email": "john.updated@example.com"}'
```

### Delete a user
```bash
curl -X DELETE http://localhost:8080/api/v1/users/550e8400-e29b-41d4-a716-446655440001
```

## Development

### Run tests
```bash
composer test
```

### Static analysis
```bash
composer analyze
```

## Project Structure

```
├── public/             # Web server document root
│   └── index.php      # Application entry point
├── src/               # Application source code
│   ├── Application/   # Main application class and routes
│   ├── Controllers/   # API controllers
│   └── Middleware/    # Custom middleware (JSON parser)
├── tests/             # Unit and integration tests
│   ├── Controllers/   # Controller tests
│   └── Middleware/    # Middleware tests
├── docs/              # Documentation
├── composer.json      # Dependencies and scripts
└── README.md         # This file
```

## Built With

- [Slim Framework 4](https://www.slimframework.com/) - Micro framework for APIs
- [Nyholm PSR-7](https://github.com/Nyholm/psr7) - PSR-7 HTTP message implementation
- [Monolog](https://github.com/Seldaek/monolog) - Logging library
