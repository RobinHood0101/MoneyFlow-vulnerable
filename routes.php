<?php

$router->get('/', 'views/home');
$router->get('/login', 'Http/controllers/auth/login');
$router->post('/login', 'Http/controllers/auth/login');
$router->get('/register', 'Http/controllers/auth/register');
$router->post('/register', 'Http/controllers/auth/register');
$router->get('/dashboard', 'Http/controllers/dashboard');
$router->post('/dashboard', 'Http/controllers/dashboard');
$router->get('/profile', 'Http/controllers/profile');
$router->get('/profile/edit', 'Http/controllers/profile/edit');
$router->post('/profile', 'Http/controllers/profile');
$router->get('/logout', 'Http/controllers/auth/logout');

$router->post('/account', 'Http/controllers/accounts/store')->middleware('auth');
$router->get('/account/edit', 'Http/controllers/accounts/edit')->middleware('auth');
$router->patch('/account/update', 'Http/controllers/accounts/update')->middleware('auth');
$router->delete('/account/delete', 'Http/controllers/accounts/destroy')->middleware('auth');

$router->post('/transaction', 'Http/controllers/transactions/store')->middleware('auth');
$router->get('/transaction/edit', 'Http/controllers/transactions/edit')->middleware('auth');
$router->patch('/transaction/update', 'Http/controllers/transactions/update')->middleware('auth');
$router->delete('/transaction/delete', 'Http/controllers/transactions/destroy')->middleware('auth');

$router->get('/admin', 'Http/controllers/admin');
