<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('service_category_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('title')->nullable()->after('service_category_id');
            $table->string('slug')->nullable()->unique()->after('title');
            $table->string('short_description', 500)->nullable()->after('slug');
            $table->longText('content')->nullable()->after('short_description');
            $table->string('featured_image')->nullable()->after('content');
            $table->string('icon')->nullable()->after('featured_image');
            $table->string('meta_title')->nullable()->after('icon');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->unsignedInteger('sort_order')->default(0)->after('meta_description');
            $table->boolean('is_featured')->default(false)->after('sort_order');
            $table->string('status')->default('draft')->index()->after('is_featured');
            $table->timestamp('published_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['service_category_id']);
            $table->dropColumn([
                'service_category_id',
                'title',
                'slug',
                'short_description',
                'content',
                'featured_image',
                'icon',
                'meta_title',
                'meta_description',
                'sort_order',
                'is_featured',
                'status',
                'published_at',
            ]);
        });
    }
};
