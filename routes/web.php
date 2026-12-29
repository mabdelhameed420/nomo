<?php
use App\Http\Controllers\NewsController;
use App\Http\Controllers\SocialiteController;
use Illuminate\Support\Facades\Route;


Route::get('/', [NewsController::class, 'v12']);

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('non/{id}',function(){
    return "<center><pre>welcome ya mo</pre></center> ";
})->name("no")->middleware("auth");


Route::get('login', function () {
    return 'you ,ust be logged in';
})->name("login");

Route::resource('news','App\Http\Controllers\NewsController');

Route::get('newsd',[NewsController::class,'create']);

Route::get('view','App\Http\Controllers\NewsController@v12');


Route::get('landing',function(){
    return view('landing');
});

Auth::routes(['verify' => true]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('verified');

Route::get('/redirect/{service}', [SocialiteController::class, 'redirect']);

Route::get('/callback/{service}', [SocialiteController::class, 'callback']);
