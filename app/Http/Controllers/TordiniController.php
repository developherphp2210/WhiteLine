<?php

namespace App\Http\Controllers;

use App\Models\Clienti;
use App\Models\Tordini;
use Illuminate\Http\Request;

class TordiniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dati['dati'] = Tordini::GetListAll();
        $title['titolo'] = 'Lista Ordini';
        $title['index'] = 22;                
        return view('listaordini')->with(['title' => $title,'index' => '22','dati' => $dati]);
    }

    public function indexNew()
    {
        $dati['clienti'] = Clienti::GetList();
        $title['titolo'] = 'Nuovo Ordine';
        $title['index'] = 21;                
        return view('nuovoordine')->with(['title' => $title,'index' => '21','dati' => $dati]);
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
