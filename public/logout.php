<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Repositories\UserRepository;
use App\Services\AuthService;

session_start();

$controller = new AuthController(new AuthService(new UserRepository()));

$controller->logout();

header('Location: /login.php');
exit;