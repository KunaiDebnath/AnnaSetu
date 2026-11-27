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
    Schema::create('organisations', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->enum('type', [
            'donor',
            'ngo',
            'volunteer'
        ]);
        $table->string('email')->unique();
        $table->string('phone');
        $table->text('address');
        $table->string('city');
        $table->string('verification_status')->default('pending');
        $table->foreignId('verified_by')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organisations');
    }
};
