<?php

use App\Http\Controllers\ArticoliController;
use App\Http\Controllers\ClientiController;
use App\Http\Controllers\ImpostazioniController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StampaController;
use App\Http\Controllers\TordiniController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AccesstoWeb;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Termwind\Components\Raw;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/index');
});
Route::get('/index',[PageController::class,'index']);
Route::post('/dologin',[UserController::class,'login'])->middleware(AccesstoWeb::class);
Route::get('/logout',[UserController::class,'logout']);
Route::get('/dashboard',[UserController::class,'dash']);
Route::get('/lista_utenti',[UserController::class,'index']);
Route::get('/recupera_password',[PageController::class,'recovery']);
Route::get('/resetpassword',[UserController::class,'resetpassword']);
Route::get('/account/{page}/{id}',[UserController::class,'show']);
Route::post('/userupdate/{id}',[UserController::class,'update']);
Route::post('/userinsert',[UserController::class,'store']);
Route::get('/userdelete/{id}',[UserController::class,'destroy']);
Route::get('/schedautente/{id}',[UserController::class,'showUser']);
Route::post('/cambiopassword/{id}',[UserController::class,'cambioPsw']);

Route::get('/lista_clienti',[ClientiController::class,'index']);
Route::post('/clienteinsert',[ClientiController::class,'store']);
Route::get('/schedacliente/{id}',[ClientiController::class,'show']);
Route::get('/clientedelete/{id}',[ClientiController::class,'destroy']);
Route::post('/clienteupdate/{id}',[ClientiController::class,'update']);

Route::get('/lista_articoli',[ArticoliController::class,'index']);
Route::post('/articoloinsert',[ArticoliController::class,'store']);
Route::get('/schedaarticolo/{id}',[ArticoliController::class,'show']);
Route::get('/articolodelete/{id}',[ArticoliController::class,'destroy']);
Route::post('/articoloupdate/{id}',[ArticoliController::class,'update']);

Route::get('/lista_ordini',[TordiniController::class,'index']);
Route::get('/nuovo_ordine',[TordiniController::class,'indexNew']);
Route::get('/ordine_veloce',[TordiniController::class,'fast_order']);
Route::get('/rigotmpdelete/{id}',[TordiniController::class,'destroyTmp']);
Route::get('/deltmporder',[TordiniController::class,'destryOrderTmp']);
Route::post('/associaOrdine',[TordiniController::class,'associa']);
Route::get('/schedaordine/{id}',[TordiniController::class,'show']);
Route::get('/ordinedelete/{id}',[TordiniController::class,'destroy']);
Route::post('/modificaordine/{id}',[TordiniController::class,'update']);

Route::get('/impostazioni',[ImpostazioniController::class,'index']);
Route::post('/impostazioniupdate/{id}',[ImpostazioniController::class,'update']);

Route::get('/stampa_articoli',[ArticoliController::class,'stampa']);

Route::post('/generastampa',[StampaController::class,'stampaArticoli']);

