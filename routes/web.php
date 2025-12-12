<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SunController;
use App\Http\Controllers\YouController;
use App\Http\Controllers\MoonController;
use App\Http\Controllers\MeController;
use App\Http\Controllers\StarController;
use App\Http\Controllers\WarController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BannerController;


//Normal Routes

Route::get('/', function () {
    return view('welcome');
});

Route::get('/post', function () {
    return view('post');
});

Route::get('/about/firstpost', function () {
    return view('firstpost');
});

Route::get('/test', function () {
    return view('home');     
});

Route::get('/test/{id}', function (string $id) {
    return "<h1>Post ID: ". $id  ."</h1>";
});

//Route Parameters and Constrains

// Route::get('/test/{id?}', function (string $id = null) {
//    if($id){
//         return "<h1>Post ID: ". $id  ."</h1>";
//    }else{
//         return "No id found.";
//    }
// });

//  Route::get('/test/{id?}/comment/{commentid?}', function (string $id = null, string $com = null) {
//    if($id){
//         return "<h1>Post ID: ". $id  ."</h1><br><h2>Comment :". $com ."</h2>";
//    }else{
//         return "No id found.";
//    }
// });

//Named Routes

Route::get('/about-us', function(){
    return view('about');
})->name('about');

//Redirect Route

Route::get('/tester', function(){
    return view('info');
});

Route::redirect('/info','/tester');

//Route Groups

// Route::prefix('page')->group(function(){
//   Route::get('/about', function(){
//      return view('about');
//   });

//   Route::get('/gallery', function(){
//      return view('about');
//   });
  
//   Route::get('/post/first', function(){
//      return view('firstpost');
//   });

// });

//Using Controller

Route::get('/user', [UserController::class,'show'])->name('user');
Route::get('/home', [UserController::class,'showHome']);
Route::get('/teste', [TestController::class,'test']);
Route::get('/admin',[AdminController::class, 'display']);
Route::get('/your',[YouController::class, 'show1']);
Route::get('/sun',[SunController::class,'sun'])->name('sun');
Route::get('/moon',[MoonController::class,'moon']);
Route::get('/me',[MeController::class,'shown']);
Route::get('/star', [StarController::class,'star']);
Route::get('/war',[WarController::class,'war']);


Route::get('/abc',[ProductController::class,'product']);
Route::get('/frontend',[BannerController::class,'banner']);