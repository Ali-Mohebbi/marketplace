<?php

namespace KX\KnowledgeExchange\XF\Service\Post;

class Creator extends XFCP_Creator
{
    protected function _save()
    {
        $post = parent::_save();

        // TODO:
        // Parse [kxhide]
        // Save hidden links

        return $post;
    }
}