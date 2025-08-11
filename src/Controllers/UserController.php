<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class UserController
{
    private array $users = [
        ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'],
        ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com'],
        ['id' => 3, 'name' => 'Bob Johnson', 'email' => 'bob@example.com']
    ];
    
    public function getUsers(Request $request, Response $response): Response
    {
        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $this->users
        ]));
        
        return $response->withHeader('Content-Type', 'application/json');
    }
    
    public function getUser(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        $user = array_filter($this->users, fn($u) => $u['id'] === $id);
        
        if (empty($user)) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'User not found'
            ]));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }
        
        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => array_values($user)[0]
        ]));
        
        return $response->withHeader('Content-Type', 'application/json');
    }
    
    public function createUser(Request $request, Response $response): Response
    {
        $data = json_decode($request->getBody()->getContents(), true);
        
        if (!isset($data['name']) || !isset($data['email'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Name and email are required'
            ]));
            return $response->withStatus(400)->withHeader('Content-Type', 'application/json');
        }
        
        $newUser = [
            'id' => count($this->users) + 1,
            'name' => $data['name'],
            'email' => $data['email']
        ];
        
        $this->users[] = $newUser;
        
        $response->getBody()->write(json_encode([
            'success' => true,
            'message' => 'User created successfully',
            'data' => $newUser
        ]));
        
        return $response->withStatus(201)->withHeader('Content-Type', 'application/json');
    }
    
    public function updateUser(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        $data = json_decode($request->getBody()->getContents(), true);
        
        $userIndex = array_search($id, array_column($this->users, 'id'));
        
        if ($userIndex === false) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'User not found'
            ]));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }
        
        if (isset($data['name'])) {
            $this->users[$userIndex]['name'] = $data['name'];
        }
        
        if (isset($data['email'])) {
            $this->users[$userIndex]['email'] = $data['email'];
        }
        
        $response->getBody()->write(json_encode([
            'success' => true,
            'message' => 'User updated successfully',
            'data' => $this->users[$userIndex]
        ]));
        
        return $response->withHeader('Content-Type', 'application/json');
    }
    
    public function deleteUser(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        $userIndex = array_search($id, array_column($this->users, 'id'));
        
        if ($userIndex === false) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'User not found'
            ]));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }
        
        unset($this->users[$userIndex]);
        
        $response->getBody()->write(json_encode([
            'success' => true,
            'message' => 'User deleted successfully'
        ]));
        
        return $response->withHeader('Content-Type', 'application/json');
    }
}
