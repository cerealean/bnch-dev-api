# JsonBodyParserMiddleware

A Slim Framework middleware that automatically parses JSON request bodies and makes the parsed data available to controllers through request attributes.

## Features

- Automatically parses JSON request bodies for requests with `application/json` content type
- Handles various JSON content type variations (with charset, case-insensitive)
- Provides proper error responses for invalid JSON
- Handles empty request bodies gracefully
- Makes parsed data easily accessible via a static helper method

## Usage

### Adding to Routes

```php
use App\Middleware\JsonBodyParserMiddleware;

// Add to specific routes that need JSON parsing
$app->post('/api/v1/users', [UserController::class, 'createUser'])
    ->add(new JsonBodyParserMiddleware());

$app->put('/api/v1/users/{id}', [UserController::class, 'updateUser'])
    ->add(new JsonBodyParserMiddleware());
```

### Adding Globally

```php
use App\Middleware\JsonBodyParserMiddleware;

// Add to all routes (place this before route definitions)
$app->add(new JsonBodyParserMiddleware());
```

### Accessing Parsed JSON in Controllers

```php
use App\Middleware\JsonBodyParserMiddleware;

class UserController
{
    public function createUser(Request $request, Response $response): Response
    {
        // Get the parsed JSON data
        $data = JsonBodyParserMiddleware::getJsonBody($request);
        
        // Use the data...
        $name = $data['name'] ?? '';
        $email = $data['email'] ?? '';
        
        // Rest of your controller logic...
    }
}
```

## Behavior

### Content Type Handling
- Only processes requests with `application/json` content type
- Case-insensitive content type matching
- Supports charset specifications (e.g., `application/json; charset=utf-8`)

### Empty Body Handling
- Empty request bodies return an empty array `[]`
- No error is thrown for empty bodies

### Error Handling
- Invalid JSON returns a 400 Bad Request response with error details
- Error response format:
  ```json
  {
    "success": false,
    "message": "Invalid JSON: <error_description>"
  }
  ```

### Non-JSON Requests
- Requests without JSON content type are passed through unchanged
- No processing or attributes are added

## Testing

The middleware includes comprehensive tests covering:
- Valid JSON parsing
- Invalid JSON error handling
- Empty body handling
- Various content type formats
- Unicode and complex JSON structures
- Integration with controllers

Run tests with:
```bash
composer test
```

## Benefits

1. **DRY Principle**: Eliminates duplicate JSON parsing code across controllers
2. **Centralized Error Handling**: Consistent JSON error responses across the API
3. **Clean Controllers**: Controllers focus on business logic, not request parsing
4. **Better Testability**: Easier to test JSON parsing logic in isolation
5. **Performance**: JSON is parsed once per request, not multiple times
6. **Type Safety**: Provides proper type hints and error handling
