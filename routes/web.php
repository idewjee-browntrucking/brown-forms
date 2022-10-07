<?php

    use Illuminate\Support\Facades\Route;

    /*
    |--------------------------------------------------------------------------
    | Web Routes
    |--------------------------------------------------------------------------
    |
    | Here is where you can register web routes for your application. These
    | routes are loaded by the RouteServiceProvider within a group which
    | contains the "web" middleware group. Now create something great!
    |
    */
    Route::get('/', function () {
        return view('index');
    });

    Route::get('/pay_correction', function () {
        return view('pay_correction');
    });

    Route::get('/separation_request', function () {
        return view('separation_request');
    });
    Route::get('/non_cvo_separation_request', function () {
        return view('non_cvo_separation_request');
    });

    Route::get('/pto_request', function () {
        return view('pto_request');
    });

    Route::get('/cvo_purchase_order_request', function () {
        return view('cvo_purchase_order_request');
    });

    Route::get('/thank_you', function () {
        return view('thank_you');
    });

    Route::post('/process_pto', 'FormController@process_pto');
    Route::post('/process_pay_correction', 'FormController@process_pay_correction');
    Route::post('/process_separation_request', 'FormController@process_separation_request');
    Route::post('/process_non_cvo_separation_request', 'FormController@process_non_cvo_separation_request');
    Route::post('/process_cvo', 'FormController@process_cvo');
