<?php

namespace Panda\SecurityLayer\Adapters\WordPress;

use Panda\SecurityLayer\Contracts\RequestInterface;

class WpRequest implements RequestInterface
{
    public function getHeader(string $name): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return $_SERVER[$key] ?? null;
    }

    public function getBody(): string
    {
        return file_get_contents('php://input') ?: '';
    }
}