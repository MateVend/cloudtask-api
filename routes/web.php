<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-mail', function () {
    Mail::raw('This is a test email sent using SendGrid SMTP!', function ($message) {
        $message->to('daggydoriangray@gmail.com')
            ->subject('SendGrid Test Email');
    });

    return '✅ Test email has been sent (check your inbox)';
});
