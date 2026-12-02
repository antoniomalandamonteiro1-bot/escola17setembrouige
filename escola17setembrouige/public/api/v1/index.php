<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/src/bootstrap.php';

use App\Controllers\Api\V1\AuthController;
use App\Controllers\Api\V1\CurriculoController;
use App\Controllers\Api\V1\QuizController;
use App\Controllers\Api\V1\TutorController;
use App\Core\Request;
use App\Core\Response;

// Converte qualquer erro/aviso PHP em JSON limpo para nunca devolver HTML inválido
set_exception_handler(function (\Throwable $e): void {
    $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? (int) $e->getCode() : 500;
    Response::error($e->getMessage(), $status);
});

set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    throw new \ErrorException($message, 500, $severity, $file, $line);
});

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');

$request = new Request();

if ($request->method() === 'OPTIONS') {
    Response::success(null, 'Preflight OK');
}

$method = $request->method();
$path = $request->path();

// Roteamento explícito e seguro da API V1
match (true) {
    $method === 'GET' && $path === '/health' => Response::success(['status' => 'online', 'timestamp' => date('c')], 'API Operacional'),

    // Autenticação
    $method === 'POST' && $path === '/auth/login' => (new AuthController())->login($request),
    $method === 'POST' && $path === '/auth/register' => (new AuthController())->register($request),
    $method === 'GET' && $path === '/auth/me' => (new AuthController())->me(),
    $method === 'POST' && $path === '/auth/logout' => (new AuthController())->logout(),

    // Currículo e Progresso
    $method === 'GET' && $path === '/disciplinas' => (new CurriculoController())->disciplinas(),
    $method === 'GET' && $path === '/aulas' => (new CurriculoController())->aulas($request),
    $method === 'POST' && $path === '/progresso/concluir' => (new CurriculoController())->concluirAula($request),

    // Quizzes
    $method === 'GET' && $path === '/quizzes' => (new QuizController())->listar(),
    $method === 'POST' && $path === '/quizzes/submeter' => (new QuizController())->submeter($request),

    // Tutor IA
    $method === 'POST' && $path === '/tutor/perguntar' => (new TutorController())->perguntar($request),

    default => Response::error("Rota da API não encontrada: [{$method}] {$path}", 404),
};
