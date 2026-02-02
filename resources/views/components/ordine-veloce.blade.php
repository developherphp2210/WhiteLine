<div id="reader" style="width:300px;"></div>
<input type="hidden" name="user_id" id="user_id" value="{{session('user')->id}}">
<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Ordine FAST</h3>
        <div class="d-flex justify-content-center mt-3">
            <button class="btn btn-success" onclick="rileva_qrcode()">LEGGI QRCODE</button>
        </div>
    </div>
    <form action="{{ url('/associaOrdine')}}" method="post" id="formOrdine">
        {{csrf_field()}} 
        <div class="row">
            <div class="col-lg-8">
                <div class="card bg-white rounded-10 border border-white mb-4 pb-20">
                    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center p-20">
                        <h3>Il tuo Ordine</h3>
                        <h3><input type="text" class="form-control form-control-sm" required readonly id="descCli" placeholder="Nominativo Cliente" aria-label="RNominativo Cliente" aria-describedby="button-addon2"></h3>
                        <input id="idCli" type="hidden" name="cliente" required>
                    </div>
                    <div class="default-table-area mx-minus-1 table-product-list">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col" class="fw-medium">ID</th>
                                        <th scope="col" class="fw-medium">Prodotto</th>
                                        <th scope="col" class="fw-medium">Quantità</th>
                                        <th scope="col" class="fw-medium">Prezzo</th>
                                        <th scope="col" class="fw-medium text-start">Totale</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="bodyList">
                                    @php
                                    $totale = 0;
                                    @endphp
                                    @foreach($dati['dati'] as $dato)
                                    <tr>
                                        <td class="text-body">{{$dato->articolo_id}}</td>
                                        <td class="text-body">
                                            <div class="d-flex align-items-center">
                                                <a href="{{ url('/schedaarticolo/'.$dato->articolo_id)}}" class="flex-shrink-0">
                                                    <img src="{{ asset('storage/'.$dato->image)}}" style="width: 50px; height: 50px;" class="rounded-circle" alt="product6">
                                                </a>
                                                <div class="flex-grow-1 ms-12">
                                                    <a href="/schedaarticolo/{{$dato->articolo_id}}" class="fs-16 text-secondary text-decoration-none hover-text fw-medium">{{$dato->descrizione}}</a>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-body">
                                            <a title="Diminuisci Quantita" href="javascript:void(0)" onclick="DiminuisciQt({{$dato->id}})">
                                                <div class="btn btn-items btn-items-decrease">-</div></a>
                                            <span id="qt{{$dato->id}}">{{$dato->quantita}}</span>
                                            <a title="Aumenta Quantita" href="javascript:void(0)" onclick="AumentaQt({{$dato->id}})">
                                                <div class="btn btn-items btn-items-increase">+</div></a>
                                        </td>
                                        <td class="text-body">€ {{number_format($dato->prezzo, 2, "," , ".")}}</td>
                                        <td class="text-body text-start" id="totale{{$dato->id}}">€ {{number_format(($dato->prezzo * $dato->quantita), 2, "," , ".")}}</td>
                                        <td><a onclick="return confirm('Sei sicuro di voler cancellare il rigo selezionato ? ')" href="{{ url('/rigotmpdelete/'.$dato->id)}}" title="Elimina Rigo">
                                                <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Elimina">
                                                    <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                </button>
                                            </a>
                                        </td>
                                    </tr>
                                    @php
                                    $totale = $totale + ($dato->prezzo * $dato->quantita);
                                    @endphp
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card bg-white rounded-10 border border-white mb-4">
                    <h3 class="p-20">Riepilogo Ordine</h3>
                    <div class="default-table-area mx-minus-1 table-order-summary">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col" class="fw-medium">Descrizione</th>
                                        <th scope="col" class="fw-medium">Prezzi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-body">Grand Totale :</td>
                                        <td class="text-body" id="grtot">€ {{number_format($totale, 2, "," , ".")}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-body">Sconti :</td>
                                        <td class="text-body" id="sct"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Subtotale :</td>
                                        <td class="text-body" id="sbt">€ {{number_format($totale, 2, "," , ".")}}</td>
                                    </tr>
                                    <tr class="last-child-border-none">
                                        <td class="text-secondary">Totale :</td>
                                        <td class="text-body" id="totale">€ {{number_format($totale, 2, "," , ".")}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="p-4 mt-4">
                        <div class="row">                            
                            <div class="col-12 col-lg-4 p-2">
                                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#RicercaClienti">Associa Cliente</button>
                            </div>
                            <div class="col-12 col-lg-4 p-2">
                                <button type="button" class="btn btn-success" onclick="confermaOrdine()">Conferma Ordine</button>
                            </div>
                            <div class="col-12 col-lg-4 p-2">
                                <a href="{{ url('/deltmporder')}}" onclick="return confirm('Sei sicuro di voler cancellare il seguente Ordine FAST ? ')"><button class="btn btn-danger" type="button">Cancella Ordine</button></a>
                            </div>                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="RicercaClienti" tabindex="-1" aria-labelledby="RicercaClientiLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="RicercaClientiLabel">Ricerca Clienti</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-striped" id="lista">
                    <thead>
                        <tr>
                            <th>Ragione Sociale</th>
                            <th>Citta</th>
                            <th>Partita Iva</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dati['clienti'] as $cliente)
                        <tr>
                            <td>{{$cliente->ragione_sociale}}</td>
                            <td>{{$cliente->citta}}</td>
                            <td>{{$cliente->piva}}</td>
                            <td><button class="btn" onclick="confermaCli('{{$cliente->id}}','{{$cliente->ragione_sociale}}')"><span class="material-symbols-outlined">done</span></button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#lista').DataTable({
                "lengthMenu": [5, 15, 25],
                "menu": false,
                "ordering": false,
                "language": {
                    "search": "Ricerca:",
                    "lengthMenu": "_MENU_",
                    "paginate": {
                        "first": "Prima",
                        "last": "Ultima",
                        "next": "Prossima",
                        "previous": "Precedente"
                    },
                    "infoFiltered": "(filtro su _MAX_ Clienti totali)",
                    "emptyTable": "Nessun Cliente trovato",
                    "info": "Mostra da _START_ a _END_ su _TOTAL_ Clienti",
                    "infoEmpty": "Mostra 0 di 0 su 0 Clienti",
                }
            });
        });
    </script>
</div>