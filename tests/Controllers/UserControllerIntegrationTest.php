<?php

declare(strict_types=1);

namespace Tests\Controllers;

use App\Controllers\UserController;
use App\Middleware\JsonBodyParserMiddleware;
use PHPUnit\Framework\TestCase;
use Slim\Psr7\Factory\RequestFactory;
use Slim\Psr7\Factory\ResponseFactory;
use Slim\Psr7\Factory\StreamFactory;

class UserControllerIntegrationTest extends TestCase
{
    private UserController $controller;
    private RequestFactory $requestFactory;
    private ResponseFactory $responseFactory;
    private StreamFactory $streamFactory;
    private JsonBodyParserMiddleware $middleware;

    protected function setUp(): void
    {
        $this->controller = new UserController();
        $this->requestFactory = new RequestFactory();
        $this->responseFactory = new ResponseFactory();
        $this->streamFactory = new StreamFactory();
        $this->middleware = new JsonBodyParserMiddleware();
    }

    public function testCreateUserWithMiddleware(): void
    {
        // Arrange
        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com'
        ];
        
        $request = $this->requestFactory->createRequest('POST', '/api/v1/users')
            ->withHeader('Content-Type', 'application/json')
            ->withBody($this->streamFactory->createStream(json_encode($userData)));
        
        $response = $this->responseFactory->createResponse();
        
        // Simulate middleware processing
        $mockHandler = new class($this->controller, $response) implements \Psr\Http\Server\RequestHandlerInterface {
            public function __construct(
                private UserController $controller,
                private \Psr\Http\Message\ResponseInterface $response
            ) {}
            
            public function handle(\Psr\Http\Message\ServerRequestInterface $request): \Psr\Http\Message\ResponseInterface
            {
                return $this->controller->createUser($request, $this->response);
            }
        };
        
        // Act
        $finalResponse = $this->middleware->process($request, $mockHandler);
        
        // Assert
        $this->assertEquals(201, $finalResponse->getStatusCode());
        $this->assertEquals('application/json', $finalResponse->getHeaderLine('Content-Type'));
        
        $body = (string) $finalResponse->getBody();
        $data = json_decode($body, true);
        
        $this->assertTrue($data['success']);
        $this->assertEquals('User created successfully', $data['message']);
        $this->assertArrayHasKey('data', $data);
        $this->assertEquals('Test User', $data['data']['name']);
        $this->assertEquals('test@example.com', $data['data']['email']);
        $this->assertArrayHasKey('id', $data['data']);
    }

    public function testCreateUserWithInvalidJsonHandledByMiddleware(): void
    {
        // Arrange
        $request = $this->requestFactory->createRequest('POST', '/api/v1/users')
            ->withHeader('Content-Type', 'application/json')
            ->withBody($this->streamFactory->createStream('{"invalid": json}'));
        
        $response = $this->responseFactory->createResponse();
        
        $mockHandler = new class($this->controller, $response) implements \Psr\Http\Server\RequestHandlerInterface {
            public function __construct(
                private UserController $controller,
                private \Psr\Http\Message\ResponseInterface $response
            ) {}
            
            public function handle(\Psr\Http\Message\ServerRequestInterface $request): \Psr\Http\Message\ResponseInterface
            {
                return $this->controller->createUser($request, $this->response);
            }
        };
        
        // Act
        $finalResponse = $this->middleware->process($request, $mockHandler);
        
        // Assert
        $this->assertEquals(400, $finalResponse->getStatusCode());
        $this->assertEquals('application/json', $finalResponse->getHeaderLine('Content-Type'));
        
        $body = (string) $finalResponse->getBody();
        $data = json_decode($body, true);
        
        $this->assertFalse($data['success']);
        $this->assertStringContainsString('Invalid JSON', $data['message']);
    }

    public function testUpdateUserWithMiddleware(): void
    {
        // Arrange
        $updateData = [
            'name' => 'Updated Name'
        ];
        
        $request = $this->requestFactory->createRequest('PUT', '/api/v1/users/550e8400-e29b-41d4-a716-446655440001')
            ->withHeader('Content-Type', 'application/json')
            ->withBody($this->streamFactory->createStream(json_encode($updateData)));
        
        $response = $this->responseFactory->createResponse();
        
        $mockHandler = new class($this->controller, $response) implements \Psr\Http\Server\RequestHandlerInterface {
            public function __construct(
                private UserController $controller,
                private \Psr\Http\Message\ResponseInterface $response
            ) {}
            
            public function handle(\Psr\Http\Message\ServerRequestInterface $request): \Psr\Http\Message\ResponseInterface
            {
                return $this->controller->updateUser($request, $this->response, ['id' => '550e8400-e29b-41d4-a716-446655440001']);
            }
        };
        
        // Act
        $finalResponse = $this->middleware->process($request, $mockHandler);
        
        // Assert
        $this->assertEquals(200, $finalResponse->getStatusCode());
        $this->assertEquals('application/json', $finalResponse->getHeaderLine('Content-Type'));
        
        $body = (string) $finalResponse->getBody();
        $data = json_decode($body, true);
        
        $this->assertTrue($data['success']);
        $this->assertEquals('User updated successfully', $data['message']);
        $this->assertEquals('Updated Name', $data['data']['name']);
    }

    public function testCreateUserWithEmptyBodyHandledByMiddleware(): void
    {
        // Arrange
        $request = $this->requestFactory->createRequest('POST', '/api/v1/users')
            ->withHeader('Content-Type', 'application/json')
            ->withBody($this->streamFactory->createStream(''));
        
        $response = $this->responseFactory->createResponse();
        
        $mockHandler = new class($this->controller, $response) implements \Psr\Http\Server\RequestHandlerInterface {
            public function __construct(
                private UserController $controller,
                private \Psr\Http\Message\ResponseInterface $response
            ) {}
            
            public function handle(\Psr\Http\Message\ServerRequestInterface $request): \Psr\Http\Message\ResponseInterface
            {
                return $this->controller->createUser($request, $this->response);
            }
        };
        
        // Act
        $finalResponse = $this->middleware->process($request, $mockHandler);
        
        // Assert
        $this->assertEquals(400, $finalResponse->getStatusCode());
        
        $body = (string) $finalResponse->getBody();
        $data = json_decode($body, true);
        
        $this->assertFalse($data['success']);
        $this->assertStringContainsString('Name is required', $data['message']);
    }
}
