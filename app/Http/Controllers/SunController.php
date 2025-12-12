<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SunController extends Controller
{
    public function sun(){
        return view('sun');
    }
}
