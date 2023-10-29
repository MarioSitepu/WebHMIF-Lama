@extends('GeneralUser.layouts.master')

@section('styles')
@endsection

@section('content')

    <div class="d-none d-sm-block position-absolute">
        <object data="{{ asset('/images/bg-home.svg') }}" type="image/svg+xml" class="bg-home"></object>
    </div>

    {{-- Konten Kabinet HMIF --}}
    <section class="container position-relative text-center" style="margin-top: 100px;">
        <p class="h1 text-center fa-w-1 mt-5 mb-5">Tentang Kabinet Nawasena</p>

        {{-- Bagian "Kabinet Nawasena" --}}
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

        {{-- Bagian "Visi Himpunan" --}}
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

        {{-- Bagian "Misi Himpunan" --}}
        <div class="card mb-3 p-5">
            <div class="col d-flex justify-content-center pb-3">
                <h5 class="card-title fw-bold">Misi Himpunan</h5>
            </div>
            <div>
                <ul class="list-group list-misi">
                    <li class="list-group-item p-3 border-0" style="background-color: #eefff0; color: black"><i>1. Menciptakan ekosistem yang ideal bagi para anggota HMIF ITERA untuk berkarya dan berinovasi.</i></li>
                    <li class="list-group-item p-3 border-0" style="background-color: #fbfff8; color: black"><i>2. Mewujudkan kondisi internal yang dapat mengakomodir kebutuhan keprofesian.</i></li>
                    <li class="list-group-item p-3 border-0" style="background-color: #eefff0; color: black"><i>3. Menumbuhkan semangat kolaborasi antar elemen secara internal yang maupun eksternal.</i></li>
                    <li class="list-group-item p-3 border-0" style="background-color: #fbfff8; color: black"><i>4. Menjadi wadah untuk menampung minat dan bakat agar mengembangkan potensi anggota HMIF ITERA.</i></li>
                </ul>
            </div>
        </div>

        {{-- Bagian "Organigram" --}}
        <img src="{{ asset('images/Vector.png') }}" style="z-index: 1; position: relative;" class="mb-3">

        <div class="card mb-3 p-5 text-center">
            <div class="d-flex justify-content-center">
                <h5 class="card-title fw-bold">Organigram Kabinet Nawasena</h5>
            </div>

            <img src="{{asset('images/Kabinet/organigram_kabinet_nawasena.png')}}" style="z-index: 1; position: relative;" class="pb-1">

            <button class="btn btn-success" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample" data-bs-target="offcanvas" style="max-width: 100%; height: 56px; border-radius: 8px">
                Perbesar Organigram
            </button>

            <div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel_nawasena" style="height: 100vh;">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasExampleLabel_nawasena"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body" style="height: 100%; overflow: auto;">
                    <img src="{{ asset('images/Kabinet/organigram_kabinet_nawasena.png') }}" style="z-index: 1; max-width: 100%;">
                </div>
            </div>
        </div>

        <img src="{{ asset('images/Vector.png') }}" style="z-index: 1; position: relative;" class="mb-3">

        {{-- Bagian "Kabinet Sebelumnya" --}}
        <div class="card mb-3 p-4 text-center">
            <div class="col d-flex justify-content-center">
                <h5 class="card-title fw-bold">Kabinet Sebelumnya</h5><br>
            </div><br>

            {{-- Kabinet Adikacita --}}
            <div class="card mb-3 p-3">
                <div class="card-body">
                    <img src="{{ asset('images/Kabinet/20221121_220150-kabinet-adikacitanobg.png') }}" alt="Logo 1" width="214" height="214">
                    <h4>Kabinet Adikacita</h4>
                </div>

                <button class="btn btn-outline-success" type="button" data-bs-toggle="collapse" data-bs-target="#Organigram_Nawasena" aria-expanded="false" aria-controls="collapseExample" style="max-width: 100%; height: 56px; border-radius: 8px;">
                    Perbesar Organigram
                </button>

                <div class="collapse mt-4" id="Organigram_Nawasena">
                    <div class="card card-body">
                        <img src="{{ asset('images/Kabinet/20221121_221015-kabinet-organigram.png') }}" style="z-index: 1; position: relative;">
                    </div>
                </div>
            </div>

            {{-- Kabinet Sersan --}}
            <div class="card mb-3 p-3">
                <div class="card-body">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo 1" width="214" height="214">
                    <h4>Kabinet Sersan</h4>
                </div>

                <button class="btn btn-outline-success" type="button" data-bs-toggle="collapse" data-bs-target="#Organigram_Sersan" aria-expanded="false" aria-controls="collapseExample" style="max-width: 100%; height: 56px; border-radius: 8px;">
                    Perbesar Organigram
                </button>

                <div class="collapse" id="Organigram_Sersan">
                    <div class="card card-body">
                        <p class="text">Organigram tidak tersedia</p>
                    </div>
                </div>
            </div>

            {{-- Kabinet Momentum --}}
            <div class="card mb-3 p-3">
                <div class="card-body">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo 1" width="214" height="214">
                    <h4>Kabinet Momentum</h4>
                </div>

                <button class="btn btn-outline-success" type="button" data-bs-toggle="collapse" data-bs-target="#Organigram_Momentum" aria-expanded="false" aria-controls="collapseExample" style="max-width: 100%; height: 56px; border-radius: 8px;">
                    Perbesar Organigram
                </button>

                <div class="collapse" id="Organigram_Momentum">
                    <div class="card card-body">
                        <p class="text">Organigram tidak tersedia</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

<!-- Optional JavaScript; choose one of the two! -->

@section('javascripts')
@endsection
