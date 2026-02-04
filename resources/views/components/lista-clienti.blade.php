<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Lista Utenti</h3>

    </div>

    <div class="card bg-white rounded-10 border border-white mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
            <div class="table-src-form position-relative m-0">

            </div>

            <a href="javascript:void(0)" class="text-primary fs-16 text-decoration-none" data-bs-toggle="modal" data-bs-target="#InserisciDati">+ Aggiungi Cliente</a>
        </div>

        <div class="default-table-area mx-minus-1 table-contact-list">
            <div class="table-responsive">
                <table class="table align-middle" id="lista">
                    <thead>
                        <tr>
                            <th scope="col" class="fw-medium">Codice</th>
                            <th scope="col" class="fw-medium">Ragione Sociale</th>
                            <th scope="col" class="fw-medium">Referente</th>
                            <th scope="col" class="fw-medium">Email</th>
                            <th scope="col" class="fw-medium">Città</th>
                            <th scope="col" class="fw-medium">Telefono</th>
                            <th scope="col" class="fw-medium">P. IVA</th>                            
                            <th scope="col" class="fw-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dati['dati'] as $cliente)
                        <tr>
                            <td class="text-body">#{{$cliente->codice}}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('/storage/'.$cliente->image)}}" class="rounded-circle" style="width: 35px; height: 35px;" alt="user15">
                                    </div>
                                    <div class="flex-grow-1 ms-12">
                                        <h4 class="fw-medium fs-16 mb-0">{{$cliente->ragione_sociale}}</h4>
                                    </div>
                                </div>
                            </td>
                            <td class="text-body">{{$cliente->nominativo}}</td>
                            <td class="text-body">{{$cliente->email}}</td>
                            <td class="text-body">{{$cliente->citta}}</td>
                            <td class="text-secondary">{{$cliente->cellulare}}</td>                            
                            <td class="text-body">{{$cliente->piva}}</td>
                            <td>
                                <div class="d-flex justify-content-end" style="gap: 12px;">
                                    <a href="{{ url('/schedacliente/'.$cliente->id)}}">
                                        <button class="bg-transparent p-0 border-0 hover-text-success" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Scheda Utente">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                        </button>
                                    </a>
                                    <a onclick="return confirm(`Sei sicuro di voler cancellare l'Utente {{$cliente->ragione_sociale}} ? `)" href="{{ url('/clientedelete/'.$cliente->id)}}">
                                        <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Elimina">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                        </button>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#lista').DataTable({
            "lengthMenu": [25, 50, 100],
            "menu": false,
            "searching": false,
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
<!-- Modal -->
<div class="modal fade" id="InserisciDati" tabindex="-1" aria-labelledby="InserisciDatiLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="InserisciDatiLabel">Aggiungi nuovo Cliente</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('/clienteinsert')}}" method="post">
                {{csrf_field()}}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-xl-6">
                            <label for="ragionesociale">Ragione Sociale *</label>
                            <input type="text" class="form-control" maxlength="50" required id="ragionesociale" name="ragione_sociale" placeholder="Campo Obbligatorio">
                        </div>
                        <div class="col-12 col-xl-6">
                            <label for="nominativo">Nominativo</label>
                            <input type="text" class="form-control" maxlength="50" required id="nominativo" name="nominativo" >
                        </div>                        
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <label for="indirizzo">Indirizzo</label>
                            <input type="text" class="form-control" maxlength="60" id="indirizzo" name="indirizzo">
                        </div>
                    </div>
                    <div class="row mt-xl-2">
                        <div class="col-12 col-xl-2 mt-2 mt-xl-0">
                            <label for="cap">Cap</label>
                            <input type="text" class="form-control" id="cap" maxlength="5" name="cap">
                        </div>
                        <div class="col-12 col-xl-8 mt-2 mt-xl-0">
                            <label for="citta">Città</label>
                            <input type="text" class="form-control" id="citta" maxlength="50" name="citta">
                        </div>
                        <div class="col-12 col-xl-2 mt-2 mt-xl-0">
                            <label for="prov">Prov.</label>
                            <input type="text" class="form-control" maxlength="2" id="prov" name="prov">
                        </div>
                    </div>
                    <div class="row mt-xl-2">
                        <div class="col-12 col-xl-4">
                            <label for="cellulare">Cellulare</label>
                            <input type="text" class="form-control" maxlength="15" id="cellulare" name="cellulare">
                        </div>
                        <div class="col-12 col-xl-4 mt-2 mt-xl-0">
                            <label for="email">Indirizzo Email *</label>
                            <input type="text" class="form-control" id="email" name="email" required placeholder="Campo Obbligatorio">
                        </div>
                        <div class="col-12 col-xl-4 mt-2 mt-xl-0">
                            <label for="piva">Partita IVA</label>
                            <input type="text" class="form-control" id="piva" name="piva" >
                        </div>
                    </div>
                    <div class="row mt-xl-2">
                        <label for="type">Tipologia Cliente</label>
                        <select class="form-select form-control" name="type" id="type">
                            <option value="1">PELLETTERIA</option>
                            <option value="2">CALZATURE</option>
                            <option value="3">ABBIGLIAMENTO</option>
                            <option value="4">ALTRO</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Memorizza</button>
                </div>
            </form>
        </div>
    </div>
</div>