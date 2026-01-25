<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tordini extends Model
{
    use HasFactory;

    protected $table = 't_ordini';

    protected $fillable = [
        'id',
        'numero',
        'data_ordine',        
        'user_id',
        'cliente_id',
        'descrizione',
        'totale'
    ];

    static function GetListAll()
    {
        return Tordini::selectRaw("t_ordini.id,t_ordini.data_ordine as data,t_ordini.descrizione,t_ordini.totale,(users.nome+' '+users.cognome) as Utente,clienti.ragione_sociale as cliente,clienti.image")        
                    ->join('clienti','clienti.id','=','t_ordini.cliente_id')
                    ->join('users','users.id','=','t_ordini.user_id')
                    ->get();

    }

    static function GetListUser($user_id)
    {
        return Tordini::where('t_ordini.user_id',$user_id)
                    ->join('users','users.id','=','t_ordini.user_id')
                    ->join('clienti','clienti.id','=','t_ordini.cliente_id')
                    ->selectRaw("t_ordini.id,t_ordini.data_ordine as data,t_ordini.descrizione,t_ordini.totale,(users.nome+' '+users.cognome) as Utente,clienti.ragione_sociale as cliente,clienti.image")
                    ->get();
    }

    static function GetListClient($client_id)
    {
        return Tordini::where('t_ordini.cliente_id',$client_id)
                    ->join('users','users.id','=','t_ordini.user_id')
                    ->join('clienti','clienti.id','=','t_ordini.cliente_id')
                    ->selectRaw("t_ordini.id,t_ordini.data_ordine as data,t_ordini.descrizione,t_ordini.totale,(users.nome+' '+users.cognome) as Utente,clienti.ragione_sociale as cliente,clienti.image")
                    ->get();
    }
}
