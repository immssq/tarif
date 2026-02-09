<?php

use App\Http\Controllers\CommodityController;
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

/*Route::get('/', function () {
   // return view('welcome');
}); */

Auth::routes();

Route::get('/', 'PublicAPIController@index')->name('public.home');
Route::get('/search', 'PublicAPIController@search');
Route::get('/page/{id}', 'PublicAPIController@page');
Route::get('/news', 'PublicAPIController@indexNews');
Route::get('/news/{id}', 'PublicAPIController@news');
Route::get('/promo/{id}', 'PublicAPIController@promo');
Route::get('/pricing', 'PricingController@Index');

Route::post('/backend/froalauploadfile', 'FroalaController@upload_file');

Route::post('/backend/froalauploadimage', 'FroalaController@upload_image');

Route::get('backend/home', 'HomeController@index');
Route::resource('backend/pages', 'PagesController');
Route::resource('backend/apps', 'AppsController');
Route::resource('backend/news', 'NewsController');
Route::resource('backend/menus', 'MenuController');
Route::get('backend/sub-menus/{id_parrent}', 'MenuController@sub_index')->name('sub-menus.index');
Route::get('backend/sub-menus/create/{id_parrent}', 'MenuController@sub_create')->name('sub-menus.create');
Route::get('backend/pages/edit/{id_parrent}/{id_page}', 'PagesController@submenu_page_edit')->name('submenu_page.edit');
Route::resource('promotions', 'PromotionController');
Route::resource('infos', 'InfoController');
Route::resource('seputars', 'SeputarController');
Route::get('/commodity', 'CommodityController@index')->name('commodity.index');
Route::post('/commodity/import', 'CommodityController@import')->name('commodity.import');

Route::get('/tarif', 'TariffController@index');

Route::prefix('tarif')->group(function () {
Route::get('/services', 'TariffController@services');
Route::get('/services/{code}', 'TariffController@serviceItems');

Route::get('/labs', 'TariffController@labs');
Route::get('/labs/{lab}/commodities', 'TariffController@commoditiesByLab');
Route::get('/commodities/{commodity}', 'TariffController@commodityDetail');

Route::post('/calculate', 'TariffController@calculate');
Route::get('/v1/commodity-details/{commodityId}', 'TariffCalculatorController@getDetails');
Route::post('/v1/calculate-price', 'TariffCalculatorController@calculate');
});

/*Route::get('api/page/{id}',function($id){
	return response()->json(['id'=>$id],200);
});*/
