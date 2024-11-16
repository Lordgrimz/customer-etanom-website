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
        Schema::create('customers', function (Blueprint $table) {
            $table->id(); // This is the unique customerID
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('address')->nullable(); // Address can be nullable if not required
            $table->string('phone_number'); // Use snake_case for consistency
            $table->string('password'); // Add a field for storing hashed passwords
            $table->string('valid_id_path')->nullable(); // Add a field for storing path to uploaded valid ID, if needed
            $table->enum('gender', ['Male', 'Female', 'Nonbinary'])->nullable();
            $table->date('birthdate')->nullable();
            $table->string('profile_picture_path')->nullable(); // Add a field for storing path to profile picture
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps(); // Include created_at and updated_at timestamps
        });
        
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
