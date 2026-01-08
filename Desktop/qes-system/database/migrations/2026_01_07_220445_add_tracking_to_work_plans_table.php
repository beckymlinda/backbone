<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('work_plans', function (Blueprint $table) {
        $table->tinyInteger('month')->nullable();
        $table->tinyInteger('quarter')->nullable();
        $table->json('monthly_breakdown')->nullable();
    });
}

public function down(): void
{
    Schema::table('work_plans', function (Blueprint $table) {
        $table->dropColumn(['month', 'quarter', 'monthly_breakdown']);
    });
}

};
