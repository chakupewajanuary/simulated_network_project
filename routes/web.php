<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SystemAdminController;
use App\Http\Controllers\AgentProfileController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerProfileController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/admin/register', [SystemAdminController::class, 'showRegister']);
Route::post('/admin/register', [SystemAdminController::class, 'register']);

Route::get('/admin/login', [SystemAdminController::class, 'showLogin']);
Route::post('/admin/login', [SystemAdminController::class, 'login']);

Route::get('/dashboard', [SystemAdminController::class, 'dashboard'])->name('admin.dashboard');

Route::get('/admin/logout', [SystemAdminController::class, 'logout']);

Route::get('users/register',[SystemAdminController::class, 'showUserRegister']);
Route::post('users/register',[SystemAdminController::class, 'registerUserBySystemAdmin']);


// agent login
Route::get('agent/login_agent',[AgentProfileController::class,'showAgentLogin']);
Route::post('agent/login_agent',[AgentProfileController::class,'loginAgent']);

// 
// agent---dashboard and transaction

Route::get('agent/dashboard_agent',[AgentProfileController::class,'showAgentDashboard']);

Route::post('agent/dashboard_agent',[TransactionController::class,'transactionAgentPerformed']);

Route::get('agent/transactions', [TransactionController::class, 'getAgentTransactions']);

// agent cancel transaction
// Route::post('agent/dashboard_agent/{id}', [TransactionController::class, 'cancelTransaction'])->name('agent.transaction.cancel');

Route::get('agent/transaction/cancel/{id}', [TransactionController::class, 'showCancelForm'])->name('agent.transaction.cancel.form');
Route::post('agent/transaction/cancel', [TransactionController::class, 'cancelTransaction']);



// customer
Route::get('customer/customer_login',[CustomerProfileController::class,'showCustomerSignIn']);
Route::post('customer/customer_login',[CustomerProfileController::class,'customerSignIn']);

// customer dashboard and transaction
Route::get('customer/customer_dashboard',[CustomerProfileController::class,'showCustomerDashboard']);
Route::post('customer/dashboard_customer',[TransactionController::class,'transactionPerformedByCustomer']);
Route::get('customer/transactions', [TransactionController::class, 'getCustomerTransactions']);



Route::get('/', function () {
    return view('welcome');
});
