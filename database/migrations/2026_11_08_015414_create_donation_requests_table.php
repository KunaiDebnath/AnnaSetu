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
        Schema::create('donation_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('food_donation_id')
                ->constrained('food_donations')
                ->cascadeOnDelete();

            $table->foreignId('ngo_organisation_id')
                ->constrained('organisations')
                ->cascadeOnDelete();

            $table->foreignId('requested_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('requested_quantity', 10, 2);

            $table->text('purpose');

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled'
            ])->default('pending');

            $table->timestamps();

            $table->unique([
                'food_donation_id',
                'ngo_organisation_id'
            ]);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donation_requests');
    }
};
