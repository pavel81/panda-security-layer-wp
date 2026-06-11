<?php
namespace Panda\SecurityLayer\Domain\Security\Contracts;
interface KeyStoreInterface
{
    public function getSigningKey(): string;
    public function getPublicKey(string $kid): string;
    public function getActiveKeyId(): string;
}
