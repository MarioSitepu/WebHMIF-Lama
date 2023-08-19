@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content')

<div class="d-none d-sm-block" style=" position:absolute">
        <object data="{{asset('/images/bg-home.svg')}}" type="image/svg+xml" class="bg-home">
        </object>
</div>

<section class="container" style="margin-top: 100px; position: relative;">
    <div class="row">
        <div class="col d-flex justify-content-center "> 
            <img src="{{asset('images/About/'.$gambar_1)}}" alt="Logo 1" width="214" height="214">
        </div>
        <div class="col">
            <p class="h1 fw-bold" style="margin: 24px 24px 24px 0px">HMIF ITERA</p>
            <P>{{$deskripsi}}</p>
        </div>
    </div>
    
    <div class="row" style="margin-top: 64px">
        <div class="col">
            <p class="h1 fw-bold" style="margin: 24px 24px 24px 0px">Sejarah HMIF</p>
            <P>{{$sejarah}}</p>
        </div>
        <div class="col d-flex justify-content-center "> 
            <img src="{{asset('images/About/'.$gambar_2)}}" alt="Logo 2" width="214" height="214">
        </div>
    </div>
    
</section>

<section class="container-fluit db-5" style=" position: relative;">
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
</section>

@endsection

<!-- Optional JavaScript; choose one of the two! -->

@section('javascripts')
@endsection