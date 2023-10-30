@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content')

    <div class="d-none d-sm-block position-absolute">
        <object data="{{ asset('/images/bg-home.svg') }}" type="image/svg+xml" class="bg-home"></object>
    </div>

    {{-- TENTANG KABINET --}}
    <section class="container position-relative text-center" style="margin-top: 100px;">

        <h2 class="section-title mt-5 mb-5 text-center">
            Tentang Kabinet Nawasena
        </h2>

        {{-- KABINET NAWASENA --}}
        <div class="card d-flex mb-3 p-5 text-center">
            <div class="row">
                <div class="col-12 text-center">
                    <img src="{{ asset('images/Kabinet/LOGO NAWASENA F1.png') }}" alt="Logo 1" width="214" height="214">
                </div>
                <div class="col-12">
                    <div class="card-body">
                        <h5 class="card-title pb-3 fw-bold">Kabinet Nawasena</h5>
                        <p class="text-start">
                            Dalam bahasa Sanskerta, "Nawa" dapat diartikan sebagai "sembilan." Dalam konteks ini, "Nawa" mungkin mewakili kesembilan aspek penting atau dimensi yang perlu diperhatikan atau dikembangkan dalam mencapai masa depan yang cerah. Ini dapat mencakup bidang pendidikan dan akademik, inovasi dan teknologi, kolaborasi dan jaringan, kepemimpinan dan pengembangan diri, kewirausahaan dan inisiatif, riset dan pengembangan, berkelanjutan dan lingkungan, pelayanan masyarakat, serta kebudayaan dan kreativitas.
                        </p>
                        <p class="text-start">
                            "Sena" dalam bahasa Sanskerta berarti "pasukan" atau "kelompok". Dalam konteks ini, "Sena" mungkin menggambarkan semangat solidaritas, kerja sama, dan kekuatan kolektif dalam mencapai masa depan yang cerah. Ini menekankan pentingnya berkolaborasi dan bekerjasama sebagai sebuah "pasukan" yang kuat untuk mencapai tujuan kepengurusan.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <img src="{{ asset('images/Vector.png') }}" style="z-index: 1; position: relative;" class="mb-3">

        {{-- VISI HIMPUNAN --}}
        <div class="card mb-3 p-5 text-center">
            <div class="col d-flex justify-content-center pb-3">
                <h5 class="card-title fw-bold">Visi Himpunan</h5>
            </div>
            <div class="row">
                <div class="col d-flex justify-content-center">
                    <p class="text-center">
                        Menjadikan HMIF ITERA sebagai sarana pengembangan mahasiswa program studi Teknik informatika ITERA yang kolaboratif dengan berdasarkan keprofesian dan kekeluargaan.
                    </p>
                </div>
            </div>
        </div>

        <img src="{{ asset('images/Vector.png') }}" style="z-index: 1; position: relative;" class="mb-3">

        {{-- MISI HIMPUNAN --}}
        <div class="card mb-3 p-5">
            <div class="col d-flex justify-content-center pb-3">
                <h5 class="card-title fw-bold">Misi Himpunan</h5>
            </div>
            <div>
                <ul class="list-group list-misi">
                    <li class="list-group-item p-3 border-0" style="background-color: #eefff0; color: black"><i>1. Menciptakan ekosistem yang ideal bagi para anggota HMIF ITERA untuk berkarya dan berinovasi.</i></li>
                    <li class="list-group-item p-3 border-0" style="background-color: #fbfff8; color: black"><i>2. Mewujudkan kondisi internal yang dapat mengakomodir kebutuhan keprofesian.</i></li>
                    <li class="list-group-item p-3 border-0" style="background-color: #eefff0; color: black"><i>3. Menumbuhkan semangat kolaborasi antar elemen secara internal maupun eksternal.</i></li>
                    <li class="list-group-item p-3 border-0" style="background-color: #fbfff8; color: black"><i>4. Menjadi wadah untuk menampung minat dan bakat agar mengembangkan potensi anggota HMIF ITERA.</i></li>
                </ul>
            </div>
        </div>

        {{-- ORGANIGRAM --}}
        <img src="{{ asset('images/Vector.png') }}" style="z-index: 1; position: relative;" class="mb-3">

        <div class="card mb-3 p-5 text-center">
            <div class="d-flex justify-content-center">
                <h5 class="card-title fw-bold">Organigram Kabinet Nawasena</h5>
            </div>

            <img src="{{asset('images/Kabinet/ORGANIGRAM_NAWASENA.png')}}" style="z-index: 1; position: relative;" class="pb-1">

            <div class="mt-2 d-flex justify-content-center">
                <a href="" class="border-0 p-3 text-center" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample" data-bs-target="offcanvas" id=button-primary>Perbesar Organigram</a>
            </div>

            <div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel_nawasena" style="height: 100vh;">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasExampleLabel_nawasena"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body" style="height: 100%; overflow: auto;">
                    <img src="{{ asset('images/Kabinet/ORGANIGRAM_NAWASENA.png') }}" style="z-index: 1; max-width: 100%;">
                </div>
            </div>
        </div>

        <img src="{{ asset('images/Vector.png') }}" style="z-index: 1; position: relative;" class="mb-3">

        {{-- KABINET SEBELUMNYA --}}
        <div class="card border-0 mb-3 p-4 text-center">
            <div class="col d-flex justify-content-center">
                <h5 class="card-title fw-bold">Kabinet Sebelumnya</h5><br>
            </div><br>

            {{-- KABINET ADIKACITA --}}
            <div class="card mb-3 p-3">
                <div class="card-body">
                    <img src="{{ asset('images/Kabinet/20221121_220150-kabinet-adikacitanobg.png') }}" alt="Logo Kabinet Adikacita" width="200" height="200">
                    <h4>Kabinet Adikacita</h4>
                </div>

                <div class="mt-2 d-flex justify-content-center">
                    <a href="" class="p-3 text-center" type="button" data-bs-toggle="collapse" data-bs-target="#Organigram_Nawasena" aria-expanded="false" aria-controls="collapseExample" id=button-all-outline>Lihat Organigram</a>
                </div>

                <div class="collapse mt-4" id="Organigram_Nawasena">
                    <div class="card card-body">
                        <img src="{{ asset('images/Kabinet/20221121_221015-kabinet-organigram.png') }}" style="z-index: 1; position: relative;">
                    </div>
                </div>
            </div>

            {{-- KABINET DINAMIS --}}
            <div class="card mb-3 p-3">
                <div class="card-body">
                    <img src="{{ asset('images/Kabinet/logo_dummy.png') }}" alt="Logo Kabinet Dinamis" width="200" height="200">
                    <h4>Kabinet Dinamis</h4>
                </div>

                <div class="mt-2 d-flex justify-content-center">
                    <a href="" class="p-3 text-center" type="button" data-bs-toggle="collapse" data-bs-target="#Organigram_Dinamis" aria-expanded="false" aria-controls="collapseExample" id=button-all-outline>Lihat Organigram</a>
                </div>

                <div class="collapse mt-4" id="Organigram_Dinamis">
                    <div class="card card-body">
                        <img src="{{ asset('images/Kabinet/ORGANIGRAM_DINAMIS.png') }}" style="z-index: 1; position: relative;">
                    </div>
                </div>
            </div>

            {{-- KABINET MOMENTUM --}}
            <div class="card mb-3 p-3">
                <div class="card-body">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo 1" width="214" height="214">
                    <h4>Kabinet Momentum</h4>
                </div>

                <div class="mt-2 d-flex justify-content-center">
                    <a href="" class="p-3 text-center" type="button" data-bs-toggle="collapse" data-bs-target="#Organigram_Momentum" aria-expanded="false" aria-controls="collapseExample" id=button-all-outline>Lihat Organigram</a>
                </div>

                <div class="collapse mt-4" id="Organigram_Momentum">
                    <div class="card card-body">
                        <img src="{{ asset('images/Kabinet/ORGANIGRAM_MOMENTUM.png') }}" style="z-index: 1; position: relative;">
                    </div>
                </div>
            </div>

            {{-- KABINET SERSAN --}}
            <div class="card mb-3 p-3">
                <div class="card-body">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo 1" width="214" height="214">
                    <h4>Kabinet Sersan</h4>
                </div>

                <div class="mt-2 d-flex justify-content-center">
                    <a href="" class="p-3 text-center" type="button" data-bs-toggle="collapse" data-bs-target="#Organigram_Sersan" aria-expanded="false" aria-controls="collapseExample" id=button-all-outline>Lihat Organigram</a>
                </div>

                <div class="collapse mt-4" id="Organigram_Sersan">
                    <div class="card card-body">
                        <img src="{{ asset('images/Kabinet/ORGANIGRAM_SERSAN.png') }}" style="z-index: 1; position: relative;">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

<!-- Optional JavaScript; choose one of the two! -->

@section('javascripts')
@endsection
