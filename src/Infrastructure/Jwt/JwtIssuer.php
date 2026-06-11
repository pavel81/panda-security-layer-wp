<?php
namespace Panda\SecurityLayer\Infrastructure\Jwt;

use Firebase\JWT\JWT;
use Panda\SecurityLayer\Core\SecurityConfig;

class JwtIssuer
{
    public function __construct(
        private SecurityConfig $config
    ) {}

    public function issue(
        array $data,
        string $audience,
        array $scope = []
    ): string {

        $now = time();
        $kid = $this->config->keyStore->getActiveKeyId();

        $claims = [
            'iss' => $this->config->service,
            'aud' => $audience,
            'iat' => $now,
            'exp' => $now + $this->config->ttl,
            'jti' => bin2hex(random_bytes(16)),
            'data'=> $data,
            'scope' => $scope,
        ];

        return JWT::encode(
            $claims,
            $this->config->keyStore->getPrivateKey(),
            'RS256',
            $kid
        );
    }
}
