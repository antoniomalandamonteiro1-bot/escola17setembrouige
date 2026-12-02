<?php
declare(strict_types=1);

namespace App\Core;

class Request {
    public function method(): string {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function path(): string {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        // Remove prefixo até /api/v1 caso o projeto corra numa subpasta do XAMPP
        $apiPos = strpos($path, '/api/v1');
        if ($apiPos !== false) {
            $path = substr($path, $apiPos + strlen('/api/v1'));
        }

        $path = '/' . trim($path, '/');
        return $path === '' ? '/' : $path;
    }

    public function body(): array {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');
            if ($raw !== false && trim($raw) !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            }
        }
        return $_POST;
    }

    public function query(string $key, mixed $default = null): mixed {
        return $_GET[$key] ?? $default;
    }

    public function bearerToken(): ?string {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/Bearer\s+(.*)$/i', $header, $matches)) {
            return trim($matches[1]);
        }
        return $_SESSION['auth_token'] ?? null;
    }
}
