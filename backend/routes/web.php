<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\BlogCategoryController;
use App\Controllers\BlogController;
use App\Controllers\CareerController;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;

$router->get('/', fn() => redirect('/admin'));

$router->get('/admin/login', [AuthController::class, 'showLogin'], [GuestMiddleware::class]);
$router->post('/admin/login', [AuthController::class, 'login'], [GuestMiddleware::class]);
$router->post('/admin/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

$router->get('/admin', [DashboardController::class, 'index'], [AuthMiddleware::class]);

$auth = [AuthMiddleware::class];

$router->get('/admin/blog-category',               [BlogCategoryController::class, 'index'], $auth);
$router->get('/admin/blog-category/data',          [BlogCategoryController::class, 'data'], $auth);
$router->get('/admin/blog-category/add',           [BlogCategoryController::class, 'create'], $auth);
$router->post('/admin/blog-category/add',          [BlogCategoryController::class, 'store'], $auth);
$router->get('/admin/blog-category/edit/{id}',     [BlogCategoryController::class, 'edit'], $auth);
$router->post('/admin/blog-category/edit/{id}',    [BlogCategoryController::class, 'update'], $auth);
$router->post('/admin/blog-category/status',       [BlogCategoryController::class, 'updateStatus'], $auth);
$router->post('/admin/blog-category/delete/{id}',  [BlogCategoryController::class, 'destroy'], $auth);

$router->get('/admin/blog',               [BlogController::class, 'index'], $auth);
$router->get('/admin/blog/data',          [BlogController::class, 'data'], $auth);
$router->get('/admin/blog/add',           [BlogController::class, 'create'], $auth);
$router->post('/admin/blog/add',          [BlogController::class, 'store'], $auth);
$router->get('/admin/blog/edit/{id}',     [BlogController::class, 'edit'], $auth);
$router->post('/admin/blog/edit/{id}',    [BlogController::class, 'update'], $auth);
$router->post('/admin/blog/status',       [BlogController::class, 'updateStatus'], $auth);
$router->post('/admin/blog/delete/{id}',  [BlogController::class, 'destroy'], $auth);

$router->get('/admin/career',               [CareerController::class, 'index'], $auth);
$router->get('/admin/career/data',          [CareerController::class, 'data'], $auth);
$router->get('/admin/career/add',           [CareerController::class, 'create'], $auth);
$router->post('/admin/career/add',          [CareerController::class, 'store'], $auth);
$router->get('/admin/career/edit/{id}',     [CareerController::class, 'edit'], $auth);
$router->post('/admin/career/edit/{id}',    [CareerController::class, 'update'], $auth);
$router->post('/admin/career/status',       [CareerController::class, 'updateStatus'], $auth);
$router->post('/admin/career/delete/{id}',  [CareerController::class, 'destroy'], $auth);
