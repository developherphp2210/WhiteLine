<div class="main-content-container overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
                        <h3 class="mb-0">Il tuo Profilo</h3>

                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb align-items-center mb-0 lh-1">
                                <li class="breadcrumb-item">
                                    <a href="index.html" class="d-flex align-items-center text-decoration-none">
                                        <i class="ri-home-8-line fs-15 text-primary me-1"></i>
                                        <span class="text-body fs-14 hover">Dashboard</span>
                                    </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <span>Profile</span>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <span class="text-secondary">User Profile</span>
                                </li>
                            </ol>
                        </nav>
                    </div>

                    <div class="social-profile">
                        <div class="card border-0 bg-white rounded-10 mb-4">
                            <div class="position-relative">
                                <img src="../../../images/profile-big-cover.jpg" class="rounded-top-3 w-100" alt="profile-cover">
                                <div class="position-absolute z-1" style="bottom: 20px; right: 20px;">
                                    <!-- <button class="btn btn-primary text-white fs-16 fw-normal hover rounded-1" style="padding: 14px 26px;">
                                        Edit Cover Photo
                                    </button> -->
                                </div>
                            </div>
                            <div class="card border-0 rounded-10 p-20 pb-0 rounded-top-0 profile-info" style="background-color: transparent !important;">
                                <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
                                    <div class="d-flex align-items-end">
                                        <div class="flex-shrink-0 position-relative">
                                            <div class="avatar-upload">
                                                <div class="avatar-edit" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Image Size (190x190)">
                                                    <input type='file' id="imageUpload" accept=".png, .jpg, .jpeg" />
                                                    <label for="imageUpload"></label>
                                                </div>
                                                <div class="avatar-preview">
                                                    <div id="imagePreview" style="background-image: url(https://angular.hibootstrap.com/daxa/images/profile.jpg);"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-20 mb-45">
                                            <h3 class="mb-1">{{session('user')->nome.' '.session('user')->cognome}}</h3>
                                            <span class="fs-16">{{session('user')->email}}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-sm-4">
                                        <button class="btn btn-outline-border-color-70 text-secondary fw-normal fs-16 hover-bg" data-bs-toggle="modal" data-bs-target="#ModificaDati" style="padding: 12px 15px;">Modifica i dati</button>
                                    </div>
                                </div>

                                <ul class="nav nav-tabs profile-tabs border-0 justify-content-center gap-2" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a href="/account/1/{{session('user')->id}}" class="nav-link rounded-0 fs-16 border-0 p-0 bg-transparent text-body active">Profilo</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a href="/account/2/{{session('user')->id}}" class="nav-link rounded-0 fs-16 border-0 p-0 bg-transparent text-body">Cambio Password</a>
                                    </li>                                    
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xxl-3 col-xxxl-12">
                            <div class="card bg-white border border-white rounded-10 p-20 mb-4">
                                <h3 class="mb-20">Il Tuo Profilo</h3>

                                <div class="d-flex align-items-center mb-3">
                                    <div class="flex-shrink-0">
                                        <img src="assets/images/profile.jpg" class="rounded-circle" style="width: 75px;" alt="profile">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h3 class="fs-18" style="margin-bottom: 2px;">{{session('user')->nome.' '.session('user')->cognome}}</h3>
                                        <span class="fs-16">{{session('user')->email}}</span>
                                    </div>
                                </div>

                                <h4 class="fw-medium fs-16 mb-2">Dicono di Me</h4>
                                <p class="lh-1-8 fs-16">{{session('user')->note}}</p>
                                <h3 class="mb-2 pb-1">Profili Social</h3>
                                <ul class="p-0 mb-0 list-unstyled d-flex" style="gap: 10px;">
                                    <li>
                                        <a href="https://www.facebook.com/" target="_blank" class="d-inline-block rounded-circle text-decoration-none text-center text-white transition-y fs-16" style="width: 24px; height: 24px; line-height: 24px; background-color: #3a559f;">
                                            <i class="ri-facebook-fill"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.twitter.com/" target="_blank" class="d-inline-block rounded-circle text-decoration-none text-center text-white transition-y fs-16" style="width: 24px; height: 24px; line-height: 24px; background-color: #03a9f4;">
                                            <i class="ri-twitter-x-line"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.linkedin.com/" target="_blank" class="d-inline-block rounded-circle text-decoration-none text-center text-white transition-y fs-16" style="width: 24px; height: 24px; line-height: 24px; background-color: #007ab9;">
                                            <i class="ri-linkedin-fill"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.google.com/" target="_blank" class="d-inline-block rounded-circle text-decoration-none text-center text-white transition-y fs-16" style="width: 24px; height: 24px; line-height: 24px; background-color: #2196f3;">
                                            <i class="ri-mail-line"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <div class="card bg-white border border-white rounded-10 p-20 mb-4">
                                <h3 class="mb-20">Informazioni</h3>
                                <ul class="p-0 mb-0 list-unstyled last-child-none">                                    
                                    <li class="mb-10 fs-16">Nominativo: <span class="text-secondary">{{session('user')->nome.' '.session('user')->cognome}}</span></li>
                                    <li class="mb-10 fs-16">Email: <span class="text-secondary">{{session('user')->email}}</span></li>
                                    <li class="mb-10 fs-16">Ruolo: <span class="text-secondary">{{(session('user')->type == '0') ? 'Amministratore' : 'Commerciale'}}</span></li>
                                    <li class="mb-10 fs-16">Città: <span class="text-secondary">{{session('user')->citta}}</span></li>
                                    <li class="mb-10 fs-16">Data Iscrizione: <span class="text-secondary">{{session('user')->created_at}}</span></li>
                                </ul>
                            </div>

                            <div class="card bg-white border border-white rounded-10 p-20 mb-4">
                                <h3 class="mb-20">Informazioni Addizionali</h3>
                                <ul class="p-0 mb-0 list-unstyled last-child-none">
                                    <li class="mb-10 fs-16">Telefono: <span class="text-secondary">{{session('user')->cellulare}}</span></li>
                                    <li class="mb-10 fs-16">Indirizzo: <span class="text-secondary">{{session('user')->indirizzo}}</span></li>
                                    <li class="mb-10 fs-16">Ordini: <span class="text-secondary"></span></li>
                                    <li class="mb-10 fs-16">Clienti: <span class="text-secondary"></span></li>
                                    <!-- <li class="mb-10 fs-16">Event: <span class="text-secondary">5 events</span></li> -->
                                </ul>
                            </div>
                            
                        </div>
                        <div class="col-xxl-9 col-xxxl-12">
                            <div class="card bg-white rounded-10 border border-white mb-4">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
                                    <h3>I tuoi Ordini</h3>                                    
                                </div>
                                
                                <div class="default-table-area mx-minus-1 table-all-projects">
                                    <div class="table-responsive">
                                        <table class="table align-middle" id="lista">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="fw-medium">ID</th>
                                                    <th scope="col" class="fw-medium">Project Name</th>
                                                    <th scope="col" class="fw-medium">Client</th>
                                                    <th scope="col" class="fw-medium">Start Date</th>
                                                    <th scope="col" class="fw-medium">End Date</th>
                                                    <th scope="col" class="fw-medium">Budget</th>
                                                    <th scope="col" class="fw-medium">Status</th>
                                                    <th scope="col" class="fw-medium">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-body">#951</td> 
                                                    <td class="text-body">Hotel management system</td> 
                                                    <td class="text-secondary">Vaxo Corporation</td> 
                                                    <td class="text-body">15 Nov, 2025</td> 
                                                    <td class="text-body">15 Dec, 2025</td> 
                                                    <td class="text-body">$5,250</td> 
                                                    <td>
                                                        <span class="text-warning bg-warning bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">In Progress</span>
                                                    </td> 
                                                    <td>
                                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                                            <button class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                            </button>
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </div>
                                                    </td> 
                                                </tr>
                                                <tr>
                                                    <td class="text-body">#547</td> 
                                                    <td class="text-body">Product development</td> 
                                                    <td class="text-secondary">Beja Ltd</td> 
                                                    <td class="text-body">14 Nov, 2025</td> 
                                                    <td class="text-body">14 Dec, 2025</td> 
                                                    <td class="text-body">$4,870</td> 
                                                    <td>
                                                        <span class="text-success bg-success bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">Pending</span>
                                                    </td> 
                                                    <td>
                                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                                            <button class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                            </button>
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </div>
                                                    </td> 
                                                </tr>
                                                <tr>
                                                    <td class="text-body">#658</td> 
                                                    <td class="text-body">Python upgrade</td> 
                                                    <td class="text-secondary">Aegis Industries</td> 
                                                    <td class="text-body">13 Nov, 2025</td> 
                                                    <td class="text-body">13 Dec, 2025</td> 
                                                    <td class="text-body">$3,500</td> 
                                                    <td>
                                                        <span class="text-primary bg-primary bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">Completed</span>
                                                    </td> 
                                                    <td>
                                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                                            <button class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                            </button>
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </div>
                                                    </td> 
                                                </tr>
                                                <tr>
                                                    <td class="text-body">#367</td> 
                                                    <td class="text-body">Project monitoring</td> 
                                                    <td class="text-secondary">Affort Solutions</td> 
                                                    <td class="text-body">12 Nov, 2025</td> 
                                                    <td class="text-body">12 Dec, 2025</td> 
                                                    <td class="text-body">$7,550</td> 
                                                    <td>
                                                        <span class="text-danger bg-danger bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">Not Started</span>
                                                    </td> 
                                                    <td>
                                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                                            <button class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                            </button>
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </div>
                                                    </td> 
                                                </tr>
                                                <tr>
                                                    <td class="text-body">#469</td> 
                                                    <td class="text-body">Project alpho</td> 
                                                    <td class="text-secondary">Shawn Kennedy</td> 
                                                    <td class="text-body">11 Nov, 2025</td> 
                                                    <td class="text-body">11 Dec, 2025</td> 
                                                    <td class="text-body">$2,500</td> 
                                                    <td>
                                                        <span class="text-warning bg-warning bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">In Progress</span>
                                                    </td> 
                                                    <td>
                                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                                            <button class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                            </button>
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </div>
                                                    </td> 
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                            
                                </div>
                            </div>

                            <div class="card bg-white rounded-10 border border-white mb-4">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
                                    <h3>I tuoi Clienti</h3>                                    
                                </div>
                                
                                <div class="default-table-area mx-minus-1 table-all-projects">
                                    <div class="table-responsive">
                                        <table class="table align-middle" id="lista2">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="fw-medium">ID</th>
                                                    <th scope="col" class="fw-medium">Project Name</th>
                                                    <th scope="col" class="fw-medium">Client</th>
                                                    <th scope="col" class="fw-medium">Start Date</th>
                                                    <th scope="col" class="fw-medium">End Date</th>
                                                    <th scope="col" class="fw-medium">Budget</th>
                                                    <th scope="col" class="fw-medium">Status</th>
                                                    <th scope="col" class="fw-medium">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-body">#951</td> 
                                                    <td class="text-body">Hotel management system</td> 
                                                    <td class="text-secondary">Vaxo Corporation</td> 
                                                    <td class="text-body">15 Nov, 2025</td> 
                                                    <td class="text-body">15 Dec, 2025</td> 
                                                    <td class="text-body">$5,250</td> 
                                                    <td>
                                                        <span class="text-warning bg-warning bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">In Progress</span>
                                                    </td> 
                                                    <td>
                                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                                            <button class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                            </button>
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </div>
                                                    </td> 
                                                </tr>
                                                <tr>
                                                    <td class="text-body">#547</td> 
                                                    <td class="text-body">Product development</td> 
                                                    <td class="text-secondary">Beja Ltd</td> 
                                                    <td class="text-body">14 Nov, 2025</td> 
                                                    <td class="text-body">14 Dec, 2025</td> 
                                                    <td class="text-body">$4,870</td> 
                                                    <td>
                                                        <span class="text-success bg-success bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">Pending</span>
                                                    </td> 
                                                    <td>
                                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                                            <button class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                            </button>
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </div>
                                                    </td> 
                                                </tr>
                                                <tr>
                                                    <td class="text-body">#658</td> 
                                                    <td class="text-body">Python upgrade</td> 
                                                    <td class="text-secondary">Aegis Industries</td> 
                                                    <td class="text-body">13 Nov, 2025</td> 
                                                    <td class="text-body">13 Dec, 2025</td> 
                                                    <td class="text-body">$3,500</td> 
                                                    <td>
                                                        <span class="text-primary bg-primary bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">Completed</span>
                                                    </td> 
                                                    <td>
                                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                                            <button class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                            </button>
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </div>
                                                    </td> 
                                                </tr>
                                                <tr>
                                                    <td class="text-body">#367</td> 
                                                    <td class="text-body">Project monitoring</td> 
                                                    <td class="text-secondary">Affort Solutions</td> 
                                                    <td class="text-body">12 Nov, 2025</td> 
                                                    <td class="text-body">12 Dec, 2025</td> 
                                                    <td class="text-body">$7,550</td> 
                                                    <td>
                                                        <span class="text-danger bg-danger bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">Not Started</span>
                                                    </td> 
                                                    <td>
                                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                                            <button class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                            </button>
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </div>
                                                    </td> 
                                                </tr>
                                                <tr>
                                                    <td class="text-body">#469</td> 
                                                    <td class="text-body">Project alpho</td> 
                                                    <td class="text-secondary">Shawn Kennedy</td> 
                                                    <td class="text-body">11 Nov, 2025</td> 
                                                    <td class="text-body">11 Dec, 2025</td> 
                                                    <td class="text-body">$2,500</td> 
                                                    <td>
                                                        <span class="text-warning bg-warning bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">In Progress</span>
                                                    </td> 
                                                    <td>
                                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                                            <button class="bg-transparent p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                            </button>
                                                            <button class="bg-transparent p-0 border-0 hover-text-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        </div>
                                                    </td> 
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                        
                                </div>
                            </div>

                            
                        </div>
                    </div>
                </div>

                <script>
    $(document).ready(function() {
        $('#lista').DataTable({
            "lengthMenu": [5,15,25],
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

    $(document).ready(function() {
        $('#lista2').DataTable({
            "lengthMenu": [5,15,25],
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
<div class="modal fade" id="ModificaDati" tabindex="-1" aria-labelledby="ModificaDatiLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="ModificaDatiLabel">Modifica Dati Anagrafici</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/userupdate/{{session('user')->id}}" method="post">
        {{csrf_field()}}
        <div class="modal-body">
            <div class="row">
                <div class="col-12 col-xl-6">
                    <label for="nome">Nome</label>
                    <input type="text" class="form-control" id="nome" value="{{session('user')->nome}}" name="nome">
                </div>
                <input type="hidden" name="email" value="{{session('user')->email}}">
                <div class="col-12 col-xl-6 mt-2 mt-xl-0">
                    <label for="cognome">Cognome</label>
                    <input type="text" class="form-control" id="cognome" maxlength="50" value="{{session('user')->cognome}}" name="cognome">
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12">
                    <label for="indirizzo">Indirizzo</label>
                    <input type="text" class="form-control" maxlength="60" id="indirizzo" value="{{session('user')->indirizzo}}" name="indirizzo">
                </div>                
            </div>
            <div class="row mt-xl-2">
                <div class="col-12 col-xl-2 mt-2 mt-xl-0">
                    <label for="cap">Cap</label>
                    <input type="text" class="form-control" id="cap" maxlength="5" value="{{session('user')->cap}}" name="cap">
                </div>
                <div class="col-12 col-xl-8 mt-2 mt-xl-0">
                    <label for="citta">Città</label>
                    <input type="text" class="form-control" id="citta" maxlength="50" value="{{session('user')->citta}}" name="citta">
                </div>
                <div class="col-12 col-xl-2 mt-2 mt-xl-0">
                    <label for="prov">Prov.</label>
                    <input type="text" class="form-control" maxlength="2" id="prov" value="{{session('user')->prov}}" name="prov">
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12">
                    <label for="cellulare">Cellulare</label>
                    <input type="text" class="form-control" maxlength="15" id="cellulare" value="{{session('user')->cellulare}}" name="cellulare">
                </div>                
            </div>
            <div class="row mt-2">
                <div class="col-12">
                    <label for="note">Dicono di Me</label>
                    <textarea name="note" class="form-control" id="note">{{session('user')->note}}</textarea>                    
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