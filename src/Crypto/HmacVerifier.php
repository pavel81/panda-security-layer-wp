<?php

namespace Panda\SecurityLayer\Crypto;

class HmacVerifier
{
    public static function verify(
        string $payload,
        string $providedSignature,
        string $secret
    ): bool {

        $expected = hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $providedSignature);
    }
}