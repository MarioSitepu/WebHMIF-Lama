@extends('layouts.master')

@section('styles')

<!-- Daterange picker -->
<link rel="stylesheet" href="{{asset('admin/plugins/daterangepicker/daterangepicker.css')}} ">

{{-- summernote --}}
<link rel="stylesheet" href="{{asset('admin/plugins/summernote/summernote-bs4.min.css')}}">
<!-- CodeMirror -->
<link rel="stylesheet" href="{{asset('admin/plugins/codemirror/codemirror.css')}}">
<link rel="stylesheet" href="{{asset('admin/plugins/codemirror/theme/monokai.css')}}">
<!-- SimpleMDE -->
<link rel="stylesheet" href="{{asset('admin/plugins/simplemde/simplemde.min.css')}}">
@endsection

@section('content')


<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Scholarship</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{url('adminScholarship')}}">Scholarship</a></li>
                        <li class="breadcrumb-item active">Tambah Scholarship</li>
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
                        <form action="{{url('adminScholarship')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nama_beasiswa">Judul Beasiswa <small class="text-danger">*</small></label>
                                    <input type="text" class="form-control @error('nama_beasiswa') is-invalid @enderror"
                                        id="nama_beasiswa" name="nama_beasiswa" placeholder="Masukkan judul beasiswa" maxlength="255">
                                    @error('nama_beasiswa')
                                    <span class="invalid-feedback" role="alert">
                                        <div>{{$message}}</div>
                                    </span>
                                    @enderror
                                    <small>Maksimal 255 karakter</small>
                                </div>
                                <div class="form-group">
                                    <label for="nama_penyelenggara">Penyelenggara <small class="text-danger">*</small></label>
                                    <input type="text" class="form-control @error('nama_penyelenggara') is-invalid @enderror" id="nama_penyelenggara"
                                        name="nama_penyelenggara" placeholder="Masukkan nama penyelenggara" maxlength="255">
                                        @error('nama_penyelenggara')
                                        <span class="invalid-feedback" role="alert">
                                            {{$message}}
                                        </span>
                                        @enderror
                                    <small>Maksimal 255 karakter</small>
                                </div>
                                <div class="form-group">
                                    <label for="logo_penyelenggara">Logo Penyelenggara <small class="text-danger">*</small></label>
                                        <div class="custom-file">
                                            <input type="file"
                                                class="custom-file-input @error('logo_penyelenggara') is-invalid @enderror"
                                                name="logo_penyelenggara" id="logo_penyelenggara" accept=".jpg, .jpeg, .png">
                                            <label class="custom-file-label" for="logo_penyelenggara"
                                                id="nama_logo_penyelenggara">Pilih file</label>
                                        </div>
                                    @error('logo_penyelenggara')
                                        <span class="invalid-feedback" role="alert">
                                            {{$message}}
                                        </span>
                                    @enderror
                                    <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                </div>

                                <div class="form-group">
                                    <label for="kontak">Kontak Penyelenggara <small class="text-danger">*</small></label>
                                    <input type="text" class="form-control @error('kontak') is-invalid @enderror" id="kontak" name="kontak"
                                        placeholder="Masukkan kontak penyelenggara" maxlength="255">
                                        @error('kontak')
                                        <span class="invalid-feedback" role="alert">
                                            {{$message}}
                                        </span>
                                        @enderror
                                    <small>Maksimal 255 karakter</small>
                                </div>

                                <!-- Date range -->
                                <div class="form-group">
                                    <label>Masa Pendaftaran <small class="text-danger">*</small></label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="far fa-calendar-alt"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control float-right @error('deadline') is-invalid @enderror" id="reservation"
                                            name="deadline">
                                            @error('deadline')
                                        <span class="invalid-feedback" role="alert">
                                            {{$message}}
                                        </span>
                                    @enderror
                                    </div>
                                </div>


                                <div class="row form-group ">
                                    <label for="summernote" class="col-md-12 control-label required">Deskripsi Beasiswa <small class="text-danger">*</small></label>
                                    <div class="col-md-12">
                                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="summernote" name="deskripsi" cols="50"
                                            rows="10"></textarea>
                                            @error('deskripsi')
                                            <span class="invalid-feedback" role="alert">
                                                {{$message}}
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin menyimpan beasiswa ini?')">Submit</button>
                                </div>
                        </form>
                    </div>
                    <!-- /.card -->
                    <!--/.col (right) -->
                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
    </section>


    <!-- /.content -->
</div>
@endsection

@section('javascripts')

<!-- daterangepicker -->
<script src="{{asset('admin/plugins/moment/moment.min.js')}} "></script>
<script src="{{asset('admin/plugins/daterangepicker/daterangepicker.js')}} "></script>
<script>
    $('#reservation').daterangepicker({
        locale: {
            format: 'yyyy/MM/DD'
        }
    });
</script>


<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.4.1/js/bootstrap.min.js">
</script>
<!-- CodeMirror -->
<script src="{{asset('admin/plugins/codemirror/codemirror.js')}}"></script>
<script src="{{asset('admin/plugins/codemirror/mode/css/css.js')}}"></script>
<script src="{{asset('admin/plugins/codemirror/mode/xml/xml.js')}}"></script>
<script src="{{asset('admin/plugins/codemirror/mode/htmlmixed/htmlmixed.js')}}"></script>
<!-- Summernote -->
<script src="{{asset('admin/plugins/summernote/summernote-bs4.min.js')}}"></script>
<script>
    $(function () {
      // Summernote
      $('#summernote').summernote()
      // CodeMirror
    CodeMirror.fromTextArea(document.getElementById("codeMirrorDemo"), {
      mode: "htmlmixed",
      theme: "monokai"
    });
    })
</script>

<script>
    $("#logo_penyelenggara").change(function(){
        $("#nama_logo_penyelenggara").text(this.files[0].name);
    });
</script>
<script>
    $('#summernote').summernote({
        placeholder: "Masukkan deskripsi beasiswa"
    })
</script>
@endsection