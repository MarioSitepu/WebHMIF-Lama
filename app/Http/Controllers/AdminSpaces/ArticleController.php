<?php

namespace App\Http\Controllers\AdminSpaces;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Http\Helpers\FileManipulation;
use Illuminate\Support\Facades\File;

class ArticleController extends Controller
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
        $article = Article::all();
        $title = 'Article';
        return view('auth/Admin.Article.index', compact('article','title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $title = "Tambah Article";
        return view('auth/Admin.Article.create', compact('title'));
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
        $request->validate([
            'thumbnail' => 'required|mimes:jpeg,jpg,png|max:2048',
            'photo1' => 'mimes:jpeg,jpg,png|max:2048',
            'photo2' => 'mimes:jpeg,jpg,png|max:2048',
            'photo3' => 'mimes:jpeg,jpg,png|max:2048',
            'photo4' => 'mimes:jpeg,jpg,png|max:2048',
            'photo5' => 'mimes:jpeg,jpg,png|max:2048',
            'judul' => 'required|string|max:255',
            'content' => 'required|string',
            'tanggal_posting' => 'required|string|max:255',
            'divisi_pemosting' => 'required|string|max:255',
        ]);

        $file_manipulation = new FileManipulation;

        $thumbnail = $request->file('thumbnail');
        $gambar1 = $request->file('photo1');
        $gambar2 = $request->file('photo2');
        $gambar3 = $request->file('photo3');
        $gambar4 = $request->file('photo4');
        $gambar5 = $request->file('photo5');

        $article = new Article;
        $article->judul = $request->judul;
        $article->content = $request->content;
        $article->tanggal_posting = $request->tanggal_posting;
        $article->divisi_pemosting = $request->divisi_pemosting;

        if($gambar1){
            $article->photo1 = $file_manipulation->getFileName($gambar1, 'artph1');
        }
        if($gambar2){
            $article->photo2 = $file_manipulation->getFileName($gambar2, 'artph2');
        }
        if($gambar3){
            $article->photo3 = $file_manipulation->getFileName($gambar3, 'artph3');
        }
        if($gambar4){
            $article->photo4 = $file_manipulation->getFileName($gambar4, 'artph4');
        }
        if($gambar5){
            $article->photo5 = $file_manipulation->getFileName($gambar5, 'artph5');
        }

        if($thumbnail){
            $article->thumbnail = $file_manipulation->getFileName($thumbnail, 'arttb');
        }

        $article->save();

        if($thumbnail) $file_manipulation->upload($thumbnail, $article->thumbnail, '/images/Article');
        if($gambar1) $file_manipulation->upload($gambar1, $article->photo1, '/images/Article');
        if($gambar2) $file_manipulation->upload($gambar2, $article->photo2, '/images/Article');
        if($gambar3) $file_manipulation->upload($gambar3, $article->photo3, '/images/Article');
        if($gambar4) $file_manipulation->upload($gambar4, $article->photo4, '/images/Article');
        if($gambar5) $file_manipulation->upload($gambar5, $article->photo5, '/images/Article');

        return redirect('/adminArticle');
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
        $article = Article::find($id);
        $title = "Update Article";
        return view('auth/Admin.Article.update', compact('article','title'));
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
        // validasi
        $request->validate([
            'thumbnail' => 'mimes:jpeg,jpg,png|max:2048',
            'photo1' => 'mimes:jpeg,jpg,png|max:2048',
            'photo2' => 'mimes:jpeg,jpg,png|max:2048',
            'photo3' => 'mimes:jpeg,jpg,png|max:2048',
            'photo4' => 'mimes:jpeg,jpg,png|max:2048',
            'photo5' => 'mimes:jpeg,jpg,png|max:2048',
            'judul' => 'required|string|max:255',
            'content' => 'required|string',
            'tanggal_posting' => 'required|string|max:255',
            'divisi_pemosting' => 'required|string|max:255',
        ]);
        
        $file_manipulation = new FileManipulation;

        // ambil semua data file
        $thumbnail = $request->file('thumbnail');
        $gambar1 = $request->file('photo1');
        $gambar2 = $request->file('photo2');
        $gambar3 = $request->file('photo3');
        $gambar4 = $request->file('photo4');
        $gambar5 = $request->file('photo5');
        
        // assign data dengan request
        $article = Article::find($id);
        $article->judul = $request->judul;
        $article->content = $request->content;
        $article->tanggal_posting = $request->tanggal_posting;
        $article->divisi_pemosting = $request->divisi_pemosting;

        // jika sebelumnya di database ada foto, namun requestnya tidak ada foto, maka hapus
        if ($request->isDeletePhoto1){
            $file_manipulation->delete($article->photo1, '/images/Article/');
            $article->photo1 = null;
        }
        if ($request->isDeletePhoto2){
            $file_manipulation->delete($article->photo2, '/images/Article/');
            $article->photo2 = null;
        }
        if ($request->isDeletePhoto3){
            $file_manipulation->delete($article->photo3, '/images/Article/');
            $article->photo3 = null;
        }
        if ($request->isDeletePhoto4){
            $file_manipulation->delete($article->photo4, '/images/Article/');
            $article->photo4 = null;
        }
        if ($request->isDeletePhoto5){
            $file_manipulation->delete($article->photo5, '/images/Article/');
            $article->photo5 = null;
        }

        // assign old gambar untuk foto sebelumnya, dan assign photo baru
        if($gambar1){
            $oldGambar1 = $article->photo1;
            $article->photo1 = $file_manipulation->getFileName($gambar1, 'artph1');
        }
        if($gambar2){
            $oldGambar2 = $article->photo2;
            $article->photo2 = $file_manipulation->getFileName($gambar2, 'artph2');
        }
        if($gambar3){
            $oldGambar3 = $article->photo3;
            $article->photo3 = $file_manipulation->getFileName($gambar3, 'artph3');
        }
        if($gambar4){
            $oldGambar4 = $article->photo4;
            $article->photo4 = $file_manipulation->getFileName($gambar4, 'artph4');
        }
        if($gambar5){
            $oldGambar5 = $article->photo5;
            $article->photo5 = $file_manipulation->getFileName($gambar5, 'artph5');
        }

        if($thumbnail){
            $oldThumbnail = $article->thumbnail;
            $article->thumbnail = $file_manipulation->getFileName($thumbnail, 'arttb');
        }

        // save
        $article->save();

        // update gambar di directory
        if($thumbnail) $file_manipulation->update($thumbnail, $oldThumbnail, $article->thumbnail, '/images/Article/');
        if($gambar1) $file_manipulation->update($gambar1, $oldGambar1, $article->photo1, '/images/Article/');
        if($gambar2) $file_manipulation->update($gambar2, $oldGambar2, $article->photo2, '/images/Article/');
        if($gambar3) $file_manipulation->update($gambar3, $oldGambar3, $article->photo3, '/images/Article/');
        if($gambar4) $file_manipulation->update($gambar4, $oldGambar4, $article->photo4, '/images/Article/');
        if($gambar5) $file_manipulation->update($gambar5, $oldGambar5, $article->photo5, '/images/Article/');

        return redirect('/adminArticle');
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
        $article = Article::find($id);

        $article->delete();

        $file_manipulation->delete($article->thumbnail, '/images/Article/');
        $file_manipulation->delete($article->photo1, '/images/Article/');
        $file_manipulation->delete($article->photo2, '/images/Article/');
        $file_manipulation->delete($article->photo3, '/images/Article/');
        $file_manipulation->delete($article->photo4, '/images/Article/');
        $file_manipulation->delete($article->photo5, '/images/Article/');

        return redirect('/adminArticle');
    }
}
