<?php
namespace Panda\SecurityLayer\Application\Security;
use Panda\SecurityLayer\Guard\RequestGuard;
use Panda\SecurityLayer\Jwt\JwtIssuer;
use Panda\SecurityLayer\Jwt\JwtVerifier;

class SecurityKernel
{
    public function __construct(
        private SecurityConfig $config
    ) {}

    public static function boot(SecurityConfig $config): self
    {
        return new self($config);
    }

    public function issuer(): JwtIssuer
    {
        return new JwtIssuer($this->config);
    }

    public function verifier(): JwtVerifier
    {
        return new JwtVerifier($this->config);
    }

    public function guard(): RequestGuard
    {
        return new RequestGuard($this->config);
    }
}
