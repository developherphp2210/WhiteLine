<div class="main-content-container overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
                        <h3 class="mb-0">Scheda Utente {{$dati['user']->nome.' '.$dati['user']->cognome}}</h3>                        
                    </div>

                    <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                        <form action="{{ url('/userupdate/'.$dati['user']->id)}}" method="post" enctype="multipart/form-data">
                            {{csrf_field()}}
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="mb-20">
                                        <label class="label fs-16 mb-2">Nome</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="nome" name="nome" value="{{$dati['user']->nome}}">
                                            <label for="nome">Nome Utente</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-20">
                                        <label class="label fs-16 mb-2">Cognome</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="cognome" name="cognome" value="{{$dati['user']->cognome}}">
                                            <label for="cognome">Cognome Utente</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-20">
                                        <label class="label fs-16 mb-2">Indirizzo Email</label>
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="email" name="email" value="{{$dati['user']->email}}">
                                            <label for="email">Email Utente</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-20">
                                        <label class="label fs-16 mb-2">Indirizzo di Residenza</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="indirizzo" name="indirizzo" value="{{$dati['user']->indirizzo}}">
                                            <label for="indirizzo">Indirizzo Utente</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="mb-20">
                                        <label class="label fs-16 mb-2">Cap</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="cap" name="cap" value="{{$dati['user']->cap}}">
                                            <label for="cap">CAP Utente</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="mb-20">
                                        <label class="label fs-16 mb-2">Città</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="citta" name="citta" value="{{$dati['user']->citta}}">
                                            <label for="citta">Città Utente</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="mb-20">
                                        <label class="label fs-16 mb-2">Prov.</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="prov" name="prov" value="{{$dati['user']->prov}}">
                                            <label for="prov">Provincia Utente</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-20">
                                        <label class="label fs-16 mb-2">Cellulare</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="cellulare" name="cellulare" value="{{$dati['user']->cellulare}}">
                                            <label for="cellulare">Cellulare Utente</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-20">
                                        <label class="label fs-16 mb-2">Profilo</label>
                                        <div class="form-floating">
                                            <select class="form-select form-control" id="type" name="type" aria-label="Floating label select example">                                                
                                                <option {{($dati['user']->type == 0) ? 'selected' : ''}} value="0">Amministratore</option>
                                                <option {{($dati['user']->type == 1) ? 'selected' : ''}} value="1">Commerciale</option>
                                            </select>
                                            <label for="floatingSelect2">Select</label>
                                        </div>
                                    </div>
                                </div>                                
                                <div class="col-lg-6">
                                    <div class="form-group mb-4 only-file-upload" id="file-upload">
                                        <label class="label fs-16 text-secondary">Image</label>
                                        <div class="form-control h-100 text-center position-relative p-4 p-lg-5">
                                            <div class="product-upload">
                                                <label class="file-upload mb-0" style="line-height: 53px;">
                                                    <i class="ri-folder-image-line bg-primary bg-opacity-10 p-2 rounded-1 text-primary"></i>
                                                    <span class="d-block text-body fs-14">Drag and drop an image or <span class="text-primary text-decoration-underline">Browse</span></span>
                                                </label>
                                                <label class="position-absolute top-0 bottom-0 start-0 end-0 cursor" id="upload-container">
                                                    <input class="form__file bottom-0" id="upload-files" type="file" multiple="multiple">
                                                </label>
                                            </div>
                                        </div>
                                        <div id="files-list-container"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary fw-normal text-white">Aggiorna Dati</button>                                        
                                    </div>
                                </div>
                            </div>
                        </form> 
                    </div>
                </div>