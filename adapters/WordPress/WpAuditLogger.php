<?php

namespace Panda\SecurityLayer\Adapters\WordPress;

use Panda\SecurityLayer\Contracts\AuditLoggerInterface;

class WpAuditLogger implements AuditLoggerInterface
{
    public function log(string $event, array $context = []): void
    {
        global $wpdb;

        $table = $wpdb->prefix . 'panda_security_audit';

        if (!$wpdb->get_var("SHOW TABLES LIKE '{$table}'")) {
            return; // tabulka zatím neexistuje
        }

        $wpdb->insert(
            $table,
            [
                'event'      => sanitize_text_field($event),
                'context'    => wp_json_encode($context),
                'created_at' => current_time('mysql'),
            ],
            ['%s', '%s', '%s']
        );
    }
}