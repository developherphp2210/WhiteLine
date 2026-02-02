<!-- Start Sidebar Area -->
        <div class="sidebar-area" id="sidebar-area">
            <div class="logo position-relative d-flex align-items-center justify-content-between">
                <a href="/dashboard" class="d-block text-decoration-none position-relative">
                    <img src="{{ asset('images/logo-icon.png')}}" alt="logo-icon">
                    <span class="logo-text text-secondary fw-semibold">WhiteLine</span>
                </a> 
                <button class="sidebar-burger-menu-close bg-transparent py-3 border-0 opacity-0 z-n1 position-absolute top-50 end-0 translate-middle-y" id="sidebar-burger-menu-close">
                    <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px; transform: rotate(45deg);"></span>
                    <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px; transform: rotate(-45deg);"></span>
                </button>
                <button class="sidebar-burger-menu bg-transparent p-0 border-0" id="sidebar-burger-menu">
                    <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px;"></span>
                    <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px; margin: 6px 0;"></span>
                    <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px;"></span>
                </button>
            </div>

            <aside id="layout-menu" class="layout-menu menu-vertical menu active" data-simplebar>
                <ul class="menu-inner">
                    @if(session('user')->type == '0')
                        <li class="menu-title small text-uppercase">
                            <span class="menu-title-text">Gestione Accessi</span>
                        </li>
                        <li class="menu-item {{( ($index > 50) && ($index < 53) ) ? 'open' : ''}}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle {{( ($index > 50) && ($index < 53) ) ? 'active' : ''}}">
                                <span class="material-symbols-outlined menu-icon">person</span>
                                <span class="title">Utenti</span>
                            </a>
                            <ul class="menu-sub">                                
                                <li class="menu-item">
                                    <a href="{{ url('/lista_utenti')}}" class="menu-link {{($index == '51') ? 'active' : ''}}">
                                        Lista Utenti
                                    </a>
                                </li>                                
                            </ul>
                        </li>
                    @endif
                    <li class="menu-title small text-uppercase">
                        <span class="menu-title-text">MAIN</span>
                    </li>
                    <li class="menu-item {{($index == '1') ? 'open' : ''}}">
                        <a href="{{ url('/dashboard')}}" class="menu-link {{($index == '1') ? 'active' : ''}}">
                            <span class="material-symbols-outlined menu-icon">dashboard</span>
                            <span class="title">DashBoard</span>
                        </a>
                    </li>
                    <li class="menu-item {{($index == '2') ? 'open' : ''}}">
                        <a href="{{ url('/ordine_veloce')}}" class="menu-link {{($index == '2') ? 'active' : ''}}" >
                            <span class="material-symbols-outlined menu-icon">order_play</span>
                            <span class="title">Ordine Fast</span>
                        </a>                        
                    </li>                     

                    <li class="menu-title small text-uppercase">
                        <span class="menu-title-text">Gestionale</span>
                    </li>

                    <li class="menu-item {{( ($index > 10) && ($index < 15) ) ? 'open' : ''}}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle {{( ($index > 10) && ($index < 15) ) ? 'active' : ''}}">
                            <span class="material-symbols-outlined menu-icon">people</span>
                            <span class="title">Anagrafiche</span>
                        </a>
                        <ul class="menu-sub">                                
                            <li class="menu-item">
                                <a href="{{ url('/lista_clienti')}}" class="menu-link {{($index == '11') ? 'active' : ''}}">
                                    Lista Clienti
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ url('/lista_articoli')}}" class="menu-link {{($index == '12') ? 'active' : ''}}">
                                    Lista Articoli
                                </a>
                            </li>                                
                        </ul>
                    </li>

                    <li class="menu-item {{( ($index > 20) && ($index < 25) ) ? 'open' : ''}}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle {{( ($index > 20) && ($index < 25) ) ? 'active' : ''}}">
                            <span class="material-symbols-outlined menu-icon">ballot</span>
                            <span class="title">Ordini</span>
                        </a>
                        <ul class="menu-sub">                                
                            <li class="menu-item">
                                <a href="{{ url('/nuovo_ordine')}}" class="menu-link {{($index == '21') ? 'active' : ''}}">
                                    Nuovo Ordine
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ url('/lista_ordini')}}" class="menu-link {{($index == '22') ? 'active' : ''}}">
                                    Lista Ordini
                                </a>
                            </li>                                
                        </ul>
                    </li>

                    <li class="menu-title small text-uppercase">
                        <span class="menu-title-text">Stampe</span>
                    </li>

                    <li class="menu-item {{($index == '30') ? 'open' : ''}}">
                        <a href="{{ url('/stampa_articoli')}}" class="menu-link {{($index == '30') ? 'active' : ''}}">
                            <span class="material-symbols-outlined menu-icon">print</span>
                            <span class="title">Stampa Articoli</span>
                        </a>
                    </li>

                </ul>
            </aside>
        </div>