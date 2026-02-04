<?php

namespace App\Http\Controllers;

use App\Models\Clienti;
use Illuminate\Http\Request;

class ClientiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dati['dati'] = (session('user')->type == '0') ? Clienti::GetList() : Clienti::GetListUser(session('user')->id);        
        $title['titolo'] = 'Lista Clienti';
        $title['index'] = 11;                
        return view('listaclienti')->with(['title' => $title,'index' => '11','dati' => $dati]);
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
        $tmp = Clienti::ClienteCreate($request);                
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
        $dati['dati'] = Clienti::GetMyClientID($id);        
        $title['titolo'] = 'Scheda Cliente';
        $title['index'] = 11;                
        return view('schedacliente')->with(['title' => $title,'index' => '11','dati' => $dati]);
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
        $tmp = Clienti::ClienteUpdate($request,$id);                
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
        $tmp = Clienti::ClienteDelete($id);                
        $result['title'] = 'Aggiornamento Anagrafica';        
        $result['message'] = $tmp['message'];
        $result['error'] = $tmp['error'];
        session()->flash('result',$result);
        return redirect()->back();
    }
}
