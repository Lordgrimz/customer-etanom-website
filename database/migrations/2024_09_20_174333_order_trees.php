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
        //
        // Schema::create('order_trees', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
        //     $table->foreignId('tree_id')->constrained('trees')->onDelete('cascade');
        //     $table->foreignId('planter_id')->constrained('planters')->onDelete('cascade'); // Added planter reference
        //     $table->integer('quantity'); // Number of trees of this species
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        
        // Schema::dropIfExists('order_trees');
    }
};
