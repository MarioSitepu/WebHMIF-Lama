@extends('layouts.master')

<div class="preloader flex-column justify-content-center align-items-center">
  <img class="animation__shake" src="{{asset('images/logo.png')}}" alt="loading..." height="60" width="60">
</div>

@section('styles')
<link rel="stylesheet" href="{{asset('admin/dist/css/adminlte.min.css')}}">
@endsection

@section('content')

<!-- Content Wrapper. Contains page content -->

<div class="content-wrapper">
  <div class="flash-message">
    @foreach (['danger', 'warning', 'success', 'info'] as $msg)
    @if(Session::has('alert-' . $msg))
    <div class="alert alert-success alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <h5><i class="icon fas fa-check"></i> {{$msg}}</h5>
      <p>
       {{ Session::get('alert-' . $msg) }}
      </p>
    </div>
    @endif
    @endforeach
  </div> <!-- end .flash-message -->

  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Dashboard</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-6 col-6">
          <!-- small box -->
          <div class="small-box bg-info">
            <div class="inner">
              <h3>{{$article}}</h3>

              <p>Articles</p>
            </div>
            <a href="{{route('adminArticle.index')}}">
              <div class="icon">
                <i class="ion ion-eye"></i>
              </div>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-6 col-6">
          <!-- small box -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3>{{$scholarship}}</h3>

              <p>Scholarships</p>
            </div>
            <a href="{{route('adminScholarship.index')}}">
              <div class="icon">
                <i class="ion ion-eye"></i>
              </div>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-6 col-6">
          <!-- small box -->
          <div class="small-box bg-warning">
            <div class="inner">
              <h3>{{$job_portal}}</h3>

              <p>Job Portals</p>
            </div>
            <a href="{{route('adminCareer2.index')}}">
              <div class="icon">
                <i class="ion ion-eye"></i>
              </div>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-6 col-6">
          <!-- small box -->
          <div class="small-box bg-danger">
            <div class="inner">
              <h3>{{$job_vacancy}}</h3>

              <p>Vacancies</p>
            </div>
            <a href="{{route('adminCareer1.index')}}">
              <div class="icon">
                <i class="ion ion-eye"></i>
              </div>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <!-- ./col -->
        <div class="col-lg-6 col-6">
          <!-- small box -->
          <div class="small-box bg-secondary">
            <div class="inner">
              <h3>{{$club}}</h3>

              <p>Clubs</p>
            </div>
            <a href="{{route('adminClub.index')}}">
              <div class="icon">
                <i class="ion ion-eye"></i>
              </div>
            </a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- /.row -->
      <!-- /.row (main row) -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>


@endsection