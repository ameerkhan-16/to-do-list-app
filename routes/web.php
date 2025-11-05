<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('pages.homepage');
});
Route::get('/addtask',function(){
    return view('pages.addtask');
})->name('addtask');
Route::resource('tasks',TaskController::class); 
