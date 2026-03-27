<?php

use Illuminate\Database\Eloquent\SoftDeletes;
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
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('payment');
            $table->string('payment_method');
            $table->string('image')->nullable();

            // Link to the User (The staff/admin who created this member)
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->onUpdate('cascade');

            // FUTURE COLUMNS (Nullable so your current form doesn't break)
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('package')->nullable();
            $table->date('expiry_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');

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
