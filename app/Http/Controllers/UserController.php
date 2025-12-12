<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(){
        return view('user');
    }

    public function showHome(){
        return view('home');
    }
}
