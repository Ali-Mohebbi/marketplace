<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Repository;

use KX\KnowledgeExchange\Entity\HiddenLink;
use XF\Mvc\Entity\Repository;

class HiddenLink extends Repository
{
    /**
     * @return \XF\Mvc\Entity\Finder
     */
    public function findHiddenLinksForPost(int $postId)
    {
        return $this->finder('KX\KnowledgeExchange:HiddenLink')
            ->where('post_id', $postId)
            ->where('state', 'visible')
            ->order('hidden_link_id');
    }

    public function findHiddenLinkById(int $id): ?HiddenLink
    {
        return $this->em()->find(
            'KX\KnowledgeExchange:HiddenLink',
            $id
        );
    }

    public function rebuildContentHash(HiddenLink $hiddenLink): void
    {
        $hiddenLink->content_hash = hash(
            'sha256',
            $hiddenLink->hidden_content
        );

        $hiddenLink->save();
    }

    public function incrementViewCounter(HiddenLink $hiddenLink): void
    {
        $hiddenLink->fastUpdate(
            'view_count',
            $hiddenLink->view_count + 1
        );
    }

    public function incrementPurchaseCounter(HiddenLink $hiddenLink): void
    {
        $hiddenLink->fastUpdate(
            'purchase_count',
            $hiddenLink->purchase_count + 1
        );
    }
}