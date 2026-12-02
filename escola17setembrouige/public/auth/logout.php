<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
\App\Core\Auth::logout();
header('Location: login.php');
exit;
