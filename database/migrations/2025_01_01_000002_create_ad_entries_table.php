<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->string('url', 500)->nullable();
            $table->decimal('budget', 12, 2)->default(0);
            $table->decimal('spent', 12, 2)->default(0);
            $table->date('period_from')->nullable();
            $table->date('period_to')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['brand_id', 'period_from']);
            $table->index('period_from');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_entries');
    }
};
