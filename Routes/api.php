<?php

use App\Middlewares\HomeMiddleware;
use Core\Route;

// Route::add('post', '/a', ['hi']);

// Route::add('get', '/', ['bye']);
Route::get('/a',function(){
    echo 'hi';
});

Route::post('/a',function(){
    echo 'hi';
});

Route::get('/p', 'HomeController@index', ['HomeMiddleware:admin']);