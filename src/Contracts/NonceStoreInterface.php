<?php

namespace Panda\SecurityLayer\Contracts;

interface NonceStoreInterface
{
    public function exists(string $jti): bool;

    public function store(string $jti, int $ttl): void;
}