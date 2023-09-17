<footer id="footer" class="footer">
    <div class="container text-center">

        {{-- style with 1 + (force breakpoints) rows --}}
        <div class="row row-sm-2 row-md-2 row-lg-3">
            {{-- col-6 col sm-4 mb-4 --}}
            <div class="col mb-4">
                <h5>Kenali Kami</h5>
                <ul class="list-unstyled">
                    <li><a href="{{url('kabinet')}}">Kabinet Adikacita</a></li>
                    <li><a href="{{$permikomnas}}">PERMIKOMNAS</a></li>
                    <li><a href="{{$prodi}}">Informatika ITERA</a></li>
                    <li><a href="{{$itera}}">Institut Teknologi Sumatera</a></li>
                </ul>
            </div>
            <div class="col mb-4">
                <h5>Temukan</h5>
                <ul class="list-unstyled">
                    <li><a href="{{url('tentang')}}">Tentang HMIF</a></li>
                    <li><a href="{{url('article')}}">Berita HMIF</a></li>
                    <li><a href="{{url('beasiswa')}}">Beasiswa</a></li>
                    <li><a href="{{url('career')}}">Karir</a></li>
                </ul>
            </div>

            <div class="col mb-4">
                <h5>Hubungi Kami</h5>
                <ul class="list-unstyled text-light">
                    <li><i style="display: inline-block">Himpunan Mahasiswa Informatika ITERA :</i></a>
                    </li>
                    <li>
                        <a href="mailto:{{$email}}">{{$email}}</a>
                    </li>
                </ul>
            </div>

            <div class="col mb-4">
                <h5>Social Media</h5>
                <a href="{{$instagram}}"><i class="fab fa-instagram fa-2x"></i></a>
                <a href="{{$youtube}}"><i class="fab fa-youtube fa-2x"></i></a>
                <a href="https://www.tiktok.com/@hmif.itera?_t=8XmMHQ6ICfK&_r=1"><i class="fab fa-tiktok fa-2x"></i></a>
            </div>

            <div class="row mt-3 ">
                <hr>
                <div class="col-12">
                    <p>© Copyright ©2021 | Himpunan Mahasiswa Informatika ITERA</p>
                </div>
            </div>
        </div>

        {{-- style with 4 rows (old): --}}

        {{-- <div class="row mb-3">
            <div class="col-6">
                <h5>Kenali Kami</h5>
                <ul class="list-unstyled">
                    <li><a href="{{url('kabinet')}}">Kabinet Adikacita</a></li>
                    <li><a href="{{$permikomnas}}">PERMIKOMNAS</a></li>
                    <li><a href="{{$prodi}}">Informatika ITERA</a></li>
                    <li><a href="{{$itera}}">Institut Teknologi Sumatera</a></li>
                </ul>
            </div>
            <div class="col-6">
                <h5>Temukan</h5>
                <ul class="list-unstyled">
                    <li><a href="{{url('tentang')}}">Tentang HMIF</a></li>
                    <li><a href="{{url('article')}}">Berita HMIF</a></li>
                    <li><a href="{{url('beasiswa')}}">Beasiswa</a></li>
                    <li><a href="{{url('career')}}">Karir</a></li>
                </ul>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-6">
                <h5>Hubungi Kami</h5>
                <ul class="list-unstyled text-light">
                    <li>Himpunan Mahasiswa Informatika ITERA</a>
                    </li>
                    <li>
                        <a href="mailto:{{$email}}">{{$email}}</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-6 ">
                <h5>Social Media</h5>
                <a href="{{$instagram}}"><i class="fab fa-instagram fa-2x"></i></a>
                <a href="{{$youtube}}"><i class="fab fa-youtube fa-2x"></i></a>
                <a href="https://www.tiktok.com/@hmif.itera?_t=8XmMHQ6ICfK&_r=1"><i class="fab fa-tiktok fa-2x"></i></a>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <hr class="solid">
            </div>
        </div>
        <div class="row">
            <div class="col-12  ">
                <p>© Copyright ©2021 | Himpunan Mahasiswa Informatika ITERA</p>
            </div>
        </div> --}}
    </div>
</footer>
