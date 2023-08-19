<?php

namespace App\Http\Controllers\AdminSpaces;
use App\Http\Helpers\FileManipulation;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Career1;

class Career1Controller extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $career = Career1::all();
        $title = 'Pekerjaan';
        return view('auth/Admin.Career1.index', compact('career','title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $title = "Tambah Pekerjaan";
        return view('auth/Admin.Career1.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $file_manipulation = new FileManipulation;
        $request->validate([
            'judul' => 'required|string|max:255',
            'nama_perusahaan' => 'required|string|max:255',
            'lokasi_kerja' => 'required|string|max:255',
            'jenis_pekerjaan' => 'required|string|max:255',
            'deadline_pendaftaran' => 'required|string|max:255',
            'jenis_pelaksanaan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'logo_perusahaan' => 'required|mimes:jpeg,jpg,png|max:2048'
            ]
        );

        $dateArray = explode(" - ", $request->deadline_pendaftaran);

        $gambar = $request->file('logo_perusahaan');
            // dd($gambar);
        $career = new Career1;
        $career->judul = $request->judul;
        $career->nama_perusahaan = $request->nama_perusahaan;
        $career->lokasi_kerja = $request->lokasi_kerja;
        $career->jenis_pekerjaan = $request->jenis_pekerjaan;
        $career->mulai_pendaftaran = $dateArray[0];
        $career->deadline_pendaftaran = $dateArray[1];
        $career->jenis_pelaksanaan = $request->jenis_pelaksanaan;
        $career->deskripsi = $request->deskripsi;

        if ($gambar) {
            $career->logo_perusahaan = $file_manipulation->getFileName($gambar, 'cr1');
        }

        $career->save();

        if ($gambar) {
            $file_manipulation->upload($gambar, $career->logo_perusahaan, '/images/Career1/');
        }

        return redirect('/adminCareer1');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $career = Career1::find($id);
        $title = "Update Pekerjaan";
        return view('auth/Admin.Career1.update', compact('career', 'title'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $file_manipulation = new FileManipulation;

        $request->validate([
            'judul' => 'required|string|max:255',
            'nama_perusahaan' => 'required|string|max:255',
            'lokasi_kerja' => 'required|string|max:255',
            'jenis_pekerjaan' => 'required|string|max:255',
            'deadline_pendaftaran' => 'required|string|max:255',
            'jenis_pelaksanaan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'logo_perusahaan' => 'mimes:jpeg,jpg,png|max:2048'
            ]
        );

        $gambar = $request->file('logo_perusahaan');
        $dateArray = explode(" - ", $request->deadline_pendaftaran);

        $career = Career1::find($id);

        $career->judul = $request->judul;
        $career->nama_perusahaan = $request->nama_perusahaan;
        $career->lokasi_kerja = $request->lokasi_kerja;
        $career->jenis_pekerjaan = $request->jenis_pekerjaan;
        $career->mulai_pendaftaran = $dateArray[0];
        $career->deadline_pendaftaran = $dateArray[1];
        $career->jenis_pelaksanaan = $request->jenis_pelaksanaan;
        $career->deskripsi = $request->deskripsi;
        
        if ($gambar) {
            $oldGambar = $career->logo_perusahaan;
            $career->logo_perusahaan = $file_manipulation->getFileName($gambar, 'cr1');
        }

        $career->save();

        if ($gambar) {
            $file_manipulation->update($gambar,$oldGambar, $career->logo_perusahaan, '/images/Career1/');
        }

        return redirect('adminCareer1');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $file_manipulation = new FileManipulation;
        $career = Career1::find($id);
        $career->delete();
        $file_manipulation->delete($career->logo_perusahaan, '/images/Career1/');

        return redirect('/adminCareer1');
    }
}
