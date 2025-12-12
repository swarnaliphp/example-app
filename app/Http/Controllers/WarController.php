<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WarController extends Controller
{
    public function war(){
        return view('war');
    }
}
