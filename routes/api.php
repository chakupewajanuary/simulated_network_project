<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\NetworkController;
use App\Http\Controllers\ApI\TransactionApiController;
use App\Http\Controllers\API\CustomerApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();

});


// verification for agent account
Route::post('/verify-agent-account', [NetworkController::class, 'verifyAgent']);

// submit transaction
Route::post('/submit-transaction', [TransactionApiController::class, 'submitTransaction']);

// get customer profile
Route::post('/verify-customer', [TransactionApiController::class, 'verifyCustomer']);

// reverse transaction
Route::post(
    '/reverse-transaction',
    [TransactionApiController::class, 'reverseTransaction']
);




// Customer APIs

Route::post(
    '/customer/login',
    [CustomerApiController::class, 'login']
);


Route::post(
    '/customer/dashboard',
    [CustomerApiController::class, 'dashboard']
);


Route::post(
    '/customer/transactions',
    [CustomerApiController::class, 'transactions']
);


Route::post(
    '/customer/balance',
    [CustomerApiController::class, 'balance']
);

Route::post(
    '/customer-withdrawal',
    [CustomerApiController::class, 'customerWithdrawal']
);
Route::get(
    '/customer-transactions/{id}',
    [CustomerApiController::class, 'customerTransactions']
);
Route::get(
    '/customer-profile/{id}',
    [CustomerApiController::class, 'profile']
);