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
		$repo = $this->em->getRepository('KX\KnowledgeExchange:HiddenLink');

		$repo->createFromArray($post, [
			'content' => $item['content'],
			'price' => $item['attributes']['price'] ?? 0,
			'currency_id' => $item['attributes']['currency'] ?? 0
		]);
        }
    }
}