<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/vinandra', function (){
    $var = [
        ['name' => 'Vinandra', 'age' => 20, 'id' => 1],
        ['name' => 'Budi', 'age' => 21, 'id' => 2],
        ['name' => 'Susi', 'age' => 19, 'id' => 3],
    ];

    return view('vinandra.index', ['name' => 'Vinandra', "var" => $var]);
});

Route::get('/vinandra/create', function () {
    return view('vinandra.create');
});

Route::get('/vinandra/{id}', function ($id){
    return view('vinandra.show', ["var" => $id]);
});
