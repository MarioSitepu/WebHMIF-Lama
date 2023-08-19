<?php

namespace App\Http\Controllers\UserSpaces;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Article;
use App\Models\Setting;

class ArticleGeneralController extends Controller
{
    //
    public function index(){
        $data['title'] = "Artikel | HMIF";
        $data['article'] = Article::select('*')->orderBy('tanggal_posting', 'desc')->get();

        $setting = Setting::all()->toArray();
        for($i = 0 ; $i < count($setting) ; $i++){
            $data[$setting[$i]['key']] = $setting[$i]['value'];
        }
        return view('GeneralUser.article.index', $data);
    }

    public function detail($id){
        $article = Article::find($id);
        $photos = array();
    
        if ($article->photo1){
            array_push($photos, $article->photo1);
        }

        if ($article->photo2){
            array_push($photos, $article->photo2);
        }

        if ($article->photo3){
            array_push($photos, $article->photo3);
        }

        if ($article->photo4){
            array_push($photos, $article->photo4);
        }

        if ($article->photo5){
            array_push($photos, $article->photo5);
        }

        $setting = Setting::all()->toArray();
        for($i = 0 ; $i < count($setting) ; $i++){
            $data[$setting[$i]['key']] = $setting[$i]['value'];
        }

        $data['id'] = $id;
        $data['article'] = $article;
        $data['photos'] = $photos;
        $data['title'] = "Detail Artikel | HMIF";
        return view('GeneralUser.article.detail', $data);
    }
}
