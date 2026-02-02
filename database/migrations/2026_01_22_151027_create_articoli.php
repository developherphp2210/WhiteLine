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
            $table->string('codice',20)->index();
            $table->smallInteger('attivo',1)->default(1);
            $table->string('descrizione');
            $table->string('pellame');
            $table->string('colore');
            $table->string('taglia');
            $table->string('image',20)->nullable();
            $table->decimal('prezzo')->default(0);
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
