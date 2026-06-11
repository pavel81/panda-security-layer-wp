<?php
namespace Panda\SecurityLayer\Domain\Security\Contracts;
interface AuditLoggerInterface
{
    public function log(string $type, array $context = []): void;
}
