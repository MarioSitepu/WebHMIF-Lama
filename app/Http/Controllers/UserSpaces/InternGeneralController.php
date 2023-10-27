<?php

namespace App\Http\Controllers\UserSpaces;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class InternGeneralController extends Controller
{
    public function index(){
        $data['title'] = "Magang Staf | HMIF";

        // Footer
        $setting = Setting::all()->toArray();
        for($i = 0 ; $i < count($setting) ; $i++){
            $data[$setting[$i]['key']] = $setting[$i]['value'];
        }
        return view('GeneralUser.magang-hmif', $data);
    }
}
