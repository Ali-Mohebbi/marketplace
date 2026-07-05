<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Service;

use KX\KnowledgeExchange\Entity\HiddenLink;
use XF\Entity\Post;

class HiddenLinkSaver
{
    public function save(Post $post): void
    {
        /** @var HiddenLinkExtractor $extractor */
        $extractor = \XF::app()->service(
            'KX\KnowledgeExchange:HiddenLinkExtractor'
        );

        $items = $extractor->extract($post->message);

        foreach ($items as $item)
        {
            /** @var HiddenLink $entity */
            $entity = \XF::em()->create(
                'KX\KnowledgeExchange:HiddenLink'
            );

            $entity->post_id = $post->post_id;
            $entity->user_id = $post->user_id;
            $entity->hidden_content = $item['content'];
            $entity->content_hash = hash(
                'sha256',
                $item['content']
            );

            $entity->price = (int)($item['attributes']['price'] ?? 0);
            $entity->currency_id = (int)($item['attributes']['currency'] ?? 0);

            $entity->save();
        }
    }
}