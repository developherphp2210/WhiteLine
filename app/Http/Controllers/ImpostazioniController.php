<?php

namespace App\Http\Controllers;

use App\Models\Impostazioni;
use Illuminate\Http\Request;

class ImpostazioniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dati['dati'] = Impostazioni::GetImp(1);       
        $title['titolo'] = 'Pagina Impostazioni';
        $title['index'] = 0;                
        return view('impostazioni')->with(['title' => $title,'index' => '0','dati' => $dati]);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
        $tmp = Impostazioni::ImpostazioniUpdate($request,$id);                
        $result['title'] = 'Aggiornamento Impostazioni';        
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
        //
    }
}
