<?php

declare(strict_types=1);

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Factory\ResponseFactory;

class JsonBodyParserMiddleware implements MiddlewareInterface
{
    private const JSON_ATTRIBUTE = 'json_body';
    
    public function process(Request $request, RequestHandler $handler): Response
    {
        $contentType = $request->getHeaderLine('Content-Type');
        
        // Only process JSON content types
        if (!$this->isJsonContentType($contentType)) {
            return $handler->handle($request);
        }
        
        $body = $request->getBody()->getContents();
        
        // Handle empty body
        if (empty($body)) {
            $request = $request->withAttribute(self::JSON_ATTRIBUTE, []);
            return $handler->handle($request);
        }
        
        // Parse JSON
        $data = json_decode($body, true);
        
        // Handle JSON parse errors
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->createErrorResponse(
                'Invalid JSON: ' . json_last_error_msg(),
                400
            );
        }
        
        // Add parsed data to request attributes
        $request = $request->withAttribute(self::JSON_ATTRIBUTE, $data);
        
        return $handler->handle($request);
    }
    
    /**
     * Get the parsed JSON data from request attributes
     */
    public static function getJsonBody(Request $request): array
    {
        return $request->getAttribute(self::JSON_ATTRIBUTE, []);
    }
    
    private function isJsonContentType(string $contentType): bool
    {
        return str_contains(strtolower($contentType), 'application/json');
    }
    
    private function createErrorResponse(string $message, int $status): Response
    {
        $responseFactory = new ResponseFactory();
        $response = $responseFactory->createResponse($status);
        
        $errorData = json_encode([
            'success' => false,
            'message' => $message
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        
        $response->getBody()->write($errorData);
        
        return $response->withHeader('Content-Type', 'application/json');
    }
}
