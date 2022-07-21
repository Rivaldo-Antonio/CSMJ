<?php

use Illuminate\Support\Facades\Route;

/* SITE */
route::get('/', ['as' => 'site.home', 'uses' => 'Site\HomeController@index']);


/* aboute */
route::get('/sobre', ['as' => 'site.aboute', 'uses' => 'Site\AboutController@index']);
/* noticias */
Route::get('/noticias', ['as' => 'site.news', 'uses' => 'Site\NewsController@index']);
Route::get('/noticia/{title}', ['as' => 'site.news.show', 'uses' => 'Site\NewsController@show']);
Route::post('/noticia/pesquisa', ['as' => 'site.news.search', 'uses' => 'Site\NewsController@search']);
Route::get('/noticia/pesquisa/{title}', ['as' => 'site.news.find', 'uses' => 'Site\NewsController@find']);



/* Galeria fotos */
Route::get('/galeria-csmj/imagens', ['as' => 'site.galleryCsmj', 'uses' => 'Site\GalleryCsmjController@index']);
Route::get('/galeria-csmj/imagens/{name}', ['as' => 'site.galleryCsmj.show', 'uses' => 'Site\GalleryCsmjController@show']);


/* Galeria fotos */
Route::get('/galeria/imagens', ['as' => 'site.gallery', 'uses' => 'Site\GalleryController@index']);
Route::get('/galeria/imagens/{name}', ['as' => 'site.gallery.show', 'uses' => 'Site\GalleryController@show']);

/**Contact */
Route::get('/contactos', ['as' => 'site.contact', 'uses' => 'Site\ContactController@index']);
route::post('site/help/email', ['as' => 'site.help.email', 'uses' => 'Site\Email\HelpController@send']);

/** definicoes */
Route::get('/definição', ['as' => 'site.definition', 'uses' => 'Site\DefinitionController@index']);

Route::get('/presidente', ['as' => 'site.president', 'uses' => 'Site\PresidentController@index']);
Route::get('/presidente/mensagem', ['as' => 'site.president.message', 'uses' => 'Site\PresidentController@message']);
Route::get('/pesquisar', ['as' => 'site.search', 'uses' => 'Site\SearchController@create']);
Route::get('/pesquisar/find', ['as' => 'site.search.find', 'uses' => 'Site\SearchController@find']);




Route::get('/secretario-executivo', ['as' => 'site.executiveSecretar', 'uses' => 'Site\ExecutiveSecretaryController@index']);
Route::get('/secretario-executivo/mensagem', ['as' => 'site.executiveSecretary.message', 'uses' => 'Site\ExecutiveSecretaryController@message']);
Route::get('/secretario-executivo', ['as' => 'site.executiveSecretary.search', 'uses' => 'Site\ExecutiveSecretaryController@create']);
Route::get('/secretario-executivo/find', ['as' => 'site.executiveSecretary.search.find', 'uses' => 'Site\ExecutiveSecretaryController@find']);


/* Galeria de Videos */
Route::get('galeria/videos/', ['as' => 'site.videos', 'uses' => 'Site\VideoController@index']);
/* Galeria de Videos */
Route::get('conselho', ['as' => 'site.advice', 'uses' => 'Site\AdviceController@index']);

/* policyPrivacy */
Route::get('/politicas-de-privacidade', ['as' => 'site.policyPrivacy', 'uses' => 'Site\PolicyPrivacyController@index']);
/* END SITE */



/* inclui as rotas de autenticação do ficheiro auth.php */
require __DIR__ . '/auth.php';

require __DIR__ . '/admin.php';
