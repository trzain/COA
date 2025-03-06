<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Router;
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;



/*
 * This file is loaded in the context of the `Application` class.
  * So you can use  `$this` to reference the application class instance
  * if required.
 */
return function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * The following route classes are supplied with CakePHP and are appropriate
     * to set as the default:
     *
     * - Route
     * - InflectedRoute
     * - DashedRoute
     *
     * If no call is made to `Router::defaultRouteClass()`, the class used is
     * `Route` (`Cake\Routing\Route\Route`)
     *
     * Note that `Route` does not do any inflections on URLs which will result in
     * inconsistently cased URLs when used with `{plugin}`, `{controller}` and
     * `{action}` markers.
     */
    $routes->scope('/', function (RouteBuilder $routes) {
        // Rute dasar
        $routes->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);

        // Rute untuk pengguna
        $routes->connect('/users/login', ['controller' => 'Users', 'action' => 'login']);
        $routes->connect('/users/logout', ['controller' => 'Users', 'action' => 'logout']);
        $routes->connect('/users/register', ['controller' => 'Users', 'action' => 'register']);
        $routes->connect('/users/profile', ['controller' => 'Users', 'action' => 'profile']);
        $routes->connect('/users', ['controller' => 'Users', 'action' => 'index']);
        $routes->connect('/users/view/*', ['controller' => 'Users', 'action' => 'view']);
        $routes->connect('/users/edit/*', ['controller' => 'Users', 'action' => 'edit']);
        $routes->connect('/users/delete/*', ['controller' => 'Users', 'action' => 'delete']);

        // Rute untuk pelanggan
        $routes->connect('/customers', ['controller' => 'Customers', 'action' => 'index']);
        $routes->connect('/customers/view/*', ['controller' => 'Customers', 'action' => 'view']);
        $routes->connect('/customers/add', ['controller' => 'Customers', 'action' => 'add']);
        $routes->connect('/customers/edit/*', ['controller' => 'Customers', 'action' => 'edit']);
        $routes->connect('/customers/delete/*', ['controller' => 'Customers', 'action' => 'delete']);

        // Rute untuk pesanan
        $routes->connect('/orders', ['controller' => 'Orders', 'action' => 'index']);
        $routes->connect('/orders/view/*', ['controller' => 'Orders', 'action' => 'view']);
        $routes->connect('/orders/add', ['controller' => 'Orders', 'action' => 'add']);
        $routes->connect('/orders/edit/*', ['controller' => 'Orders', 'action' => 'edit']);
        $routes->connect('/orders/delete/*', ['controller' => 'Orders', 'action' => 'delete']);

        // Rute untuk item pesanan
        $routes->connect('/order-items', ['controller' => 'OrderItems', 'action' => 'index']);
        $routes->connect('/order-items/view/*', ['controller' => 'OrderItems', 'action' => 'view']);
        $routes->connect('/order-items/add', ['controller' => 'OrderItems', 'action' => 'add']);
        $routes->connect('/order-items/edit/*', ['controller' => 'OrderItems', 'action' => 'edit']);
        $routes->connect('/order-items/delete/*', ['controller' => 'OrderItems', 'action' => 'delete']);

        // Rute untuk halaman statis
        $routes->connect('/pages/*', ['controller' => 'Pages', 'action' => 'display']);

        // Rute fallback untuk semua controller
        $routes->fallbacks(DashedRoute::class);
    });
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Here, we are connecting '/' (base path) to a controller called 'Pages',
         * its action called 'display', and we pass a param to select the view file
         * to use (in this case, templates/Pages/home.php)...
         */
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);

        /*
         * ...and connect the rest of 'Pages' controller's URLs.
         */
        $builder->connect('/pages/*', 'Pages::display');

        /*
         * Connect catchall routes for all controllers.
         *
         * The `fallbacks` method is a shortcut for
         *
         * ```
         * $builder->connect('/{controller}', ['action' => 'index']);
         * $builder->connect('/{controller}/{action}/*', []);
         * ```
         *
         * You can remove these routes once you've connected the
         * routes you want in your application.
         */
        $builder->fallbacks();
    });

    /*
     * If you need a different set of middleware or none at all,
     * open new scope and define routes there.
     *
     * ```
     * $routes->scope('/api', function (RouteBuilder $builder): void {
     *     // No $builder->applyMiddleware() here.
     *
     *     // Parse specified extensions from URLs
     *     // $builder->setExtensions(['json', 'xml']);
     *
     *     // Connect API actions here.
     * });
     * ```
     */
};
