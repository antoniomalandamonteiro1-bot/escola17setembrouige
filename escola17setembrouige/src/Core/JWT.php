<?php
declare(strict_types=1);

namespace App\Core;

class JWT {
    public static function encode(array $payload, string $secret, int $ttl = 86400): string {
        $header = ['typ' => 'JWT', 'alg' => 'HS256'];
        $payload['iat'] = time();
        $payload['exp'] = time() + $ttl;

        $b64Header = self::base64UrlEncode(json_encode($header));
        $b64Payload = self::base64UrlEncode(json_encode($payload));
        $signature = hash_hmac('sha256', "$b64Header.$b64Payload", $secret, true);
        $b64Sig = self::base64UrlEncode($signature);

        return "$b64Header.$b64Payload.$b64Sig";
    }

    public static function decode(string $token, string $secret): ?array {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }
        [$b64Header, $b64Payload, $b64Sig] = $parts;
        $expectedSig = self::base64UrlEncode(hash_hmac('sha256', "$b64Header.$b64Payload", $secret, true));
        if (!hash_equals($expectedSig, $b64Sig)) {
            return null;
        }
        $payload = json_decode(self::base64UrlDecode($b64Payload), true);
        if (!is_array($payload) || (isset($payload['exp']) && $payload['exp'] < time())) {
            return null;
        }
        return $payload;
    }

    private static function base64UrlEncode(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}
