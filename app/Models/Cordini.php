<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cordini extends Model
{
    use HasFactory;

    protected $table = 'c_ordini';

    protected $fillable = [
        'id',
        'articolo_id',
        'ordine_id',                
        'quantita'
    ];

    static function GetCorpoId($id)
    {
        return Cordini::where('c_ordini.ordine_id',$id)
                    ->join('articoli','articoli.id','=','c_ordini.articolo_id')
                    ->selectRaw('c_ordini.id,articoli.codice,articoli.descrizione,articoli.pellame,articoli.colore,articoli.taglia,articoli.image,articoli.attivo,articoli.prezzo,c_ordini.quantita,c_ordini.articolo_id')
                    ->get();
    }
}
