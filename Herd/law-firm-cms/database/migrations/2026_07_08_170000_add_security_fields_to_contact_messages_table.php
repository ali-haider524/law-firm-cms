<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('user_agent', 500)->nullable()->after('ip_address');
            $table->string('referrer', 500)->nullable()->after('user_agent');
            $table->text('internal_notes')->nullable()->after('referrer');
            $table->timestamp('read_at')->nullable()->after('internal_notes');
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['user_agent', 'referrer', 'internal_notes', 'read_at']);
        });
    }
};
