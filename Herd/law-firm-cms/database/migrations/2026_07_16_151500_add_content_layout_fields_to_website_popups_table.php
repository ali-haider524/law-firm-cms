<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('website_popups')) {
            return;
        }

        Schema::table('website_popups', function (Blueprint $table): void {
            if (! Schema::hasColumn('website_popups', 'content_type')) {
                $table->string('content_type')->default('image_text')->after('internal_name');
            }

            if (! Schema::hasColumn('website_popups', 'image_fit')) {
                $table->string('image_fit')->default('full')->after('image');
            }

            if (! Schema::hasColumn('website_popups', 'popup_size')) {
                $table->string('popup_size')->default('medium')->after('image_fit');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('website_popups')) {
            return;
        }

        Schema::table('website_popups', function (Blueprint $table): void {
            $columns = [];

            foreach (['popup_size', 'image_fit', 'content_type'] as $column) {
                if (Schema::hasColumn('website_popups', $column)) {
                    $columns[] = $column;
                }
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
