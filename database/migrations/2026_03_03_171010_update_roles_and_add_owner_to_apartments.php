<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update User Roles (Change default to 'guest')
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('guest')->change(); 
            // Roles will be: 'guest', 'host', 'admin'
        });

        // 2. Add Host ID to Apartments (So we know who owns which apartment)
        Schema::table('apartments', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('apartments', function (Blueprint $table) {
            //
        });
    }
};
