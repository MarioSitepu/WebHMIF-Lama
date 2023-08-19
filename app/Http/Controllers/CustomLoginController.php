<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomLoginController extends Controller
{
    //
    public function LoginForm(){
        $title = 'Login';
        return view('auth.login', compact('title'));
    }
}
