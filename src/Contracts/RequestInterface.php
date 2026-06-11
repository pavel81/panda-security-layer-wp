<?php

namespace Panda\SecurityLayer\Contracts;

interface RequestInterface
{
    public function getHeader(string $name): ?string;

    public function getBody(): string;
}
