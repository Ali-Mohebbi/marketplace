<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\XF\Entity;

use KX\KnowledgeExchange\Service\HiddenLinkSaver;

class Post extends XFCP_Post
{
    protected function _postSave()
    {
        parent::_postSave();

        if (!$this->isInsert() && !$this->isChanged('message'))
        {
            return;
        }

        $saver = new HiddenLinkSaver();
        $saver->save($this);
    }
}