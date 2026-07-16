<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('contact_messages', 'priority')) {
                $table->string('priority')->default('normal')->index()->after('status');
            }

            if (! Schema::hasColumn('contact_messages', 'last_contacted_at')) {
                $table->timestamp('last_contacted_at')->nullable()->after('read_at');
            }
        });

        if (Schema::hasColumn('contact_messages', 'priority')) {
            DB::table('contact_messages')->whereNull('priority')->update(['priority' => 'normal']);
        }
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            if (Schema::hasColumn('contact_messages', 'last_contacted_at')) {
                $table->dropColumn('last_contacted_at');
            }

            if (Schema::hasColumn('contact_messages', 'priority')) {
                $table->dropColumn('priority');
            }
        });
    }
};
