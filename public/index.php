<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Services\TicketService;

if (!isset($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$repository = new TicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals((string) $_SESSION['csrf_token'], $token)) {
        $error = 'Jeton CSRF invalide.';
    } else {
        $controller->store();
    }
}

$tickets = $service->getTickets();
$user = $_SESSION['user'];
$csrfToken = $_SESSION['csrf_token'];

require_once __DIR__ . '/../templates/tickets/index.php';