<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class UserController
{
    private $users;

    public function __construct()
    {
        // Simulated data source
        $this->users = [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob']
        ];
    }

    // GET /users
    public function index(Request $request, Response $response): Response
    {
        $response->getBody()->write(json_encode($this->users));
        return $response->withHeader('Content-Type', 'application/json');
    }

    // GET /users/{id}
    public function show(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        foreach ($this->users as $user) {
            if ($user['id'] === $id) {
                $response->getBody()->write(json_encode($user));
                return $response->withHeader('Content-Type', 'application/json');
            }
        }
        $response->getBody()->write(json_encode(['error' => 'User not found']));
        return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
    }

    // POST /users
    public function create(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $newUser = [
            'id' => rand(100, 999),
            'name' => $data['name'] ?? 'Unnamed'
        ];
        $response->getBody()->write(json_encode($newUser));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
    }

    // PUT /users/{id}
    public function update(Request $request, Response $response, array $args): Response
    {
        $data = $request->getParsedBody();
        $updated = [
            'id' => (int) $args['id'],
            'name' => $data['name'] ?? 'Unnamed'
        ];
        $response->getBody()->write(json_encode($updated));
        return $response->withHeader('Content-Type', 'application/json');
    }

    // DELETE /users/{id}
    public function delete(Request $request, Response $response, array $args): Response
    {
        $response->getBody()->write(json_encode(['message' => 'User deleted']));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
