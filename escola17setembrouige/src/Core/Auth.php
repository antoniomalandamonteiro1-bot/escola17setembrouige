<?php
declare(strict_types=1);

namespace App\Core;

class Auth {
    public static function user(): ?array {
        if (!empty($_SESSION['user']) && is_array($_SESSION['user'])) {
            return $_SESSION['user'];
        }
        $req = new Request();
        $token = $req->bearerToken();
        if ($token) {
            $cfg = require ROOT_PATH . '/config/app.php';
            $payload = JWT::decode($token, $cfg['jwt_secret']);
            if ($payload && isset($payload['sub'])) {
                return [
                    'id' => (int) $payload['sub'],
                    'nome' => $payload['nome'] ?? '',
                    'email' => $payload['email'] ?? '',
                    'role' => $payload['role'] ?? 'aluno',
                ];
            }
        }
        return null;
    }

    public static function check(): bool {
        return self::user() !== null;
    }

    public static function requireRole(array $roles): array {
        $user = self::user();
        if (!$user) {
            Response::error('Sessão expirada ou não autenticada.', 401);
        }
        if (!in_array($user['role'], $roles, true)) {
            Response::error('Acesso não autorizado para o teu perfil.', 403);
        }
        return $user;
    }

    public static function loginUser(array $user, string $token): void {
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'nome' => $user['nome'],
            'email' => $user['email'],
            'role' => $user['role'],
            'classe_id' => $user['classe_id'] ?? null,
            'area_id' => $user['area_id'] ?? null,
        ];
        $_SESSION['auth_token'] = $token;
    }

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
