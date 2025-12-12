<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MoonController extends Controller
{
    public function moon(){
        return view('moon');
    }
}
