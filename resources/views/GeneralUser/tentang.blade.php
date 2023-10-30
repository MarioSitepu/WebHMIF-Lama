@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content')
    {{-- <div class="d-none d-sm-block">
        <object data="{{asset('/images/bg-line-shape.svg')}}" type="image/svg+xml" class="bg-home"></object>
    </div> --}}

    {{-- TENTANG HMIF --}}
    <section class="container position-relative text-center" style="margin-top: 100px;">
        <h2 class="section-title mt-5 mb-5 text-center">
            Tentang HMIF ITERA
        </h2>

        {{-- Bagian "HMIF ITERA" --}}
        <div class="card d-flex mb-3 p-5 text-center">
            <div class="row">

                {{-- Image HMIF Logo --}}
                <div class="col-md-4 text-center">
                    <img src="{{asset('images/About/'.$gambar_1)}}" alt="Logo 1" width="214" height="214">
                </div>

                {{-- Card Text --}}
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-start">HMIF ITERA</h5>
                        <hr style="max-width: 60px;">
                        <p class="text-start">{{$deskripsi}}</p>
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
                        <h5 class="card-title fw-bold text-start">Sejarah HMIF ITERA</h5>
                        <hr style="max-width: 60px;">
                        <p class="text-start">{{$sejarah}}</p>
                    </div>
                </div>
                {{-- Image HMEI --}}
                <div class="col-md-4 text-center">
                    <img src="{{asset('images/logo_hmei.png')}}" alt="Logo 2" width="214">
                </div>
            </div>
        </div>
    </section>
@endsection

<!-- Optional JavaScript; choose one of the two! -->

@section('javascripts')
@endsection
