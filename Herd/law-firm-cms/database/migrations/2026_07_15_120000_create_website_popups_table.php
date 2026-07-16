<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_popups', function (Blueprint $table) {
            $table->id();
            $table->string('internal_name');
            $table->string('badge_text')->nullable();
            $table->string('title');
            $table->text('message');
            $table->string('image')->nullable();
            $table->string('cta_label')->nullable();
            $table->string('cta_url', 2048)->nullable();
            $table->boolean('cta_new_tab')->default(false);
            $table->string('secondary_label')->nullable();
            $table->string('secondary_url', 2048)->nullable();
            $table->string('theme')->default('navy_gold');
            $table->string('display_scope')->default('home');
            $table->string('frequency')->default('once_per_session');
            $table->unsignedTinyInteger('delay_seconds')->default(2);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_dismissible')->default(true);
            $table->boolean('is_active')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'display_scope']);
            $table->index(['starts_at', 'ends_at']);
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_popups');
    }
};
