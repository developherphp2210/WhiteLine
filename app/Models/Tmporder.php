<?php

namespace App\Models;

use App\MyClass\MyLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tmporder extends Model
{
    use HasFactory;

    protected $table = 'tmporder';

    protected $fillable = [
        'id',
        'user_id',
        'articolo_id',
        'quantita'
    ];

    static function GetList($user_id)
    {
        return Tmporder::where('tmporder.user_id',$user_id)
                    ->join('articoli','articoli.id','=','tmporder.articolo_id')
                    ->selectRaw('tmporder.id,tmporder.articolo_id,articoli.image,articoli.descrizione,articoli.prezzo,tmporder.quantita')
                    ->orderBy('tmporder.id')
                    ->get();
    }

    static function AddOrderId($dati)
    {
        $result = [];
        try {
            $result['dati'] = Tmporder::create([
                'user_id' => $dati['user_id'],
                'articolo_id' => $dati['articolo_id'],
                'quantita' => $dati['qt']
            ]);            
            $result['message'] = 'Riga creata Correttamente';
            $result['error'] = 'false';
        } catch (\Throwable $th) {
            MyLog::WriteLog($th->getMessage(),'0');
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
        }
        return $result;
    }

    static function TmpDelete($id)
    {
        $result = [];
        try {            
            Tmporder::where('id',$id)->delete();            
            $result['message'] = 'Rigo Eliminato Correttamente';
            $result['error'] = 'false';
        } catch (\Throwable $th) {
            MyLog::WriteLog($th->getMessage(),'0');
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
        }
        return $result;
    }

    static function Totali($user_id)
    {
        return Tmporder::where('tmporder.user_id',$user_id)
                    ->join('articoli','articoli.id','=','tmporder.articolo_id')
                    ->selectRaw('SUM(tmporder.quantita * articoli.prezzo) as totale')
                    ->first();
    }

    static function Aumenta($id)
    {
        return Tmporder::where('id',$id)->increment('quantita');
    }

    static function Diminuisci($id)
    {
        return Tmporder::where('id',$id)->decrement('quantita');
    }

    static function Totrigo($id)
    {
        return Tmporder::where('tmporder.id',$id)
                    ->join('articoli','articoli.id','=','tmporder.articolo_id')
                    ->selectRaw('tmporder.quantita * articoli.prezzo as totrigo')
                    ->first(); 
    }

    static function DeleteOrderTmp($user_id)
    {
        $result = [];
        try {            
            Tmporder::where('user_id',$user_id)->delete();            
            $result['message'] = 'Ordine FAST Eliminato Correttamente';
            $result['error'] = 'false';
        } catch (\Throwable $th) {
            MyLog::WriteLog($th->getMessage(),'0');
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
        }
        return $result;
    }
}
