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
            if (! Schema::hasColumn('website_popups', 'position')) {
                $table->string('position')->default('center')->after('theme');
            }

            if (! Schema::hasColumn('website_popups', 'overlay_style')) {
                $table->string('overlay_style')->default('none')->after('position');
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

            if (Schema::hasColumn('website_popups', 'overlay_style')) {
                $columns[] = 'overlay_style';
            }

            if (Schema::hasColumn('website_popups', 'position')) {
                $columns[] = 'position';
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
