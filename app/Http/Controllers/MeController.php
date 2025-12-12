<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MeController extends Controller
{
    
    public function shown(){
         $car=[
                ["name"=>"Audi", "color"=>"Red","year"=>1994],
                ["name"=>"BMW", "color"=>"Blue","year"=>2000],
                ["name"=>"Benz", "color"=>"Black","year"=>2010],

             ];
        return view('me',compact('car'));
    }
}
