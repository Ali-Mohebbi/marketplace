<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\XF\Service\Post;

use KX\KnowledgeExchange\Service\HiddenLinkSaver;

class Creator extends XFCP_Creator
{
    protected function _save()
    {
        /** @var \XF\Entity\Post $post */
        $post = parent::_save();

        $saver = new HiddenLinkSaver(\XF::app()->em());
        $saver->save($post);

        return $post;
    }
}