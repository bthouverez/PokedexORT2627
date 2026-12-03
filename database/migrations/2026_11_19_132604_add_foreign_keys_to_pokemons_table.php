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
        Schema::table('pokemons', function (Blueprint $table) {
            $table->unsignedBigInteger('trainer_id')->nullable();
            $table->foreign('trainer_id')->references('id')->on('trainers');
            // FOREIGN KEY trainer_id REFERENCES trainers(id)
            $table->unsignedBigInteger('pokedex_id');
            $table->foreign('pokedex_id')->references('id')->on('pokedex');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pokemons', function (Blueprint $table) {
            $table->dropColumn('trainer_id');
            $table->dropColumn('pokedex_id');
        });
    }
};
