@extends('layouts.master')

@section('content')


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Tambah Club</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('adminClub')}}">Club</a></li>
              <li class="breadcrumb-item active">Tambah Club</li>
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
              <form action="{{url('adminClub/'.$club->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                      <label for="nama">Nama <small class="text-danger">*</small></label>
                      <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Masukkan nama club" maxlength="255" value="{{$club->nama}}">
                      <small>Maksimal 255 karakter</small>
                      @error('nama')
                      <span class="invalid-feedback" role="alert">
                          {{$message}}
                      </span>
                      @enderror
                    </div>
                    <div class="form-group">
                      <label for="deskripsi">Deskripsi <small class="text-danger">*</small></label>
                      <input type="text" class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi club" maxlength="255" value="{{$club->deskripsi}}">
                      <small>Maksimal 255 karakter</small>
                      @error('deskripsi')
                      <span class="invalid-feedback" role="alert">
                          {{$message}}
                      </span>
                      @enderror
                    </div>
                    <div class="form-group">
                        <label for="image">Logo</label>
                        <div class="image-group mb-2">
                            @if (empty($club->logo))
                                <td><img src="{{asset('images/Club/dummy.png')}}" alt="dummy" class="border" width="100" height="100"></td>
                            @else
                                <td><img src="{{asset('images/Club/'.$club->logo)}}" alt="{{$club->logo}}" class="border" width="100" height="100"></td>
                            @endif
                        </div>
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
                        <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                    </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin memperbarui klub ini?')">Submit</button>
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