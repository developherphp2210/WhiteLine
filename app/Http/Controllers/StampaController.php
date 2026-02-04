<?php

namespace App\Http\Controllers;

use App\Models\Articoli;
use App\Models\Impostazioni;
use App\MyClass\MyPdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;

class StampaController extends Controller
{
    public function stampaArticoli(Request $request)
    {
        $articoli = Articoli::GetListFiltri($request);
        $lista = [];
        $imp = Impostazioni::GetImp(1);
        foreach($articoli as $articolo)
        {
            $qrCode = base64_encode(
                QrCode::size(100)->generate('codiceId='.$articolo->id.'&descrizione='.$articolo->descrizione),        
            );
            $logo = $imp->logo;
            $dati = [
                'qrcode' => $qrCode,
                'dati' => $articolo,
                'imp' => $imp,
                'logo' => $logo
            ];
            $lista[] = $dati;
        }              
        $pdf = MyPdf::Create('pdf.etichette',$lista,'1');
        return $pdf->download('Etichette.pdf');
    }
}
