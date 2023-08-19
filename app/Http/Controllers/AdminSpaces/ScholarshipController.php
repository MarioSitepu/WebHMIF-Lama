<?php

namespace App\Http\Controllers\AdminSpaces;

use App\Http\Controllers\Controller;
use App\Http\Helpers\FileManipulation;

use Illuminate\Http\Request;
use App\Models\Scholarship;

class ScholarshipController extends Controller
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
        $scholarship = Scholarship::all();
        $title = 'Scholarship';
        return view('auth/Admin.Scholarship.index', compact('scholarship','title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $title = "Tambah Scholarship";
        return view('auth/Admin.Scholarship.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_beasiswa' => 'required|string|max:255',
            'deadline' => 'required|string|max:255',
            'kontak' => 'required|string|max:255',
            'nama_penyelenggara' => 'required|string|max:255',
            'logo_penyelenggara' => 'required|mimes:jpeg,jpg,png|max:2048',
            'deskripsi' => 'required|string|max:255'
            ]
        );

        $file_manipulation = new FileManipulation;
        $gambar = $request->file('logo_penyelenggara');
        $dateArray = explode(" - ", $request->deadline);
        

        $scholarship = new Scholarship;
        $scholarship->nama_beasiswa = $request->nama_beasiswa;
        $scholarship->mulai_pendaftaran = $dateArray[0];
        $scholarship->deadline_pendaftaran = $dateArray[1];
        $scholarship->deskripsi = $request->deskripsi;
        $scholarship->kontak = $request->kontak;
        $scholarship->nama_penyelenggara = $request->nama_penyelenggara;

        if($gambar){
            $scholarship->logo_penyelenggara = $file_manipulation->getFileName($gambar, 'sch');
        }

        $scholarship->save();

        if($gambar){
            $file_manipulation->upload($gambar, $scholarship->logo_penyelenggara, '/images/Scholarship/');
        }

        return redirect('/adminScholarship');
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
        $scholarship = Scholarship::find($id);
        $title = "Update Scholarship";
        return view('auth/Admin.Scholarship.update', compact('scholarship', 'title'));
        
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
        
        $request->validate([
            'nama_beasiswa' => 'required|string|max:255',
            'deadline' => 'required|string|max:255',
            'kontak' => 'required|string|max:255',
            'nama_penyelenggara' => 'required|string|max:255',
            'logo_penyelenggara' => 'mimes:jpeg,jpg,png|max:2048',
            'deskripsi' => 'required|string|max:255'
            ]
        );

        $file_manipulation = new FileManipulation;
        $gambar = $request->file('logo_penyelenggara');
        $dateArray = explode(" - ", $request->deadline);

        $scholarship = Scholarship::find($id);

        $scholarship->nama_beasiswa = $request->nama_beasiswa;
        $scholarship->mulai_pendaftaran = $dateArray[0];
        $scholarship->deadline_pendaftaran = $dateArray[1];
        $scholarship->kontak = $request->kontak;
        $scholarship->deskripsi = $request->deskripsi;
        $scholarship->nama_penyelenggara = $request->nama_penyelenggara;
        $scholarship->nama_beasiswa = $request->nama_beasiswa;

        if($gambar){
            $oldImage = $scholarship->logo_penyelenggara;
            $scholarship->logo_penyelenggara = $file_manipulation->getFileName($gambar, 'sch');
        }

        $scholarship->save();

        if($gambar){
            $file_manipulation->update($gambar,$oldImage, $scholarship->logo_penyelenggara, '/images/Scholarship/');
        }

        return redirect('/adminScholarship');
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
        $scholarship = Scholarship::find($id);
        $scholarship->delete();

        $file_manipulation->delete($scholarship->logo_penyelenggara, '/images/Scholarship/');

        return redirect('/adminScholarship');
    }

    // public function refreshScholarship(){
    //     $date = date('Y-m-d');
    // }
}
