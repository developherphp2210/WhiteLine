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
<div style="height: 100%;">
    <div style="width: 100%;">
        <div class="boxheader">
            <h3>{{$dati['imp']->rigo1}}</h2>        
            <p style="font-size: small;">{{$dati['imp']->rigo2}}<br>{{$dati['imp']->rigo3}}<br>{{$dati['imp']->rigo4}} <strong>{{$dati['imp']->rigo5}}</strong></p>
        </div>
        <div class="boxheader" style="text-align: right;">
            <h1>Ordine N° #{{$dati['testata']->numero}}</h1>
            <h4>del {{date_format(date_create($dati['testata']->data_ordine),'d/m/Y')}}</h4>
        </div>
        <div style="clear:both;"></div>
    </div>
    <div style="width: 100%">
        <div class="boxheader">
            <div class="box">
                <span style="margin-left: 4px;">Dati Cliente</span>
            </div>
            <div>
            <p>{{$dati['testata']->ragione_sociale}}<br>{{$dati['testata']->indirizzo}}<br>{{$dati['testata']->cap.' '.$dati['testata']->citta.' '.$dati['testata']->prov}}</p>
            <p>Tel: {{$dati['testata']->cellulare}}<br>E-Mail: {{$dati['testata']->email}}</p>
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
                @foreach($dati['corpo'] as $body)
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
                        <td class="price" style="width: 50%;">€ {{number_format($dati['testata']->totale,2,',','.')}}</td>                        
                    </tr>
                    <tr>
                        <td class="subtotal_1">Spese di Spedizione</td>
                        <td class="price" style="width: 50%;"></td>                        
                    </tr>
                    <tr>
                        <td class="subtotal_1">Totale</td>
                        <td class="price" style="width: 50%;">€ {{number_format($dati['testata']->totale,2,',','.')}}</td>                        
                    </tr>
                </tbody>
            </table>
        </div>
        <div style="clear:both;"></div>
    </div>
</div>