<div class="main-content-container overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
                        <h3 class="mb-0">Scheda Cliente</h3>                        
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                                <h3 class="mb-20">Informazioni Aziendali</h3>
                                <form action="/clienteupdate/{{$dati['dati']->id}}" method="post" enctype="multipart/form-data">
                                    {{csrf_field()}} 
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Codice</label>                                                
                                                <input type="text" class="form-control" name="codice" value="{{$dati['dati']->codice}}" id="codice" placeholder="Codice Cliente">                                                                                                    
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Ragione Sociale</label>                                                
                                                <input type="text" class="form-control" name="ragione_sociale" value="{{$dati['dati']->ragione_sociale}}" id="ragione_sociale" placeholder="Ragione Sociale">                                                                                                    
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Indirizzo Email</label>                                                
                                                <input type="text" class="form-control" name="email" value="{{$dati['dati']->email}}" id="email" placeholder="Indirizzo Email">                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Partita IVA</label>                                                
                                                <input type="text" class="form-control" name="piva" value="{{$dati['dati']->piva}}" id="piva" placeholder="Partita IVA">                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Codice Fiscale</label>                                                
                                                <input type="text" class="form-control" name="codfisc" value="{{$dati['dati']->codfisc}}" id="codfisc" placeholder="Codice Fiscale">                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-11">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Indirizzo </label>                                                
                                                <input type="text" class="form-control" name="indirizzo" value="{{$dati['dati']->indirizzo}}" id="indirizzo" placeholder="Indirizzo">                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">CAP</label>                                                
                                                <input type="text" class="form-control" name="cap" value="{{$dati['dati']->cap}}" id="cap" placeholder="CAP">                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Città</label>                                                
                                                <input type="text" class="form-control" name="citta" value="{{$dati['dati']->citta}}" id="citta" placeholder="Città">                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Prov.</label>                                                
                                                <input type="text" class="form-control" name="prov" value="{{$dati['dati']->prov}}" id="prov" placeholder="Provincia">                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Cellulare</label>                                                
                                                <input type="text" class="form-control" name="cellulare" value="{{$dati['dati']->cellulare}}" id="cellulare" placeholder="Numero di Cellulare">                                                    
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Informazioni</label>                                                
                                                <textarea class="form-control" name="note" placeholder="Inserisci note Cliente" id="note" style="height: 152px">{{$dati['dati']->note}}</textarea>
                                                    
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-20">
                                                <label class="label fs-16 mb-2">Indirizzo PEC</label>                                                
                                                <input type="text" class="form-control" name="pec" value="{{$dati['dati']->pec}}" id="pec" placeholder="Indirizzo PEC">                                                    
                                            </div>
                                        </div>                                        
                                        <div class="col-lg-12">
                                            <div class="form-group mb-4 only-file-upload" id="file-upload">
                                                <label class="label fs-16">Immagine Cliente</label>
                                                <div class="form-control h-100 text-center position-relative p-4 p-lg-5">
                                                    <div class="product-upload">
                                                        <label class="file-upload mb-0">
                                                            <i class="ri-folder-image-line bg-primary bg-opacity-10 p-2 rounded-1 text-primary"></i>
                                                            <span class="d-block text-body fs-14">Drag and drop an image or <span class="text-primary text-decoration-underline">Browse</span></span>
                                                        </label>
                                                        <label class="position-absolute top-0 bottom-0 start-0 end-0 cursor" id="upload-container">
                                                            <input class="form__file bottom-0" id="upload-files" name="photo" type="file" multiple="multiple">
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
                        <div class="col-lg-4">
                            <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                                <h3 class="mb-20">Privacy Policy</h3>
                                <form>
                                    <div class="mb-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                            <label class="form-check-label fs-16" for="flexCheckDefault">
                                                Allow users to show your email
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault2">
                                            <label class="form-check-label fs-16" for="flexCheckDefault2">
                                                Allow users to show your experiences
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-20">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault3">
                                            <label class="form-check-label fs-16" for="flexCheckDefault3">
                                                Allow users to show your followers
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="label fs-16 mb-2">Select Your Skills</label>
                                        <div class="form-floating">
                                            <select class="form-select form-control" id="floatingSelect12" aria-label="Floating label select example">
                                                <option selected>Select</option>
                                                <option value="1">Leadership</option>
                                                <option value="2">Project Management</option>
                                                <option value="3">Data Analysis</option>
                                                <option value="4">Teamwork</option>
                                                <option value="5">Web Development</option>
                                            </select>
                                            <label for="floatingSelect12">Select</label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>