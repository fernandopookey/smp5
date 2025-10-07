<div class="py-2 bg-primary">
    <div class="container">
        <div class="row no-gutters d-flex align-items-start align-items-center px-3 px-md-0">
            <div class="col-lg-12 d-block">
                <div class="row d-flex">
                    <div class="col-md-5 pr-4 d-flex topper align-items-center">
                        <div class="icon bg-fifth mr-2 d-flex justify-content-center align-items-center"><span
                                class="icon-map"></span></div>
                        <span class="text">Desa Hila, Jln. Lektotoi</span>
                    </div>
                    <div class="col-md pr-4 d-flex topper align-items-center">
                        <div class="icon bg-secondary mr-2 d-flex justify-content-center align-items-center"><span
                                class="icon-paper-plane"></span></div>
                        <span class="text">smpnegeri5ppterselatan@gmail.com</span>
                    </div>
                    <div class="col-md pr-4 d-flex topper align-items-center">
                        <div class="icon bg-tertiary mr-2 d-flex justify-content-center align-items-center"><span
                                class="icon-phone2"></span></div>
                        <span class="text">085387669515</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark ftco_navbar ftco-navbar-light" id="ftco-navbar">
    <div class="container d-flex align-items-center">
        <a class="navbar-brand" href="{{ route('user-home') }}">SMP5</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
            aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="oi oi-menu"></span> Menu
        </button>
        <div class="collapse navbar-collapse" id="ftco-nav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item {{ Route::is('user-home') ? 'active' : '' }}"><a href="{{ route('user-home') }}"
                        class="nav-link pl-0">Beranda</a></li>
                <!-- Dropdown -->
                <li
                    class="nav-item dropdown 
                    {{ in_array(Route::currentRouteName(), ['user-visi-misi', 'user-school-history']) ? 'active' : '' }}">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Profil Sekolah
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item {{ Route::currentRouteName() == 'user-visi-misi' ? 'active' : '' }}"
                                href="{{ route('user-visi-misi') }}">
                                Visi & Misi
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ Route::currentRouteName() == 'user-school-history' ? 'active' : '' }}"
                                href="{{ route('user-school-history') }}">
                                Sejarah Sekolah
                            </a>
                        </li>
                    </ul>
                </li>
                <li
                    class="nav-item dropdown 
                    {{ in_array(Route::currentRouteName(), ['user-teacher', 'user-school-history']) ? 'active' : '' }}">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Civitas Akademik
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item {{ Route::currentRouteName() == 'user-teacher' ? 'active' : '' }}"
                                href="{{ route('user-teacher') }}">
                                Guru
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item {{ Route::is('user-article') ? 'active' : '' }}"><a
                        href="{{ route('user-article') }}" class="nav-link">Artikel</a></li>
                <li class="nav-item"><a href="{{ route('user-gallery') }}" class="nav-link">Galeri</a></li>
                {{-- <li class="nav-item"><a href="contact.html" class="nav-link">Kontak</a></li> --}}
            </ul>
        </div>
    </div>
</nav>
<!-- END nav -->
