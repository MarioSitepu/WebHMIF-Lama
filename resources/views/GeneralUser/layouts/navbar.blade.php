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
