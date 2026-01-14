<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\myProfileController;
use App\Http\Controllers\adminController;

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

Route::get('/', [RegisterController::class, 'create']);
Route::post('/register', [RegisterController::class, 'store'])->name('register');

Route::get('/login', [LoginController::class, 'index']);
Route::post('/check', [LoginController::class, 'check'])->name('check');

Route::get('/logout', [LoginController::class, 'logout']);

Route::get('/f_pass', [LoginController::class, 'f_pass']);
Route::post('/f_pass', [LoginController::class, 'f_passStore'])->name('f_passPost');

Route::get('/R_pass/{token}', [LoginController::class, 'R_pass']);
Route::post('/R_pass', [LoginController::class, 'R_passStore'])->name('R_passPost');


Route::get('/index1', [IndexController::class, 'index1'])->name('index1')->middleware('user');



Route::get('/registration', [IndexController::class, 'reg']);


Route::get('/profile1', [myProfileController::class, 'profile1']);
Route::post('/profile', [IndexController::class, 'profStore'])->name('profile');

Route::post('/project', [IndexController::class, 'projStore'])->name('project');


Route::get('/post', [IndexController::class, 'post']);

Route::get('/profileError', [myProfileController::class, 'profileError']);

Route::post('/upload_doc', [IndexController::class, 'docStore'])->name('upload_doc');

Route::post('/declaration', [IndexController::class, 'decShow'])->name('declaration');

Route::get('/my_profile', [myProfileController::class, 'my_profile']);
// Route::post('/my_profile', [myProfileController::class, 'my_profile'])->name('myprofile');

Route::get('/search/{email}', [myProfileController::class, 'search']);

Route::get('/click_edit/{email}', [myProfileController::class, 'editShow']);
Route::get('/click_edit_proj/{email}', [myProfileController::class, 'projeditShow']);

Route::post('/update/{email}', [myProfileController::class, 'updateShow'])->name('update');

Route::get('/tender', [IndexController::class, 'tender']);

Route::get('/application', [IndexController::class, 'application']);

Route::get('/settings', [IndexController::class, 'settings']);
Route::post('/sett', [IndexController::class, 'setShow'])->name('sett');

Route::get('/tenderApply', [IndexController::class, 'tenderApply']);
Route::post('/tenderApplyShow', [IndexController::class, 'tenderApplyShow'])->name('tenderApplyShow');

Route::get('/delete/{id}', [IndexController::class, 'remove']);

Route::get('/download/{id}', [adminController::class, 'download']);
Route::get('/tendownload/{id}', [adminController::class, 'tendownload']);
Route::get('/dr1download/{id}', [adminController::class, 'dr1download']);
Route::get('/dr2download/{id}', [adminController::class, 'dr2download']);
Route::get('/ex_not1download/{id}', [adminController::class, 'ex_not1download']);
Route::get('/ex_not2download/{id}', [adminController::class, 'ex_not2download']);
Route::get('/ex_not3download/{id}', [adminController::class, 'ex_not3download']);
Route::get('/adden1download/{id}', [adminController::class, 'adden1download']);
Route::get('/adden2download/{id}', [adminController::class, 'adden2download']);
Route::get('/adden3download/{id}', [adminController::class, 'adden3download']);
Route::get('/adden4download/{id}', [adminController::class, 'adden4download']);
Route::get('/adden5download/{id}', [adminController::class, 'adden5download']);
Route::get('/corr1download/{id}', [adminController::class, 'corr1download']);
Route::get('/corr2download/{id}', [adminController::class, 'corr2download']);
Route::get('/corr3download/{id}', [adminController::class, 'corr3download']);
Route::get('/corr4download/{id}', [adminController::class, 'corr4download']);
Route::get('/corr5download/{id}', [adminController::class, 'corr5download']);
Route::get('/canceldownload/{id}', [adminController::class, 'canceldownload']);




Route::get('/doc_edit/{id}', [myProfileController::class, 'doc_edit']);
Route::post('/updateDoc/{email}', [myProfileController::class, 'updateDoc'])->name('updateDoc');

Route::post('/app', [IndexController::class, 'appStore'])->name('app');

Route::post('/financial', [IndexController::class, 'finanStore'])->name('financial');

Route::get('/app_edit/{id}', [myProfileController::class, 'app_edit']);
Route::post('/updateApp/{email}', [myProfileController::class, 'updateApp'])->name('updateApp');

Route::get('/financial_edit/{id}', [myProfileController::class, 'financial_edit']);
Route::post('/updatefinancial/{email}', [myProfileController::class, 'updatefinancial'])->name('updatefinancial');

Route::get('/adminticket', [adminController::class, 'adminticket']);
Route::post('/adminticketStore', [adminController::class, 'adminticketStor'])->name('adminticketStore');

Route::get('/adminallot_ticket', [adminController::class, 'adminallot_ticket']);

Route::get('/deletetender/{id}', [adminController::class, 'removetender']);

Route::get('/adminlogin', [adminController::class, 'adminlogin']);
Route::post('/adminloginShow', [adminController::class, 'adminloginShow'])->name('adminloginShow');

Route::get('/adminticket', [adminController::class, 'adminticket'])->middleware('admin');
Route::get('/adminlogout', [adminController::class, 'adminlogout']);

































