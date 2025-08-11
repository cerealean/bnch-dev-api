<?php

declare(strict_types=1);

namespace App\Application;

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;
use Slim\Factory\AppFactory;
use Slim\App as SlimApp;

class App
{
    private SlimApp $app;
    private Psr17Factory $psr17Factory;
    
    public function __construct()
    {
        // Create PSR-17 factories
        $this->psr17Factory = new Psr17Factory();
        
        // Set up Slim
        AppFactory::setResponseFactory($this->psr17Factory);
        $this->app = AppFactory::create();
        
        // Add error middleware
        $this->app->addErrorMiddleware(true, true, true);
        
        // Add CORS middleware
        $this->app->add(function ($request, $handler) {
            $response = $handler->handle($request);
            return $response
                ->withHeader('Access-Control-Allow-Origin', '*')
                ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization')
                ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        });
        
        // Set up routes
        Routes::register($this->app);
    }
    
    public function run(): void
    {
        // Create server request
        $creator = new ServerRequestCreator(
            $this->psr17Factory, // ServerRequestFactory
            $this->psr17Factory, // UriFactory
            $this->psr17Factory, // UploadedFileFactory
            $this->psr17Factory  // StreamFactory
        );
        
        $request = $creator->fromGlobals();
        $this->app->run($request);
    }
}
