<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">    
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>White Line Ordine n° {{$testata->numero}}</title>
    <style>
        .boxheader {
            float: left;
            width: 50%;            
        }
        .header {
            width: 100%;
            margin-bottom: 7px;
        }
        .box {
            height: 20px;
            width: 80%;
            font-size: medium;            
            color: white;
            padding: 4px;
            background-color: rgb(9, 6, 153);
        }
        table {
            width: 100%;            
        }
        .rigo {
            border-left: 1px solid black;
            border-bottom: 1px solid gray;
        }        
        .price {
            text-align: right;            
        }
        .totalprice {
            text-align: right;
            background-color: rgb(230, 230, 230);
            border-left: 1px solid black;
            border-bottom: 1px solid gray; 
            border-right: 1px solid black;
        }
        .qt {
            text-align: center;
        }
        .tablehead {
            background-color: rgb(9, 6, 153);
            height: 20px;
            font-size: medium;            
            color: white;
        }
        .subtotal {
            width: 75%;
            margin-left: 25%;
        }
        .subtotal_1 {
            text-align: left;
            width: 50%;
        }
        body { 
            counter-increment: pageplus1, page; 
            counter-reset: pageplus1 1; 
        }
        #footer {
            position: fixed;
            left: 20px;
            bottom: 0;
            text-align: center;
        }
        #footer .page:after {
            content: counter(page);
        }
        #footer .pageplus1:after {
            content: counter(pageplus1);
        }
        
    </style>
</head>
<body>
<div style="height: 100%;">
    <div style="width: 100%;">
        <div class="boxheader">
            <h3>{{$imp->rigo1}}</h2>        
            <p style="font-size: small;">{{$imp->rigo2}}<br>{{$imp->rigo3}}<br>{{$imp->rigo4}} <strong>{{$imp->rigo5}}</strong></p>
        </div>
        <div class="boxheader" style="text-align: right;">
            <h1>Ordine N° #{{$testata->numero}}</h1>
            <h4>del {{date_format(date_create($testata->data_ordine),'d/m/Y')}}</h4>
        </div>
        <div style="clear:both;"></div>
    </div>
    <div style="width: 100%">
        <div class="boxheader">
            <div class="box">
                <span style="margin-left: 4px;">Dati Cliente</span>
            </div>
            <div>
            <p>{{$testata->ragione_sociale}}<br>{{$testata->indirizzo}}<br>{{$testata->cap.' '.$testata->citta.' '.$testata->prov}}</p>
            <p>Tel: {{$testata->cellulare}}<br>E-Mail: {{$testata->email}}</p>
            </div>
        </div>        
        <div style="clear:both;"></div>
    </div>
    <div style="padding: 3px;">
        <table>
            <thead class="tablehead">
                <tr>
                    <th style="width: 65%;">Articolo</th>
                    <th style="width: 5%;">Qt</th>
                    <th style="width: 15%;">Prezzo Unit.</th>                    
                    <th style="width: 15%;">Totale</th>
                </tr>
            </thead>
            <tbody>
                @foreach($corpo as $body)
                <tr>
                    <td class="rigo">{{$body->descrizione}}</td>
                    <td class="qt rigo">{{$body->quantita}}</td>                    
                    <td class="price rigo">€ {{number_format($body->prezzo,2,',','.')}}</td>                    
                    <td class="totalprice">€ {{number_format(($body->prezzo * $body->quantita),2,',','.')}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top: 7px;padding: 3px;">        
        <div class="boxheader price">
            <table class="subtotal">                
                <tbody>
                    <tr>
                        <td class="subtotal_1">Subtotale</td>
                        <td class="price" style="width: 50%;">€ {{number_format($testata->totale,2,',','.')}}</td>                        
                    </tr>
                    <tr>
                        <td class="subtotal_1">Spese di Spedizione</td>
                        <td class="price" style="width: 50%;"></td>                        
                    </tr>
                    <tr>
                        <td class="subtotal_1">Totale</td>
                        <td class="price" style="width: 50%;">€ {{number_format($testata->totale,2,',','.')}}</td>                        
                    </tr>
                </tbody>
            </table>
        </div>
        <div style="clear:both;"></div>
    </div>
</div>
</body>
</html>
