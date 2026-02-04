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
        Schema::create('articoli', function (Blueprint $table) {
            $table->id();            
            $table->smallInteger('attivo',1)->default(1);
            $table->string('descrizione');
            $table->string('rifinizione');
            $table->string('colore');
            $table->string('taglia');            
            $table->string('specie');
            $table->string('stagione');
            $table->string('barcode');
            $table->string('image',20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articoli');
    }
};
