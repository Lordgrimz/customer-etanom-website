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
        Schema::create('trees', function (Blueprint $table) {
            $table->id(); // treeID
            $table->string('tree_name');
            $table->float('price');
            $table->string('pic_url')->nullable(); // URL for pictures
            $table->integer('quantity');
            $table->string('tree_species'); // Assuming each tree has one species
            // $table->foreignId('planter_id')->constrained('planters'); // Planter ID
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trees');
    }
};
