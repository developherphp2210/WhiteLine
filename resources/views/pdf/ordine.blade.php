    <style>
        .boxheader {
            float: left;
            width: 50%;            
        }
        .boximage{
            float: left;                   
        }
        .boxheaderR {
            float: right;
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
            <div style="clear:both;"></div>            
            <div class="boximage">
                <img src="{{ config('dompdf.image_path').$dati['logo'] }}" style="width: 100%;height:100px" >                                
            </div>
            <div class="boxheaderR">            
                <h3>{{$dati['imp']->rigo1}}</h2>        
                <p style="font-size: small;">{{$dati['imp']->rigo2}}<br>{{$dati['imp']->rigo3}}<br>{{$dati['imp']->rigo4}} </p>
            </div>
            <div style="clear:both;"></div>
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
                </tr>
            </thead>
            <tbody>
                @foreach($dati['corpo'] as $body)
                <tr>
                    <td class="rigo">{{$body->descrizione}}</td>                    
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>    
</div>