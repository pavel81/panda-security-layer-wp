<?php

namespace Panda\SecurityLayer\Adapters\WordPress;

use Panda\SecurityLayer\Contracts\NonceStoreInterface;

class WpDbNonceStore implements NonceStoreInterface
{
    public function exists(string $jti): bool
    {
        global $wpdb;

        $table = $wpdb->prefix . 'panda_security_nonce';

        $now = current_time('mysql');

        $result = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT jti FROM {$table} 
                 WHERE jti = %s 
                 AND expires_at > %s 
                 LIMIT 1",
                $jti,
                $now
            )
        );

        return !empty($result);
    }

    public function store(string $jti, int $ttl): void
    {
        global $wpdb;

        $table = $wpdb->prefix . 'panda_security_nonce';

        $expiresAt = gmdate('Y-m-d H:i:s', time() + $ttl);

        $wpdb->insert(
            $table,
            [
                'jti'        => $jti,
                'expires_at' => $expiresAt,
            ],
            ['%s', '%s']
        );
    }

    /**
     * Volitelně – úklid expirovaných záznamů
     */
    public function cleanup(): void
    {
        global $wpdb;

        $table = $wpdb->prefix . 'panda_security_nonce';

        $wpdb->query(
            "DELETE FROM {$table} 
             WHERE expires_at <= UTC_TIMESTAMP()"
        );
    }
}