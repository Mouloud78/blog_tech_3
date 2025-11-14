<?php

use App\Routes\Route;
use App\Controllers\ArticleController;
use App\Controllers\UserController;
use App\Controllers\DashboardController;

Route::get('/', 'ArticleController@index');

Route::get('/articles', 'ArticleController@index');
Route::get('/article/create', 'ArticleController@create');
Route::post('/article/create', 'ArticleController@store');
Route::get('/article/show', 'ArticleController@show');
Route::post('/article/show', 'ArticleController@show');
Route::get('/article/edit', 'ArticleController@edit');
Route::post('/articles', 'ArticleController@update');
Route::post('/article/delete', 'ArticleController@delete');
Route::post('/comment/store', 'CommentController@store');

Route::get('/user/create', 'UserController@create');
Route::post('/user/create', 'UserController@store');



Route::get('/login', 'AuthController@index');
Route::post('/login', 'AuthController@store');
Route::get('/logout', 'AuthController@delete');


Route::get('/dashboard', 'DashboardController@index');




Route::dispatch();
