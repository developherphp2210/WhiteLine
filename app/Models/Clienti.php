<?php

namespace App\Models;

use App\MyClass\MyLog;
use App\MyClass\Utility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clienti extends Model
{
    use HasFactory;

    protected $table = 'clienti';

    protected $fillable = [
        'id',
        'codice',
        'ragione_sociale',
        'email',                                                           
        'indirizzo',
        'citta',
        'cap',
        'cellulare',
        'prov',
        'image',
        'note',
        'piva',
        'codfisc',
        'pec',
        'type',
        'nominativo',
        'ruolo'
    ];

    static function GetList()
    {
        return Clienti::all();
    }

    static function GetListUser($user_id)
    {
        return Clienti::where('clienti_comm.user_id',$user_id)
                    ->join('clienti_comm','clienti_comm.cliente_id','=','clienti.id')
                    ->get();
    }

    static function GetMyClientID($id)
    {
        return Clienti::where('id',$id)->first();
    }

    static function ClienteCreateImport($data)
    {
        $result = [];
        try {     
            if ($cliente = Clienti::where('email',$data[5])->orWhere('piva',$data[3])->first()){                
                $cliente->ragione_sociale = $data[2];
                $cliente->nominativo =$data[0].' '.$data[1];                    
                $cliente->note = $data[7];
                $cliente->cellulare = $data[6];
                $cliente->ruolo = $data[4];
                $cliente->save;
                MyLog::WriteLog($data[2].'update','0');         
            }else{
                MyLog::WriteLog($data[2],'0');         
                $result['data'] = Clienti::create([
                    'ragione_sociale' => $data[2],
                    'nominativo' => $data[0].' '.$data[1],
                    'email' => $data[5],                                                                                                   
                    'note' => $data[7],                    
                    'cellulare' => $data[6],
                    'ruolo' => $data[4],                    
                    'piva' => $data[3]
                    ]);                        
                $user = User::GetMyUser($data[8]);
                CliUser::AddUserCli($result['data']->id,$user->id);            
            }
            $result['error'] = 'false';
            $result['message'] = 'Cliente Registrato Correttamente';
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }    
        return $result;
    }

    static function ClienteCreate($data)
    {
        $result = [];
        try {              
            if (Clienti::where('email',$data->email)->orWhere('piva',$data->piva)->first())
            {
                $result['message'] = 'Cliente presente in anagrafica';
                $result['error'] = 'true';
            } else {
                $result['data'] = Clienti::create([
                    'ragione_sociale' => $data->ragione_sociale,
                    'nominativo' => $data->nominativo,
                    'email' => $data->email,                                                           
                    'indirizzo' => $data->indirizzo,
                    'citta' => $data->citta,
                    'cap' => $data->cap,
                    'cellulare' => $data->cellulare,
                    'prov' => $data->prov,                    
                    'note' => $data->note,
                    'piva' => $data->piva,
                    'type' => $data->type                    
                ]);
                $result['error'] = 'false';
                $result['message'] = 'Cliente Registrato Correttamente';
            }
            CliUser::AddUserCli($result['data']->id,session('user')['id']);            
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }    
        return $result;
    }

    static function ClienteUpdate($data,$id)
    {
        $result = [];              
        try {                                     
            $upd = [
                'codice' => $data->codice,
                'ragione_sociale' => $data->ragione_sociale,
                'nominativo' => $data->nominativo,
                'email' => $data->email,                                                           
                'indirizzo' => $data->indirizzo,
                'citta' => $data->citta,
                'cap' => $data->cap,
                'cellulare' => $data->cellulare,
                'prov' => $data->prov,                    
                'note' => $data->note,
                'piva' => $data->piva,
                'codfisc' => $data->codfisc,
                'pec' => $data->pec,
                'type' => $data->type
            ];
            if( $data->hasFile('photo') ) {
                $path = $data->file('photo')->storeAs('image','user'.$id.'.'.$data->photo->extension());
                $upd['image'] = $path;                    
            } 
            Clienti::where('id',$id)->update($upd);            
            $result['error'] = 'false';
            $result['message'] = 'Cliente Aggiornato Correttamente';                        
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }    
        return $result;
    }

    static function ClienteDelete($id)
    {
        $result = [];
        try {
            $User = Clienti::where('id',$id)->first();
            Utility::deleteIMG($User->image);
            Clienti::where('id',$id)->delete();            
            $result['message'] = 'Cliente Eliminato Correttamente';
            $result['error'] = 'false';
        } catch (\Throwable $th) {
            MyLog::WriteLog($th->getMessage(),'0');
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
        }
        return $result;
    }    
}
