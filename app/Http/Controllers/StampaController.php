<?php

namespace App\Http\Controllers;

use App\Models\Articoli;
use App\MyClass\MyPdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;

class StampaController extends Controller
{
    public function stampaArticoli(Request $request)
    {
        $articoli = Articoli::GetListFiltri($request);
        $lista = [];
        foreach($articoli as $articolo)
        {
            $qrCode = base64_encode(
                QrCode::size(200)->generate('codiceId='.$articolo->id.'&descrizione='.$articolo->descrizione),        
            );
            $dati = [
                'qrcode' => $qrCode,
                'dati' => $articolo
            ];
            $lista[] = $dati;
        }        
        $pdf = MyPdf::Create('pdf.etichette',$lista,'1');
        return $pdf->download('Etichette.pdf');
    }
}
