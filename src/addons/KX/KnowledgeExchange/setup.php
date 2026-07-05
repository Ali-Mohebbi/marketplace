<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange;

use XF\AddOn\AbstractSetup;
use XF\AddOn\StepRunnerInstallTrait;
use XF\AddOn\StepRunnerUninstallTrait;
use XF\Db\Schema\Create;

class Setup extends AbstractSetup
{
    use StepRunnerInstallTrait;
    use StepRunnerUninstallTrait;

	public function installStep1(): void
	{
		$sm = $this->schemaManager();

		$sm->createTable('kx_hidden_link', function(Create $table)
		{
			$table->addColumn('hidden_link_id','int')
				->unsigned()
				->autoIncrement();

			$table->addColumn('post_id','int')
				->unsigned();

			$table->addColumn('user_id','int')
				->unsigned();

			$table->addColumn('hidden_content','mediumtext');

			$table->addColumn('content_hash','char',64);

			$table->addColumn('price','int')
				->unsigned()
				->setDefault(0);

			$table->addColumn('currency_id','int')
				->unsigned()
				->setDefault(0);

			$table->addColumn('view_count','int')
				->unsigned()
				->setDefault(0);

			$table->addColumn('purchase_count','int')
				->unsigned()
				->setDefault(0);

			$table->addColumn('state','enum')
				->values(['visible','moderated','deleted'])
				->setDefault('visible');

			$table->addColumn('create_date','int')
				->unsigned();

			$table->addColumn('last_edit_date','int')
				->unsigned()
				->setDefault(0);

			$table->addPrimaryKey('hidden_link_id');

			$table->addKey('post_id');

			$table->addKey('user_id');

			$table->addKey('content_hash');

			$table->addKey('state');
		});
	}

    public function uninstallStep1(): void
    {
        $sm = $this->schemaManager();

        $sm->dropTable('kx_hidden_link');
    }
}