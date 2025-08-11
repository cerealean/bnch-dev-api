<?php

declare(strict_types=1);

namespace App\Application;

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;
use Slim\Factory\AppFactory;
use Slim\App as SlimApp;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

class App
{
    private SlimApp $app;
    
    public function __construct()
    {
        // Create PSR-17 factories
        $psr17Factory = new Psr17Factory();
        
        // Set up Slim
        AppFactory::setResponseFactory($psr17Factory);
        $this->app = AppFactory::create();
        
        // Set up logger
        $logger = new Logger('api');
        $logger->pushHandler(new StreamHandler('php://stdout', Logger::DEBUG));
        
        // Add error middleware
        $this->app->addErrorMiddleware(true, true, true);
        
        // Set up routes
        $this->setupRoutes();
    }
    
    private function setupRoutes(): void
    {
        // Health check endpoint
        $this->app->get('/health', function ($request, $response) {
            $data = [
                'status' => 'OK',
                'timestamp' => date('c'),
                'version' => '1.0.0'
            ];
            
            $response->getBody()->write(json_encode($data));
            return $response->withHeader('Content-Type', 'application/json');
        });
        
        // Sample API endpoints
        $this->app->get('/api/v1/users', [\App\Controllers\UserController::class, 'getUsers']);
        $this->app->get('/api/v1/users/{id}', [\App\Controllers\UserController::class, 'getUser']);
        $this->app->post('/api/v1/users', [\App\Controllers\UserController::class, 'createUser']);
        $this->app->put('/api/v1/users/{id}', [\App\Controllers\UserController::class, 'updateUser']);
        $this->app->delete('/api/v1/users/{id}', [\App\Controllers\UserController::class, 'deleteUser']);
    }
    
    public function run(): void
    {
        // Create server request
        $psr17Factory = new Psr17Factory();
        $creator = new ServerRequestCreator(
            $psr17Factory, // ServerRequestFactory
            $psr17Factory, // UriFactory
            $psr17Factory, // UploadedFileFactory
            $psr17Factory  // StreamFactory
        );
        
        $request = $creator->fromGlobals();
        $this->app->run($request);
    }
}
