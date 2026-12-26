<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('treasuries', function (Blueprint $table) {
            $table->string('currency', 3)->default('USD')->after('type');
        });

        DB::table('treasuries')->where('type', 'cash')->update(['currency' => 'LYD']);

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('settlement_treasury_id')
                ->nullable()
                ->after('treasury_id')
                ->constrained('treasuries')
                ->nullOnDelete();
        });

        Schema::table('treasury_transactions', function (Blueprint $table) {
            $table->foreignId('payment_id')
                ->nullable()
                ->after('treasury_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('source', 20)->default('manual')->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('treasury_transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_id');
            $table->dropColumn('source');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('settlement_treasury_id');
        });

        Schema::table('treasuries', function (Blueprint $table) {
            $table->dropColumn('currency');
        });
    }
};
