<div class="main-content-container overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
                        <h3 class="mb-0">Scheda Articolo</h3>                        
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                                <h3 class="mb-20">Informazioni</h3>
                                <form action="{{ url('/articoloupdate/'.$dati['dati']->id)}}" method="post" enctype="multipart/form-data">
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
                                                        <div class="col-lg-10">
                                                            <div class="mb-20">
                                                                <label class="label fs-16 mb-2">Descrizione</label>                                                
                                                                <input type="text" class="form-control" name="descrizione" value="{{$dati['dati']->descrizione}}" id="descrizione" placeholder="Ragione Sociale">                                                                                                    
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2">
                                                            <div class="d-flex justify-content-end">                                                                
                                                                <div class="form-check mb-0">
                                                                    <input class="form-check-input" type="checkbox" name="attivo" {{($dati['dati']->attivo == '1') ? 'checked' : ''}}  id="active">
                                                                    <label class="form-check-label">Attivo</label>
                                                                </div>   
                                                                
                                                            </div>
                                                        </div>                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>                                        
                                        <div class="col-lg-4">
                                            <div class="mb-20">
                                                <label for="rifinizione">Rifinizione</label>
                                                <input type="text" class="form-control" id="rifinizione" name="rifinizione" value="{{$dati['dati']->rifinizione}}">                                                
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
                                        <div class="col-lg-4">
                                            <div class="mb-20">
                                                <label for="specie">Specie</label>
                                                <input type="text" class="form-control" id="specie" name="specie" value="{{$dati['dati']->specie}}">                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-20">
                                                <label for="stagione">Stagione</label>
                                                <input type="text" class="form-control" id="stagione" name="stagione" value="{{$dati['dati']->stagione}}">                                               
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-20">
                                                <label for="barcode">Barcode</label>
                                                <input type="text" class="form-control" id="barcode" name="barcode" value="{{$dati['dati']->barcode}}">               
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
                                <h3 class="mb-20">QRCODE</h3>
                                <div class="d-flex justify-content-center">
                                    <div class="w-1 h-1">
                                        {!! $dati['qrcode'] !!}
                                    </div>                                
                                </div>                                
                            </div>
                        </div>
                    </div>
                </div>