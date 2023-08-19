@extends('GeneralUser.layouts.master')

@section('content')
<div class="container">
    <div class="mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 text-center">
                <div class="section-heading">
                    <!-- Heading -->
                    <h2 class="section-title mt-4">
                        Cari lowongan pekerjaan yang tersedia
                    </h2>

                    <!-- Subheading -->
                    <p>
                        Tugas kami terhadap Anda adalah membagikan informasi yang kami capai di himpunan dengan Anda.
                    </p>
                </div>
            </div>
        </div> <!-- / .row -->
    </div>


    <div class="row justify-content-center mt-3">
        @if (!$career_section_2->isEmpty())
        <div class="text-center">
            <h3>Platform Rekruitmen</h3>
        </div>
        <div class="section-platfrom shadow-sm" style="justify-content: center">
            @foreach ($career_section_2 as $item)
            <a href="{{$item->link_recruiting_platform}}" target="_blank">
                <div class="item">
                    <img src="{{ asset('images/Career2/' . $item->logo_recruiting_platform) }}" alt="Testimonial author"
                        style="width: 70px;
                height: 70px;
                border-radius: 100%;
                border: 1px dotted #ddd;
                padding: 1px;">
                </div>
            </a>
            @endforeach
        </div>
        @else

        @endif
    </div>

    <form action="{{url('career')}}">
        {{-- @csrf --}}
        <div class="search-bar">
            <div class="search-bar__search-icon">
                <i class="fas fa-search"></i>
            </div>
            <div class="search-bar__search-input">
                <input type="text" name="key" placeholder="Cari lowongan pekerjaan...">
            </div>
            <div class="search-bar__close-icon">
                <i class="far fa-times-circle"></i>
            </div>
        </div>
    </form>

    @if (!$career_section_1->isEmpty())
    @for ($i = 0; $i < count($career_section_1); $i++) <div class="row mt-4">
        @php
        $content_displayed = 0;
        @endphp
        @for ($index = $i; $index < count($career_section_1); $index++) <div
            class="test-inner col-12 col-md-6 col-lg-4 mt-4">
            <div class="test-author-thumb d-flex">
                <img src="{{ asset('images/Career1/' . $career_section_1[$index]->logo_perusahaan) }}"
                    alt="Testimonial author" class="img-fluid" width="90px" height="90px">
                <div class="test-author-info">
                    <a href="{{url('career/'.$career_section_1[$index]->id)}}">
                        <h4 style="overflow: hidden;
                    text-overflow: ellipsis;
                    display: -webkit-box;
                    -webkit-line-clamp: 1;
                    -webkit-box-orient: vertical; ">{{ $career_section_1[$index]->judul }}</h4>
                    </a>
                    <h6 style="color: #106eea">{{ $career_section_1[$index]->nama_perusahaan }}</h6>

                </div>
            </div>
            <hr>
            <p class="fw-light">
                <i class="fas fa-clock mr-2"></i>
                {{ date('d M Y', strtotime($career_section_1[$index]->mulai_pendaftaran)) . ' - ' . date('d M Y',
                strtotime($career_section_1[$index]->deadline_pendaftaran)) }}
            </p>
            <p class="fw-light">
                <i class="fab fa-black-tie mr-2"></i>
                {{ $career_section_1[$index]->jenis_pelaksanaan }}
            </p>
            <p class="fw-light">
                <i class="fas fa-briefcase mr-2"></i>
                {{ $career_section_1[$index]->jenis_pekerjaan }}
            </p>
            <div class="icon-rb">
                <i class="fa fa-building"></i>
            </div>
            <a href="{{url('career/detail/'.$career_section_1[$index]->id)}}" class="btn btn-warning mt-3"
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
    <h2>Oops! Belum ada Lowongan Pekerjaan dihalaman ini</h2>
</div>
@endif


</div>

@endsection