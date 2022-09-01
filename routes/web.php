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
Route::post('/noticia/resultado/', ['as' => 'site.news.result', 'uses' => 'Site\NewsController@fetch']);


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

Route::get('/tribunal-supremo', ['as' => 'site.supremeCourt', 'uses' => 'Site\SupremeCourtController@index']);


Route::get('/tribunal-da-relacao', ['as' => 'site.courteOfRelationship', 'uses' => 'Site\CourteOfRelationshipController@index']);

Route::get('/tribunal-da-primeira-instancia', ['as' => 'site.courtsFirstInstance', 'uses' => 'Site\CourtsFirstInstanceController@index']);



Route::get('/presidente/mensagem', ['as' => 'site.president.message', 'uses' => 'Site\PresidentController@message']);
Route::get('/pesquisar', ['as' => 'site.search', 'uses' => 'Site\SearchController@create']);
Route::get('/pesquisar/find', ['as' => 'site.search.find', 'uses' => 'Site\SearchController@find']);


Route::get('/secretario-executivo', ['as' => 'site.executiveSecretary.index', 'uses' => 'Site\ExecutiveSecretaryController@index']);
Route::get('/vogais', ['as' => 'site.vowel', 'uses' => 'Site\VowelController@index']);
Route::get('/vogais/{name}', ['as' => 'site.vowel.show', 'uses' => 'Site\VowelController@show']);


Route::get('/documentos', ['as' => 'site.documents', 'uses' => 'Site\DocumentController@index']);
Route::get('/documentos/{category}', ['as' => 'site.documents.show', 'uses' => 'Site\DocumentController@show']);

Route::post('/documentos/pesquisa/{category}', ['as' => 'site.documents.search', 'uses' => 'Site\DocumentController@search']);
Route::get('/documentos/pesquisa/{title}/{category}', ['as' => 'site.documents.find', 'uses' => 'Site\DocumentController@find']);
Route::post('/documentos/resultado/', ['as' => 'site.documents.result', 'uses' => 'Site\DocumentController@fetch']);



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
