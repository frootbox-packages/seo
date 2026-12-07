<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Frootbox\Database\Migration;
use Frootbox\Database\Schema\Blueprint;

/**
 * The llms.txt written by hand, one per language (decision 0393).
 */
final class Version20261207120000 extends Migration
{
    public function getDescription(): string
    {
        return 'Adds the llms.txt written by hand';
    }

    public function up(Schema $schema): void
    {
        $this->createTable('frootbox_seo_llms', function (Blueprint $table): void {
            $table->ulid();
            $table->string('language', 35);
            $table->text('text');
            $table->timestamps();
            $table->unique('language');
        });
    }

    public function down(Schema $schema): void
    {
        $this->dropTable('frootbox_seo_llms');
    }
}
