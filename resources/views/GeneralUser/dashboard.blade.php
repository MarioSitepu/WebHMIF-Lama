@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content') 

<section class="myCarousel" >
    <div class="align-self-center">
        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <ol class="carousel-indicators">
                @for ($i = 0; $i < count($jumbotron); $i++)
                    @if ($i == 0)
                        <li data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{$i}}" class="active" aria-current="true"
                            aria-label="Slide {{$i+1}}"></li>
                    @else
                        <li data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{$i}}" aria-current="true"
                            aria-label="Slide {{$i+1}}"></li>
                    @endif
                @endfor
            </ol>
            <div class="carousel-inner carousel-img">
                @foreach ($jumbotron as $key => $item)
                    @if ($key == 0)
                        <div class="carousel-item active">
                            <img src="{{asset('images/Jumbotron/'.$item->image)}}"
                                class="d-block" alt="{{$item->title}}" width="100%">
                        </div>
                    @else
                        <div class="carousel-item">
                            <img src="{{asset('images/Jumbotron/'.$item->image)}}"
                                class="d-block" alt="{{$item->title}}" width="100%">
                        </div>
                    @endif
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>


<section class="section" id="blog" style="margin-top: 100px">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 text-center">
                <div class="section-heading">
                    <!-- Heading -->
                    <h2 class="section-title">
                        Baca artikel terbaru kami
                    </h2>

                    <!-- Subheading -->
                    <p>
                        Tugas kami terhadap Anda adalah membagikan pengalaman yang kami capai di himpunan dengan Anda.
                    </p>
                </div>
            </div>
        </div> <!-- / .row -->

        <div class="row justify-content-center">

            @for ($i = 0; $i < count($article); $i++)
            <div class="col-lg-4 col-md-6 mb-4" >
                <div class="blog-box">
                    <div class="blog-img-box">
                        <img src="{{ asset('images/Article/' . $article[$i]->thumbnail) }}" alt="" class="img-fluid blog-img" style="object-fit: cover; width: 100%; height:300px;">
                    </div>
                    <div class="single-blog">
                        <div class="blog-content">
                            <h6> {{ date('l, d F Y', strtotime($article[$i]->tanggal_posting))}}</h6>
                            <a href="{{url('article/'.$article[$i]->id)}}">
                                <h3 class="card-title" style="overflow: hidden;
                                text-overflow: ellipsis;
                                display: -webkit-box;
                                -webkit-line-clamp: 2;
                                -webkit-box-orient: vertical;">{{ $article[$i]->judul}}</h3>
                            </a>
                            <p class="blog-text">{{ strip_tags($article[$i]->content)}}</p>
                            <a href="{{url('article/'.$article[$i]->id)}}" class="read-more">Selengkapnya</a>
                        </div>
                    </div>
                </div>
            </div>
            @endfor

            
        </div>
    </div>
</section>

@endsection

<!-- Optional JavaScript; choose one of the two! -->

@section('javascripts')
@endsection