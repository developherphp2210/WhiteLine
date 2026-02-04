<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Lista Utenti</h3>

    </div>

    <div class="card bg-white rounded-10 border border-white mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
            <div class="table-src-form position-relative m-0">

            </div>

            <a href="{{ url('/nuovoutente')}}" class="text-primary fs-16 text-decoration-none" data-bs-toggle="modal" data-bs-target="#InserisciDati">+ Aggiungi Articolo</a>
        </div>

        <div class="default-table-area mx-minus-1 table-contact-list">
            <div class="table-responsive">
                <table class="table align-middle" id="lista">
                    <thead>
                        <tr>
                            <th scope="col" class="fw-medium">Codice</th>
                            <th scope="col" class="fw-medium">Descrizione</th>
                            <th scope="col" class="fw-medium">Rifinizione</th>
                            <th scope="col" class="fw-medium">Colore</th>
                            <th scope="col" class="fw-medium">Taglia</th>                            
                            <th scope="col" class="fw-medium">Specie</th>
                            <th scope="col" class="fw-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dati['dati'] as $articolo)
                        <tr>
                            <td class="text-body">#{{$articolo->id}}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <img src="{{ url('/storage/'.$articolo->image)}}" class="rounded-circle" style="width: 35px; height: 35px;" alt="user15">
                                    </div>
                                    <div class="flex-grow-1 ms-12">
                                        <h4 class="fw-medium fs-16 mb-0">{{$articolo->descrizione}}</h4>
                                    </div>
                                </div>
                            </td>
                            <td class="text-body">{{$articolo->rifinizione}}</td>
                            <td class="text-body">{{$articolo->colore}}</td>
                            <td class="text-secondary">{{$articolo->taglia}}</td>                                                        
                            <td class="text-secondary">{{$articolo->specie}}</td>
                            <td>
                                <div class="d-flex justify-content-end" style="gap: 12px;">
                                    <a href="{{ url('/schedaarticolo/'.$articolo->id)}}">
                                        <button class="bg-transparent p-0 border-0 hover-text-success" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Scheda Articolo">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                        </button>
                                    </a>
                                    <a onclick="return confirm(`Sei sicuro di voler cancellare l' Articolo {{$articolo->descrizione}} ? `)" href="{{ url('/articolodelete/'.$articolo->id)}}">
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
                "infoFiltered": "(filtro su _MAX_ Articoli totali)",
                "emptyTable": "Nessun Articolo trovato",
                "info": "Mostra da _START_ a _END_ su _TOTAL_ Articoli",
                "infoEmpty": "Mostra 0 di 0 su 0 Articoli",
            }
        });
    });
</script>
<!-- Modal -->
<div class="modal fade" id="InserisciDati" tabindex="-1" aria-labelledby="InserisciDatiLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="InserisciDatiLabel">Aggiungi nuovo Articolo</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('/articoloinsert')}}" method="post" enctype="multipart/form-data">
                {{csrf_field()}}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-xl-4">
                            <div class="card mb-4 mb-xl-0">
                                <div class="card-header">Immagine Articolo</div>
                                <div class="card-body text-center">

                                    <!-- Profile picture image-->
                                    <img class="img-account-profile mb-2" name="photo" id="imgaccount" alt="" />
                                    <!-- Profile picture help block-->
                                    <div class="small font-italic text-muted mb-4">JPG or PNG no larger than 5 MB</div>
                                    <!-- Profile picture upload button-->
                                    <input class="form-control" type="file" name="photo" accept="image/*" id="uploadFile">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-8">
                            <div class="row">                                
                                <div class="col-12 mt-4">
                                    <label for="descrizione">Descrizione *</label>
                                    <input type="text" class="form-control" maxlength="50" required id="descrizione" name="descrizione" placeholder="Campo Obbligatorio">
                                </div>
                            </div>
                            
                        </div>                        
                    </div>                    
                    <div class="row mt-xl-2">
                        <div class="col-12 col-xl-4 mt-2 mt-xl-0">
                            <label for="pellame">Rifinizione</label>
                            <input type="text" class="form-control" id="pellame" name="pellame">
                        </div>
                        <div class="col-12 col-xl-4 mt-2 mt-xl-0">
                            <label for="colore">Colore</label>
                            <input type="text" class="form-control" id="colore" name="colore">
                        </div>
                        <div class="col-12 col-xl-4 mt-2 mt-xl-0">
                            <label for="taglia">Taglia</label>
                            <input type="text" class="form-control" id="taglia" name="taglia">
                        </div>
                    </div>
                    <div class="row mt-xl-2">
                        <div class="col-12 col-xl-4 mt-2 mt-xl-0">
                            <label for="specie">Specie</label>
                            <input type="text" class="form-control" id="specie" name="specie">
                        </div>
                        <div class="col-12 col-xl-4 mt-2 mt-xl-0">
                            <label for="stagione">Stagione</label>
                            <input type="text" class="form-control" id="stagione" name="stagione">
                        </div>
                        <div class="col-12 col-xl-4 mt-2 mt-xl-0">
                            <label for="barcode">Barcode</label>
                            <input type="text" class="form-control" id="barcode" name="barcode">
                        </div>
                    </div>                      
                </div>
                <div class="modal-footer">                    
                    <button type="submit" class="btn btn-primary">Memorizza</button>
                </div>
            </form>
        </div>
    </div>
</div>