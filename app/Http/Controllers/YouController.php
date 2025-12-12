<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class YouController extends Controller
{
    public function show1(){
        return view('you');
    }
}
