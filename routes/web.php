<?php


use App\Models\User;
use App\Service\FilmCreator;
use App\Service\UserProcess;
use Illuminate\Support\Facades\Route;

Route::get('/',function(){
   return view ('welcome');
});

Route::post('/',[UserProcess::class,'chooseButton']);

Route::get('/sign_up', function () {
    return view('login');
})->name('sign_up');

Route::post('/confirm', [UserProcess::class, 'emailRequest']);

Route::get('/verify/{token}', function ($token){
    $user = User::where('verification_token', $token)->first();

    if (!$user) {
        return 'bad token';
    }

    $user->email_verified_at = now();
    $user->verification_token = null;
    $user->save();
    return '++';
});

Route::get('/start', function () {
    return view('start');
})->name('login');

Route::post('/log',[UserProcess::class, 'login']);

Route::get('/home',function(){
    return view('home');
})->middleware('auth')->name('main');

Route::get('/constructor', function () {
    return view('constructor');
});

Route::post('/home', [FilmCreator::class, 'AddFilm']);











