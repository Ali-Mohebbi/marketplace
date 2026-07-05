<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Entity;

use XF\Entity\Post;
use XF\Entity\User;
use XF\Mvc\Entity\Entity;
use XF\Mvc\Entity\Structure;

/**
 * @property int    $hidden_link_id
 * @property int    $post_id
 * @property int    $user_id
 * @property string $hidden_content
 * @property string $content_hash
 * @property int    $price
 * @property int    $currency_id
 * @property int    $view_count
 * @property int    $purchase_count
 * @property string $state
 * @property int    $create_date
 * @property int    $last_edit_date
 *
 * @property Post $Post
 * @property User $User
 */
class HiddenLink extends Entity
{
    public static function getStructure(Structure $structure): Structure
    {
        $structure->table = 'kx_hidden_link';
        $structure->shortName = 'KX\KnowledgeExchange:HiddenLink';
        $structure->primaryKey = 'hidden_link_id';

        $structure->columns =
        [
            'hidden_link_id' => [
                'type' => self::UINT,
                'autoIncrement' => true
            ],

            'post_id' => [
                'type' => self::UINT,
                'required' => true
            ],

            'user_id' => [
                'type' => self::UINT,
                'required' => true
            ],

            'hidden_content' => [
                'type' => self::STR,
                'required' => true
            ],

            'content_hash' => [
                'type' => self::STR,
                'required' => true,
                'maxLength' => 64
            ],

            'price' => [
                'type' => self::UINT,
                'default' => 0
            ],

            'currency_id' => [
                'type' => self::UINT,
                'default' => 0
            ],

            'view_count' => [
                'type' => self::UINT,
                'default' => 0
            ],

            'purchase_count' => [
                'type' => self::UINT,
                'default' => 0
            ],

            'state' => [
                'type' => self::STR,
                'allowedValues' => [
                    'visible',
                    'moderated',
                    'deleted'
                ],
                'default' => 'visible'
            ],

            'create_date' => [
                'type' => self::UINT,
                'default' => \XF::$time
            ],

            'last_edit_date' => [
                'type' => self::UINT,
                'default' => 0
            ]
        ];

        $structure->relations =
        [
            'Post' => [
                'entity' => 'XF:Post',
                'type' => self::TO_ONE,
                'conditions' => 'post_id',
                'primary' => true
            ],

            'User' => [
                'entity' => 'XF:User',
                'type' => self::TO_ONE,
                'conditions' => 'user_id',
                'primary' => true
            ]
        ];

        return $structure;
    }
}