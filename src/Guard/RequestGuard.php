<?php

namespace Panda\SecurityLayer\Guard;

use Panda\SecurityLayer\Contracts\RequestInterface;
use Panda\SecurityLayer\Core\SecurityConfig;
use Panda\SecurityLayer\Exceptions\InvalidAudienceException;
use Panda\SecurityLayer\Exceptions\InvalidScopeException;
use Panda\SecurityLayer\Exceptions\ReplayDetectedException;

class RequestGuard
{
    private ?RequestInterface $request = null;
    private ?string $expectedAudience = null;
    private array $requiredScopes = [];

    public function __construct(
        private SecurityConfig $config
    ) {}

    public function fromRequest(RequestInterface $request): self
    {
        $this->request = $request;
        return $this;
    }

    public function expectAudience(string $aud): self
    {
        $this->expectedAudience = $aud;
        return $this;
    }

    public function requireScope(string $scope): self
    {
        $this->requiredScopes[] = $scope;
        return $this;
    }

    public function verify(): GuardResult
    {
        $auth = $this->request?->getHeader('Authorization');

        if (!$auth || !str_starts_with($auth, 'Bearer ')) {
            throw new \RuntimeException('Missing Bearer token');
        }

        $jwt = substr($auth, 7);
        $claims = $this->config->keyStore
            ? (new \Panda\SecurityLayer\Jwt\JwtVerifier($this->config))->verify($jwt)
            : null;

        if ($this->expectedAudience && $claims->aud !== $this->expectedAudience) {
            throw new InvalidAudienceException();
        }

        foreach ($this->requiredScopes as $scope) {
            if (!in_array($scope, $claims->scope, true)) {
                throw new InvalidScopeException();
            }
        }

        if ($this->config->nonceStore->exists($claims->jti)) {
            throw new ReplayDetectedException();
        }

        $this->config->nonceStore->store($claims->jti, $this->config->ttl);

        return new GuardResult($claims->data);
    }
}