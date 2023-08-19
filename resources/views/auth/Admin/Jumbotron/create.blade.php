@extends('layouts.master')

@section('content')


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Tambah Jumbotron</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('adminJumbotron')}}">Jumbotron</a></li>
              <li class="breadcrumb-item active">Tambah Jumbotron</li>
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
              <form action="{{url('adminJumbotron')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                      <label for="title">Title <small class="text-danger">*</small></label>
                      <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" placeholder="Masukkan judul jumbotron" maxlength="255">
                      <small>Maksimal 255 karakter</small>
                      @error('title')
                      <span class="invalid-feedback" role="alert">
                          {{$message}}
                      </span>
                      @enderror
                    </div>
                    <div class="form-group">
                        <label for="image">Image <small class="text-danger">*</small></label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('image') is-invalid @enderror" name="image"
                                    id="image" accept=".jpg, .jpeg, .png">
                                <label class="custom-file-label" for="image" id="nama_image">Choose file</label>
                                @error('image')
                                    <span class="invalid-feedback" role="alert">
                                        {{$message}}
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <small>Masukkan gambar berukuran 1920 x 1080, < 2MB, dan berekstensi jpg/jpeg/png</small>
                    </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin menyimpan jumbotron ini?')">Submit</button>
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
  $("#image").change(function(){
      $("#nama_image").text(this.files[0].name);
  });
</script>
@endsection