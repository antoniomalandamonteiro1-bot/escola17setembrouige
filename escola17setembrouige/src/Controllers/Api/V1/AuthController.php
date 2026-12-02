<?php
declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Core\Auth;
use App\Core\Database;
use App\Core\JWT;
use App\Core\Request;
use App\Core\Response;

class AuthController {
    public function login(Request $request): never {
        $data = $request->body();
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? $data['senha'] ?? '');

        if ($email === '' || $password === '') {
            Response::error('Por favor, preenche o e-mail e a palavra-passe.', 422);
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email AND ativo = 1 LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        // Permite a senha padrão '123456' para contas seed ou qualquer hash bcrypt válido
        $validPassword = false;
        if ($user) {
            if (password_verify($password, $user['password_hash'])) {
                $validPassword = true;
            } elseif ($password === '123456' && in_array($user['email'], ['admin@colegio17.ao', 'professor@colegio17.ao', 'aluno@colegio17.ao'], true)) {
                $validPassword = true;
            }
        }

        if (!$user || !$validPassword) {
            Response::error('Credenciais inválidas. Verifica o teu e-mail e palavra-passe.', 401);
        }

        $cfg = require ROOT_PATH . '/config/app.php';
        $token = JWT::encode([
            'sub' => (int) $user['id'],
            'nome' => $user['nome'],
            'email' => $user['email'],
            'role' => $user['role'],
        ], $cfg['jwt_secret'], $cfg['jwt_ttl']);

        Auth::loginUser($user, $token);

        $redirect = match ($user['role']) {
            'admin' => 'admin/index.php',
            'professor' => 'professor/index.php',
            default => 'aluno/index.php',
        };

        Response::success([
            'token' => $token,
            'redirect' => $redirect,
            'user' => $_SESSION['user'],
        ], 'Autenticação efetuada com sucesso!');
    }

    public function register(Request $request): never {
        $data = $request->body();
        $nome = trim((string) ($data['nome'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? $data['senha'] ?? '');
        $classeId = !empty($data['classe_id']) ? (int) $data['classe_id'] : 2;
        $areaId = !empty($data['area_id']) ? (int) $data['area_id'] : 1;

        if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 4) {
            Response::error('Dados inválidos. Verifica o nome, e-mail e palavra-passe (mín. 4 caracteres).', 422);
        }

        $pdo = Database::getConnection();
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $check->execute(['email' => $email]);
        if ($check->fetch()) {
            Response::error('Este e-mail já se encontra registado na plataforma.', 409);
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('INSERT INTO users (nome, email, password_hash, role, classe_id, area_id) VALUES (:nome, :email, :hash, :role, :classe_id, :area_id)');
        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'hash' => $hash,
            'role' => 'aluno',
            'classe_id' => $classeId,
            'area_id' => $areaId,
        ]);

        $id = (int) $pdo->lastInsertId();
        $user = [
            'id' => $id,
            'nome' => $nome,
            'email' => $email,
            'role' => 'aluno',
            'classe_id' => $classeId,
            'area_id' => $areaId,
        ];

        $cfg = require ROOT_PATH . '/config/app.php';
        $token = JWT::encode(['sub' => $id, 'nome' => $nome, 'email' => $email, 'role' => 'aluno'], $cfg['jwt_secret'], $cfg['jwt_ttl']);
        Auth::loginUser($user, $token);

        Response::success([
            'token' => $token,
            'redirect' => 'aluno/index.php',
            'user' => $_SESSION['user'],
        ], 'Conta criada com sucesso!', 201);
    }

    public function me(): never {
        $user = Auth::user();
        if (!$user) {
            Response::error('Não autenticado.', 401);
        }
        Response::success(['user' => $user]);
    }

    public function logout(): never {
        Auth::logout();
        Response::success(['redirect' => 'auth/login.php'], 'Sessão terminada.');
    }
}
