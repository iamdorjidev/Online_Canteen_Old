<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|---------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'PagesController@index');
Route::get('/cart', 'PagesController@cart');
Route::get('/about', 'PagesController@about');
Route::get('/contact', 'PagesController@contact');
Route::get('/menu', 'PagesController@menu');
Route::resource('/feedback', 'FeedbackController');
Route::get('/order',[
	'uses'=>'FoodorderController@index',
	'as'=>'order.index'
]);
Route::get('/order-add/{id}',[
	'uses'=>'FoodorderController@store',
	'as'=>'order.store'
]);
Route::get('/add-Order',[
	'uses'=>'FoodorderController@show',
	'as'=>'order.addOrder'
]);
Route::get('/reduceByOne/{id}',[
	'uses'=>'FoodorderController@getReduceByOne',
	'as'=>'reduceByOne'
]);
Route::get('/remove/{id}',[
	'uses'=>'FoodorderController@getRemoveItem',
	'as'=>'remove'
]);
Route::get('/foodOrder',[
	'uses'=>'FoodorderController@getOrder',
	'as'=>'foodOrder',
	'middleware' =>'auth'
]);
Route::post('/foodOrder',[
	'uses'=>'FoodorderController@postOrder',
	'as'=>'foodOrder',
	'middleware' =>'auth'
]);
Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/forgot_password','Auth\ForgotPasswordController@showLinkRequestForm');
Route::post('/forgot_password','Auth\ForgotPasswordController@sendResetLinkEmail');
Route::post('/forgot_password_reset','Auth\ResetPasswordController@showResetForm');

Route::group(['middleware' => ['auth','admin']], function(){
	Route::get('/dashboard', function () {
    return view('admin.dashboard');
});
	Route::get('/role-register', 'Admin\DashboardController@registered');
	Route::get('/role-edit/{id}', 'Admin\DashboardController@registeredit');
	Route::put('/role-register-update/{users}', 'Admin\DashboardController@registerupdate');
	Route::delete('/role-delete/{id}', 'Admin\DashboardController@registerdelete');
	Route::resource('/foodmenu','Admin\FoodMenuController');
	Route::get('/feedbacks', 'Admin\FeedbackController@index');
	Route::resource('/credit','Admin\CreditController');
	Route::get('userorder', 'Admin\UorderController@index');
	Route::get('order_detail', 'Admin\UorderController@index')->name('order_detail');
	Route::get('/sales', 'Admin\UorderController@create');
	Route::resource('update-password','Admin\ChangepassController');
	Route::get('update-password','Admin\ChangepassController@index')->name('update-password');
	Route::post('update-password','Admin\ChangepassController@update')->name('update-password');

		
});

