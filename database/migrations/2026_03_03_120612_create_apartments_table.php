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
        Schema::create('apartments', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "The Blue Suite"
            $table->text('description')->nullable();
            $table->string('address')->nullable();
            $table->decimal('price_per_night', 10, 2); // Up to 99,999,999.99
            
            // Status: available, maintenance, or occupied
            $table->string('status')->default('available'); 
            
            // To store the image path (from your design)
            $table->string('image_path')->nullable(); 
            
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartments');
    }
};