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
        Schema::create('c_ordini', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('ordine_id')->index()->unsigned();
            $table->foreign('ordine_id')->references('id')->on('t_ordini')->onUpdate('restrict')->onDelete('restrict');
            $table->bigInteger('articolo_id')->index()->unsigned();
            $table->foreign('articolo_id')->references('id')->on('articoli')->onUpdate('restrict')->onDelete('restrict');
            $table->decimal('quantita')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('c_ordini');
    }
};
