<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
    <h3 class="mb-0">Inserimento Ordine Nuovo</h3>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <div class="row">
                <div class="col-lg-2">
                    <label for="numero">Numero Ordine</label>
                    <input type="text" class="form-control" id="numero" name="numero">
                </div>
                <div class="col-lg-2">
                    <label for="data">Data Ordine</label>
                    <input type="date" name="data_ordine" id="data" class="form-control">
                </div>
                <div class="col-lg-8">
                    <label for="des">Descrizione</label>
                    <input type="text" class="form-control" id="des" name="descrizione">
                </div>
                <div class="col-lg-8 mt-lg-4">
                    <label for="cliente">Cliente</label>
                    <div class="input-group mb-3">
                      <input type="text" class="form-control" id="descCli" placeholder="Nominativo Cliente" aria-label="RNominativo Cliente" aria-describedby="button-addon2">
                      <button class="btn btn-outline-secondary" type="button" id="button-addon2" data-bs-toggle="modal" data-bs-target="#RicercaClienti"><span class="material-symbols-outlined">search</span></button>
                      <input id="idCli" type="hidden" name="cliente">
                    </div>
                </div>
                <div class="col-lg-12 mt-lg-4">
                    <label for="note">Note Libere</label>
                    <textarea name="note" class="form-control" id=""></textarea>
                </div>
                <div class="col-lg-12 mt-lg-4">
                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary fw-normal text-white">Crea Nuovo Ordine</button>                                                
                    </div>
                </div>
            </div>
        </div>        
    </div>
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