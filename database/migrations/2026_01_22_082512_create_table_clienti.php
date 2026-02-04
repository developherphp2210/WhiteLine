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
        Schema::create('clienti', function (Blueprint $table) {
            $table->id();
            $table->string('codice',13)->index()->nullable();  
            $table->string('nominativo',50)->index()->nullable();          
            $table->string('ragione_sociale',50);
            $table->string('email')->unique();                                                           
            $table->string('indirizzo',60)->nullable();
            $table->string('citta',50)->nullable();
            $table->string('cap',5)->nullable();
            $table->string('cellulare',15)->nullable();                        
            $table->string('prov',2)->nullable();
            $table->string('ruolo',20)->nullable();
            $table->string('image',20)->nullable();
            $table->text('note')->nullable();
            $table->string('piva',11)->nullable()->unique();
            $table->string('codfisc',16)->nullable()->unique();
            $table->string('pec')->nullable();
            $table->smallInteger('type')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clienti');
    }
};
