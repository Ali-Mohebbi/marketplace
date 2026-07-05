<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Finder;

use XF\Mvc\Entity\Finder;

class HiddenLink extends Finder
{
    public function visible(): self
    {
        return $this->where('state', 'visible');
    }

    public function forPost(int $postId): self
    {
        return $this->where('post_id', $postId);
    }

    public function newest(): self
    {
        return $this->order('hidden_link_id', 'DESC');
    }
}