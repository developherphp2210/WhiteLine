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
        Schema::create('impostazioni', function (Blueprint $table) {
            $table->id();
            $table->integer('contatore')->default(0);
            $table->string('rigo1',30)->nullable();
            $table->string('rigo2',30)->nullable();
            $table->string('rigo3',30)->nullable();
            $table->string('rigo4',30)->nullable();
            $table->string('rigo5',30)->nullable();
            $table->string('rigo6',30)->nullable();
            $table->string('logo',30)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('impostazioni');
    }
};
