<?php
namespace Panda\SecurityLayer\Infrastructure\Jwt;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Panda\SecurityLayer\Core\SecurityConfig;
use Panda\SecurityLayer\Exceptions\InvalidTokenException;

class JwtVerifier
{
    public function __construct(
        private SecurityConfig $config
    ) {}

    public function verify(string $jwt): JwtClaims
    {
        $decoded = JWT::decode(
            $jwt,
            new Key(
                $this->config->keyStore->getPublicKey(
                    $this->config->keyStore->getActiveKeyId()
                ),
                'RS256'
            )
        );

        return new JwtClaims(
            $decoded->iss,
            $decoded->aud,
            $decoded->iat,
            $decoded->exp,
            $decoded->jti,
            (array) $decoded->data,
            (array) ($decoded->scope ?? [])
        );
    }
}
