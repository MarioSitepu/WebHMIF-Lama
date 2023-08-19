@extends('GeneralUser.layouts.master')

@section('styles')

@endsection

@section('content')

<div class="container">
    <div class="row">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{url('beasiswa')}}">Beasiswa</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Beasiswa</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<div class="container article shadow-sm">
    <div class="row">
        <div class="col closebar">
            <img src="{{asset('/images/deco.png')}}" alt="">
        </div>
    </div>
    <div class="row jobInfo">
        <div class="col-12 d-flex justify-content-center ">
            <img style="width: 100px; height:100px; margin-top:15px" class="shadow mb-5 bg-white"
                src="{{ asset('images/scholarship/' . $scholarship->logo_penyelenggara) }}" alt="">
        </div>
        <div class="col-12 d-flex justify-content-center">
            <span style="color: black; font-weight: bold; font-size:large; margin-top:-25px">{{$scholarship->nama_beasiswa}}</span>
        </div>
        <div class="col-12 d-flex justify-content-center">
            <span>{{$scholarship->nama_penyelenggara}}</span>
        </div>
        <div class="col-12 d-flex justify-content-center">
            <span>{{$scholarship->kontak}}</span>
        </div>
        <div class="col-12 d-flex justify-content-center">
            <span> {{ date('d M Y', strtotime($scholarship->mulai_pendaftaran)) . ' - ' . date('d M Y', strtotime($scholarship->deadline_pendaftaran)) }}</span>
        </div>

        <hr class="new5">
        <div class="col-12">
            <p style="font-weight: bold">Deskripsi Beasiswa</p>
            <p>{!! $scholarship->deskripsi !!}</p>
        </div>  

    </div>
</div>
</div>

@endsection

@section('javascripts')

@endsection