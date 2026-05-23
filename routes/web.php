<?php

use App\Events\OrderingProcess;
use App\Events\ReservationProcess;
use App\Mail\OrderConfirmationEmail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::get('/order-mail', function () {
    Mail::to('user@gmail.com')->send(new OrderConfirmationEmail());
});

Route::get('/order', function () {
    $user = User::find(3);

    if($user) {
        OrderingProcess::dispatch($user);
    }
});

Route::get('/reservation', function () {
    $user = User::find(2);

    if($user) {
        ReservationProcess::dispatch($user);
    }
});

require __DIR__.'/auth.php';