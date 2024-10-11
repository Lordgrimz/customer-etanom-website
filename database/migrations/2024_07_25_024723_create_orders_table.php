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
        // Schema::create('orders', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('customer_id')->constrained('customers');
        //     $table->float('total_amount');
        //     $table->string('status');
        //     $table->integer('total_orders');
        //     $table->date('order_date');
        //     $table->string('address');
        //     $table->string('certificate_url')->nullable();
        //     $table->timestamps();
        // });
        
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('tree_id')->constrained('trees'); // Reference to tree
            $table->foreignId('planter_id')->constrained('planters'); // Planter providing the tree
            $table->integer('quantity'); // Quantity of this tree species
            $table->float('total_amount'); // Based on price * quantity
            $table->string('status');
            $table->date('order_date');
            $table->string('address');
            $table->string('certificate_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
