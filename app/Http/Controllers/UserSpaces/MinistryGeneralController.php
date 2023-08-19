<?php

namespace App\Http\Controllers\UserSpaces;

use App\Http\Controllers\Controller;
use App\Models\Kabinet;
use App\Models\Setting;

class MinistryGeneralController extends Controller
{
    public function index(){
        $data['title'] = "Kabinet | HMIF";
        // Kabinet Content
        $kabinet                    = Kabinet::all()->toArray();
        for($i = 0 ; $i < count($kabinet) ; $i++){
            if(!str_contains($kabinet[$i]['key'], 'misi')){
                $data[$kabinet[$i]['key']] = $kabinet[$i]['value'];
            }
        }
        $data['misi'] = Kabinet::where('key', 'like', 'misi%')->get();

        // Footer
        $setting                = Setting::all()->toArray();
        for($i = 0 ; $i < count($setting) ; $i++){
            $data[$setting[$i]['key']] = $setting[$i]['value'];
        }
        return view('GeneralUser.kabinet', $data);
    }
}
