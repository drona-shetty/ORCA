<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArticleSpeakersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('article_speakers')) {
            Schema::create('article_speakers', function (Blueprint $table) {
                $table->unsignedBigInteger('article_id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedInteger('sequence_no')->default(0);
                $table->unique(['article_id', 'user_id']);
                $table->index(['article_id', 'sequence_no']);
                $table->index('user_id');
            });
        }
    }

    public function down()
    {
        // Keep relationship records intact on rollback.
    }
}
