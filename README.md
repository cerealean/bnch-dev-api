# PHP REST API with Slim Framework

A simple, lightweight REST API built with Slim Framework 4 and PHP 8.4.

## Features

- ✅ RESTful API endpoints
- ✅ JSON request/response handling
- ✅ Error handling and logging
- ✅ PSR-7 HTTP message interfaces
- ✅ Modern PHP 8.4 features
- ✅ Composer autoloading
- ✅ Development server ready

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
- `GET /api/v1/users/{id}` - Get user by ID
- `POST /api/v1/users` - Create new user
- `PUT /api/v1/users/{id}` - Update user
- `DELETE /api/v1/users/{id}` - Delete user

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
curl -X PUT http://localhost:8080/api/v1/users/1 \
  -H "Content-Type: application/json" \
  -d '{"name": "John Updated", "email": "john.updated@example.com"}'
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
├── public/           # Web server document root
│   └── index.php    # Application entry point
├── src/             # Application source code
│   ├── Application/ # Main application class
│   └── Controllers/ # API controllers
├── tests/           # Unit tests
├── composer.json    # Dependencies and scripts
└── README.md       # This file
```

## Built With

- [Slim Framework 4](https://www.slimframework.com/) - Micro framework for APIs
- [Nyholm PSR-7](https://github.com/Nyholm/psr7) - PSR-7 HTTP message implementation
- [Monolog](https://github.com/Seldaek/monolog) - Logging library
