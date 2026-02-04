<?php

namespace App\Models;

use App\Mail\InvioOrdine;
use App\MyClass\MyLog;
use App\MyClass\MyPdf;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Mail;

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
        'totale',
        'note'
    ];

    static function GetListAll()
    {
        return Tordini::selectRaw("t_ordini.numero,t_ordini.id,t_ordini.data_ordine as data,t_ordini.descrizione,t_ordini.totale,concat(users.nome,' ',users.cognome) as utente,clienti.ragione_sociale as cliente,clienti.image")        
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

    static function GetOrdineId($id)
    {
        return Tordini::where('t_ordini.id',$id)
                    ->join('clienti','clienti.id','=','t_ordini.cliente_id')
                    ->selectRaw('t_ordini.id,t_ordini.numero,t_ordini.data_ordine,t_ordini.descrizione,t_ordini.totale,t_ordini.cliente_id,t_ordini.note,clienti.ragione_sociale,clienti.email,clienti.indirizzo,clienti.citta,clienti.cap,clienti.cellulare,clienti.prov')
                    ->first();
    }

    static function Associa($user_id,$dati)
    {
         $result = [];
        try {                          
            $result['dati'] = Tordini::create([
                'numero' => Impostazioni::IncrementaContatore(1),
                'data_ordine' => Date::now(),        
                'user_id' => $user_id,
                'cliente_id' => $dati->cliente,                                
                'note' => $dati->note
            ]);          
            $corpo = Tmporder::GetList($user_id);
            $order_id = $result['dati']->id;
            foreach($corpo as $dato)
            {
                Cordini::create([
                    'articolo_id' => $dato->articolo_id,
                    'ordine_id' => $order_id,                
                    'quantita' => $dato->quantita
                ]);
            }
            Tmporder::DeleteOrderTmp($user_id);
            $imp = Impostazioni::GetImp(1);
            $lista['testata'] = Tordini::GetOrdineId($order_id);
            $lista['corpo'] = Cordini::GetCorpoId($order_id);
            $lista['imp'] = $imp;
            $lista['logo'] = $imp->logo;          
            Mail::to(session('user')->email)->send(new InvioOrdine($lista));
            if ($dati->inviamailcli == 'on'){
                $cli = Clienti::GetMyClientID($dati->cliente);
                Mail::to($cli->email)->send(new InvioOrdine($lista));
            }
            $pdf = MyPdf::Create('pdf.ordine',$lista,'1');
            $pdf->save(storage_path().'/app/public/pdf/ordine'.$lista['testata']->numero.'.pdf');             
            $result['error'] = 'false';
            $result['message'] = 'Ordine Registrato Correttamente';                        
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }    
        return $result;       
    } 

    static function OrdineDelete($id)
    {
        $result = [];
        try {            
            Tordini::where('id',$id)->delete();            
            $result['message'] = 'Ordine Eliminato Correttamente';
            $result['error'] = 'false';
        } catch (\Throwable $th) {
            MyLog::WriteLog($th->getMessage(),'0');
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
        }
        return $result;
    }

    static function OrdineUpdate($dati,$ordine_id)
    {
         $result = [];
        try {                          
            $result['dati'] = Tordini::where('id',$ordine_id)->update([
                'numero' => $dati->numero,
                'data_ordine' => $dati->data_ordine,                
                'cliente_id' => $dati->cliente,                
                'descrizione' => $dati->descrizione,
                'note' => $dati->note
            ]);                                  
            $result['error'] = 'false';
            $result['message'] = 'Ordine Registrato Correttamente';                        
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }    
        return $result;       
    }
}
