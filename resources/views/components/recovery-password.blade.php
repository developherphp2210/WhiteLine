<div class="container-fluid">
            <div class="main-content d-flex flex-column p-0">
                <div class="m-lg-auto my-auto w-930 py-4">
                    <div class="card bg-white border rounded-10 border-white py-100 px-130">
                        <div class="p-md-5 p-4 p-lg-0">
                            <div class="text-center mb-4">
                                <h3 class="fs-26 fw-medium" style="margin-bottom: 6px;">Non Ricordi la tua Password?</h3>
                                <p class="fs-16 text-body lh-1-8 mx-auto" style="max-width: 490px;">Inserisci l'indirizzo email che hai utilizzato al momento dell'iscrizione e ti invieremo le istruzioni per reimpostare la password.</p>
                            </div>
                             @if($errors->any())
                                @foreach($errors->all() as $error)
                                <div class="alert alert-danger" id="alert" role="alert">
                                  {{$error}}
                                </div>
                                @endforeach              
                            @endif
                            <form action="{{ url('/resetpassword')}}" method="get">
                                {{csrf_field()}}
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Indirizzo Email</label>
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="floatingInput12" name="email" placeholder="Il tuo Indirizzo Email *">
                                        <label for="floatingInput12">Il tuo Indirizzo Email *</label>
                                    </div>
                                </div>

                                <div class="mb-20">
                                    <button type="sumbit" class="btn btn-primary fw-normal text-white w-100" style="padding-top: 18px; padding-bottom: 18px;">Invia</button>
                                </div>
                                <a href="{{ url('/index')}}" class="text-decoration-none fs-16 text-primary d-flex align-items-center gap-1 justify-content-center">
                                    <i class="ri-arrow-left-s-line fs-22 position-relative top-2"></i>
                                    <span>Ritorna al Login</span>
                                </a>
                            </form> 
                        </div>
                    </div>
                </div>
            </div>
        </div>