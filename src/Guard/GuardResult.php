<?php

namespace Panda\SecurityLayer\Guard;

class GuardResult
{
    public function __construct(
        private array $payload
    ) {}

    public function payload(): array
    {
        return $this->payload;
    }
}