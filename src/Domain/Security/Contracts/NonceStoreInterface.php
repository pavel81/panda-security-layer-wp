<?php
namespace Panda\SecurityLayer\Domain\Security\Contracts;
interface NonceStoreInterface
{
    public function exists(string $jti): bool;
    public function store(string $jti, int $ttl): void;
}
