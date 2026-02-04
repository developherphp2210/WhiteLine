<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <title>Report Coupon - Dettagliato</title>
  <style>
    @page {
      margin: 3.5mm;
    }
    .boxheader {
            float: left;
            width: 50%;            
        }
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 12px;
      color: #333;         
    }    
    .align-right {
        text-align: end;
    }

    .align-center {
        text-align: center;
    }
    table {        
      width: 100%;
      height: auto;      
    }
    .titolo{
        font-weight: bold;
    }
    .info{
        font-size: 8px;
    }
    td {        
        height: 62.5mm;
        padding: 2mm;
        vertical-align: top;
        /* border: 1px solid #ccc; */
        /* padding: 6px; */
        text-align: left;
        width: 33.33%;
    }
    th {
      background: #f1f5f9;
      border: 1px solid #ccc;
      padding: 6px;
      text-align: left;
    }    
    .qr img {
            width: 28mm;
        }   
  </style>  
</head>
<body>  
    <table class="table" >        
        <tbody> 
            @php                
                $count = 1;
            @endphp
            @foreach($dati as $dato)                                                  
                @if($count==1)
                    <tr>                         
                @endif                    
                    <td class="qr">
                        <div style="width: 90%;">
                            <div class="boxheader">                                
                                <img src="{{ config('dompdf.image_path').$dato['logo'] }}" style="width: 80px;height:60px" >                                
                            </div>
                            <div class="boxheader">
                                <div>{{$dato['imp']->rigo5}}</div>
                                <div>{{$dato['imp']->rigo6}}</div>
                            </div>
                            
                        </div>
                        <div style="clear:both;"></div>
                        <div class="center">
                            <img src="data:image/png;base64,{{$dato['qrcode']}}">
                        </div>
                        <div class="titolo">{{$dato['dati']->descrizione}}</div>
                        <div class="info">{{$dato['dati']->pellame}}</div>
                        <div class="info">{{$dato['dati']->colore}}</div>
                        <div class="info">{{$dato['dati']->taglia}}</div>
                    </td>                    
                @if($count==6)                    
                </tr>        
                @endif
                @php
                    if($count == 6){
                        $count = 1;

                    }else{
                        $count++;
                    }
                @endphp
            @endforeach            
            @if($count==2)
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                </tr>
            @endif
            @if($count==3)
                <td></td>
                <td></td>
                <td></td>
                <td></td>                
                </tr>
            @endif
            @if($count==4)
                <td></td>
                <td></td>
                <td></td>
                </tr>
            @endif
            @if($count==5)
                <td></td>
                <td></td>
                </tr>
            @endif
            @if($count==6)
                <td></td>
                </tr>
            @endif           
        </tbody>
    </table>    
</body>
</html>