<?php

use App\Models\Rsvp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/confirmacion', function (Request $request) {
    $data = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'guests' => ['required', 'integer', 'min:0', 'max:10'],
        'phone' => ['nullable', 'string', 'max:30'],
        'message' => ['nullable', 'string', 'max:500'],
    ]);

    Rsvp::create($data);

    return to_route('home')->with('confirmed', true);
})->name('rsvp.store');
