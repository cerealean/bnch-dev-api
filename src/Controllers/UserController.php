<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Ramsey\Uuid\Uuid;

class UserController
{
    private array $users = [
        ['id' => '550e8400-e29b-41d4-a716-446655440001', 'name' => 'John Doe', 'email' => 'john@example.com'],
        ['id' => '550e8400-e29b-41d4-a716-446655440002', 'name' => 'Jane Smith', 'email' => 'jane@example.com'],
        ['id' => '550e8400-e29b-41d4-a716-446655440003', 'name' => 'Bob Johnson', 'email' => 'bob@example.com']
    ];
    
    public function getUsers(Request $request, Response $response): Response
    {
        return $this->jsonResponse($response, [
            'success' => true,
            'data' => $this->users
        ]);
    }
    
    public function getUser(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];
        $user = $this->findUserById($id);
        
        if (!$user) {
            return $this->errorResponse($response, 'User not found', 404);
        }
        
        return $this->jsonResponse($response, [
            'success' => true,
            'data' => $user
        ]);
    }
    
    public function createUser(Request $request, Response $response): Response
    {
        $data = $this->parseJsonBody($request);
        if ($data === null) {
            return $this->errorResponse($response, 'Invalid JSON format', 400);
        }
        
        $validationErrors = $this->validateUserData($data);
        if (!empty($validationErrors)) {
            return $this->errorResponse($response, implode(', ', $validationErrors), 400);
        }
        
        $newUser = [
            'id' => $this->generateId(),
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email']))
        ];
        
        $this->users[] = $newUser;
        
        return $this->jsonResponse($response, [
            'success' => true,
            'message' => 'User created successfully',
            'data' => $newUser
        ], 201);
    }
    
    public function updateUser(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];
        $data = $this->parseJsonBody($request);
        
        if ($data === null) {
            return $this->errorResponse($response, 'Invalid JSON format', 400);
        }
        
        $userIndex = $this->findUserIndexById($id);
        if ($userIndex === false) {
            return $this->errorResponse($response, 'User not found', 404);
        }
        
        $updateData = array_intersect_key($data, array_flip(['name', 'email']));
        if (empty($updateData)) {
            return $this->errorResponse($response, 'No valid fields to update', 400);
        }
        
        $validationErrors = $this->validateUserData($updateData, false);
        if (!empty($validationErrors)) {
            return $this->errorResponse($response, implode(', ', $validationErrors), 400);
        }
        
        if (isset($updateData['name'])) {
            $this->users[$userIndex]['name'] = trim($updateData['name']);
        }
        
        if (isset($updateData['email'])) {
            $this->users[$userIndex]['email'] = strtolower(trim($updateData['email']));
        }
        
        return $this->jsonResponse($response, [
            'success' => true,
            'message' => 'User updated successfully',
            'data' => $this->users[$userIndex]
        ]);
    }
    
    public function deleteUser(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];
        $userIndex = $this->findUserIndexById($id);
        
        if ($userIndex === false) {
            return $this->errorResponse($response, 'User not found', 404);
        }
        
        unset($this->users[$userIndex]);
        $this->users = array_values($this->users); // Re-index array
        
        return $this->jsonResponse($response, [
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }
    
    private function parseJsonBody(Request $request): ?array
    {
        $body = $request->getBody()->getContents();
        if (empty($body)) {
            return [];
        }
        
        $data = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }
        
        return $data;
    }
    
    private function validateUserData(array $data, bool $requireAll = true): array
    {
        $errors = [];
        
        if ($requireAll || isset($data['name'])) {
            if (empty($data['name']) || !is_string($data['name'])) {
                $errors[] = 'Name is required and must be a non-empty string';
            } elseif (strlen(trim($data['name'])) < 2) {
                $errors[] = 'Name must be at least 2 characters long';
            }
        }
        
        if ($requireAll || isset($data['email'])) {
            if (empty($data['email']) || !is_string($data['email'])) {
                $errors[] = 'Email is required and must be a string';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email must be a valid email address';
            }
        }
        
        return $errors;
    }
    
    private function generateId(): string
    {
        return Uuid::uuid4()->toString();
    }
    
    private function findUserById(string $id): ?array
    {
        foreach ($this->users as $user) {
            if ($user['id'] === $id) {
                return $user;
            }
        }
        return null;
    }
    
    private function findUserIndexById(string $id): int|false
    {
        foreach ($this->users as $index => $user) {
            if ($user['id'] === $id) {
                return $index;
            }
        }
        return false;
    }
    
    private function jsonResponse(Response $response, array $data, int $status = 200): Response
    {
        $response->getBody()->write(json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        return $response->withStatus($status)->withHeader('Content-Type', 'application/json');
    }
    
    private function errorResponse(Response $response, string $message, int $status = 400): Response
    {
        return $this->jsonResponse($response, [
            'success' => false,
            'message' => $message
        ], $status);
    }
}
