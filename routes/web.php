<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $alumno = "Bianca Belabarba";
    $esAdmin = true;

    return view('inicio', compact('alumno', 'esAdmin'));
})->name('inicio');

Route::get('/catalogo', function () {
    $insumos = [
        ["nombre" => "Arduino Uno", "precio" => 70000],
        ["nombre" => "Protoboard", "precio" => 4500],
        ["nombre" => "Estaño", "precio" => 1400],
    ];

    return view('catalogo', compact('insumos'));
})->name('catalogo');

Route::get('/insumo/{id}', function ($id) {
    return view('detalle', compact('id'));
});