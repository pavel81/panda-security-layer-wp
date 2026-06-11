<?php

namespace Panda\SecurityLayer\Adapters\WordPress;

use Panda\SecurityLayer\Contracts\KeyStoreInterface;

class WpKeyStore implements KeyStoreInterface
{
    public function getPrivateKey(): string
    {
        if (defined('PANDA_SECURITY_PRIVATE_KEY')) {
            return PANDA_SECURITY_PRIVATE_KEY;
        }

        $key = get_option('psl_private_key');
        if (!$key) {
            throw new \RuntimeException('Private key not configured.');
        }

        return $key;
    }

    public function getPublicKey(string $kid): string
    {
        if (defined('PANDA_SECURITY_PUBLIC_KEY')) {
            return PANDA_SECURITY_PUBLIC_KEY;
        }

        $key = get_option('psl_public_key');
        if (!$key) {
            throw new \RuntimeException('Public key not configured.');
        }

        return $key;
    }

    public function getActiveKeyId(): string
    {
        return get_option('psl_active_kid', 'default');
    }
}