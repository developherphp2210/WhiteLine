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
        'rigo6'
    ];

    static function GetImp($id)
    {
        return Impostazioni::where('id',$id)->first();
    }

    static function ImpostazioniUpdate($data,$id)
    {
        $result = [];              
        try {                                     
            Impostazioni::where('id',$id)->update([
                'contatore' => $data->contatore,
                'rigo1' => $data->rigo1,
                'rigo2' => $data->rigo2,
                'rigo3' => $data->rigo3,
                'rigo4' => $data->rigo4,
                'rigo5' => $data->rigo5,
                'rigo6' => $data->rigo6
            ]);            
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
