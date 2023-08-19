<?php

namespace App\Http\Controllers\AdminSpaces;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Jumbotron;
use App\Http\Helpers\FileManipulation;

class JumbotronController extends Controller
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
        $data['jumbotron'] = Jumbotron::all();
        $data['title'] = 'Jumbotron';
        return view('auth.Admin.Jumbotron.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['title'] = 'Create Jumbotron';
        return view('auth.Admin.Jumbotron.create', $data);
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
            'title' => 'required|string|max:255',
            'image' => 'required|mimes:jpeg,jpg,png|max:2048'
        ]);

        $image = $request->file('image');

        $file = new FileManipulation;
        $image_name = $file->getFileName($image, 'jumbotron');

        $file->upload($image, $image_name, '/images/Jumbotron');

        $data = [
            'title' => $request->input('title'),
            'image' => $image_name
        ];
        Jumbotron::create($data);
        return redirect('/adminJumbotron');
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
        $data['jumbotron'] = Jumbotron::find($id);
        $data['title'] = 'Edit Jumbotron';
        return view('auth.Admin.Jumbotron.edit', $data);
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
            'title' => 'required|string|max:255',
            'image' => 'mimes:jpeg,jpg,png|max:2048'
        ]);
        if($request->file('image')){
            $old_image = Jumbotron::find($id)['image'];

            $file = new FileManipulation;
            if($old_image != 'dummy_jumbotron.jpg'){
                $file->delete($old_image, '/images/Jumbotron/');
            }

            $new_image = $request->file('image');
            $new_image_name = $file->getFileName($new_image, 'jumbotron');
            $file->upload($new_image, $new_image_name, '/images/Jumbotron');

            $data = [
                'title' => $request->input('title'),
                'image' => $new_image_name
            ];
        } else{
            $data = [
                'title' => $request->input('title')
            ];
        }
        Jumbotron::where('id', $id)->update($data);
        return redirect('/adminJumbotron');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $jumbotron = Jumbotron::find($id);

        $file = new FileManipulation;
        $file->delete($jumbotron['image'], '/images/Jumbotron/');

        $jumbotron->delete();
        return redirect('/adminJumbotron');
    }
}
