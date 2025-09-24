<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainPageController;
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
Route::get('/', function () {
    return view('login');
});

//Redirect Routes
Route::get('admin/dashboard', 'MainPageController@dashboard')->name('dashboard');
Route::get('admin/user', 'MainPageController@user')->name('user');
Route::get('admin/items', 'MainPageController@items')->name('items');
Route::get('admin/offices', 'MainPageController@offices')->name('offices');
Route::get('admin/property/{id}', 'MainPageController@property')->name('property');
Route::get('admin/inventory', 'MainPageController@inventory')->name('inventory');

//User Authetication
Route::post('admin/loginprocess', 'UserAuthentication@loginprocess')->name('loginprocess');
Route::get('admin/successlogin', 'UserAuthentication@successlogin');
Route::get('admin/logout', 'UserAuthentication@logout')->name('logout');

//Admin User Page
Route::post('admin/user-store', 'AdminUserController@store')->name('user-store');
Route::get('admin/user-delete/{id}', 'AdminUserController@delete')->name('user-delete');

//Admin Item Page
Route::post('admin/items-store', 'AdminItemController@store')->name('items-store');
Route::get('admin/items-edit{id}', 'AdminItemController@edit')->name('items-edit');
Route::post('admin/items-update', 'AdminItemController@update')->name('items-update');

//Admin Offices Page
Route::post('admin/offices-store', 'AdminOfficeController@store')->name('offices-store');
Route::get('admin/offices-edit{id}', 'AdminOfficeController@edit')->name('offices-edit');
Route::post('admin/offices-update', 'AdminOfficeController@update')->name('offices-update');
Route::get('admin/offices-delete/{id}', 'AdminOfficeController@delete')->name('offices-delete');

//Admin Property Number Page
Route::post('admin/property-store/', 'AdminPopertiesController@store')->name('property-store');
Route::get('admin/property-edit{id}', 'AdminPopertiesController@edit')->name('property-edit');
Route::post('admin/property-update', 'AdminPopertiesController@update')->name('property-update');
Route::get('admin/property-delete/{id}', 'AdminPopertiesController@delete')->name('property-delete');

//Admin Purchases Number Page
Route::post('admin/purchases-store/', 'AdminPurchasesController@store')->name('purchases-store');
Route::post('admin/update-status/', 'AdminPurchasesController@updateStatus')->name('update-status');
Route::post('admin/purchases-search/', 'AdminPurchasesController@inventorySearch')->name('inventorySearch');
Route::get('admin/purchases-delete/{id}', 'AdminPurchasesController@delete')->name('purchases-delete');

Route::get('/print/{id}', 'AdminPurchasesController@printInventory')->name('printInventory');
Route::get('/print-check', 'AdminPurchasesController@printCheck')->name('printCheck');

//Seelct Categories
Route::get('admin/categories/{id}', 'AdminCategoryController@getAccount')->name('categories');
Route::get('admin/descriptions/{id}', 'AdminCategoryController@getDescription')->name('descriptions');

