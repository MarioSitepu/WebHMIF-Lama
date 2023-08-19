@extends('layouts.master')

@section('styles')

    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/daterangepicker/daterangepicker.css') }} ">

    {{-- summernote --}}
    <link rel="stylesheet" href="{{ asset('admin/plugins/summernote/summernote-bs4.min.css') }}">
    <!-- CodeMirror -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/codemirror/codemirror.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/codemirror/theme/monokai.css') }}">
    <!-- SimpleMDE -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/simplemde/simplemde.min.css') }}">
    <!-- bootstrap 5.x or 4.x is supported. You can also use the bootstrap css 3.3.x versions -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css"
        crossorigin="anonymous">

    <!-- default icons used in the plugin are from Bootstrap 5.x icon library (which can be enabled by loading CSS below) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.min.css"
        crossorigin="anonymous">

    <!-- alternatively you can use the font awesome icon library if using with `fas` theme (or Bootstrap 4.x) by uncommenting below. -->
    <!-- link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.3/css/all.css" crossorigin="anonymous" -->

    <!-- the fileinput plugin styling CSS file -->
    <link href="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.2.3/css/fileinput.min.css" media="all"
        rel="stylesheet" type="text/css" />

@endsection

@section('content')


    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Tambah Article</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ url('adminArticle') }}">Article</a></li>
                            <li class="breadcrumb-item active">Tambah Article</li>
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
                            <form action="{{ url('adminArticle') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="judul">Judul <small class="text-danger">*</small></label>
                                        <input type="text" class="form-control @error('judul') is-invalid @enderror"
                                            id="judul" name="judul" placeholder="Masukkan judul artikel" maxlength="255">
                                        @error('judul')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                        <small>Maksimal 255 karakter</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="thumbnail">Thumbnail <small class="text-danger">*</small></label>
                                        <input id="thumbnail" name="thumbnail" type="file"
                                            class="file custom-file-label @error('thumbnail') is-invalid @enderror" accept=".jpg, .jpeg, .png">
                                        @error('thumbnail')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                        <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    </div>

                                    <div class="form-group">
                                        <label for="photo1">Photo 1</label>
                                        <input id="photo1" name="photo1" type="file"
                                            class="file custom-file-label @error('photo1') is-invalid @enderror"
                                            data-show-preview="false" accept=".jpg, .jpeg, .png">
                                        @error('photo1')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                        <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="photo2">Photo 2</label>
                                        <input id="photo2" name="photo2" type="file"
                                            class="file custom-file-label @error('photo2') is-invalid @enderror"
                                            data-show-preview="false" accept=".jpg, .jpeg, .png">
                                        @error('photo2')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                        <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="photo3">Photo 3</label>
                                        <input id="photo3" name="photo3" type="file"
                                            class="file custom-file-label @error('photo3') is-invalid @enderror"
                                            data-show-preview="false" accept=".jpg, .jpeg, .png">
                                        @error('photo3')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                        <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="photo4">Photo 4</label>
                                        <input id="photo4" name="photo4" type="file"
                                            class="file custom-file-label @error('photo4') is-invalid @enderror"
                                            data-show-preview="false" accept=".jpg, .jpeg, .png">
                                        @error('photo4')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                        <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Photo 5</label>
                                        <input id="photo5" name="photo5" type="file"
                                            class="file custom-file-label @error('photo5') is-invalid @enderror"
                                            data-show-preview="false" accept=".jpg, .jpeg, .png">
                                        @error('photo5')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                        <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="divisi_pemosting">Divisi <small class="text-danger">*</small></label>
                                        <input type="text"
                                            class="form-control @error('divisi_pemosting') is-invalid @enderror"
                                            id="divisi_pemosting" name="divisi_pemosting" placeholder="Masukkan divisi penulis artikel" maxlength="255">
                                        @error('divisi_pemosting')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                        <small>Maksimal 255 karakter</small>
                                    </div>

                                    <input type="hidden" class="form-control float-right" id="" name="tanggal_posting"
                                        value="<?php echo date('Y/m/d'); ?>">

                                    <div class="row form-group ">
                                        <label for="content" class="col-md-12 control-label required">Content <small class="text-danger">*</small></label>
                                        <div class="col-md-12">
                                            <textarea class="form-control @error('content') is-invalid @enderror"
                                                id="summernote" name="content" cols="50" rows="10"></textarea>
                                            @error('content')
                                                <span class="invalid-feedback" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- /.card-body -->

                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin menyimpan artikel ini?')">Submit</button>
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
    <script src="{{ asset('admin/plugins/moment/moment.min.js') }} "></script>
    <script src="{{ asset('admin/plugins/daterangepicker/daterangepicker.js') }} "></script>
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
    <script src="{{ asset('admin/plugins/codemirror/codemirror.js') }}"></script>
    <script src="{{ asset('admin/plugins/codemirror/mode/css/css.js') }}"></script>
    <script src="{{ asset('admin/plugins/codemirror/mode/xml/xml.js') }}"></script>
    <script src="{{ asset('admin/plugins/codemirror/mode/htmlmixed/htmlmixed.js') }}"></script>
    <!-- Summernote -->
    <script src="{{ asset('admin/plugins/summernote/summernote-bs4.min.js') }}"></script>
    <script>
        $(function() {
            // Summernote
            $('#summernote').summernote()
            // CodeMirror
            CodeMirror.fromTextArea(document.getElementById("codeMirrorDemo"), {
                mode: "htmlmixed",
                theme: "monokai"
            });
        })
    </script>

    <!-- piexif.min.js is needed for auto orienting image files OR when restoring exif data in resized images and when you
        wish to resize images before upload. This must be loaded before fileinput.min.js -->
    <script src="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.2.3/js/plugins/piexif.min.js"
        type="text/javascript"></script>

    <!-- sortable.min.js is only needed if you wish to sort / rearrange files in initial preview. 
        This must be loaded before fileinput.min.js -->
    <script src="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.2.3/js/plugins/sortable.min.js"
        type="text/javascript"></script>
    <!-- the main fileinput plugin script JS file -->
    <script src="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.2.3/js/fileinput.min.js"></script>

    <!-- following theme script is needed to use the Font Awesome 5.x theme (`fas`). Uncomment if needed. -->
    <!-- script src="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.2.3/themes/fas/theme.min.js"></script -->

    <!-- optionally if you need translation for your language then include the locale file as mentioned below (replace LANG.js with your language locale) -->
    <script src="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.2.3/js/locales/LANG.js"></script>
    <script>
        $("#photo1").fileinput({
            showUpload: false,
            required: false,
    allowedFileExtensions: ["jpg", "png"]
        });
        $("#photo2").fileinput({
            showUpload: false,
            required: false,
    allowedFileExtensions: ["jpg", "png"]
        });
        $("#photo3").fileinput({
            showUpload: false,
            required: false,
    allowedFileExtensions: ["jpg", "png"]
        });
        $("#photo4").fileinput({
            showUpload: false,
            required: false,
    allowedFileExtensions: ["jpg", "png"]
        });
        $("#photo5").fileinput({
            showUpload: false,
            required: false,
    allowedFileExtensions: ["jpg", "png"]
        });
        $("#thumbnail").fileinput({
            showUpload: false,
            required: true,
            showClose: false,
            showRemove: false,
            
    allowedFileExtensions: ["jpg", "png"]
        });
    </script>
    <script>
        $('#summernote').summernote({
            placeholder: "Masukkan konten artikel",
        })
    </script>
@endsection
