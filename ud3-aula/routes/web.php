<?php
use App\Http\Controllers\TallerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/saludo', function () {
return 'Hola desde mi primera ruta';
});

Route::get('/estado', function () {
return 'Aplicación preparada';
});

Route::get('/saludar/{nombre}', function (string $nombre) {
return 'Hola, ' . $nombre;
})->name('saludar');

Route::get('/ficha/{id}', function (int $id) {
return 'Ficha número ' . $id;
})->whereNumber('id')->name('ficha');

Route::get('/enlaces', function () {
return view('enlaces');
});

Route::get('/talleres', [TallerController::class, 'index'])
->name('talleres.index');

Route::get('/talleres/{id}', [TallerController::class, 'detalle'])
->name('talleres.detalle');