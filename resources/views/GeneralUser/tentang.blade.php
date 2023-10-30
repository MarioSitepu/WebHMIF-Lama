@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content')
    {{-- <div class="d-none d-sm-block">
        <object data="{{asset('/images/bg-line-shape.svg')}}" type="image/svg+xml" class="bg-home"></object>
    </div> --}}

    {{-- content about HMIF --}}
    <section class="container position-relative" style="margin-top: 100px;">
        <p class="h1 text-center fa-w-1 mt-5 mb-5">Tentang HMIF ITERA</p>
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
    </section>
@endsection

<!-- Optional JavaScript; choose one of the two! -->

@section('javascripts')
@endsection
