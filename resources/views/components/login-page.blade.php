<div class="container-fluid">
            <div class="main-content d-flex flex-column p-0">
                <div class="m-lg-auto my-auto w-930 py-4">
                    <div class="card bg-white border rounded-10 border-white py-100 px-130">
                        <div class="p-md-5 p-4 p-lg-0">
                            <div class="text-center mb-4">
                                <h3 class="fs-26 fw-medium" style="margin-bottom: 6px;">Accedi</h3>                                
                            </div>
                            @if($errors->any())
                                @foreach($errors->all() as $error)
                                <div class="alert alert-danger" id="alert" role="alert">
                                  {{$error}}
                                </div>
                                @endforeach              
                            @endif
                            <form novalidate action="{{ url('/dologin')}}" method="post">
                            {{csrf_field()}}
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Indirizzo Email</label>
                                    <div class="form-floating">
                                        <input type="email" name="email" class="form-control" id="floatingInput1" placeholder="Inserisci il tuo indirizzo Email *">
                                        <label for="floatingInput1">Inserisci il tuo indirizzo Email *</label>
                                    </div>
                                </div>
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Password</label>
                                    <div class="form-group" id="password-show-hide">
                                        <div class="password-wrapper position-relative password-container">
                                            <input type="password" name="password" class="form-control text-secondary password" placeholder="Inserisci la tua Password *">
                                            <i style="color: #A9A9C8; font-size: 22px; right: 15px;" class="ri-eye-off-line password-toggle-icon translate-middle-y top-50 position-absolute cursor text-secondary" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-20">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                            <label class="form-check-label fs-16" for="flexCheckDefault">
                                                Ricordami
                                            </label>
                                        </div>
                                        <a href="{{ url('/recupera_password')}}" class="fs-16 text-primary fw-normal text-decoration-none">Hai dimenticato la Password?</a>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <button type="submit" class="btn btn-primary fw-normal text-white w-100" style="padding-top: 18px; padding-bottom: 18px;">Accedi</button>
                                </div>

                                <div class="position-relative text-center z-1 mb-12">
                                    <span class="fs-16 bg-white px-4 text-secondary card d-inline-block border-0"></span>
                                    <span class="d-block border-bottom border-2 position-absolute w-100 z-n1" style="top: 13px;"></span>
                                </div>
                                
                            </form> 
                        </div>
                    </div>
                </div>
            </div>
        </div>