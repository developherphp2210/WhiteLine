<?php

namespace App\Models;

use App\MyClass\MyLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Impostazioni extends Model
{
    use HasFactory;

    protected $table = 'impostazioni';

    protected $fillable = [
        'id',
        'contatore',
        'rigo1',
        'rigo2',
        'rigo3',
        'rigo4',
        'rigo5',
        'rigo6',
        'logo'
    ];

    static function GetImp($id)
    {
        return Impostazioni::where('id',$id)->first();
    }

    static function ImpostazioniUpdate($data,$id)
    {
        $result = [];              
        try {                                     
            $upd = [
                'contatore' => $data->contatore,
                'rigo1' => $data->rigo1,
                'rigo2' => $data->rigo2,
                'rigo3' => $data->rigo3,
                'rigo4' => $data->rigo4,
                'rigo5' => $data->rigo5,
                'rigo6' => $data->rigo6
            ];
            if( $data->hasFile('photo') ) {
                $file = $data->file('photo');
                $ext = $data->photo->extension();
                $file->move(
                    public_path('images'), // cartella
                    'logoetichetta.'.$ext              // nome file
                );
                // $path = $data->file('photo')->storeAs('images','logoetichetta.'.$data->photo->extension());
                $upd['logo'] = 'images/logoetichetta.'.$ext;
            }
            if($data->hasFile('impart')){                
                $path = $data->file('impart')->storeAs('csv', 'articoli.csv');
                $open = fopen(storage_path() .'/app/public/'. $path, "r");                
                while ( ($articoli = fgetcsv($open, 0, "|")) !== FALSE ) {
                    Articoli::ArticoliCreateImport($articoli);
                };
            }
            if($data->hasFile('impcli')){                
                $path = $data->file('impcli')->storeAs('csv', 'clienti.csv');
                $open = fopen(storage_path() .'/app/public/'. $path, "r");                
                while ( ($clienti = fgetcsv($open, 0, "|")) !== FALSE ) {
                    Clienti::ClienteCreateImport($clienti);
                };
            }            
            Impostazioni::where('id',$id)->update($upd);
            $result['error'] = 'false';
            $result['message'] = 'Impostazioni Aggiornate Correttamente';                        
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }    
        return $result;
    }

    static function IncrementaContatore(string $id)
    {
        Impostazioni::where('id',$id)->increment('contatore');
        return Impostazioni::where('id',$id)->select('contatore')->first()['contatore'];
    }
    
}
