<?php

namespace App\Http\Controllers\UserSpaces;

use Illuminate\Http\Request;
use App\Models\Scholarship;
use App\Models\Setting;
use App\Http\Controllers\Controller;

class ScholarshipGeneralController extends Controller
{
    //

    public function index(Request $request){
        if($request->query('key') == null){
            $data['scholarship'] = Scholarship::where('deadline_pendaftaran', '>=', date('Y-m-d'))->orderBy('deadline_pendaftaran', 'asc')->get();
            $data['title'] = 'beasiswa';
        } else{
            $key = $request->query('key');
            $data['scholarship'] = Scholarship::where('deadline_pendaftaran', '>=', date('Y-m-d'))
            ->where(function($query) use ($key){
                $query->where('nama_beasiswa', 'like', '%' . $key . '%')
                ->orWhere('deskripsi', 'like', '%' . $key . '%')
                ->orWhere('nama_penyelenggara', 'like', '%' . $key . '%');
            })
            ->orderBy('deadline_pendaftaran', 'asc')
            ->get();
            $data['title'] = 'beasiswa'; 
        }
        $setting = Setting::all()->toArray();
        for($i = 0 ; $i < count($setting) ; $i++){
            $data[$setting[$i]['key']] = $setting[$i]['value'];
        }
        $data['title'] = "Beasiswa | HMIF";
        return view('GeneralUser.scholarship.index', $data);
    }

    public function detail($id){
        $data['scholarship'] = Scholarship::find($id);
        $data['title'] = "Detail Beasiswa | HMIF";
        $data['id'] = $id;
        $setting = Setting::all()->toArray();
        for($i = 0 ; $i < count($setting) ; $i++){
            $data[$setting[$i]['key']] = $setting[$i]['value'];
        }
        return view('GeneralUser.scholarship.detail', $data);
    }
}
