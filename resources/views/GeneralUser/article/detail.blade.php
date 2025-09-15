@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content')
    <div class="container">
        <div class="row mt-4">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('article') }}">Artikel</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Artikel</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container article shadow-sm ">

        {{-- <div class="tulisan"> --}}
        <div class="row">
            <div class="col closebar">
                <img src="{{ asset('/images/deco.png') }}" alt="">
            </div>
        </div>

        <div class="row content-article" style="display:flex; width: 100%;">
            <div class="row d-flex justify-content-center">
                <div class="col-12">
                    <h1 class="text-center">{{ $article->judul }}</h1>
                    <div class="row">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex justify-content-center">
                                <span style="font-weight: 500; margin-right:5px">Ditulis oleh
                                    <strong>{{ $article->divisi_pemosting }}</strong></span>
                            </div>
                            <div>
                                <span>
                                    {{ date('l, d F Y', strtotime($article->tanggal_posting)) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row d-flex justify-content-center g-0">
                <div class="col-12 articleCarousel align-self-center">
                    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner carousel-img article" style="width:75%; margin:auto">
                            <div class="carousel-item active">
                                <img src="{{ asset('images/Article/' . $article->thumbnail) }}" class="d-block "
                                    alt="..." style="max-height: 700px !important; object-fit:contain; width:100%;">
                            </div>
                            @foreach ($photos as $item)
                                <div class="carousel-item">
                                    <img src="{{ asset('images/Article/' . $item) }}" class="d-block " alt="..."
                                        alt="..."
                                        style="max-height: 700px !important; object-fit:contain; width:100%;  ">
                                </div>
                            @endforeach
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"
                                    style="background-color: black;"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"
                                    style="background-color: black"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row d-flex justify-content-center g-0 mt-5">
                <div class="col" style="position: relative; overflow-y: hidden;>
                word-wrap: break-word;">
                    {!! $article->content !!}

                </div>
            </div>

        </div>
        {{--
    </div> --}}
    </div>
@endsection

@section('javascripts')
@endsection
