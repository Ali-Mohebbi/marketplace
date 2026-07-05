<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Service;

use KX\KnowledgeExchange\Entity\HiddenLink;
use XF\Entity\Post;
use XF\Mvc\Entity\EntityManager;

class HiddenLinkSaver
{
    protected EntityManager $em;

    protected HiddenLinkExtractor $extractor;

    public function __construct(
        EntityManager $em,
        ?HiddenLinkExtractor $extractor = null
    )
    {
        $this->em = $em;
        $this->extractor = $extractor ?? new HiddenLinkExtractor();
    }

    public function save(Post $post): void
    {
        // حذف رکوردهای قبلی این پست
        $existing = $this->em->finder('KX\KnowledgeExchange:HiddenLink')
            ->where('post_id', $post->post_id)
            ->fetch();

        foreach ($existing as $entity)
        {
            $entity->delete();
        }

        // استخراج بلوک‌های [kx]
        $items = $this->extractor->extract($post->message);

        foreach ($items as $item)
        {
            /** @var HiddenLink $hiddenLink */
            $hiddenLink = $this->em->create('KX\KnowledgeExchange:HiddenLink');

            $hiddenLink->post_id = $post->post_id;
            $hiddenLink->user_id = $post->user_id;

            $hiddenLink->hidden_content = $item['content'];

            $hiddenLink->content_hash = hash(
                'sha256',
                $item['content']
            );

            $hiddenLink->price = isset($item['attributes']['price'])
                ? (int)$item['attributes']['price']
                : 0;

            $hiddenLink->currency_id = isset($item['attributes']['currency'])
                ? (int)$item['attributes']['currency']
                : 0;

            $hiddenLink->create_date = \XF::$time;

            $hiddenLink->save();
        }
    }
}