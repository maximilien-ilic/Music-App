<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\ApiKeyAuth;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/playlists', function (Request $request) {
    return $request->user()->playlists()->with('tracks')->get();
})->middleware(ApiKeyAuth::class);
