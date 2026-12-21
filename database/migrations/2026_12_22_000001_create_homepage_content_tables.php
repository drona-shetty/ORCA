<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateHomepageContentTables extends Migration
{
    public function up()
    {
        Schema::create('homepage_videos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 180);
            $table->string('source_type', 20);
            $table->string('video_path')->nullable();
            $table->text('video_url')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('homepage_content_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('featured_article_id')->nullable();
            $table->unsignedBigInteger('spotlight_article_id')->nullable();
            $table->unsignedBigInteger('video_one_id')->nullable();
            $table->unsignedBigInteger('video_two_id')->nullable();
            $table->timestamps();
        });

        DB::table('homepage_content_settings')->insert([
            'id' => 1,
            'featured_article_id' => 1592,
            'spotlight_article_id' => 1601,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('homepage_content_settings');
        Schema::dropIfExists('homepage_videos');
    }
}
