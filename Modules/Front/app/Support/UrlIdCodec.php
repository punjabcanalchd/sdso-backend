<?php

namespace Modules\Front\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

class UrlIdCodec
{
    /**
     * Encrypt an integer ID into a URL-safe token.
     */
    public static function encode(int|string $id): string
    {
        $encrypted = Crypt::encryptString((string) $id);

        return rtrim(strtr($encrypted, '+/', '-_'), '=');
    }

    /**
     * Decrypt a URL-safe, urldecoded, or raw Laravel encrypted ID.
     */
    public static function decodePositiveInt(string $token): ?int
    {
        $trimmed = trim(urldecode($token));
        if ($trimmed === '') {
            return null;
        }

        $candidates = [$trimmed];
        $base64 = strtr($trimmed, '-_', '+/');
        $remainder = strlen($base64) % 4;
        if ($remainder > 0) {
            $base64 .= str_repeat('=', 4 - $remainder);
        }
        if ($base64 !== $trimmed) {
            $candidates[] = $base64;
        }

        foreach ($candidates as $candidate) {
            try {
                $decrypted = Crypt::decryptString($candidate);
                if (ctype_digit($decrypted) && (int) $decrypted > 0) {
                    return (int) $decrypted;
                }
            } catch (DecryptException) {
                // Continue to fallback candidate
            }
        }

        return null;
    }

    /**
     * Resolve an arbitrary internal/external menu link string into a URL-safe frontend route.
     */
    public static function resolveLink(?string $link, string $lang = 'en'): array
    {
        $trimmed = trim((string) ($link ?? ''));
        if ($trimmed === '') {
            return ['url' => '/', 'external' => false];
        }

        if (preg_match('/^https?:\/\//i', $trimmed)) {
            return ['url' => $trimmed, 'external' => true];
        }

        if (str_ends_with(strtolower($trimmed), '.pdf')) {
            return ['url' => '/' . ltrim($trimmed, '/'), 'external' => true];
        }

        if (preg_match('#^/?(noticeboard|media|pages)/(?:(en|pb)/)?(\d+)/?$#i', $trimmed, $matches)) {
            $type = strtolower($matches[1]);
            $resolvedLang = !empty($matches[2]) ? strtolower($matches[2]) : $lang;

            return [
                'url' => "/{$type}/{$resolvedLang}/" . self::encode($matches[3]),
                'external' => false,
            ];
        }

        return [
            'url' => '/' . ltrim($trimmed, '/'),
            'external' => false,
        ];
    }
}
