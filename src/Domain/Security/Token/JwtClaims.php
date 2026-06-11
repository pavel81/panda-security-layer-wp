<?php
namespace Panda\SecurityLayer\Domain\Security\Token;

class JwtClaims
{
    public function __construct(
        public string $iss,
        public string $aud,
        public int $iat,
        public int $exp,
        public string $jti,
        public array $data,
        public array $scope = []
    ) {}
}
