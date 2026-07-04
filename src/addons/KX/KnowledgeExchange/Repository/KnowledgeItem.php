<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Repository;

use XF\Mvc\Entity\Repository;

class KnowledgeItem extends Repository
{
    /**
     * Returns all visible knowledge items.
     */
    public function findVisibleItems()
    {
        return $this->finder('KX\KnowledgeExchange:KnowledgeItem')
            ->where('item_state', 'visible')
            ->order('create_date', 'DESC');
    }

    /**
     * Returns all items created by a specific user.
     */
    public function findByUser(int $userId)
    {
        return $this->finder('KX\KnowledgeExchange:KnowledgeItem')
            ->where('user_id', $userId)
            ->order('create_date', 'DESC');
    }

    /**
     * Returns all items inside one thread.
     */
    public function findByThread(int $threadId)
    {
        return $this->finder('KX\KnowledgeExchange:KnowledgeItem')
            ->where('thread_id', $threadId);
    }
}