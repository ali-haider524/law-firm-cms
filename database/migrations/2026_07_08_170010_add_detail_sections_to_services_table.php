<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->longText('requirements')->nullable()->after('content');
            $table->longText('process_steps')->nullable()->after('requirements');
            $table->longText('faqs')->nullable()->after('process_steps');
            $table->text('confidentiality_note')->nullable()->after('faqs');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['requirements', 'process_steps', 'faqs', 'confidentiality_note']);
        });
    }
};
