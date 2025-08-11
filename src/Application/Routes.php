<?php

declare(strict_types=1);

namespace App\Application;

use Slim\App as SlimApp;
use App\Controllers\UserController;
use App\Middleware\JsonBodyParserMiddleware;

class Routes
{
    public static function register(SlimApp $app): void
    {
        // Health check endpoint
        $app->get('/health', function ($request, $response) {
            $data = [
                'status' => 'OK',
                'timestamp' => date('c'),
                'version' => '1.0.0'
            ];
            
            $response->getBody()->write(json_encode($data));
            return $response->withHeader('Content-Type', 'application/json');
        });
        
        // User API endpoints
        $app->get('/api/v1/users', [UserController::class, 'getUsers']);
        $app->get('/api/v1/users/{id}', [UserController::class, 'getUser']);
        $app->post('/api/v1/users', [UserController::class, 'createUser'])
            ->add(new JsonBodyParserMiddleware());
        $app->put('/api/v1/users/{id}', [UserController::class, 'updateUser'])
            ->add(new JsonBodyParserMiddleware());
        $app->delete('/api/v1/users/{id}', [UserController::class, 'deleteUser']);
    }
}
