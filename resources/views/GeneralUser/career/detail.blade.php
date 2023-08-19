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
                    <li class="breadcrumb-item"><a href="{{url('career')}}">Pekerjaan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Pekerjaan</li>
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
            <img style="width: 100px; height:100px; margin-top:15px" class="shadow mb-5 judulbg-white"
                src="{{ asset('images/Career1/' . $career->logo_perusahaan) }}" alt="">
        </div>
        <div class="col-12 d-flex justify-content-center">
            <span style="color: black; font-weight: bold; font-size:large; margin-top:-25px">{{$career->judul}}</span>
        </div>
        <div class="col-12 d-flex justify-content-center">
            <span>{{$career->nama_perusahaan}}</span>
        </div>
        <div class="col-12 d-flex justify-content-center">
            <span>{{$career->lokasi_kerja}}</span>
        </div>
        <div class="col-12 d-flex justify-content-center">
            <span>{{ date('d M Y', strtotime($career->mulai_pendaftaran)) . ' - ' . date('d M Y',
                strtotime($career->deadline_pendaftaran)) }}</span>
        </div>

        <hr class="new5">
        <div class="col-12">
            <p style="font-weight: bold">Deskripsi Pekerjaan</p>
            <p>{!! $career->deskripsi !!}</p>
        </div>

        <hr>
        <div class="col-12">
            <p class="jobSpek">Jenis Pekerjaan</p>
            <p style="margin-top: -15px">{{$career->jenis_pekerjaan}}</p>
        
            <p class="jobSpek" style="margin-top: -5px">Jenis Pelaksaan</p>
            <p style="margin-top: -15px">{{$career->jenis_pelaksanaan}}</p>
        </div>

    </div>
</div>
</div>

@endsection

@section('javascripts')

@endsection