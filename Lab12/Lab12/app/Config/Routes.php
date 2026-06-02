<?php
// ============================================================
// ADD THESE LINES to your existing app/Config/Routes.php
// Place them AFTER the existing default routes
// ============================================================

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default CI4 routes (already in file - keep them)
$routes->get('/', 'Home::index');

// ─── User Management Routes ───────────────────────────────
$routes->get('/users',                 'User::index');        // List all users
$routes->get('/users/create',          'User::create');       // Show add form
$routes->post('/users/create',         'User::create');       // Handle add form
$routes->get('/users/edit/(:num)',     'User::edit/$1');      // Show edit form
$routes->post('/users/edit/(:num)',    'User::edit/$1');      // Handle edit form
$routes->get('/users/delete/(:num)',   'User::delete/$1');    // Delete user
