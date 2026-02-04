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
        'attivo',
        'descrizione',
        'rifinizione',
        'colore',
        'taglia',            
        'specie',
        'stagione',
        'barcode',
        'image'     
    ];

    static function GetList()
    {
        return Articoli::all();
    }

    static function GetListFiltri($dati)
    {
        return Articoli::all();
    }

    static function ArticoliCreateImport($data)
    {
        $result = [];
        try {                          
            $insert = [                
                'descrizione' => $data[0],
                'rifinizione' => $data[3],
                'colore' => $data[1],
                'taglia' => $data[2],
                'specie' => $data[4],
                'stagione' => $data[5],
                'barcode' => $data[6],                 
            ];            
            $result['dati'] = Articoli::create($insert);            
            $result['error'] = 'false';
            $result['message'] = 'Articolo Registrato Correttamente';                        
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }    
        return $result;
    }

    static function ArticoliCreate($data)
    {
        $result = [];
        try {                          
            $insert = [                
                'descrizione' => $data->descrizione,
                'rifinizione' => $data->rifinizione,
                'colore' => $data->colore,
                'taglia' => $data->taglia,
                'specie' => $data->specie,
                'stagione' => $data->stagione,
                'barcode' => $data->barcode,                 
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
                'descrizione' => $data->descrizione,
                'rifinizione' => $data->rifinizione,
                'colore' => $data->colore,
                'taglia' => $data->taglia,
                'specie' => $data->specie,
                'stagione' => $data->stagione,
                'barcode' => $data->barcode,    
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
