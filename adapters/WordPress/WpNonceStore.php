<?php

namespace Panda\SecurityLayer\Adapters\WordPress;

use Panda\SecurityLayer\Contracts\NonceStoreInterface;

class WpNonceStore implements NonceStoreInterface
{
    private function key(string $jti): string
    {
        return 'psl_nonce_' . $jti;
    }

    public function exists(string $jti): bool
    {
        return (bool) get_transient($this->key($jti));
    }

    public function store(string $jti, int $ttl): void
    {
        set_transient($this->key($jti), 1, $ttl);
    }
}