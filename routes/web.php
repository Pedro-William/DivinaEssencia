<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('home');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/home/minha conta', function () {
    return view('minhaconta');
});

Route::get('/home/meus pedidos', function () {
    return view('meuspedidos');
});

Route::get('/home/sair', function () {
    return view('sair');
});

Route::get('/home/sabonetes', function () {
    return view('sabonete');
});
Route::get('/home/aromatizantes', function () {
    return view('aromatizante');
});

Route::get('/home/acessorios', function () {
    return view('acessorios');
});

Route::get('/home/kits', function () {
    return view('kits');
});

Route::get('/home/velas', function () {
    return view('vela');
});

Route::get('/home/oleos essenciais', function () {
    return view('oleoessencial');
});

Route::get('/home/sabonete canela', function () {
    return view('sabonetes.sabonete-canela');
});

Route::get('/home/escova de dente', function () {
    return view('acessorios.escovadedente');
});

Route::get('/home/aromatizador de lavanda', function () {
    return view('aromatizantes.aromatizante-lavanda');
});

Route::get('/home/vela hiba', function () {
    return view('velas.vela-hiba');
});

Route::get('/home/Sabonete Aveia e Mel', function () {
    return view('sabonetes.sabonete-aveiaemel');
});

Route::get('/home/ecobag', function () {
    return view('acessorios.ecobag');
});

Route::get('/home/aromatizante de canela', function () {
    return view('aromatizantes.aromatizante-canela');
});

Route::get('/home/vela de hortela e pimenta', function () {
    return view('velas.vela-hortelapimenta');
});

