<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Finder;

use XF\Mvc\Entity\Finder;

class KnowledgeItem extends Finder
{
    public function visible()
    {
        return $this->where('item_state', 'visible');
    }

    public function byUser(int $userId)
    {
        return $this->where('user_id', $userId);
    }

    public function newest()
    {
        return $this->order('create_date', 'DESC');
    }
}