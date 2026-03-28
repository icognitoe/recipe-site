<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// ── Public pages ──────────────────────────────────────────────────
$routes->get('/', 'Home::index');
$routes->get('recipes', 'RecipeController::index');
$routes->get('recipe/(:num)', 'RecipeController::view/$1');

// ── Recipe management (login required) ───────────────────────────
$routes->match(['get', 'post'], 'recipe/add',           'RecipeController::add');
$routes->match(['get', 'post'], 'recipe/edit/(:num)',    'RecipeController::edit/$1');
$routes->get('recipe/delete/(:num)',                     'RecipeController::delete/$1');

// ── User auth ─────────────────────────────────────────────────────
$routes->match(['get', 'post'], 'user/register', 'UserController::register');
$routes->match(['get', 'post'], 'user/login',    'UserController::login');
$routes->get('user/logout',                      'UserController::logout');
$routes->get('user/profile',                     'UserController::profile');

// ── Ajax / API endpoints ──────────────────────────────────────────
$routes->get('api/search',           'ApiController::search');
$routes->post('api/favourite',       'ApiController::favourite');
$routes->get('api/nutrition/(:num)', 'ApiController::nutrition/$1');
$routes->get('api/autocomplete',     'ApiController::autocomplete');