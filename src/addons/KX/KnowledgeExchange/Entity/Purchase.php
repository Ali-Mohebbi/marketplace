<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Entity;

use XF\Mvc\Entity\Entity;
use XF\Mvc\Entity\Structure;

class Purchase extends Entity
{
    public static function getStructure(Structure $structure): Structure
    {
        $structure->table='kx_purchase';

        $structure->shortName='KX\KnowledgeExchange:Purchase';

        $structure->primaryKey='purchase_id';

        $structure->columns=[

            'purchase_id'=>[
                'type'=>self::UINT,
                'autoIncrement'=>true
            ],

            'item_id'=>[
                'type'=>self::UINT,
                'required'=>true
            ],

            'buyer_user_id'=>[
                'type'=>self::UINT,
                'required'=>true
            ],

            'seller_user_id'=>[
                'type'=>self::UINT,
                'required'=>true
            ],

            'payment_method'=>[
                'type'=>self::STR,
                'default'=>'credits'
            ],

            'amount'=>[
                'type'=>self::UINT,
                'required'=>true
            ],

            'site_fee'=>[
                'type'=>self::UINT,
                'default'=>0
            ],

            'seller_amount'=>[
                'type'=>self::UINT,
                'default'=>0
            ],

            'status'=>[
                'type'=>self::STR,
                'default'=>'completed'
            ],

            'purchase_date'=>[
                'type'=>self::UINT,
                'default'=>time()
            ]
        ];

        return $structure;
    }
}