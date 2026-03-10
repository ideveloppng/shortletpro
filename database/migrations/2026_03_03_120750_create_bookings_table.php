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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            
            // This links the booking to an apartment. 
            // If the apartment is deleted, its bookings are also deleted (onDelete cascade).
            $table->foreignId('apartment_id')->constrained()->onDelete('cascade');
            
            // Guest Information
            $table->string('guest_name');
            $table->string('guest_email');
            $table->string('guest_phone')->nullable();
            
            // Date Logic
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('total_nights');
            
            // Financials
            $table->decimal('total_price', 10, 2);
            
            // Booking Status: pending, confirmed, cancelled, completed
            $table->string('status')->default('pending');
            
            // Payment Status: unpaid, partially_paid, paid
            $table->string('payment_status')->default('unpaid');
            
            $table->text('notes')->nullable(); // Special requests from guest
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};