<?php
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        // Auth
        $builder->connect('/login',  ['controller' => 'Users', 'action' => 'login']);
        $builder->connect('/logout', ['controller' => 'Users', 'action' => 'logout']);

        // Dashboard home
        $builder->connect('/', ['controller' => 'Dashboard', 'action' => 'index']);

        // Orders
        $builder->connect('/orders', ['controller' => 'Orders', 'action' => 'index']);

        // Products CRUD
        $builder->connect('/products',             ['controller' => 'Products', 'action' => 'index']);
        $builder->connect('/products/add',         ['controller' => 'Products', 'action' => 'add']);
        $builder->connect('/products/edit/{id}',   ['controller' => 'Products', 'action' => 'edit'], ['id' => '\d+', 'pass' => ['id']]);
        $builder->connect('/products/delete/{id}', ['controller' => 'Products', 'action' => 'delete'], ['id' => '\d+', 'pass' => ['id']]);

        // Profile
        $builder->connect('/profile', ['controller' => 'Profile', 'action' => 'index']);

        $builder->fallbacks();
    });
};
