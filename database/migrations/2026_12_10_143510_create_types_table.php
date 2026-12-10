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
        Schema::create('types', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->timestamps();
        });


        Schema::create('pokedex_types', function (Blueprint $table) {
            $table->unsignedBigInteger('pokedex_id');
            $table->unsignedBigInteger('type_id');
            $table->foreign('pokedex_id')->references('id')->on('pokedex');
            $table->foreign('type_id')->references('id')->on('types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokedex_types');
        Schema::dropIfExists('types');
    }
};
