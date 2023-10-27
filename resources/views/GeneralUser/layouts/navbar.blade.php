<header id="header" class="d-flex align-items-center">
    <div class="container d-flex align-items-center justify-content-between">

        {{-- <a href="index.html" class="logo"><img src="{{asset('images/logo.png')}}" alt="">HMIF ITERA</a> --}}
        <a class="navbar-brand" href="{{ url('/') }}" style="font-weight:bold;">
            <img src="{{ asset('images/logo.png') }}" alt="" width="64" height="64">
            HMIF ITERA
        </a>
        <nav id="navbar" class="navbar">
            <ul>
                <li><a class="nav-link scrollto" href="{{ url('/') }}">Beranda</a></li>
                <li class="dropdown"><a href="#"><span>Tentang HMIF</span> <i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="{{ url('tentang') }}">Tentang</a></li>
                        <li><a href="{{ url('kabinet') }}">Kabinet</a></li>
                    </ul>
                </li>
                <li class="dropdown"><a href="#"><span>Berita Terbaru</span> <i
                            class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="{{ url('article') }}">Artikel</a></li>
                        <li><a href="{{ url('career') }}">Pekerjaan</a></li>
                        <li><a href="{{ url('beasiswa') }}">Beasiswa</a></li>
                        <li><a href="{{ url('magang-hmif') }}">Magang Staf HMIF</a></li>
                    </ul>
                </li>
                <li><a class="nav-link scrollto" href="#footer">Kontak</a></li>
            </ul>
            <i class="bi-list mobile-nav-toggle"></i>
        </nav><!-- .navbar -->

    </div>
</header><!-- End Header -->

{{-- <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="{{asset('images/logo.png')}}" alt="" width="64" height="64">
            HMIF ITERA
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" aria-current="page" href="#home">Beranda</a>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Tentang HMIF
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item" href="#">Profile Club Internal</a></li>
                        <li><a class="dropdown-item" href="#">Struktur Pengurusan</a></li>
                        <li><a class="dropdown-item" href="#">Visi Misi</a></li>
                        <li><a class="dropdown-item" href="#">Sejarah</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Berita Terbaru
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item" href="{{url('article')}}">Artikel</a></li>
                        <li><a class="dropdown-item" href="{{url('beasiswa')}}">Beasiswa</a></li>
                        <li><a class="dropdown-item" href="{{url('career')}}">Karir</a></li>
                    </ul>
                </li>
                <a class="nav-link" href="#contact">Kontak</a>
            </div>
        </div>
    </div>
</nav> --}}
