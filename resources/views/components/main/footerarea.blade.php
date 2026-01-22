<div class="flex-grow-1"></div>
<!-- Start Footer Area -->
    <footer class="footer-area bg-white text-center rounded-10 rounded-bottom-0">
        <p class="fs-16 text-body">© <span class="text-secondary">WhiteLineSite</span> created by <a href="https://www.softwarehouserionero.it/" target="_blank" class="text-decoration-none text-primary">SoftwareHouse di Latorraca Massimo</a></p>
    </footer>
    @if(session()->has('result'))
        <div class="toast-container position-fixed  bottom-0 end-0 p-3 top-0 end-0">
            <div id="liveToast" class="toast {{(session('result')['error'] == 'true') ? 'text-bg-danger' : 'text-bg-primary'}}" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header {{(session('result')['error'] == 'true') ? 'text-bg-danger' : 'text-bg-primary'}}">
                    <!-- <img src="..." class="rounded me-2" alt="..."> -->
                    <strong class="me-auto">{{session('result')['title']}}</strong>
                    <!-- <small>11 mins ago</small> -->
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    {{session('result')['message']}}
                </div>
            </div>
        </div>
    @endif