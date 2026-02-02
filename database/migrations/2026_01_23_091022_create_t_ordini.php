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
        Schema::create('t_ordini', function (Blueprint $table) {
            $table->id();
            $table->string('numero',10)->index()->nullable();
            $table->date('data_ordine')->index();
            $table->bigInteger('user_id')->index()->unsigned();
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('restrict')->onDelete('restrict');
            $table->bigInteger('cliente_id')->index()->unsigned();
            $table->foreign('cliente_id')->references('id')->on('clienti')->onUpdate('restrict')->onDelete('restrict');
            $table->string('codice',20)->index()->nullable();
            $table->string('descrizione',50)->nullable();
            $table->decimal('totale')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_ordini');
    }
};
