<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StarController extends Controller
{
    public function star(){
        return view('star');
    }
}
