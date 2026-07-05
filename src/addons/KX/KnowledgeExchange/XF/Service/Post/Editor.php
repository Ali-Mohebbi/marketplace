<?php

namespace KX\KnowledgeExchange\XF\Service\Post;

class Editor extends XFCP_Editor
{
    protected function _save()
    {
        $post = parent::_save();

        // Update hidden links

        return $post;
    }
}