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
        Schema::create('activities', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique();
    $table->string('name');
    $table->foreignId('department_id')->constrained()->onDelete('cascade');
    $table->foreignId('budget_id')->constrained()->onDelete('cascade');
    $table->decimal('amount_used', 15, 2)->default(0);
    $table->enum('status', ['Planned', 'In Progress', 'Completed'])->default('Planned');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
