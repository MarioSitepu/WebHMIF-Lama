@extends('GeneralUser.layouts.master')

@section('content')
<div class="container">
    <div class="mt-3">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 text-center">
                <div class="section-heading">
                    <!-- Heading -->
                    <h2 class="section-title mt-4">
                        Cari Beasiswa yang tersedia
                    </h2>

                    <!-- Subheading -->
                    <p>
                        Tugas kami terhadap Anda adalah membagikan informasi yang kami capai di himpunan dengan Anda.
                    </p>
                </div>
            </div>
        </div> <!-- / .row -->
    </div>
    <form action="{{url('beasiswa')}}">
        <div class="search-bar">
            <div class="search-bar__search-icon">
                <i class="fas fa-search"></i>
            </div>
            <div class="search-bar__search-input">
                <input type="text" name="key" placeholder="Cari Beasiswa...">
            </div>
            <div class="search-bar__close-icon">
                <i class="far fa-times-circle"></i>
            </div>
        </div>
    </form>


    @if (!$scholarship->isEmpty())
    @for ($i = 0; $i < count($scholarship); $i++) <div class="row mt-4 ">
        @php
        $content_displayed = 0;
        @endphp
        @for ($index = $i; $index < count($scholarship); $index++) <div
            class="test-inner col-12 col-md-6 col-lg-4 mt-4">
            <div class="test-author-thumb d-flex">
                <img src="{{ asset('images/Scholarship/' . $scholarship[$index]->logo_penyelenggara) }}"
                    alt="Testimonial author" class="img-fluid" width="90px" height="90px">

                <div class="test-author-info">
                    <a href="{{url('beasiswa/'.$scholarship[$index]->id)}}">
                        <h4 style="overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical; ">{{ $scholarship[$index]->nama_beasiswa }}</h4>
                        <h6 style="color: #106eea">{{ $scholarship[$index]->nama_penyelenggara }}</h6>
                    </a>

                </div>
            </div>
            <hr>
            <p class="fw-light">
                <i class="fas fa-clock mr-2"></i>
                {{ date('d M Y', strtotime($scholarship[$index]->mulai_pendaftaran)) . ' - ' . date('d M Y',
                strtotime($scholarship[$index]->deadline_pendaftaran)) }}
            </p>
            <i class="fas fa-phone mr-2"></i>
            {{ $scholarship[$index]->kontak }}
            <a href="{{url('beasiswa/detail/'.$scholarship[$index]->id)}}" class="btn btn-warning mt-3"
                style="width:100%">Lihat Detail</a>
</div>

@php
$content_displayed += 1;

@endphp
@endfor
@php
$i = $i + $content_displayed - 1;
@endphp
</div>
@endfor
@else
<div style="height: 200px; text-align:center; margin-top:200px">
    <h2>Oops! Belum ada Informasi Beasiswa dihalaman ini</h2>
</div>
@endif


</div>

@endsection