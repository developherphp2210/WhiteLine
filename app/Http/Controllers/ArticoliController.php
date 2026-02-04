<?php

namespace App\Http\Controllers;

use App\Models\Articoli;
use App\Models\Tmporder;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ArticoliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dati['dati'] = Articoli::GetList();
        $title['titolo'] = 'Lista Articoli';
        $title['index'] = 12;                
        return view('listaarticoli')->with(['title' => $title,'index' => '12','dati' => $dati]);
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
        $tmp = Articoli::ArticoliCreate($request);                
        $result['title'] = 'Aggiornamento Anagrafica';        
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
        $dati['dati'] = Articoli::Show($id); 
        $dati['qrcode'] = QrCode::size(200)->generate('codiceId='.$dati['dati']->id.'&descrizione='.$dati['dati']->descrizione);       
        $title['titolo'] = 'Scheda Articolo';
        $title['index'] = 12;                
        return view('schedaarticolo')->with(['title' => $title,'index' => '12','dati' => $dati]);
    }

    public function stampa()
    {
        $title['titolo'] = 'Stampa Articoli';
        $title['index'] = 30;                
        return view('stampaarticoli')->with(['title' => $title,'index' => '30']);
    }


    public function showID(Request $request)
    {
        $result = [];            
        try{            
            $result['status'] = '200';
            $result['result'] = 'true';
            $result['items'] = Articoli::Show($request['articolo_id']);
            $result['tmpOrder'] = Tmporder::AddOrderId($request); 
            // $result['totali'] = Tmporder::Totali($request['user_id']);                       
        } catch (\Throwable $th){
            $result['status'] = '400';
            $result['result'] = 'false';
            $result['error'] = $th->getMessage();
        }           
        return $result;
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
        $tmp = Articoli::ArticoloUpdate($request,$id);                
        $result['title'] = 'Aggiornamento Anagrafica';        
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
        $tmp = Articoli::ArticoloDelete($id);                
        $result['title'] = 'Aggiornamento Anagrafica';        
        $result['message'] = $tmp['message'];
        $result['error'] = $tmp['error'];
        session()->flash('result',$result);
        return redirect()->back();
    }
}
