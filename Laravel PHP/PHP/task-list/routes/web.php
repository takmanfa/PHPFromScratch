<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index', [
        'name' => 'Takman',
        'tasks' => [
            'Go to the store',
            'Go to the bank',
            'Go to the post office'
        ]
    ]);
});

Route::get('/yes', function() {
    return 'NEINN';
})->name('angry german no');

Route::get('/check/{thingy}', function($thingy) {
    return 'Let\'s check ' . $thingy;
});

Route::get('/ehh', function() {
    return redirect('/yes');
});

Route::get('/angy', function() {
    return redirect()->route('angry german no');
});

Route::fallback(function () {
    return 'nuffingk to see here';
});