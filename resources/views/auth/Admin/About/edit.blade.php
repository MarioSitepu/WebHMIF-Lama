@extends('layouts.master')

@section('content')


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit About</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('adminAbout')}}">About</a></li>
              <li class="breadcrumb-item active">Edit About</li>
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
              <form action="{{url('adminAbout/'.$about->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                  <div class="form-group">
                    <label for="key">Key <small class="text-danger">*</small></label>
                    <input type="text" class="form-control @error('key') is-invalid @enderror" id="key" name="key" value="{{$about->key}}" disabled>
                    @error('key')
                            <span class="invalid-feedback" role="alert">
                                {{$message}}
                            </span>
                        @enderror
                  </div>
                  <div class="form-group">
                    <label for="value">Value <small class="text-danger">*</small></label>
                    @if ($about->key != 'gambar_1' && $about->key != 'gambar_2')
                        <input type="text" class="form-control @error('value') is-invalid @enderror" id="value" name="value" value="{{$about->value}}" maxlength="255" placeholder="Masukkan value {{$about->key}}">
                        @error('value')
                                <span class="invalid-feedback" role="alert">
                                    {{$message}}
                                </span>
                        @enderror
                        <small>Maksimal 255 karakter</small>
                    @else
                        <div class="image-group mb-2">
                            <img src="{{asset('images/About/'.$about->value)}}" alt="{{$about->value}}" class="border" width="100" height="100">
                        </div>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('value') is-invalid @enderror" name="value"
                                    id="image" accept=".jpg, .jpeg, .png">
                                <label class="custom-file-label" for="image" id="nama_image">Choose file</label>
                                @error('value')
                                    <span class="invalid-feedback" role="alert">
                                        {{$message}}
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <small>Masukkan gambar berekstensi png dan berukuran < 2MB</small>
                    @endif
                  </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin memperbarui data ini?')">Submit</button>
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