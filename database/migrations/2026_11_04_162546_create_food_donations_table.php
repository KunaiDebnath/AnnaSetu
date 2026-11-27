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
    Schema::create('food_donations', function (Blueprint $table) {
        $table->id();

        $table->foreignId('organisation_id')
              ->constrained('organisations')
              ->cascadeOnDelete();

        $table->foreignId('created_by')
              ->constrained('users')
              ->cascadeOnDelete();

        $table->string('title');
        $table->string('food_category');
        $table->decimal('quantity', 10, 2);
        $table->string('unit');
        $table->dateTime('prepared_at');
        $table->dateTime('expires_at');
        $table->text('pickup_address');
        $table->text('pickup_instructions')->nullable();
        $table->string('storage_condition')->default('ambient');

        $table->enum('status', [
            'available',
            'requested',
            'approved',
            'picked_up',
            'delivered',
            'completed',
            'cancelled',
            'expired'
        ])->default('available');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_donations');
    }
};
