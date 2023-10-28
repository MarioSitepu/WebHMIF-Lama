@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content')

<div class="d-none d-sm-block" style=" position:absolute">
        <object data="{{asset('/images/bg-home.svg')}}" type="image/svg+xml" class="bg-home">
        </object>
</div>

{{-- Konten Kabinet HMIF --}}
<section class="container position-relative text-center" style="margin-top: 100px;">

    <p class="h1 text-center fw-bold mt-5 mb-5">Tentang Kabinet Nawasena</p>

    {{-- Bagian "Kabinet Nawasena" --}}
    <div class="card mb-3 p-5">
        <div class="row g-0">
            {{-- Image HMIF Logo --}}
            <div class="col-md-4 text-center">
                <img src="{{asset('images/Kabinet/LOGO NAWASENA F1.png')}}" alt="Logo 1" width="214" height="214">
            </div>
            {{-- Card Text --}}
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Kabinet Nawasena</h5>
                    <p class="card-text">(deskripsi kabinet masih pake deskripsi adikacita.)</p>
                    <hr style="max-width: 60px;">
                    <p class="card-text">{{$deskripsi_kabinet}} (Masih deskripsi kabinet adikacita)</p>
                </div>
            </div>
        </div>
    </div>

    <img src="{{asset('images/Vector.png')}}" style=" z-index: 1; position: relative;" class="mb-3">

    {{-- Bagian Visi Himpunan --}}
    <div class="card mb-3 p-5 text-center">
        <div class="col d-flex justify-content-center">
            <h5 class="card-title fw-bold">Visi Himpunan</h5>
        </div>
        <p class="card-text">(visi himpunan masih pake visi kabinet adikacita.)</p>
        <br>
        <div class="row">
            <div class="col d-flex justify-content-center">
                <p class="text-center ">
                " {{$visi}} "
                </p>
            </div>
        </div>
    </div>

    <img src="{{asset('images/Vector.png')}}" style=" z-index: 1; position: relative;" class="mb-3">

    {{-- Bagian Visi Himpunan --}}
    <div class="card mb-3 p-5">
        <div class="col d-flex justify-content-center">
            <h5 class="card-title fw-bold">Misi Himpunan</h5>
        </div>
        <p class="card-text text-center">(misi himpunan masih pake misi kabinet adikacita.)</p>
        <br>
        <div class="row" >
            <div class="col d-flex justify-content-center">
                @if (count($misi) > 1)
                <ol>
                    @foreach ($misi as $item)
                        <li>{{$item->value}}</li>
                    @endforeach
                </ol>
                @else
                    <p class="text-center">
                        @foreach ($misi as $item)
                            " {{$item->value}} "
                        @endforeach
                    </p>
                @endif
            </div>
        </div>
    </div>

    {{-- Bagian organigram --}}
    <img src="{{asset('images/Vector.png')}}" style=" z-index: 1; position: relative;" class="mb-3">

    <div class="card mb-3 p-5 text-center">
        <div class="col d-flex justify-content-center">
            <h5 class="card-title fw-bold">Organigram Kabinet Nawasena</h5>
        </div>

        <br>

        <img src="{{asset('images/Kabinet/organigram_kabinet_nawasena.png')}}" style="z-index: 1; position: relative;">

        {{-- Canvas Overlay --}}
        <button class="btn btn-success" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
            Perbesar organigram
        </button>

        <div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel_nawasena" style="height: 100vh;">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasExampleLabel_nawasena"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body" style="height: 100%; overflow: auto;">
                <img src="{{asset('images/Kabinet/organigram_kabinet_nawasena.png')}}" style="z-index: 1; max-width: 100%;">
            </div>
        </div>
    </div>



    <img src="{{asset('images/Vector.png')}}" style=" z-index: 1; position: relative;" class="mb-3">

    {{-- Bagian Kabinet Sebelumnya --}}
    <div class="card mb-3 p-4 text-center">
        <div class="col d-flex justify-content-center">
            <h5 class="card-title fw-bold">Kabinet Sebelumnya</h5><br>
        </div><br>

        {{-- Kabinet Adikacita --}}
        <div class="card mb-3 p-3">
            <div class="card-body">
                <img src="{{asset('images/Kabinet/20221121_220150-kabinet-adikacitanobg.png')}}" alt="Logo 1" width="214" height="214">
                <h4>Kabinet Adikacita</h4>
            </div>
            <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#Organigram_Nawasena" aria-expanded="false" aria-controls="collapseExample">
                Lihat Organigram
            </button>

            <div class="collapse" id="Organigram_Nawasena">
                <div class="card card-body">
                    <img src="{{asset('images/Kabinet/20221121_221015-kabinet-organigram.png')}}" style=" z-index: 1; position: relative;">
                </div>
            </div>
        </div>

        {{-- Kabinet Sersan --}}
        <div class="card mb-3 p-3">
            <div class="card-body">
                <img src="{{asset('images/logo.png')}}" alt="Logo 1" width="214" height="214">
                <h4>Kabinet Sersan</h4>
            </div>
            <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#Organigram_Sersan" aria-expanded="false" aria-controls="collapseExample">
                Lihat organigram
            </button>

            <div class="collapse" id="Organigram_Sersan">
                <div class="card card-body">
                    <p class="text">organigram tidak tersedia</p>
                </div>
            </div>
        </div>

        {{-- Kabinet Momentum --}}
        <div class="card mb-3 p-3">
            <div class="card-body">
                <img src="{{asset('images/logo.png')}}" alt="Logo 1" width="214" height="214">
                <h4>Kabinet Momentum</h4>
            </div>
            <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#Organigram_Momentum" aria-expanded="false" aria-controls="collapseExample">
                Lihat organigram
            </button>

            <div class="collapse" id="Organigram_Momentum">
                <div class="card card-body">
                    <p class="text">organigram tidak tersedia</p>
                </div>
            </div>
        </div>
    </div>

</section>

{{-- <section class="container-fluit db-5" style=" position: relative;">
    <div class="row">
        <p class="h3 text-center fw-bold mt-1">Struktur Kepengurusan</p>
        <img src="{{asset('images/Kabinet/'.$struktur)}}" style=" z-index: 1; position: relative;">
    </div>
</section> --}}

@endsection

<!-- Optional JavaScript; choose one of the two! -->

@section('javascripts')
@endsection
