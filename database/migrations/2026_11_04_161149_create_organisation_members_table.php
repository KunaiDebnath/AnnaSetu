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
    Schema::create('organisation_members', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->foreignId('organisation_id')
              ->constrained('organisations')
              ->cascadeOnDelete();

        $table->string('role')->default('member');
        $table->string('status')->default('active');

        $table->timestamps();

        $table->unique(['user_id', 'organisation_id']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organisation_members');
    }
};
