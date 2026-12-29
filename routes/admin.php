<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\AdminController;





Route::group(['prefix'=>'admin'],function(){
    Route::get('user', [AdminController::class, 'showAdminName']);
    Route::get('test', function () {
        return "ADMIN WORKS";
    });
});
