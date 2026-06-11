<?php

namespace Panda\SecurityLayer\Contracts;

interface KeyStoreInterface
{
    public function getPrivateKey(): string;

    public function getPublicKey(string $kid): string;

    public function getActiveKeyId(): string;
}