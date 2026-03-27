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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            // Reference to users table
            $table->foreignId('user_id') ->constrained('users')->onDelete('cascade')->onUpdate('cascade');

            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');

            // Future-proof columns (nullable)
            $table->string('phone')->nullable();
            $table->date('dob')->nullable();
            $table->string('address')->nullable();
            $table->string('gender')->nullable();
            $table->string('membership_type')->nullable();
            $table->date('membership_start')->nullable();
            $table->date('membership_end')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
