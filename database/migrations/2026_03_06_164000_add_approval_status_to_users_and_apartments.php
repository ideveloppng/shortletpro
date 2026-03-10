<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        // New hosts start as unapproved
        $table->boolean('is_approved')->default(false)->after('role');
    });

    Schema::table('apartments', function (Blueprint $table) {
        // New listings start as unapproved
        $table->boolean('is_approved')->default(false)->after('status');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users_and_apartments', function (Blueprint $table) {
            //
        });
    }
};
