<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateArticleRelationshipPivots extends Migration
{
    /**
     * Create the normalized pivots and safely backfill legacy article relations.
     *
     * The old serialized columns are deliberately retained during this migration.
     */
    public function up()
    {
        if (!Schema::hasTable('article_user')) {
            Schema::create('article_user', function (Blueprint $table) {
                $table->unsignedBigInteger('article_id');
                $table->unsignedBigInteger('user_id');
                $table->unique(['article_id', 'user_id']);
                $table->index('user_id');
            });
        }

        if (!Schema::hasTable('article_tag')) {
            Schema::create('article_tag', function (Blueprint $table) {
                $table->unsignedBigInteger('article_id');
                $table->unsignedBigInteger('tag_id');
                $table->unique(['article_id', 'tag_id']);
                $table->index('tag_id');
            });
        }

        if (!Schema::hasTable('articles')) {
            return;
        }

        $hasLegacyAuthors = Schema::hasColumn('articles', 'author_id');
        $hasLegacyTags = Schema::hasColumn('articles', 'tags');

        if (!$hasLegacyAuthors && !$hasLegacyTags) {
            return;
        }

        DB::table('articles')
            ->select(array_merge(['id'], $hasLegacyAuthors ? ['author_id'] : [], $hasLegacyTags ? ['tags'] : []))
            ->orderBy('id')
            ->chunk(200, function ($articles) use ($hasLegacyAuthors, $hasLegacyTags) {
                foreach ($articles as $article) {
                    if ($hasLegacyAuthors) {
                        foreach ($this->legacyIds($article->author_id) as $userId) {
                            if (DB::table('users')->where('id', $userId)->exists()) {
                                DB::table('article_user')->insertOrIgnore([
                                    'article_id' => $article->id,
                                    'user_id' => $userId,
                                ]);
                            }
                        }
                    }

                    if ($hasLegacyTags) {
                        foreach ($this->legacyIds($article->tags) as $tagId) {
                            if (DB::table('tags')->where('id', $tagId)->exists()) {
                                DB::table('article_tag')->insertOrIgnore([
                                    'article_id' => $article->id,
                                    'tag_id' => $tagId,
                                ]);
                            }
                        }
                    }
                }
            });
    }

    /**
     * Read old serialized arrays without instantiating PHP objects.
     */
    private function legacyIds($value)
    {
        if ($value === null || $value === '') {
            return [];
        }

        $decoded = @unserialize($value, ['allowed_classes' => false]);

        if (is_array($decoded)) {
            $values = $decoded;
        } elseif (is_numeric($decoded)) {
            $values = [$decoded];
        } elseif (is_numeric($value)) {
            $values = [$value];
        } else {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('intval', $values), function ($id) {
            return $id > 0;
        })));
    }

    /**
     * Do not drop pivot tables on rollback: they may have existed before this
     * migration and may now contain the authoritative relationship data.
     */
    public function down()
    {
        // Intentionally non-destructive.
    }
}
