<?php

namespace App\Http\Controllers\UserSpaces;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Club;
use App\Models\Kabinet;
use App\Models\Setting;

class AboutGeneralController extends Controller
{
    public function index(){
        $data['title'] = "Tentang | HMIF";

        // About Content
        $about = About::all()->toArray();
        for($i = 0 ; $i < count($about) ; $i++){
            $data[$about[$i]['key']] = $about[$i]['value'];
        }

        // Club
        $data['club'] = Club::all();

        // Kabinet
        $data['struktur'] = Kabinet::where('key', 'struktur')->first()->value;

        // Footer
        $setting = Setting::all()->toArray();
        for($i = 0 ; $i < count($setting) ; $i++){
            $data[$setting[$i]['key']] = $setting[$i]['value'];
        }
        return view('GeneralUser.tentang', $data);
    }
}
