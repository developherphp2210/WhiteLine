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
                                <img src="{{ asset('/images/profile-big-cover.jpg')}}" class="rounded-top-3 w-100" alt="profile-cover">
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
                                </div>

                                <ul class="nav nav-tabs profile-tabs border-0 justify-content-center gap-2" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a href="{{ url('/account/1/'.session('user')->id)}}" class="nav-link rounded-0 fs-16 border-0 p-0 bg-transparent text-body ">Profilo</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a href="{{ url('/account/2/'.session('user')->id)}}" class="nav-link rounded-0 fs-16 border-0 p-0 bg-transparent text-body active">Cambio Password</a>
                                    </li>                                    
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xxl-12 col-xxxl-12">
                            <div class="card bg-white border border-white rounded-10 p-20 mb-4">
                                <form action="{{ url('/cambiopassword/'.session('user')->id)}}" id="registryform" method="post">
                                    {{csrf_field()}}
                                    <div class="row">
                                        <div class="col-12 col-xxl-6">
                                            <label for="psw">Nuova Password</label>
                                            <div class="form-group" id="password-show-hide">
                                                <div class="password-wrapper position-relative password-container">
                                                    <input type="password" id="inputPassword" name="newpassword" class="form-control text-secondary password" placeholder="Inserisci la nuova Password *">
                                                    <i style="color: #A9A9C8; font-size: 22px; right: 15px;" class="ri-eye-off-line password-toggle-icon translate-middle-y top-50 position-absolute cursor text-secondary" aria-hidden="true"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-xxl-6">
                                            <label for="psw">Conferma Password</label>
                                            <div class="form-group" id="password-show-hide">
                                                <div class="password-wrapper position-relative password-container">
                                                    <input type="password" id="inputPassword2" class="form-control text-secondary password" placeholder="Conferma la nuova Password *">
                                                    <i style="color: #A9A9C8; font-size: 22px; right: 15px;" class="ri-eye-off-line password-toggle-icon translate-middle-y top-50 position-absolute cursor text-secondary" aria-hidden="true"></i>
                                                </div>
                                            </div>
                                        </div>                                    
                                    </div>
                                    <div class="row mt-4">
                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-outline-border-color-70 text-secondary fw-normal fs-16 hover-bg" id="cambioPsw">Conferma</button>
                                        </div>
                                    </div>
                                </form>    
                            </div>
                        </div>
                    </div>
</div>