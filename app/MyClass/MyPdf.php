<?php
namespace App\MyClass;

use App\Models\Cordine;
use App\Models\Fidelity;
use App\Models\Impostazioni;
use App\Models\Indirizzi;
use App\Models\Pordine;
use App\Models\Sordine;
use App\Models\Tordine;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Picqer\Barcode\BarcodeGeneratorPNG;

class MyPdf {

    static function Create(string $ViewName,array $data,string $nome)
    {             
        $pdf = Pdf::loadView($ViewName,$data);
        $pdf = (new self)->CounterPage($pdf);                
        $pdf->save(storage_path().'/app/public/pdf/'.$nome.'.pdf');        
        return $pdf;
    }

    private function CounterPage($pdf)
    {
        $pdf->render();
            // Parameters
        $x          = 505;
        $y          = 820;
        $text       = "Pagina {PAGE_NUM} di {PAGE_COUNT}";     
        $font       = $pdf->getFontMetrics()->get_font('Helvetica', 'normal');   
        $size       = 10;    
        $color      = array(0,0,0);
        $word_space = 0.0;
        $char_space = 0.0;
        $angle      = 0.0;
        $pdf->getCanvas()->page_text(
                $x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle
        );
        return $pdf;
    }

    static function CreatePrinterOrder($id,$type)
    {
        $order = Tordine::GetOrderHeader($id);
        $myorder = [
             'setting' => Impostazioni::GetList(),
             'header' => $order,
             'user' => User::Show($order->user_id),            
             'address' => ($order->id_indirizzo != '0') ? Indirizzi::Show($order->id_indirizzo) : [],
             'body' => Cordine::GetOrderBody($id),
             'payment' => Pordine::Show($id),
             'shipping' => Sordine::Show($id),
        ];        
        switch ($type) {
            case '1':
                $generator = new BarcodeGeneratorPNG();                
                $barcode = base64_encode($generator->getBarcode(session('fidelity')['tessera'], $generator::TYPE_CODE_128));
                $myorder['barcode'] = $barcode;                 
                $pdf = (new self)->Create('pdf.tessera',$myorder,'fidelity');
                $name = 'TesseraFidelity';
                break;  
            case '2':
                $pdf = (new self)->Create('pdf.order',$myorder,'ordine'.$order->id); 
                $name = 'Ordine'.$order->id;
                break;                          
        }                            
        return $pdf->download($name.'.pdf');
    }
        
    static function CreateTesseraFidelity($userid)
    {        
        $user = User::Show($userid);
        $myorder = [
            'user' => $user
        ];        
        $generator = new BarcodeGeneratorPNG();                
        $barcode = base64_encode($generator->getBarcode($user->tessera, $generator::TYPE_CODE_128));
        $myorder['barcode'] = $barcode;                 
        $pdf = (new self)->Create('pdf.tessera',$myorder,'fidelity');
        return $pdf->download();
    }
    
}