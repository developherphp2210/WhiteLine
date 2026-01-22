<x-Header :$title></x-Header>
<x-Preloader></x-Preloader>
<x-Navbar :$index></x-Navbar>
<!-- Start Main Content Area -->
        <div class="container-fluid">
            <div class="main-content d-flex flex-column">
            <x-Sidenav></x-Sidenav>
            <x-SchedaArticolo :$dati></x-SchedaArticolo>
            <x-Footerarea></x-Footerarea>
            </div>
        </div>
<x-Footer></x-Footer>