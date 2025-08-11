<?php

declare(strict_types=1);

namespace Tests\Middleware;

use App\Middleware\JsonBodyParserMiddleware;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Factory\RequestFactory;
use Slim\Psr7\Factory\StreamFactory;
use Slim\Psr7\Factory\ResponseFactory;

class JsonBodyParserMiddlewareTest extends TestCase
{
    private JsonBodyParserMiddleware $middleware;
    private RequestHandlerInterface&MockObject $requestHandler;

    protected function setUp(): void
    {
        $this->middleware = new JsonBodyParserMiddleware();
        $this->requestHandler = $this->createMock(RequestHandlerInterface::class);
    }

    public function testProcessWithValidJson(): void
    {
        // Arrange
        $jsonData = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $request = $this->createJsonRequest(json_encode($jsonData));
        
        $this->requestHandler
            ->expects($this->once())
            ->method('handle')
            ->with($this->callback(function (ServerRequestInterface $req) use ($jsonData) {
                return JsonBodyParserMiddleware::getJsonBody($req) === $jsonData;
            }))
            ->willReturn($this->createMockResponse());

        // Act
        $response = $this->middleware->process($request, $this->requestHandler);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testProcessWithEmptyBody(): void
    {
        // Arrange
        $request = $this->createJsonRequest('');
        
        $this->requestHandler
            ->expects($this->once())
            ->method('handle')
            ->with($this->callback(function (ServerRequestInterface $req) {
                return JsonBodyParserMiddleware::getJsonBody($req) === [];
            }))
            ->willReturn($this->createMockResponse());

        // Act
        $response = $this->middleware->process($request, $this->requestHandler);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testProcessWithInvalidJson(): void
    {
        // Arrange
        $request = $this->createJsonRequest('{"invalid": json}');
        
        $this->requestHandler
            ->expects($this->never())
            ->method('handle');

        // Act
        $response = $this->middleware->process($request, $this->requestHandler);

        // Assert
        $this->assertEquals(400, $response->getStatusCode());
        $this->assertEquals('application/json', $response->getHeaderLine('Content-Type'));
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        
        $this->assertFalse($data['success']);
        $this->assertStringContainsString('Invalid JSON', $data['message']);
    }

    public function testProcessWithNonJsonContentType(): void
    {
        // Arrange
        $requestFactory = new RequestFactory();
        $streamFactory = new StreamFactory();
        
        $request = $requestFactory->createRequest('POST', '/test')
            ->withHeader('Content-Type', 'text/plain')
            ->withBody($streamFactory->createStream('plain text'));
        
        $this->requestHandler
            ->expects($this->once())
            ->method('handle')
            ->with($request)
            ->willReturn($this->createMockResponse());

        // Act
        $response = $this->middleware->process($request, $this->requestHandler);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testProcessWithJsonContentTypeVariations(): void
    {
        $contentTypes = [
            'application/json',
            'application/json; charset=utf-8',
            'Application/JSON',
            'application/json;charset=UTF-8'
        ];

        foreach ($contentTypes as $index => $contentType) {
            // Create a fresh mock for each iteration
            $requestHandler = $this->createMock(RequestHandlerInterface::class);
            
            // Arrange
            $jsonData = ['test' => 'data' . $index];
            $request = $this->createRequest('POST', '/test', json_encode($jsonData), $contentType);
            
            $requestHandler
                ->expects($this->once())
                ->method('handle')
                ->with($this->callback(function (ServerRequestInterface $req) use ($jsonData) {
                    return JsonBodyParserMiddleware::getJsonBody($req) === $jsonData;
                }))
                ->willReturn($this->createMockResponse());

            // Act
            $response = $this->middleware->process($request, $requestHandler);

            // Assert
            $this->assertInstanceOf(ResponseInterface::class, $response, 
                "Failed for content type: {$contentType}");
        }
    }

    public function testGetJsonBodyWithoutMiddleware(): void
    {
        // Arrange
        $request = $this->createJsonRequest('{}');

        // Act
        $result = JsonBodyParserMiddleware::getJsonBody($request);

        // Assert
        $this->assertEquals([], $result);
    }

    public function testProcessWithComplexJsonData(): void
    {
        // Arrange
        $complexData = [
            'user' => [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'preferences' => [
                    'theme' => 'dark',
                    'notifications' => true
                ]
            ],
            'metadata' => [
                'timestamp' => '2025-01-01T00:00:00Z',
                'version' => 1
            ]
        ];
        
        $request = $this->createJsonRequest(json_encode($complexData));
        
        $this->requestHandler
            ->expects($this->once())
            ->method('handle')
            ->with($this->callback(function (ServerRequestInterface $req) use ($complexData) {
                return JsonBodyParserMiddleware::getJsonBody($req) === $complexData;
            }))
            ->willReturn($this->createMockResponse());

        // Act
        $response = $this->middleware->process($request, $this->requestHandler);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testProcessWithUnicodeJson(): void
    {
        // Arrange
        $unicodeData = ['message' => 'Hello 世界! 🌍', 'emoji' => '🚀'];
        $request = $this->createJsonRequest(json_encode($unicodeData));
        
        $this->requestHandler
            ->expects($this->once())
            ->method('handle')
            ->with($this->callback(function (ServerRequestInterface $req) use ($unicodeData) {
                return JsonBodyParserMiddleware::getJsonBody($req) === $unicodeData;
            }))
            ->willReturn($this->createMockResponse());

        // Act
        $response = $this->middleware->process($request, $this->requestHandler);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    private function createJsonRequest(string $body): ServerRequestInterface
    {
        return $this->createRequest('POST', '/test', $body, 'application/json');
    }

    private function createRequest(string $method, string $uri, string $body, string $contentType): ServerRequestInterface
    {
        $requestFactory = new RequestFactory();
        $streamFactory = new StreamFactory();
        
        return $requestFactory->createRequest($method, $uri)
            ->withHeader('Content-Type', $contentType)
            ->withBody($streamFactory->createStream($body));
    }

    private function createMockResponse(): ResponseInterface
    {
        $responseFactory = new ResponseFactory();
        return $responseFactory->createResponse(200);
    }
}
