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
}
