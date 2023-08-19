<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{$title}}</title>
  <link rel="icon" href={{asset('images/logo.png')}} type="image/gif">

  <!-- Google Font: Source Sans Pro -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KyZXEAg3QhqLMpG8r+8fhAXLRk2vvoC2f3B09zVXn8CA5QIVfZOJ3BCsw2P0p/We" crossorigin="anonymous">
  <link rel="stylesheet" href="{{asset('admin/plugins/fontawesome-free/css/all.min.css')}} ">
  <link rel="stylesheet" href="{{asset('general/styles.css')}} ">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.0/font/bootstrap-icons.css">
  @yield('styles')
</head>

<body>

  <!-- Preloader -->

  @include('GeneralUser.layouts.navbar')

    <!-- Content Wrapper. Contains page content -->
    <div class="container-fluid">
        @yield('content')
    </div>


  @include('GeneralUser.layouts.footer')

  {{-- <a href="#">
    <div class="write">
      <i class="fa fa-chevron-up" aria-hidden="true"></i>
    </div>
  </a> --}}

  <a href="#" class="write back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>


  <!-- Option 1: Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-U1DAWAznBHeqEIlVSCgzq+c9gqGAJn5c/t99JyeKa9xxaYpSvHU5awsuZVVFIhvj" crossorigin="anonymous">
  </script>
  
  <!-- Template Main JS File -->
  <script src="{{asset('general/main.js')}}"></script>
  @yield('javascripts')
</body>

</html>