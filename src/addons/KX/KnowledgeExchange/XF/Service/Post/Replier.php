<?php

namespace KX\KnowledgeExchange\XF\Service\Post;

class Replier extends XFCP_Replier
{
    protected function _save()
    {
        $post = parent::_save();

        // Parse hidden links

        return $post;
    }
}