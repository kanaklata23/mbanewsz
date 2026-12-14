<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->string('title', 255)->nullable();
            $table->integer('show_on')->nullable();
            $table->string('slug', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('image')->nullable();
            $table->text('thumbnail_image')->nullable();
            $table->string('image_alt_text', 255)->nullable();
            $table->string('category_ids', 100)->nullable();
            $table->string('tag_ids', 100)->nullable();
            $table->string('author_ids', 100)->nullable();
            $table->integer('views')->default(0);
            $table->integer('share_counts')->default(0);
            $table->date('post_date')->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->text('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->text('seo_keywords')->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
