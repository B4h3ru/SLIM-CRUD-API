<?php

namespace App;

use Slim\App;
use App\Controllers\UserController;

class Routes
{
    public function __invoke(App $app)
    {
        // Group routes for /users
        $app->group('/users', function ($group) {
            $controller = new UserController();

            $group->get('', [$controller, 'index']);       // GET /users
            $group->get('/{id}', [$controller, 'show']);   // GET /users/{id}
            $group->post('', [$controller, 'create']);     // POST /users
            $group->put('/{id}', [$controller, 'update']); // PUT /users/{id}
            $group->delete('/{id}', [$controller, 'delete']); // DELETE /users/{id}
        });
    }
}
