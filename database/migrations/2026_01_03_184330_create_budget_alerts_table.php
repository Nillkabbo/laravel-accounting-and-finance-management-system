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
        Schema::create('budget_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained()->cascadeOnDelete();
            $table->foreignId('budget_item_id')->constrained()->cascadeOnDelete();
            $table->decimal('actual_amount', 15, 2)->default(0);
            $table->decimal('budgeted_amount', 15, 2)->default(0);
            $table->decimal('variance', 15, 2)->default(0);
            $table->enum('status', ['open', 'resolved'])->default('open');
            $table->timestamps();

            $table->unique(['budget_id', 'budget_item_id'], 'budget_alert_unique_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_alerts');
    }
};
