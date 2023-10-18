@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content')

<div class="d-none d-sm-block" style=" position:absolute">
        <object data="{{asset('/images/bg-home.svg')}}" type="image/svg+xml" class="bg-home">
        </object>
</div>

{{-- Konten Kabinet HMIF --}}
<section class="container position-relative" style="margin-top: 100px;">

    <p class="h1 text-center fw-bold mt-5 mb-5">Tentang Kabinet Nawasena</p>
    {{-- Bagian "Kabinet Nawasena" --}}
    <div class="card mb-3 p-5">
        <div class="row g-0">
            {{-- Image HMIF Logo --}}
            <div class="col-md-4 text-center">
                <img src="{{asset('images/Kabinet/'.$logo)}}" alt="Logo 1" width="214" height="214">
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

    <div class="card mb-3 p-5 text-center">
        <div class="col d-flex justify-content-center">
            <h5 class="card-title fw-bold">Organigram Kabinet</h5><br>
        </div><br>
        <p class="card-text">(Oganigram nanti di update dan dirubah lagi.)</p>
        <img src="{{asset('images/Kabinet/Kabinet_Nawasena.jpg')}}" style=" z-index: 1; position: relative;">
    </div>

    <div class="card mb-3 p-5 text-center">
        <div class="col d-flex justify-content-center">
            <h5 class="card-title fw-bold">Kabinet Sebelumnya</h5><br>
        </div><br>
        <p class="card-text">(Nanti gw lanjutin.)</p>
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
