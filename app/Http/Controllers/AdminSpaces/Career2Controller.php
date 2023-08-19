<?php

namespace App\Http\Controllers\AdminSpaces;

use App\Http\Controllers\Controller;
use App\Http\Helpers\FileManipulation;

use Illuminate\Http\Request;
use App\Models\Career2;


class Career2Controller extends Controller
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
        $career = Career2::all();
        $title = 'Portal Kerja';
        return view('auth/Admin.Career2.index', compact('career','title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $title = "Tambah Portal Kerja";
        return view('auth/Admin.Career2.create', compact('title'));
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
            'link_recruiting_platform' => 'required|string|max:255',
            'logo_recruiting_platform' => 'required|mimes:jpeg,jpg,png|max:2048'
            ]
        );

        $file_manipulation = new FileManipulation;
        $gambar = $request->file('logo_recruiting_platform');

        $career = new Career2;
        
        $career->link_recruiting_platform = $request->link_recruiting_platform;
        if($gambar){
            $career->logo_recruiting_platform = $file_manipulation->getFileName($gambar, 'cr2');
        }
        $career->save();
        if($gambar){
            $file_manipulation->upload($gambar, $career->logo_recruiting_platform, '/images/Career2/');
        }
        
        return redirect('/adminCareer2');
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
        $career = Career2::find($id);
        $title = "Edit Portal Kerja";
        return view('auth/Admin.Career2.update', compact('career', 'title'));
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
            'link_recruiting_platform' => 'required|string|max:255',
            'logo_recruiting_platform' => 'mimes:jpeg,jpg,png|max:2048'
            ]
        );

        $gambar = $request->file('logo_recruiting_platform');
        $file_manipulation = new FileManipulation;
        

        $career = Career2::find($id);
        
        $career->link_recruiting_platform = $request->link_recruiting_platform;

        if($gambar){
            $oldGambar = $career->logo_recruiting_platform;
            $career->logo_recruiting_platform = $file_manipulation->getFileName($gambar, 'cr2');
        }
        $career->save();
        if($gambar){
            $file_manipulation->update($gambar,$oldGambar, $career->logo_recruiting_platform, '/images/Career2/');
        }
        
        return redirect('/adminCareer2');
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
        $career = Career2::find($id);
        $career->delete();
        $file_manipulation->delete($career->logo_recruiting_platform, '/images/Career2/');

        return redirect('/adminCareer2');
    }
}
