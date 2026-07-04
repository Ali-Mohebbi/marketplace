<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Wallet;

use XF\Entity\User;

interface WalletProviderInterface
{
    /**
     * موجودی کاربر
     */
    public function getBalance(User $user): int;

    /**
     * آیا کاربر اعتبار کافی دارد؟
     */
    public function hasBalance(User $user, int $amount): bool;

    /**
     * کسر اعتبار
     *
     * باید در صورت موفقیت true و در صورت شکست false برگرداند.
     */
    public function withdraw(
        User $user,
        int $amount,
        string $reference,
        array $metadata = []
    ): bool;

    /**
     * افزایش اعتبار
     */
    public function deposit(
        User $user,
        int $amount,
        string $reference,
        array $metadata = []
    ): bool;
}