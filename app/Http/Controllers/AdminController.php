<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Career1;
use App\Models\Career2;
use App\Models\Club;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['article'] = Article::count();
        $data['scholarship'] = Scholarship::count();
        $data['job_portal'] = Career2::count();
        $data['job_vacancy'] = Career1::count();
        $data['club'] = Club::count();
        return view('auth/Admin.dashboard', $data);
    }
}
