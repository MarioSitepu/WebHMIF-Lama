@extends('GeneralUser.layouts.master')

@section('content')
<div class="container">
    <div class="mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 text-center">
                <div class="section-heading">
                    <!-- Heading -->
                    <h2 class="section-title mt-4">
                        Tambah Wawasan-mu dengan Artikel HMIF
                    </h2>

                    <!-- Subheading -->
                    <p>
                        Baca Artikel dari Himpunan Mahasiswa Informatika ITERA untuk menambah wawasan kamu agar semakin
                        kaya akan pengetahuan.
                    </p>
                </div>
            </div>
        </div> <!-- / .row -->
    </div>

    @if (!$article->isEmpty())
    @for ($i = 0; $i < count($article); $i++) <div class="row mt-4">
        @php
        $content_displayed = 0;
        @endphp
        @for ($index = $i; $index < count($article); $index++) <div class="col-12 col-md-6 col-lg-4 mt-4">
            <div class="card border-0 shadow" style="border-radius: 20px; height: 100%">
                <img src="{{ asset('images/Article/' . $article[$index]->thumbnail) }}" class="card-img-top" alt="..."
                    style="object-fit: cover; width: 100%; height:250px;">
                <div class="card-body p-4">
                    <a href="{{url('article/'.$article[$index]->id)}}">
                        <h4 class="card-title" style="overflow: hidden;
                        text-overflow: ellipsis;
                        display: -webkit-box;
                        -webkit-line-clamp: 2;
                        -webkit-box-orient: vertical;"><b>{{ $article[$index]->judul }}</b></h4>
                    </a>
                    <p class="card-text"
                        style="overflow: hidden;
                        text-overflow: ellipsis;
                        display: -webkit-box;
                        -webkit-line-clamp: 3;
                        -webkit-box-orient: vertical; ">
                            {{ strip_tags($article[$index]->content) }}
                    </p>
                    <a href="{{url('article/'.$article[$index]->id)}}" class="btn btn-warning" style="width:100%">Baca
                        Selengkapnya</a>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <i class="fas fa-building mr-2"></i>
                        Posted By {{ $article[$index]->divisi_pemosting }}
                    </li>
                    <li class="list-group-item">
                        <i class="fas fa-clock mr-2"></i>
                        At {{ date('l, d F Y', strtotime($article[$index]->tanggal_posting))}}
                    </li>
                </ul>
            </div>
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
        <h2>Oops! Belum ada artikel dihalaman ini</h2></div>
    @endif

   
</div>

@endsection