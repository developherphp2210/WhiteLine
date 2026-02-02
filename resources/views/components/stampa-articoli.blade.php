<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        <h3 class="mb-0">Stampa Articoli</h3>                        
    </div>                                                
    <form action="{{ url('/generastampa')}}" method="post">
        {{csrf_field()}}
        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
        <div class="row mt-2">
            <div class="col-lg-4 p-2">
                <label for="filtro">Filtri di Stampa</label>
                <select name="filtri" id="filtro" class="form-select form-control">
                    <option value="1">Tutti gli Articoli</option>                
                </select>
            </div>            
        </div>
        <div class="row mt-4">
            <div class="col-lx-12">
                <div class="d-flex justify-content-end">
                    <button class="btn btn-success" type="submit">Genera la Stampa</button>
                </div>
            </div>
        </div>
        </div>
    </form>
</div>