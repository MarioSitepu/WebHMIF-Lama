<?php

namespace App\Http\Controllers\UserSpaces;

use App\Http\Controllers\Controller;

use App\Models\Article;
use App\Models\Setting;
use App\Models\Jumbotron;

class BerandaGeneralController extends Controller
{
    public function index(){
        $data['title'] = "Beranda | HMIF";
        $data['article'] = Article::select('*')->orderBy('created_at', 'desc')->take(3)->get();
        $data['jumbotron'] = Jumbotron::all();
        
        $setting = Setting::all()->toArray();
        for($i = 0 ; $i < count($setting) ; $i++){
            $data[$setting[$i]['key']] = $setting[$i]['value'];
        }
        return view('GeneralUser.dashboard', $data);
    }
}
