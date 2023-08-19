<?php

namespace App\Http\Controllers\UserSpaces;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Career1;
use App\Models\Career2;
use App\Models\Setting;

class CareerGeneralController extends Controller
{
    //
    public function index(Request $request){
        if($request->query('key') == null){
            $data['career_section_1'] = Career1::where('deadline_pendaftaran', '>=', date('Y-m-d'))->orderBy('deadline_pendaftaran', 'asc')->get();
            $data['career_section_2'] = Career2::all();
        } else{
            $key = $request->query('key');
    
            $data['career_section_1'] = Career1::where('deadline_pendaftaran', '>=', date('Y-m-d'))
            ->where(function($query) use ($key){
                $query->where('nama_perusahaan', 'like', '%' . $key . '%')
                ->orWhere('lokasi_kerja', 'like', '%' . $key . '%')
                ->orWhere('jenis_pelaksanaan', 'like', '%' . $key . '%')
                ->orWhere('deskripsi', 'like', '%' . $key . '%')
                ->orWhere('judul', 'like', '%' . $key . '%');
            })
            ->orderBy('deadline_pendaftaran', 'asc')
            ->get();
            $data['career_section_2'] = Career2::all();
        }
        $setting = Setting::all()->toArray();
        for($i = 0 ; $i < count($setting) ; $i++){
            $data[$setting[$i]['key']] = $setting[$i]['value'];
        }
        $data['title'] = "Pekerjaan | HMIF";
        return view('GeneralUser.career.index', $data);
    }

    public function detail($id){
        $data['title'] = "Detail Pekerjaan | HMIF";
        $data['id'] = $id;
        $data['career'] = Career1::find($id);
        $setting = Setting::all()->toArray();
        for($i = 0 ; $i < count($setting) ; $i++){
            $data[$setting[$i]['key']] = $setting[$i]['value'];
        }
        return view('GeneralUser.career.detail', $data);
    }
}
