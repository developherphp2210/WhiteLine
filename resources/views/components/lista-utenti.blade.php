<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Lista Utenti</h3>

    </div>

    <div class="card bg-white rounded-10 border border-white mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
            <div class="table-src-form position-relative m-0">

            </div>

            <a href="javascript:void(0)" class="text-primary fs-16 text-decoration-none" data-bs-toggle="modal" data-bs-target="#InserisciDati">+ Aggiungi Utente</a>
        </div>

        <div class="default-table-area mx-minus-1 table-contact-list">
            <div class="table-responsive">
                <table class="table align-middle" id="lista">
                    <thead>
                        <tr>
                            <th scope="col" class="fw-medium">ID</th>
                            <th scope="col" class="fw-medium">Nominativo</th>
                            <th scope="col" class="fw-medium">Email</th>
                            <th scope="col" class="fw-medium">Città</th>
                            <th scope="col" class="fw-medium">Telefono</th>
                            <th scope="col" class="fw-medium">Num. Ordini</th>
                            <th scope="col" class="fw-medium">Profilo</th>
                            <th scope="col" class="fw-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dati['dati'] as $user)
                        <tr>
                            <td class="text-body">#{{$user->id}}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('/images/user15.jpg')}}" class="rounded-circle" style="width: 35px; height: 35px;" alt="user15">
                                    </div>
                                    <div class="flex-grow-1 ms-12">
                                        <h4 class="fw-medium fs-16 mb-0">{{$user->nome.' '.$user->cognome}}</h4>
                                    </div>
                                </div>
                            </td>
                            <td class="text-body">{{$user->email}}</td>
                            <td class="text-body">{{$user->citta}}</td>
                            <td class="text-secondary">{{$user->cellulare}}</td>
                            <td class="text-body">6</td>
                            <td class="text-body">{{($user->type == '0') ? 'Amministratore' : 'Commerciale'}}</td>
                            <td>
                                <div class="d-flex justify-content-end" style="gap: 12px;">
                                    <a href="{{ url('/schedautente/'.$user->id)}}">
                                        <button class="bg-transparent p-0 border-0 hover-text-success" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Scheda Utente">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                        </button>
                                    </a>
                                    <a onclick="return confirm(`Sei sicuro di voler cancellare l'Utente {{$user->cognome}} ? `)" href="{{ url('/userdelete/'.$user->id)}}">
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
            "lengthMenu": [5, 15, 25],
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
                "infoFiltered": "(filtro su _MAX_ Utenti totali)",
                "emptyTable": "Nessun Utente trovato",
                "info": "Mostra da _START_ a _END_ su _TOTAL_ Utenti",
                "infoEmpty": "Mostra 0 di 0 su 0 Utenti",
            }
        });
    });
</script>
<!-- Modal -->
<div class="modal fade" id="InserisciDati" tabindex="-1" aria-labelledby="InserisciDatiLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="InserisciDatiLabel">Aggiungi nuovo Utente</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('/userinsert')}}" method="post">
                {{csrf_field()}}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-xl-6">
                            <label for="nome">Nome *</label>
                            <input type="text" class="form-control" maxlength="50" required id="nome" name="nome" placeholder="Campo Obbligatorio">
                        </div>
                        <div class="col-12 col-xl-6 mt-2 mt-xl-0">
                            <label for="cognome">Cognome *</label>
                            <input type="text" class="form-control" id="cognome" maxlength="50" required name="cognome" placeholder="Campo Obbligatorio">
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
                            <input type="text" class="form-control" id="email" required name="email" placeholder="Campo Obbligatorio">
                        </div>
                        <div class="col-12 col-xl-4 mt-2 mt-xl-0">
                            <label for="type">Profilo</label>
                            <select class="form-select form-control" name="type" id="type">
                                <option value="0">Amministratore</option>
                                <option value="1" selected>Commerciale</option>
                            </select>
                            <!-- <input type="text" class="form-control" id="email"  name="email" placeholder="Campo Obbligatorio"> -->
                        </div>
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