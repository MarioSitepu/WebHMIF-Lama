@extends('layouts.master')

@section('content')


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Portal Kerja</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('adminCareer2')}}">Portal Kerja</a></li>
              <li class="breadcrumb-item active">Edit Portal Kerja</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{url('adminCareer2/'.$career->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="card-body">
                    <div class="form-group">
                        <label for="logo_recruiting_platform">Logo Portal Kerja</label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('logo_recruiting_platform') is-invalid @enderror" name="logo_recruiting_platform"
                                    id="logo_recruiting_platform" accept=".jpg, .jpeg, .png">
                                <label class="custom-file-label" for="logo_recruiting_platform" id="nama_logo_recruiting_platform">{{$career->logo_recruiting_platform}}</label>
                            </div>
                            @error('logo_recruiting_platform')
                            <span class="invalid-feedback" role="alert">
                                {{$message}}
                            </span>
                            @enderror
                        </div>
                        <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                    </div>
                    <input type="hidden" name="logo_recruiting_platform_before" value="{{$career->logo_recruiting_platform}}">
                  <div class="form-group">
                    <label for="link_recruiting_platform">Link Portal Kerja <small class="text-danger">*</small></label>
                    <input type="text" class="form-control @error('link_recruiting_platform') is-invalid @enderror" id="link_recruiting_platform" name="link_recruiting_platform" value="{{$career->link_recruiting_platform}}" placeholder="Masukkan link portal kerja (Contoh : https://www.linkedin.com/jobs/)" maxlength="255">
                    @error('link_recruiting_platform')
                            <span class="invalid-feedback" role="alert">
                                {{$message}}
                            </span>
                    @enderror
                    <small>Maksimal 255 karakter beserta https://</small>
                  </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin memperbarui portal kerja ini?')">Submit</button>
                </div>
              </form>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
    
@endsection

@section('javascripts')
    
<script>
  $("#logo_recruiting_platform").change(function(){
      $("#nama_logo_recruiting_platform").text(this.files[0].name);
  });
</script>
@endsection