<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomRegisterController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function RegistrationForm(){
        $title = 'Tambah Admin';
        return view('auth.register', compact('title'));
    }
}
