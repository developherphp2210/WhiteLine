<?php

namespace App\Http\Controllers;

use App\Models\Clienti;
use App\Models\Cordini;
use App\Models\Tmporder;
use App\Models\Tordini;
use Illuminate\Http\Request;

class TordiniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dati['dati'] = (session('user')->type == 0) ? Tordini::GetListAll() : Tordini::GetListUser(session('user')->id); 
        $title['titolo'] = 'Lista Ordini';
        $title['index'] = 22;                
        return view('listaordini')->with(['title' => $title,'index' => '22','dati' => $dati]);
    }

    public function indexNew()
    {
        $dati['clienti'] = (session('user')->type == 0) ? Clienti::GetList() : Clienti::GetListUser(session('user')->id);
        $title['titolo'] = 'Nuovo Ordine';
        $title['index'] = 21;                
        return view('nuovoordine')->with(['title' => $title,'index' => '21','dati' => $dati]);
    }

    public function fast_order()
    {
        $dati['dati'] = Tmporder::GetList(session('user')->id);
        $dati['clienti'] = (session('user')->type == 0) ? Clienti::GetList() : Clienti::GetListUser(session('user')->id);
        $title['titolo'] = 'Ordine Veloce';
        $title['index'] = 2;                
        return view('fastordine')->with(['title' => $title,'index' => '2','dati' => $dati]);
    }

    public function AumentaTmp(Request $request)
    {
        $result = [];            
        try{            
            $result['status'] = '200';
            $result['result'] = 'true';            
            $result['items'] = Tmporder::Aumenta($request->rigo_id);
            $result['totrigo'] = Tmporder::Totrigo($request->rigo_id);
            $result['totali'] = Tmporder::Totali($request->user_id);
        } catch (\Throwable $th){
            $result['status'] = '400';
            $result['result'] = 'false';
            $result['error'] = $th->getMessage();
        }           
        return $result;
    }

    public function DiminuisciTmp(Request $request)
    {
        $result = [];            
        try{            
            $result['status'] = '200';
            $result['result'] = 'true';            
            $result['items'] = Tmporder::Diminuisci($request->rigo_id);
            $result['totrigo'] = Tmporder::Totrigo($request->rigo_id);
            $result['totali'] = Tmporder::Totali($request->user_id);
        } catch (\Throwable $th){
            $result['status'] = '400';
            $result['result'] = 'false';
            $result['error'] = $th->getMessage();
        }           
        return $result;
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    public function associa(Request $request)
    {
        $tmp = Tordini::Associa(session('user')->id,$request);
        $result['title'] = 'Aggiornamento Ordine';        
        $result['message'] = $tmp['message'];
        $result['error'] = $tmp['error'];
        session()->flash('result',$result);
        return redirect()->back();
    }

    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $dati['clienti'] = (session('user')->type == 0) ? Clienti::GetList() : Clienti::GetListUser(session('user')->id);
        $dati['testata'] = Tordini::GetOrdineId($id);
        $dati['corpo'] = Cordini::GetCorpoId($id);
        $title['titolo'] = 'Ordine n° '.$dati['testata']->numero;
        $title['index'] = 22;                
        return view('schedaordine')->with(['title' => $title,'index' => '22','dati' => $dati]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tmp = Tordini::OrdineUpdate($request,$id);                
        $result['title'] = 'Aggiornamento Ordine';        
        $result['message'] = $tmp['message'];
        $result['error'] = $tmp['error'];
        session()->flash('result',$result);
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tmp = Tordini::OrdineDelete($id);
        $result['title'] = 'Aggiornamento Ordine';        
        $result['message'] = $tmp['message'];
        $result['error'] = $tmp['error'];
        session()->flash('result',$result);
        return redirect()->back();
    }

    public function destroyTmp(string $id)
    {        
        $tmp = Tmporder::TmpDelete($id);                
        $result['title'] = 'Aggiornamento Ordine';        
        $result['message'] = $tmp['message'];
        $result['error'] = $tmp['error'];
        session()->flash('result',$result);
        return redirect()->back();
    }

    public function destryOrderTmp()
    {
        $tmp = Tmporder::DeleteOrderTmp(session('user')->id);                
        $result['title'] = 'Aggiornamento Ordine';        
        $result['message'] = $tmp['message'];
        $result['error'] = $tmp['error'];
        session()->flash('result',$result);
        return redirect()->back();
    }
}
