@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content')

<div class="d-none d-sm-block" style=" position:absolute">
        <object data="{{asset('/images/bg-home.svg')}}" type="image/svg+xml" class="bg-home">
        </object>
</div>

<section class="container mt-5 py-5" style=" position: relative;">
    <div class="row">
        <div class="col d-flex justify-content-center "> 
            <img src="{{asset('images/Kabinet/'.$logo)}}" alt="" width="214" height="214">
        </div>
        <div class="col">
            <p class="h1 fw-bold" style="margin: 24px 24px 24px 0px">{{$kabinet}}</p>
            <P>{{$deskripsi_kabinet}}</p>
        </div>
    </div>
    <div class="row" style="margin-top:64px" >
        <div class="col d-flex justify-content-center">
            <p class="h1 fw-bold ">Visi Himpunan</p>
        </div>
    </div>
    <div class="row" style="margin-top:32px" >
        <div class="col d-flex justify-content-center">
            <p class="text-center ">
            " {{$visi}} "
            </p>
        </div>
    </div>

    <div class="row" style="margin-top:64px" >
        <div class="col d-flex justify-content-center">
            <p class="h1 fw-bold ">Misi Himpunan</p>
        </div>
    </div>
    <div class="row" style="margin-top:32px " >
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
</section>

<section class="container-fluit db-5" style=" position: relative;">
    <div class="row"> 
        <p class="h3 text-center fw-bold mt-1">Struktur Kepengurusan</p>
        <img src="{{asset('images/Kabinet/'.$struktur)}}" style=" z-index: 1; position: relative;">
    </div>
</section>

@endsection

<!-- Optional JavaScript; choose one of the two! -->

@section('javascripts')
@endsection