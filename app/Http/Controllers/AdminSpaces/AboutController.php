<?php

namespace App\Http\Controllers\AdminSpaces;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\About;
use App\Http\Helpers\FileManipulation;


class AboutController extends Controller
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
        $data['about'] = About::all();
        $data['title'] = 'About';
        return view('auth.Admin.About.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {        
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
        $data['title'] = 'Edit About';
        $data['about'] = About::where('key', $id)->first();
        return view('auth.Admin.About.edit', $data);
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
            $old_image = About::find($id)['value'];

            $file = new FileManipulation;
            if($old_image != 'dummy.png'){
                $file->delete($old_image, '/images/About/');
            }

            $new_image = $request->file('value');
            $new_image_name = $file->getFileName($new_image, 'about');
            $file->upload($new_image, $new_image_name, '/images/About');

            $data = [
                'value' => $new_image_name
            ];
        } else{
            $request->validate([
                'value' => 'string|max:255'
            ]);
            $data = [
                'value' => $request->input('value')
            ];
        }
        About::where('id', $id)->update($data);
        return redirect('/adminAbout');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
    }
}
