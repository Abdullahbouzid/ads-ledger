<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ad_entries', function (Blueprint $table) {
            $table->decimal('exchange_rate', 12, 4)->nullable()->after('spent');
            $table->string('status', 20)->default('active')->after('note');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('ad_entries', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['exchange_rate', 'status']);
        });
    }
};
