<?php

namespace App\Http\Controllers\AdminSpaces;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Club;
use App\Http\Helpers\FileManipulation;

class ClubController extends Controller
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
        $data['club'] = Club::all();
        $data['title'] = 'Club';
        return view('auth.Admin.Club.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['title'] = 'Create Club';
        return view('auth.Admin.Club.create', $data);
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
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:255',
            'image' => 'mimes:jpeg,jpg,png|max:2048'
        ]);

        if(!empty($request->file('image'))){        
            $image = $request->file('image');

            $file = new FileManipulation;
            $image_name = $file->getFileName($image, 'club');
    
            $file->upload($image, $image_name, '/images/Club');
    
            $data = [
                'nama' => $request->input('nama'),
                'deskripsi' => $request->input('deskripsi'),
                'logo' => $image_name
            ];
        } else{
            $data = [
                'nama' => $request->input('nama'),
                'deskripsi' => $request->input('deskripsi'),
            ];
        }

        Club::create($data);
        return redirect('/adminClub');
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
        $data['club'] = Club::find($id);
        $data['title'] = 'Edit Club';
        return view('auth.Admin.Club.edit', $data);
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
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:255',
            'image' => 'mimes:jpeg,jpg,png|max:2048'
        ]);

        if(!empty($request->file('image'))){ 
            $old_image = Club::find($id)['logo'];
            
            $file = new FileManipulation;
            if(!empty($old_image)){
                $file->delete($old_image, '/images/Club/');
            }

            $new_image = $request->file('image');
            $new_image_name = $file->getFileName($new_image, 'club');
            $file->upload($new_image, $new_image_name, '/images/Club');

            $data = [
                'nama' => $request->input('nama'),
                'deskripsi' => $request->input('deskripsi'),
                'logo' => $new_image_name
            ];
        } else{
            $data = [
                'nama' => $request->input('nama'),
                'deskripsi' => $request->input('deskripsi'),
            ];
        }

        Club::where('id', $id)->update($data);
        return redirect('/adminClub');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $club = Club::find($id);

        if(!empty($club['logo'])){
            $file = new FileManipulation;
            $file->delete($club['logo'], '/images/Club/');
        }

        $club->delete();
        return redirect('/adminClub');
    }
}
