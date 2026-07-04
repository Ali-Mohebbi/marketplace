<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange;

use XF\AddOn\AbstractSetup;
use XF\Db\Schema\Create;

final class Setup extends AbstractSetup
{
    public function install(array $stepParams = []): void
    {
        $this->installStep1();
    }

    public function upgrade(array $stepParams = []): void
    {
    }

    public function uninstall(array $stepParams = []): void
    {
        $sm = $this->schemaManager();

        $sm->dropTable('kx_item');
    }

    protected function installStep1(): void
    {
        $sm = $this->schemaManager();

        if ($sm->tableExists('kx_item'))
        {
            return;
        }

		$sm->createTable('kx_item', function(Create $table)
		{
			$table->addColumn('item_id', 'int')->autoIncrement();

			$table->addColumn('thread_id', 'int');
			$table->addColumn('post_id', 'int');
			$table->addColumn('user_id', 'int');

			$table->addColumn('title', 'varchar', 255);

			$table->addColumn('unlock_cost', 'int')->setDefault(0);

			$table->addColumn('currency', 'varchar', 25)
				->setDefault('credits');

			$table->addColumn('item_state', 'varchar', 20)
				->setDefault('draft');

			$table->addColumn('purchase_count', 'int')
				->setDefault(0);

			$table->addColumn('rating_count', 'int')
				->setDefault(0);

			$table->addColumn('rating_sum', 'int')
				->setDefault(0);

			$table->addColumn('create_date', 'int');

			$table->addColumn('last_update', 'int')
				->setDefault(0);

			$table->addPrimaryKey('item_id');

			$table->addKey('thread_id');
			$table->addKey('post_id');
			$table->addKey('user_id');
			$table->addKey('item_state');
		});
		$sm->createTable('kx_purchase', function(Create $table)
		{
			$table->addColumn('purchase_id', 'int')->autoIncrement();

			$table->addColumn('item_id', 'int');

			$table->addColumn('buyer_user_id', 'int');

			$table->addColumn('seller_user_id', 'int');

			$table->addColumn('payment_method', 'varchar', 25)
				->setDefault('credits');

			$table->addColumn('amount', 'int');

			$table->addColumn('site_fee', 'int')
				->setDefault(0);

			$table->addColumn('seller_amount', 'int')
				->setDefault(0);

			$table->addColumn('status', 'varchar', 20)
				->setDefault('completed');

			$table->addColumn('purchase_date', 'int');

			$table->addPrimaryKey('purchase_id');

			$table->addUniqueKey(
				['item_id','buyer_user_id'],
				'buyer_item'
			);

			$table->addKey('seller_user_id');

			$table->addKey('status');
		});
    }
}