<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventPageSpeakersTable extends Migration
{
    public function up()
    {
        // Preserve a table created by an earlier partially-failed migration attempt.
        if (!Schema::hasTable('event_page_speakers')) {
            Schema::create('event_page_speakers', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('article_id');
                $table->string('name');
                $table->string('designation')->nullable();
                $table->string('organisation')->nullable();
                $table->string('image')->nullable();
                $table->text('biography')->nullable();
                $table->unsignedInteger('sequence_no')->default(0);
                $table->timestamps();
                $table->index(['article_id', 'sequence_no']);
            });
        }
    }

    public function down()
    {
        // Intentionally non-destructive: this table may contain existing speaker data.
    }
}
