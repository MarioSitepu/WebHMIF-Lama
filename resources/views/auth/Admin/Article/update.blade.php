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
                    <h1>Edit Article</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('adminArticle') }}">Article</a></li>
                        <li class="breadcrumb-item active">Edit Article</li>
                    </ol>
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
                        <form action="{{ url('adminArticle/' . $article->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="_method" value="PUT">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="judul">Judul <small class="text-danger">*</small></label>
                                    <input type="text" class="form-control @error('judul') is-invalid @enderror"
                                        id="judul" name="judul" placeholder="Masukkan judul artikel"
                                        value="{{ $article->judul }}" maxlength="255">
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
                                        class="file custom-file-label @error('thumbnail') is-invalid @enderror"
                                        data-show-preview="true">
                                    @error('thumbnail')
                                    <span class="invalid-feedback" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                    <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                </div>
                                
                                
                                <div class="form-group" style="margin-top: 30px">
                                    <label for="photo1">Photo 1</label><br>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input id="photo1" name="photo1" type="file"
                                                class="custom-file-input @error('photo1') is-invalid @enderror">
                                            <label id="nama_photo1" class="custom-file-label"
                                                for="photo1">{{$article->photo1}}</label>
                                            @error('photo1')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    @if ($article->photo1)
                                    <div class="form-check ml-1" style="margin:auto">
                                        <input type="checkbox" class="form-check-input" name="isDeletePhoto1"
                                            id="isDeletePhoto1" id="">
                                        <label class="form-check-label" for="isDeletePhoto1">
                                            <strong class="text-danger">Hapus Foto 1</strong>
                                        </label>
                                    </div>
                                    @endif
                                </div>

                                
                                <div class="form-group" style="margin-top: 30px">
                                    <label for="photo2">Photo 2</label><br>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input id="photo2" name="photo2" type="file"
                                                class="custom-file-input @error('photo2') is-invalid @enderror">
                                            <label id="nama_photo2" class="custom-file-label"
                                                for="photo2">{{$article->photo2}}</label>
                                            @error('photo2')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                            @enderror

                                        </div>
                                    </div>
                                    <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    @if ($article->photo2)
                                    <div class="form-check ml-1" style="margin:auto">
                                        <input type="checkbox" class="form-check-input" name="isDeletePhoto2"
                                            id="isDeletePhoto2" id="">
                                        <label class="form-check-label" for="isDeletePhoto2">
                                            <strong class="text-danger">Hapus Foto 2</strong>
                                        </label>
                                    </div>
                                    @endif
                                </div>


                                
                                <div class="form-group" style="margin-top: 30px">
                                    <label for="photo3">Photo 3</label><br>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input id="photo3" name="photo3" type="file"
                                                class="custom-file-input @error('photo3') is-invalid @enderror">
                                            <label id="nama_photo3" class="custom-file-label"
                                                for="photo3">{{$article->photo3}}</label>
                                            @error('photo3')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                            @enderror

                                        </div>
                                    </div>
                                    <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    @if ($article->photo3)
                                    <div class="form-check ml-1" style="margin:auto">
                                        <input type="checkbox" class="form-check-input" name="isDeletePhoto3"
                                            id="isDeletePhoto3" id="">
                                        <label class="form-check-label" for="isDeletePhoto3">
                                            <strong class="text-danger">Hapus Foto 3</strong>
                                        </label>
                                    </div>
                                    @endif
                                </div>


                                <div class="form-group" style="margin-top: 30px">
                                    <label for="photo4">Photo 4</label><br>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input id="photo4" name="photo4" type="file"
                                                class="custom-file-input @error('photo4') is-invalid @enderror">
                                            <label id="nama_photo4" class="custom-file-label"
                                                for="photo4">{{$article->photo4}}</label>
                                            @error('photo4')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                            @enderror

                                        </div>
                                    </div>
                                    <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    @if ($article->photo4)
                                    <div class="form-check ml-1" style="margin:auto">
                                        <input type="checkbox" class="form-check-input" name="isDeletePhoto4"
                                            id="isDeletePhoto4" id="">
                                        <label class="form-check-label" for="isDeletePhoto4">
                                            <strong class="text-danger">Hapus Foto 4</strong>
                                        </label>
                                    </div>
                                    @endif
                                </div>


                                <div class="form-group" style="margin-top: 30px">
                                    <label for="photo5">Photo 5</label><br>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input id="photo5" name="photo5" type="file"
                                                class="custom-file-input @error('photo5') is-invalid @enderror">
                                            <label id="nama_photo5" class="custom-file-label"
                                                for="photo5">{{$article->photo5}}</label>
                                            @error('photo5')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                            @enderror

                                        </div>
                                    </div>
                                    <small>Masukkan gambar berekstensi jpg/jpeg/png dan berukuran < 2MB</small>
                                    @if ($article->photo5)
                                    <div class="form-check ml-1" style="margin:auto">
                                        <input type="checkbox" class="form-check-input" name="isDeletePhoto5"
                                            id="isDeletePhoto5" id="">
                                        <label class="form-check-label" for="isDeletePhoto5">
                                            <strong class="text-danger">Hapus Foto 5</strong>
                                        </label>
                                    </div>
                                    @endif
                                </div>


                                {{-- <div class="form-group" style="margin-top: 30px">
                                    <label for="">Photo 5</label><br>
                                    <input id="photo5" name="photo5" type="file"
                                        class="file custom-file-label @error('photo5') is-invalid @enderror"  data-show-preview="false">
                                    @error('photo5')
                                    <span class="invalid-feedback" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                    @if ($article->photo5)
                                    <input type="checkbox" name="isDeletePhoto5" id=""> Mark to delete
                                    @endif
                                </div> --}}

                                <div class="form-group">
                                    <label for="divisi_pemosting">Divisi <small class="text-danger">*</small></label>
                                    <input type="text"
                                        class="form-control @error('divisi_pemosting') is-invalid @enderror"
                                        id="divisi_pemosting" name="divisi_pemosting" placeholder="Masukkan divisi penulis artikel"
                                        value="{{ $article->divisi_pemosting }}" maxlength="255">
                                    @error('divisi_pemosting')
                                    <span class="invalid-feedback" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                    <small>Maksimal 255 karakter</small>
                                </div>
                                <!-- Date range -->
                                {{-- <div class="form-group">
                                    <div class="input-group"> --}}
                                        {{-- <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="far fa-calendar-alt"></i>
                                            </span>
                                        </div> --}}
                                        <input type="hidden" class="form-control float-right" id=""
                                            name="tanggal_posting" value="{{ $article->tanggal_posting }}">
                                        {{--
                                    </div>
                                </div> --}}

                                <div class="row form-group ">
                                    <label for="content" class="col-md-12 control-label required">Content <small class="text-danger">*</small></label>
                                    <div class="col-md-12">
                                        <textarea class="form-control @error('content') is-invalid @enderror"
                                            id="summernote" name="content" cols="50"
                                            rows="10">{{ $article->content }}</textarea>
                                        @error('content')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin memperbarui artikel ini?')">Submit</button>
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
    $("#photo_1").change(function(){
        $("#nama_photo_1").text(this.files[0].name);
    });
    $("#photo_2").change(function(){
        $("#nama_photo_2").text(this.files[0].name);
    });
    $("#photo_3").change(function(){
        $("#nama_photo_3").text(this.files[0].name);
    });
    $("#photo_4").change(function(){
        $("#nama_photo_4").text(this.files[0].name);
    });
    $("#photo_5").change(function(){
        $("#nama_photo_5").text(this.files[0].name);
    });
       
        $("#thumbnail").fileinput({
            showUpload: false,
            required: false,
            initialPreview: [
                "<img src='{{ asset('/images/Article/' . $article->thumbnail) }}' class='file-preview-image' alt='Photo 5' title='Photo 5'>",
            ],
            showRemove: false,
            allowedFileExtensions: ["jpg", "png", "jpeg"]
        });
</script>
<script>
    $('#summernote').summernote({
        placeholder: "Masukkan konten artikel"
    })
</script>
@endsection