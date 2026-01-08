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
        Schema::create('work_plans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('activity_id')->constrained()->onDelete('cascade');
    $table->string('indicator'); // e.g., "Council virtual meetings"
    $table->integer('planned');  // total planned
    $table->integer('achieved')->default(0); // number achieved
    $table->string('output')->nullable();  // e.g., % done
    $table->string('outcome')->nullable(); // usefulness
    $table->string('goal')->nullable();    // objective being achieved
    $table->text('comment')->nullable();  // explanation for not completing
    $table->decimal('budget_allocated', 15, 2)->default(0); // planned budget
    $table->decimal('budget_used', 15, 2)->default(0);      // amount used
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_plans');
    }
};
