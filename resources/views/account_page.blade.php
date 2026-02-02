<x-Header :$title></x-Header>
<x-Preloader></x-Preloader>
<x-Navbar :$index></x-Navbar>
<!-- Start Main Content Area -->
        <div class="container-fluid">
            <div class="main-content d-flex flex-column">
            <x-Sidenav></x-Sidenav>
            @if($dati['page'] == '1')
                <x-AccountPage :$dati></x-AccountPage>
            @else
                <x-CambioPassword></x-CambioPassword>
            @endif
            <x-Footerarea></x-Footerarea>
            </div>
        </div>
<x-Footer></x-Footer>