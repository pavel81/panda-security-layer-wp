<?php
namespace Panda\SecurityLayer\Domain\Security\Contracts;
interface RateLimiterInterface
{
    public function hit(string $key, int $limit, int $window): void;
}
