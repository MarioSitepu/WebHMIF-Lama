<?php

namespace App\Http\Controllers\AdminSpaces;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Kabinet;
use App\Http\Helpers\FileManipulation;

class MinistryController extends Controller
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
        $data['kabinet'] = Kabinet::all();
        $data['title'] = 'kabinet';
        return view('auth.Admin.Kabinet.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['title'] = 'Create Misi';
        return view('auth.Admin.Kabinet.create', $data);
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
            'misi' => 'required|string|max:255',
        ]);



        $misi = Kabinet::where('key', 'like', 'misi%')->get();
        $last_misi = substr($misi[count($misi)-1]->key, strpos($misi[count($misi)-1]->key, "_") + 1);
        $data = [
            'key'   => 'misi_'.($last_misi+1),
            'value' => $request->input('misi'),
        ];

        Kabinet::create($data);
        return redirect('/adminKabinet');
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
        $data['kabinet'] = Kabinet::find($id);
        $data['title'] = 'Edit Kabinet';
        return view('auth.Admin.Kabinet.edit', $data);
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
            'value' => 'required'
        ]);

        if($request->file('value')){
            $request->validate([
                'value' => 'mimes:png|max:2048'
            ]);
            $old_image = Kabinet::find($id)['value'];

            $file = new FileManipulation;
            if($old_image != 'logo_dummy.png' && $old_image != 'struktur_dummy.png'){
                $file->delete($old_image, '/images/Kabinet/');
            }

            $new_image = $request->file('value');
            $new_image_name = $file->getFileName($new_image, 'kabinet');
            $file->upload($new_image, $new_image_name, '/images/Kabinet');

            $data = [
                'value' => $new_image_name
            ];
        } else{
            $request->validate([
                'value' => 'required|string|max:255',
            ]);
            $data = [
                'value' => $request->input('value')
            ];
        }
        Kabinet::where('id', $id)->update($data);
        return redirect('/adminKabinet');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $kabinet = Kabinet::find($id);

        $kabinet->delete();
        return redirect('/adminKabinet');
    }
}
