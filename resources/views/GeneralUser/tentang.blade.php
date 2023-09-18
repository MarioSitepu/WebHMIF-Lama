@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content')

<div class="d-none d-sm-block" style=" position:absolute">
        <object data="{{asset('/images/bg-home.svg')}}" type="image/svg+xml" class="bg-home">
        </object>
</div>

{{-- content about HMIF --}}
<section class="container position-relative" style="margin-top: 100px;">
    <p class="h1 text-center fw-bold mt-5 mb-5">Tentang HMIF ITERA</p>
    {{-- Bagian "HMIF ITERA" --}}
    <div class="card mb-3 p-5">
        <div class="row g-0">
            {{-- Image HMIF Logo --}}
            <div class="col-md-4 text-center">
                <img src="{{asset('images/About/'.$gambar_1)}}" alt="Logo 1" width="214" height="214">
            </div>
            {{-- Card Text --}}
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title fw-bold">HMIF ITERA</h5>
                    <hr style="max-width: 60px;">
                    <p class="card-text">{{$deskripsi}}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian "Sejarah HMIF Itera" --}}
    <div class="card mb-3 p-5">
        <div class="row g-0">
            {{-- Card Text --}}
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Sejarah HMIF ITERA</h5>
                    <hr style="max-width: 60px;">
                    <p class="card-text">{{$sejarah}}</p>
                </div>
            </div>
            {{-- Image HMIF Logo --}}
            <div class="col-md-4 text-center">
                <img src="{{asset('images/About/'.$gambar_2)}}" alt="Logo 2" width="214" height="214">
            </div>
        </div>
    </div>

    {{-- Style old : --}}

    {{-- <div class="row">
        <div class="col d-flex justify-content-center ">
            <img src="{{asset('images/About/'.$gambar_1)}}" alt="Logo 1" width="214" height="214">
        </div>
        <div class="col">
            <p class="h1 fw-bold" style="margin: 24px 24px 24px 0px">HMIF ITERA</p>
            <P>{{$deskripsi}}</p>
        </div>
    </div> --}}

    {{-- <div class="row" style="margin-top: 64px">
        <div class="col">
            <p class="h1 fw-bold" style="margin: 24px 24px 24px 0px">Sejarah HMIF</p>
            <P>{{$sejarah}}</p>
        </div>
        <div class="col d-flex justify-content-center ">
            <img src="{{asset('images/About/'.$gambar_2)}}" alt="Logo 2" width="214" height="214">
        </div>
    </div> --}}

</section>

<section class="container position-relative d-flex flex-column align-items-center justify-content-center">
    <p class="h1 text-center fw-bold mt-5 mb-5">Badan Kepengurusan</p>

    {{-- Kahim --}}
    <h5 class="card-title fw-bold mb-3">Ketua Himpunan</h5>
    <div class="row mb-3">
        <div class="col text-center">
            <div class="card align-items-center" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Ketua Himpunan</h6>
                    <p class="card-text">NIM</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Sekretaris Jendral --}}
    <h5 class="card-title fw-bold mb-3 mt-4">Sekretaris Jendral</h5>
    <div class="row mb-3 mt-3">
        <div class="col text-center">
            <div class="card align-items-center" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Sekretaris Jendral</h6>
                    <p class="card-text">NIM</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Sekum, Bendum --}}
    <h5 class="card-title fw-bold mb-3 mt-4">Bendahara & Sekretaris Umum</h5>
    <div class="row mb-3 mt-3 justify-content-center">
        <div class="col-md-3 col-12 text-center mb-3">
            <div class="card align-items-center mx-auto" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Sekretaris Umum 1</h6>
                    <p class="card-text">Nama</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-12 text-center mb-3">
            <div class="card align-items-center mx-auto" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Sekretaris Umum 2</h6>
                    <p class="card-text">Nama</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-12 text-center mb-3">
            <div class="card align-items-center mx-auto" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Bendahara Umum 1</h6>
                    <p class="card-text">Nama</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-12 text-center mb-3">
            <div class="card align-items-center mx-auto" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Bendahara Umum 2</h6>
                    <p class="card-text">Nama</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Departemen --}}
    <h5 class="card-title fw-bold mb-3 mt-4">Kepala Departemen Inti</h5>
    <div class="row mt-3 justify-content-center">
        <div class="col-md-3 col-12 text-center mb-3">
            <div class="card align-items-center mx-auto" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Departemen PSDA</h6>
                    <p class="card-text">Nama</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-12 text-center mb-3">
            <div class="card align-items-center mx-auto" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Departemen Internal</h6>
                    <p class="card-text">Nama</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-12 text-center mb-3">
            <div class="card align-items-center mx-auto" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Departemen Eksternal</h6>
                    <p class="card-text">Nama</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-12 text-center mb-3">
            <div class="card align-items-center mx-auto" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Departemen Kominfo</h6>
                    <p class="card-text">Nama</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-1 mb-3  justify-content-center">
        <div class="col text-center mb-3">
            <div class="card align-items-center mx-auto" style="width: 200px;">
                <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                <div class="card-body">
                    <h6 class="card-title">Departemen Koprofesian</h6>
                    <p class="card-text">Nama</p>
                </div>
            </div>
        </div>
    </div>

    {{-- accordion-button Departemen --}}
    <div class="accordion" id="accordionExample">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                    Departemen Detail
                  </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    {{-- Departemen PSDA --}}
                    <section class="container position-relative d-flex flex-column align-items-center justify-content-center">
                        <h5 class="card-title fw-bold mb-3 mt-1">Departemen PSDA</h5>
                        <div class="row mb-3 mt-3 justify-content-center">
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kepala Departemen</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Pengembangan Anggota</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Kaderisasi</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Departemen Internal --}}
                        <h5 class="card-title fw-bold mb-3 mt-4">Departemen Internal</h5>
                        <div class="row mt-3 justify-content-center">
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kepala Departemen</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Akademik & Beasiswa</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kewirausahaan</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-1 mb-3 justify-content-center">
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Seni & Olahraga</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Kekeluargaan, Advokasi & Rumah Tangga</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Kerohaniaan</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Departemen Eksternal --}}
                        <h5 class="card-title fw-bold mb-3 mt-4">Departemen Eksternal</h5>
                        <div class="row mt-3 justify-content-center">
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kepala Departemen</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Ekstrakampus</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Intrakampus</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-1 mb-3 justify-content-center">
                            <div class="col text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Pengabdian Masyarakat</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Departemen Kominfo --}}
                        <h5 class="card-title fw-bold mb-3 mt-4">Departemen Kominfo</h5>
                        <div class="row mb-3 mt-3 justify-content-center">
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kepala Departemen</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Publikasi Dokumen</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Desain Kreatif</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Departemen Keprofesian --}}
                        <h5 class="card-title fw-bold mb-3 mt-4">Departemen Keprofesian</h5>
                        <div class="row mt-3 justify-content-center">
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kepala Departemen</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Kajian Teknologi</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Technopreneur</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-1 mb-3 justify-content-center">
                            <div class="col text-center mb-3">
                                <div class="card align-items-center mx-auto" style="width: 200px;">
                                    <img src="{{asset('images/About/'.$gambar_2)}}" class="img-fluid-thumbnail" alt="Logo 2" width="150" height="150">
                                    <div class="card-body">
                                        <h6 class="card-title">Kadiv Pengembangan & Pelatihan</h6>
                                        <p class="card-text">Nama</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

</section>

{{-- Section Old : --}}

{{-- <section class="container-fluid db-5" style=" position: relative;">
    <div class="row justify-center" style="margin-top: 64px">
        <p class="h1 text-center fw-bold mt-5">Badan Kepengurusan</p>
        <img src="{{asset('images/Kabinet/'.$struktur)}}" style=" z-index: 1; position: relative;">
    </div>
</section>

<section class="container" style="margin-top: 100px">
    <h2>Profile Club Internal</h2>
    <div class="row justify-content-center">
        @foreach ($club as $item)
        <div class="col-12 col-md-6 col-lg-4 mb-2 d-flex align-items-stretch">
            <div class="card mx-auto">
                @if (!empty($item->logo))
                    <img class="card-img-top" src="{{asset('images/Club/'.$item->logo)}}" alt="{{$item->nama}}">
                @else
                    <img class="card-img-top" src="{{asset('images/Club/dummy.png')}}" alt="{{$item->nama}}">
                @endif
                <div class="card-body">
                    <h5 class="card-title fw-bold" >{{$item->nama}}</h5>
                    <p class="card-text">{{$item->deskripsi}}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row justify-content-center">

    </div>
</section> --}}

@endsection

<!-- Optional JavaScript; choose one of the two! -->

@section('javascripts')
@endsection
