<div class="main-content-container overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
                        <h3 class="mb-0">Scheda Articolo</h3>                        
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                                <h3 class="mb-20">Informazioni</h3>
                                <form action="/articoloupdate/{{$dati['dati']->id}}" method="post" enctype="multipart/form-data">
                                    {{csrf_field()}} 
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="card mb-4 mb-xl-0">
                                                        <div class="card-header">Immagine Articolo</div>
                                                        <div class="card-body text-center">                        
                                                            <!-- Profile picture image-->
                                                            <img class="img-account-profile mb-2" name="photo" id="imgaccount" src="{{asset('storage/'.$dati['dati']->image)}}" alt="" />
                                                            <!-- Profile picture help block-->
                                                            <div class="small font-italic text-muted mb-4">JPG or PNG no larger than 5 MB</div>
                                                            <!-- Profile picture upload button-->
                                                            <input class="form-control" type="file" name="photo" accept="image/*" id="uploadFile">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <div class="mb-20">
                                                                <label class="label fs-16 mb-2">Codice</label>                                                
                                                                <input type="text" class="form-control" name="codice" value="{{$dati['dati']->codice}}" id="codice" placeholder="Codice Cliente">                                                                                                    
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12">
                                                            <div class="mb-20">
                                                                <label class="label fs-16 mb-2">Descrizione</label>                                                
                                                                <input type="text" class="form-control" name="descrizione" value="{{$dati['dati']->descrizione}}" id="descrizione" placeholder="Ragione Sociale">                                                                                                    
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>                                        
                                        <div class="col-lg-4">
                                            <div class="mb-20">
                                                <label for="pellame">Pellame</label>
                                                <input type="text" class="form-control" id="pellame" name="pellame" value="{{$dati['dati']->pellame}}">                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-20">
                                                <label for="colore">Colore</label>
                                                <input type="text" class="form-control" id="colore" name="colore" value="{{$dati['dati']->colore}}">                                               
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-20">
                                                <label for="taglia">Taglia</label>
                                                <input type="text" class="form-control" id="taglia" name="taglia" value="{{$dati['dati']->taglia}}">               
                                            </div>
                                        </div>                                        
                                        
                                        <div class="col-lg-12">
                                            <div class="d-flex gap-2 justify-content-end">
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