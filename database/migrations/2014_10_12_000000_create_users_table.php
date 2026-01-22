<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->smallInteger('type')->default(1);
            $table->string('cognome',50)->nullable();            
            $table->string('indirizzo',60)->nullable();
            $table->string('citta',50)->nullable();
            $table->string('cap',5)->nullable();
            $table->string('cellulare',15)->nullable();                        
            $table->string('prov',2)->nullable();
            $table->string('image',20)->nullable();
            $table->text('note')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        DB::table('users')->insert(
            ['nome' => 'Administrator','email' => 'developerphp2210@gmail.com','password' => Hash::make('massimo'),'type' => '0']
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
