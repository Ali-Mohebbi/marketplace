<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Entity;

use XF\Mvc\Entity\Entity;
use XF\Mvc\Entity\Structure;

/**
 * @property int    $item_id
 * @property int    $thread_id
 * @property int    $user_id
 * @property string $title
 * @property int    $unlock_cost
 * @property string $item_state
 * @property int    $create_date
 */
class KnowledgeItem extends Entity
{
    public static function getStructure(Structure $structure): Structure
    {
        $structure->table = 'kx_item';

        $structure->shortName = 'KX\KnowledgeExchange:KnowledgeItem';

        $structure->primaryKey = 'item_id';

        $structure->columns = [

            'item_id' => [
                'type' => self::UINT,
                'autoIncrement' => true
            ],

            'thread_id' => [
                'type' => self::UINT,
                'required' => true
            ],

            'user_id' => [
                'type' => self::UINT,
                'required' => true
            ],

            'title' => [
                'type' => self::STR,
                'maxLength' => 255,
                'required' => true
            ],

            'unlock_cost' => [
                'type' => self::UINT,
                'default' => 0
            ],

            'item_state' => [
                'type' => self::STR,
                'default' => 'draft',
                'allowedValues' => [
                    'draft',
                    'pending',
                    'visible',
                    'hidden',
                    'deleted'
                ]
            ],
			'post_id' => [
				'type' => self::UINT,
				'required' => true
			],

			'currency' => [
				'type' => self::STR,
				'default' => 'credits',
				'maxLength' => 25
			],

			'purchase_count' => [
				'type' => self::UINT,
				'default' => 0
			],

			'rating_count' => [
				'type' => self::UINT,
				'default' => 0
			],

			'rating_sum' => [
				'type' => self::UINT,
				'default' => 0
			],

			'last_update' => [
				'type' => self::UINT,
				'default' => 0
			],
            'create_date' => [
                'type' => self::UINT,
                'default' => time()
            ]
        ];

        $structure->getters = [];

        $structure->relations = [];

        return $structure;
    }
}