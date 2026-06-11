<?php

namespace Panda\SecurityLayer\Adapters\WordPress\Schema;

if (!defined('ABSPATH')) {
    exit;
}

class Install
{
    public const VERSION = '1.0.0';

    public static function run(): void
    {
        global $wpdb;

        $installed = get_option('psl_schema_version');
        if ($installed === self::VERSION) {
            return;
        }

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charset = $wpdb->get_charset_collate();
        $prefix  = $wpdb->prefix;

        /*
         * Audit table
         */
        $tableAudit = $prefix . 'panda_security_audit';

        $sqlAudit = "CREATE TABLE {$tableAudit} (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            event VARCHAR(100) NOT NULL,
            context LONGTEXT NULL,
            created_at DATETIME NOT NULL,
            KEY event_idx (event),
            KEY created_at_idx (created_at)
        ) {$charset};";

        /*
         * Nonce table (DB replay protection varianta)
         */
        $tableNonce = $prefix . 'panda_security_nonce';

        $sqlNonce = "CREATE TABLE {$tableNonce} (
            jti VARCHAR(64) PRIMARY KEY,
            expires_at DATETIME NOT NULL,
            KEY expires_idx (expires_at)
        ) {$charset};";

        dbDelta($sqlAudit);
        dbDelta($sqlNonce);

        update_option('psl_schema_version', self::VERSION);
    }
}