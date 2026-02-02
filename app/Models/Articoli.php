<?php

namespace App\Models;

use App\MyClass\MyLog;
use App\MyClass\Utility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Articoli extends Model
{
    use HasFactory;

    protected $table = 'articoli';

    protected $fillable = [
        'id',
        'codice',
        'descrizione',
        'pellame',
        'colore',
        'taglia',
        'image',
        'attivo',
        'prezzo'         
    ];

    static function GetList()
    {
        return Articoli::all();
    }

    static function GetListFiltri($dati)
    {
        return Articoli::all();
    }

    static function ArticoliCreate($data)
    {
        $result = [];
        try {                          
            $insert = [
                'codice' => $data->codice,
                'descrizione' => $data->descrizione,
                'pellame' => $data->pellame,
                'colore' => $data->colore,
                'taglia' => $data->taglia,
                'prezzo' => str_replace(',','.',$data->prezzo)                 
            ];            
            $result['dati'] = Articoli::create($insert);
            if( $data->hasFile('photo') ) {
                $path = $data->file('photo')->storeAs('image','art'.$result['dati']->id.'.'.$data->photo->extension());
                Articoli::where('id',$result['dati']->id)->update(
                    [
                        'image' => $path                    
                    ]);
            }
            $result['error'] = 'false';
            $result['message'] = 'Articolo Registrato Correttamente';                        
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }    
        return $result;
    }

    static function ArticoloUpdate($data,$id)
    {
        $result = [];              
        try {                                     
            $upd = [
                'codice' => $data->codice,
                'descrizione' => $data->descrizione,
                'pellame' => $data->pellame,
                'colore' => $data->colore,
                'taglia' => $data->taglia,
                'prezzo' => str_replace(',','.',$data->prezzo),
                'attivo' => ($data->attivo == 'on') ? 1 : 0,  
            ];
            if( $data->hasFile('photo') ) {
                $path = $data->file('photo')->storeAs('image','art'.$id.'.'.$data->photo->extension());
                $upd['image'] = $path;                    
            }
            Articoli::where('id',$id)->update($upd);           
            $result['error'] = 'false';
            $result['message'] = 'Articolo Aggiornato Correttamente';                        
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }    
        return $result;
    }

    static function ArticoloDelete($id)
    {
        $result = [];
        try {
            $articolo = Articoli::where('id',$id)->first();
            Utility::deleteIMG($articolo->image);
            Articoli::where('id',$id)->delete();            
            $result['message'] = 'Cliente Eliminato Correttamente';
            $result['error'] = 'false';
        } catch (\Throwable $th) {
            MyLog::WriteLog($th->getMessage(),'0');
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
        }
        return $result;
    }

    static function Show($id)
    {
        return Articoli::where('id',$id)->first();
    }
}
