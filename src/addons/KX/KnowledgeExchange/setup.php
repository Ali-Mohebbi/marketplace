<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange;

use XF\AddOn\AbstractSetup;
use XF\Db\Schema\Create;
use XF\Db\Schema\Alter;

class Setup extends AbstractSetup
{
    public function install(array $stepParams = []): void
    {
        $this->createTables();
    }

    public function upgrade(array $stepParams = []): void
    {
    }

    public function uninstall(array $stepParams = []): void
    {
        $sm = $this->schemaManager();

        $sm->dropTable('kx_item');
    }

    protected function createTables(): void
    {
        $sm = $this->schemaManager();

        $sm->createTable('kx_item', function(Create $table)
        {
            $table->addColumn('item_id', 'int')->autoIncrement();

            $table->addColumn('thread_id', 'int');

            $table->addColumn('user_id', 'int');

            $table->addColumn('title', 'varchar', 255);

            $table->addColumn('price', 'int')->setDefault(0);

            $table->addColumn('status', 'varchar', 20)
                ->setDefault('draft');

            $table->addColumn('created_at', 'int');

            $table->addPrimaryKey('item_id');

            $table->addKey('thread_id');

            $table->addKey('user_id');

            $table->addKey('status');
        });
    }
}