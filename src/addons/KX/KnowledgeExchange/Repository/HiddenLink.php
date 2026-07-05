<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Repository;

use KX\KnowledgeExchange\Entity\HiddenLink;
use XF\Entity\Post;
use XF\Mvc\Entity\Repository;

/**
 * @extends Repository<HiddenLink>
 */
class HiddenLink extends Repository
{
    public function findByPost(Post $post)
    {
        return $this->finder('KX\KnowledgeExchange:HiddenLink')
            ->where('post_id', $post->post_id)
            ->order('hidden_link_id');
    }

    public function deleteByPost(Post $post): void
    {
        $links = $this->findByPost($post)->fetch();

        foreach ($links as $link)
        {
            $link->delete();
        }
    }

    public function createFromArray(Post $post, array $data): HiddenLink
    {
        /** @var HiddenLink $entity */
        $entity = $this->em->create('KX\KnowledgeExchange:HiddenLink');

        $entity->post_id = $post->post_id;
        $entity->user_id = $post->user_id;

        $entity->hidden_content = $data['content'];

        $entity->content_hash = hash(
            'sha256',
            $data['content']
        );

        $entity->price = (int)($data['price'] ?? 0);

        $entity->currency_id = (int)($data['currency_id'] ?? 0);

        $entity->save();

        return $entity;
    }

    public function increaseView(HiddenLink $link): void
    {
        $link->fastUpdate(
            'view_count',
            $link->view_count + 1
        );
    }

    public function increasePurchase(HiddenLink $link): void
    {
        $link->fastUpdate(
            'purchase_count',
            $link->purchase_count + 1
        );
    }
}