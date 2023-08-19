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
                    <h1>Edit Pekerjaan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{url('adminCareer1')}}">Pekerjaan</a></li>
                        <li class="breadcrumb-item active">Edit Pekerjaan</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    @if ($career != null)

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
                        <form action="{{url('adminCareer1/'.$career->id)}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="_method" value="PUT">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="judul">Judul Pekerjaan <small class="text-danger">*</small></label>
                                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul"
                                        placeholder="Masukkan judul pekerjaan" value="{{$career->judul}}" maxlength="255">
                                        @error('judul')
                                            <span class="invalid-feedback" role="alert">
                                                {{$message}}
                                            </span>
                                        @enderror
                                        <small>Maksimal 255 karakter</small>
                                        
                                </div>
                                <div class="form-group">
                                    <label for="nama_perusahaan">Nama Perusahaan <small class="text-danger">*</small></label>
                                    <input type="text" class="form-control @error('nama_perusahaan') is-invalid @enderror" id="nama_perusahaan" name="nama_perusahaan"
                                        placeholder="Masukkan nama perusahaan penyedia pekerjaan" value="{{$career->nama_perusahaan}}" maxlength="255">
                                        @error('nama_perusahaan')
                                            <span class="invalid-feedback" role="alert">
                                                {{$message}}
                                            </span>
                                        @enderror
                                        <small>Maksimal 255 karakter</small>
                                </div>
                                <div class="form-group">
                                    <label for="logo_perusahaan">Logo Perusahaan <small class="text-danger">*</small></label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input @error('logo_perusahaan') is-invalid @enderror" name="logo_perusahaan"
                                                id="logo_perusahaan" value="{{$career->logo_perusahaan}}" accept=".jpg, .jpeg, .png">
                                            <label id="nama_logo_perusahaan" class="custom-file-label"
                                                for="logo_perusahaan">{{$career->logo_perusahaan}}</label>
                                        </div>
                                        @error('logo_perusahaan')
                                            <span class="invalid-feedback" role="alert">
                                                {{$message}}
                                            </span>
                                        @enderror
                                    </div>
                                    <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                </div>
                                {{-- input hidden --}}
                                <input name="logo_perusahaan_before" id="" type="hidden"
                                    value="{{$career->logo_perusahaan}}">

                                <div class="form-group">
                                    <label for="lokasi_kerja">Lokasi Perusahaan <small class="text-danger">*</small></label>
                                    <input type="text" class="form-control @error('lokasi_kerja') is-invalid @enderror" id="lokasi_kerja" name="lokasi_kerja"
                                        placeholder="Masukkan lokasi kerja" value="{{$career->lokasi_kerja}}" maxlength="255">
                                        @error('lokasi_kerja')
                                            <span class="invalid-feedback" role="alert">
                                                {{$message}}
                                            </span>
                                        @enderror
                                        <small>Maksimal 255 karakter</small>
                                </div>

                                <div class="form-group">
                                    <label for="jenis_pekerjaan">Jenis Pekerjaan <small class="text-danger">*</small></label>
                                        <div class="input-group">
                                            <select class="custom-select" id="jenis_pekerjaan" name="jenis_pekerjaan" valu>
                                              <option  value="Full-Time" @if ($career->jenis_pekerjaan=="Full-Time")
                                                {{ 'selected="selected"' }}
                                              @endif >Full-Time</option>
                                              <option value="Part-Time" @if ($career->jenis_pekerjaan=="Part-Time")
                                                {{ 'selected="selected"' }}
                                              @endif>Part-Time</option>
                                              <option value="Internship" @if ($career->jenis_pekerjaan=="Internship")
                                                {{ 'selected="selected"' }}
                                              @endif>Internship</option>
                                            </select>
                                          </div>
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
                                        <input type="text" class="form-control float-right @error('deadline_pendaftaran') is-invalid @enderror" id="reservation"
                                            name="deadline_pendaftaran" value="{{$career->deadline_pendaftaran}}">
                                            @error('deadline_pendaftaran')
                                            <span class="invalid-feedback" role="alert">
                                                {{$message}}
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="jenis_pelaksanaan">Jenis Pelaksanaan <small class="text-danger">*</small></label>
                                    <<div class="input-group">
                                        <select class="custom-select" id="jenis_pelaksanaan" name="jenis_pelaksanaan" valu>
                                          <option  value="On Site" @if ($career->jenis_pelaksanaan=="On Site")
                                            {{ 'selected="selected"' }}
                                          @endif >On Site</option>
                                          <option value="Remote" @if ($career->jenis_pelaksanaan=="Remote")
                                            {{ 'selected="selected"' }}
                                          @endif>Remote</option>
                                          <option value="Hybrid" @if ($career->jenis_pelaksanaan=="Hybrid")
                                            {{ 'selected="selected"' }}
                                          @endif>Hybrid</option>
                                        </select>
                                      </div>
                                </div>
                                <div class="row form-group ">
                                    <label for="deskripsi" class="col-md-12 control-label required">Deskripsi <small class="text-danger">*</small></label>
                                    <div class="col-md-12">
                                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="summernote" name="deskripsi" cols="50"
                                            rows="10">{{$career->deskripsi}}</textarea>
                                            @error('deskripsi')
                                            <span class="invalid-feedback" role="alert">
                                                {{$message}}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin memperbarui pekerjaan ini?')">Submit</button>
                                </div>
                        </form>
                    </div>
                    <!-- /.card -->
                    <!--/.col (right) -->
                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
    </section>

    @endif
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
    $("#logo_perusahaan").change(function(){
        $("#nama_logo_perusahaan").text(this.files[0].name);
    });
</script>
<script>
    $('#summernote').summernote({
        placeholder: "Masukkan konten artikel"
    })
</script>
@endsection