<?php

namespace Panda\SecurityLayer\Contracts;

interface AuditLoggerInterface
{
    public function log(string $event, array $context = []): void;
}