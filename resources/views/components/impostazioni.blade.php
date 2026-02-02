<div class="row">
    <form action="{{ url('/impostazioniupdate/1')}}" method="post">
        {{csrf_field()}} 
        <div class="col-lg-12">
            <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                <div class="row">
                    <div class="col-lg-6">
                        <label for="rigo1">Rigo 1</label>
                        <input type="text" class="form-control" id="rigo1" name="rigo1" value="{{$dati['dati']->rigo1}}">
                    </div>
                    <div class="col-lg-6">
                        <label for="rigo2">Rigo 2</label>
                        <input type="text" name="rigo2" id="rigo2" class="form-control" value="{{$dati['dati']->rigo2}}">
                    </div>
                    <div class="col-lg-6">
                        <label for="rigo3">Rigo 3</label>
                        <input type="text" class="form-control" id="rigo3" name="rigo3" value="{{$dati['dati']->rigo3}}">
                    </div>
                    <div class="col-lg-6">
                        <label for="rigo4">Rigo 4</label>
                        <input type="text" class="form-control" id="rigo4" name="rigo4" value="{{$dati['dati']->rigo4}}">
                    </div>
                    <div class="col-lg-6">
                        <label for="rigo5">Rigo 5</label>
                        <input type="text" name="rigo5" id="rigo5" class="form-control" value="{{$dati['dati']->rigo5}}">
                    </div>
                    <div class="col-lg-6">
                        <label for="rigo6">Rigo 6</label>
                        <input type="text" class="form-control" id="rigo6" name="rigo6" value="{{$dati['dati']->rigo6}}">
                    </div>
                    <div class="col-lg-4">
                        <label for="contatore">Contatore Ordini</label>
                        <input type="text" class="form-control" id="contatore" name="contatore" value="{{$dati['dati']->contatore}}">
                    </div>
                    <div class="col-lg-12 mt-lg-4">
                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary fw-normal text-white">Aggiorna</button>                                                
                        </div>
                    </div>
                </div>
            </div>        
        </div>
    </form>
</div>