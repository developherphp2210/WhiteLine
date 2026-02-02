<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Lista Ordini</h3>

    </div>

    <div class="card bg-white rounded-10 border border-white mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
            <div class="table-src-form position-relative m-0">
            </div>            
        </div>

        <div class="default-table-area mx-minus-1 table-contact-list">
            <div class="table-responsive">
                <table class="table align-middle" id="lista">
                    <thead>
                        <tr>
                            <th scope="col" class="fw-medium">Codice</th>
                            <th scope="col" class="fw-medium">Descrizione</th>
                            <th scope="col" class="fw-medium">Data</th>
                            <th scope="col" class="fw-medium">Cliente</th>
                            <th scope="col" class="fw-medium">Utente</th>
                            <th scope="col" class="fw-medium">Totale</th>                            
                            <th scope="col" class="fw-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dati['dati'] as $ordine)
                        <tr>
                            <td class="text-body">#{{$ordine->numero}}</td>
                            <td class="text-body">{{$ordine->descrizione}}</td>
                            <td class="text-body">{{date_format(date_create($ordine->data),'d/m/Y')}}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('/storage/'.$ordine->image)}}" class="rounded-circle" style="width: 35px; height: 35px;" alt="user15">
                                    </div>
                                    <div class="flex-grow-1 ms-12">
                                        <h4 class="fw-medium fs-16 mb-0">{{$ordine->cliente}}</h4>
                                    </div>
                                </div>
                            </td>                                                        
                            <td class="text-secondary">{{$ordine->utente}}</td>                            
                            <td class="text-body">{{number_format($ordine->totale, 2, ",", ".")}}</td>
                            <td>
                                <div class="d-flex justify-content-end" style="gap: 12px;">
                                    <a href="{{ url('/schedaordine/'.$ordine->id)}}">
                                        <button class="bg-transparent p-0 border-0 hover-text-success" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Scheda Ordine">
                                            <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                        </button>
                                    </a>
                                    <a onclick="return confirm(`Sei sicuro di voler cancellare l' Ordine n° {{$ordine->codice}} ? `)" href="{{ url('/ordinedelete/'.$ordine->id)}}">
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
                "infoFiltered": "(filtro su _MAX_ Ordini totali)",
                "emptyTable": "Nessun Ordine trovato",
                "info": "Mostra da _START_ a _END_ su _TOTAL_ Ordini",
                "infoEmpty": "Mostra 0 di 0 su 0 Ordini",
            }
        });
    });
</script>