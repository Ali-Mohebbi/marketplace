<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Wallet;

use XF\Entity\User;

class DragonByteWalletProvider implements WalletProviderInterface
{
    public function getBalance(User $user): int
    {
        throw new \LogicException('Not implemented.');
    }

    public function hasBalance(User $user, int $amount): bool
    {
        return $this->getBalance($user) >= $amount;
    }

    public function withdraw(
        User $user,
        int $amount,
        string $reference,
        array $metadata = []
    ): bool
    {
        throw new \LogicException('Not implemented.');
    }

    public function deposit(
        User $user,
        int $amount,
        string $reference,
        array $metadata = []
    ): bool
    {
        throw new \LogicException('Not implemented.');
    }
}