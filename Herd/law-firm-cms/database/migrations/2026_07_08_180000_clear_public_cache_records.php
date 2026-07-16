<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cache')) {
            return;
        }

        DB::table('cache')
            ->where('key', 'like', '%public.site-settings%')
            ->orWhere('key', 'like', '%public.nav.services%')
            ->delete();
    }

    public function down(): void
    {
        // No rollback needed. This migration only removes stale cached values.
    }
};
