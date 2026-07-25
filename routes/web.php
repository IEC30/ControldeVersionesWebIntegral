<?php

use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\MapsController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

//Ruta predeterminada al iniciar la aplicación
Route::get('/', function () {
    return view('carrito');
});

Route::get('/carrito', function () {
    return view('carrito');
})->name('carrito');

//Ruta para acceder a la vista de creación de productos
Route::get('/create-products', function () {
    return view('create-product');
})->name('create-product-view');
//Ruta para acceder a la vista de creación de productos usando el controlador
Route::post('/create-products', [ProductsController::class, 'store'])->name('create-product');


// Ruta para obtener los productos en formato JSON
Route::get('/api/products', [ProductsController::class, 'getProductsJson']);


use Illuminate\Http\Request;

// Recibe la solicitud AJAX para guardar el carrito en la sesión
Route::post('/carrito/guardar-en-sesion', function(Request $request) {
    $carritoInput = $request->input('carrito');
    
    // Transformamos el formato JS a la del controler
    $cartFormatted = array_map(function($item) {
        return [
            'price' => $item['precio'],
            'quantity' => 1, // En tu JS agregas de 1 en 1
            'name' => $item['nombre']
        ];
    }, $carritoInput);

    session(['cart' => $cartFormatted]);
    return response()->json(['status' => 'success']);
});

//Ruta para realizar el pago con Paypal
Route::post('/pay', [PaypalController::class, 'pay'])->name('pay');
//correctamente
Route::get('/paypal-success', [PaypalController::class, 'success'])->name('paypal.success');
//Incorrectamente
Route::get('/paypal-cancel', [PaypalController::class, 'cancel'])->name('paypal.cancel');


//Route::get('/cart', [CartController::cass, 'index'])->name('cart.index');
//Route::get('/cart/add/a{id}', [CartController::cass, 'add'])->name('cart.add');
//Route::get('/cart/remove/{id}', [CartController::cass, 'remove'])->name('cart.remove');

// Login con Google (sin middleware)
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);


//Ruta para ver el login
Route::get('/login', [AuthController::class, 'viewLogin'])->name('login.view');

//Ruta para la vista de bienvenida después de iniciar sesión
Route::get('/bienvenidos', function () {
    return view('bienvenidos');
})->name('bienvenidos');

//Ruta para la vista de chat AI
//Route::get('/chat', function () {
  //  return view ('chat');
//})->name('chat');


Route::get('/chat', [ChatController::class, 'index']);
Route::post('/preguntar', [ChatController::class, 'preguntar']);


//Ruta para la vista del clima
Route::get('/clima', [WeatherController::class, 'index'])->name('clima');

//Ruta para la vista del mapa
Route::get('/maps', [MapsController::class, 'index']);


// Formulario para solicitar el enlace de recuperación
Route::get('recuperar-contrasena', [PasswordResetLinkController::class, 'create'])
    ->name('password.request');

// Envía el correo con el enlace
Route::post('recuperar-contrasena', [PasswordResetLinkController::class, 'store'])
    ->name('password.email');

// Formulario para escribir la nueva contraseña (vía token que llega al correo)
Route::get('restablecer-contrasena/{token}', [NewPasswordController::class, 'create'])
    ->name('password.reset');

// Guarda la nueva contraseña en la base de datos
Route::post('restablecer-contrasena', [NewPasswordController::class, 'store'])
    ->name('password.update');
    
//Ruta de la nueva Rama
Route::get('/mi-nueva-vista', function () {
    return view('nueva-vista');
});