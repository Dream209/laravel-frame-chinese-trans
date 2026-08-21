<?php
/**
 * 路由，Web 路由
 */

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes 	Web路由
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
| 这里您可以为您的应用程序注册web路由。
| 这些路由由操作员在包含“web”中间件组的组中加载。现在开始创造一些精彩的东西吧！
|
*/

Route::get('/', function () {
    return view('welcome');
});
