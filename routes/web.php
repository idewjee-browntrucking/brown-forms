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
Route::get('/non_cvo_separation_request', 'FormController@non_cvo_separation_request');

Route::get('/pto_request', function () {
    return view('pto_request');
});

Route::get('/cvo_purchase_order_request', function () {
    return view('cvo_purchase_order_request');
});

Route::get('/{id}/job_posting_request/', function ($id) {
    $user_id = $id;

    $bwl = DB::connection('sqlsrv')->table('EMPHR_BWL_JOBTITLE')->get();
    $btc = DB::connection('sqlsrv')->table('EMPHR_BTC_JOBTITLE')->get();
    $ava = DB::connection('sqlsrv')->table('EMPHR_AVA_JOBTITLE')->get();
    $bfs = DB::connection('sqlsrv')->table('EMPHR_BFS_JOBTITLE')->get();
    $bls = DB::connection('sqlsrv')->table('EMPHR_BLS_JOBTITLE')->get();
    $bil = DB::connection('sqlsrv')->table('EMPHR_BIL_JOBTITLE')->get();

    return view('job_posting_request', compact('user_id', 'bwl', 'btc', 'ava', 'bfs', 'bls', 'bil'));
});

Route::get('/{id}/employee_hire/{posting_id}', 'FormController@employee_hire');

Route::get('/{user_id}/offer_letter/{application_id}', function ($user_id, $application_id) {
    $user_id = $user_id;
    $application = DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->where('EMPHIRE_EntryID', $application_id)->first();
    $shifts = explode('/', $application->EMPHIRE_JobShift);

    return view('offer_letter', compact('user_id', 'application', 'shifts'));
});

Route::get('/{user_id}/new_hire_it/{application_id}', function ($user_id, $application_id) {
    $user_id = $user_id;
    $application = DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->where('EMPHIRE_EntryID', $application_id)->first();

    return view('new_hire_it', compact('user_id', 'application'));
});

Route::get('/thank_you', function () {
    return view('thank_you');
});

Route::post('/process_pto', 'FormController@process_pto');
Route::post('/process_pay_correction', 'FormController@process_pay_correction');
Route::post('/process_separation_request', 'FormController@process_separation_request');
Route::post('/process_non_cvo_separation_request', 'FormController@process_non_cvo_separation_request');
Route::post('/process_cvo', 'FormController@process_cvo');
Route::post('/process_job_posting', 'FormController@process_job_posting');
Route::post('/process_employee_hire', 'FormController@process_employee_hire');
Route::post('/process_employee_update', 'FormController@process_employee_update');
Route::get('/user_select', 'FormController@user_select');
Route::post('/user_select/process', 'FormController@user_select_process');
Route::get('/{id}/hr', 'FormController@new_hr_index');
Route::get('/{id}/hr/offer_letters', 'FormController@hr_offer_letters');
Route::get('/{id}/hr/it_requests', 'FormController@hr_it_requests');
Route::get('/{id}/hr/hire_requests', 'FormController@hr_hire_requests');
Route::get('/{id}/hr/eur_requests', 'FormController@hr_eur_requests');
Route::get('/{id}/eur/{change_id}', 'FormController@hr_eur');
Route::get('/{id}/eur/{change_id}/complete', 'FormController@hr_eur_complete');
Route::get('/{id}/hr/job_postings', 'FormController@hr_job_postings');
Route::get('/{id}/user', 'FormController@new_user_index');
Route::get('/{id}/user/test', 'FormController@new_user_index');
Route::get('/{id}/user/hire_requests', 'FormController@user_hire_requests');
Route::get('/{id}/user/job_postings', 'FormController@user_job_postings');
Route::get('/{user_id}/new_hire_request/{id}', 'FormController@hr_new_hire_request');
Route::get('/{user_id}/eur', 'FormController@employee_update');
Route::get('/{user_id}/new_hire_request/{id}/approve', 'FormController@hr_new_hire_request_approve');
Route::get('/{user_id}/new_hire_request/{id}/deny', 'FormController@hr_new_hire_request_deny');
Route::get('/{user_id}/job_posting_request/{id}', 'FormController@hr_job_posting_request');
Route::get('/{user_id}/job_posting_request/{id}/approve', 'FormController@hr_job_posting_request_approve');
Route::get('/{user_id}/job_posting_request/{id}/deny', 'FormController@hr_job_posting_request_deny');
Route::get('/{user_id}/offer_letter_request/{id}/approve', 'FormController@offer_letter_request_approve');
Route::get('/{user_id}/offer_letter_request/{id}/deny', 'FormController@offer_letter_request_deny');
Route::post('/{user_id}/send_it_request/{id}', 'FormController@send_it_request');

// test route
Route::get('/test', 'FormController@test');
