<?php
namespace Panda\SecurityLayer\Infrastructure\Security;

use Panda\SecurityLayer\Contracts\AuditLoggerInterface;
use Panda\SecurityLayer\Contracts\KeyStoreInterface;
use Panda\SecurityLayer\Contracts\NonceStoreInterface;

class SecurityConfig
{
    public function __construct(
        public string $service,
        public string $mode, // legacy | hybrid | strict
        public KeyStoreInterface $keyStore,
        public NonceStoreInterface $nonceStore,
        public AuditLoggerInterface $auditLogger,
        public int $ttl = 90
    ) {}
}
