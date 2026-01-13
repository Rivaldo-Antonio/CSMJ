<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Editor;
use App\Http\Middleware\Administrador;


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




/* Grupo de rotas autenticadas */

Route::middleware(['auth'])->group(function () {
    /* Manager Dashboard  */
    route::get('admin/painel', ['as' => 'admin.home', 'uses' => 'Admin\DashboardController@index']);

    Route::middleware([Administrador::class])->group(function () {

        /* User */
        Route::get('admin/user/index', ['as' => 'admin.user.index', 'uses' => 'Admin\UserController@index']);
        Route::get('admin/user/show/{id}', ['as' => 'admin.user.show', 'uses' => 'Admin\UserController@show'])->withoutMiddleware(Administrador::class);

        Route::get('admin/user/edit/{id}', ['as' => 'admin.user.edit', 'uses' => 'Admin\UserController@edit'])->withoutMiddleware(Administrador::class);;
        Route::put('admin/user/update/{id}', ['as' => 'admin.user.update', 'uses' => 'Admin\UserController@update'])->withoutMiddleware(Administrador::class);;

        Route::get('admin/user/delete/{id}', ['as' => 'admin.user.delete', 'uses' => 'Admin\UserController@destroy']);
        /* end user */
    });
    Route::middleware([Editor::class])->group(function () {
        /* gallery */
        Route::get('admin/gallery/index', ['as' => 'admin.gallery.index', 'uses' => 'Admin\GalleryController@list']);
        Route::get('admin/gallery/show/{id}', ['as' => 'admin.gallery.show', 'uses' => 'Admin\GalleryController@show']);
        Route::get('admin/gallery/create', ['as' => 'admin.gallery.create', 'uses' => 'Admin\GalleryController@create']);
        Route::post('admin/gallery/store', ['as' => 'admin.gallery.store', 'uses' => 'Admin\GalleryController@store']);
        Route::get('admin/gallery/edit/{id}', ['as' => 'admin.gallery.edit', 'uses' => 'Admin\GalleryController@edit']);
        Route::put('admin/gallery/update/{id}', ['as' => 'admin.gallery.update', 'uses' => 'Admin\GalleryController@update']);
        Route::get('admin/gallery/delete/{id}', ['as' => 'admin.gallery.delete', 'uses' => 'Admin\GalleryController@destroy']);
        /* end gallery */

        /* imageGallery */
        Route::get('admin/imageGallery/create/{id}', ['as' => 'admin.imageGallery.create', 'uses' => 'Admin\ImageGalleryController@create']);
        Route::post('admin/imageGallery/store/{id}', ['as' => 'admin.imageGallery.store', 'uses' => 'Admin\ImageGalleryController@store']);

        Route::get('admin/imageGallery/delete/{id}', ['as' => 'admin.imageGallery.delete', 'uses' => 'Admin\ImageGalleryController@destroy']);
        /* End imageGallery */


        /**definicao */
        Route::get('admin/definition/show', ['as' => 'admin.definition.show', 'uses' => 'Admin\DefinitionController@show']);

        Route::get('admin/definition/edit/{id}', ['as' => 'admin.definition.edit', 'uses' => 'Admin\DefinitionController@edit']);
        Route::put('admin/definition/update/{id}', ['as' => 'admin.definition.update', 'uses' => 'Admin\DefinitionController@update']);

        /**President */
        Route::get('admin/president/show', ['as' => 'admin.president.show', 'uses' => 'Admin\PresidentController@show']);

        Route::get('admin/president/edit/{id}', ['as' => 'admin.president.edit', 'uses' => 'Admin\PresidentController@edit']);
        Route::put('admin/president/update/{id}', ['as' => 'admin.president.update', 'uses' => 'Admin\PresidentController@update']);


          /**SecretaryExecutive */
          Route::get('admin/secretario-executivo/show', ['as' => 'admin.executiveSecretary.show', 'uses' => 'Admin\ExecutiveSecretaryController@show']);

          Route::get('admin/secretario-executivo/edit/{id}', ['as' => 'admin.executiveSecretary.edit', 'uses' => 'Admin\ExecutiveSecretaryController@edit']);
          Route::put('admin/secretario-executivo/update/{id}', ['as' => 'admin.executiveSecretary.update', 'uses' => 'Admin\ExecutiveSecretaryController@update']);




        /**President Message */
        Route::get('admin/president_message/show', ['as' => 'admin.president.message.show', 'uses' => 'Admin\PresidentMessageController@show']);

        Route::get('admin/president_message/edit/{id}', ['as' => 'admin.president.message.edit', 'uses' => 'Admin\PresidentMessageController@edit']);
        Route::put('admin/president_message/update/{id}', ['as' => 'admin.president.message.update', 'uses' => 'Admin\PresidentMessageController@update']);
        /* member */
        Route::get('admin/member/index', ['as' => 'admin.member.index', 'uses' => 'Admin\MemberController@list']);
        Route::get('admin/member/show/{id}', ['as' => 'admin.member.show', 'uses' => 'Admin\MemberController@show']);

        Route::get('admin/member/create', ['as' => 'admin.member.create', 'uses' => 'Admin\MemberController@create']);
        Route::post('admin/member/store', ['as' => 'admin.member.store', 'uses' => 'Admin\MemberController@store']);

        Route::get('admin/member/edit/{id}', ['as' => 'admin.member.edit', 'uses' => 'Admin\MemberController@edit']);
        Route::put('admin/member/update/{id}', ['as' => 'admin.member.update', 'uses' => 'Admin\MemberController@update']);

        Route::get('admin/member/delete/{id}', ['as' => 'admin.member.delete', 'uses' => 'Admin\MemberController@destroy']);
        /* end member */


        /* slideshow */
        Route::get('admin/slideshow/index', ['as' => 'admin.slideshow.index', 'uses' => 'Admin\SlideShowController@list']);
        Route::get('admin/slideshow/show/{id}', ['as' => 'admin.slideshow.show', 'uses' => 'Admin\SlideShowController@show']);
        Route::get('admin/slideshow/create', ['as' => 'admin.slideshow.create', 'uses' => 'Admin\SlideShowController@create']);
        Route::post('admin/slideshow/store', ['as' => 'admin.slideshow.store', 'uses' => 'Admin\SlideShowController@store']);
        Route::get('admin/slideshow/edit/{id}', ['as' => 'admin.slideshow.edit', 'uses' => 'Admin\SlideShowController@edit']);
        Route::put('admin/slideshow/update/{id}', ['as' => 'admin.slideshow.update', 'uses' => 'Admin\SlideShowController@update']);
        Route::get('admin/slideshow/delete/{id}', ['as' => 'admin.slideshow.delete', 'uses' => 'Admin\SlideShowController@destroy']);
        /* end slideshow */



         /* Supreme Court */
         Route::get('admin/tribunal-supremo/show', ['as' => 'admin.supremeCourt.show', 'uses' => 'Admin\SupremeCourtController@show']);
         Route::get('admin/tribunal-supremo/edit/{id}', ['as' => 'admin.supremeCourt.edit', 'uses' => 'Admin\SupremeCourtController@edit']);
         Route::put('admin/tribunal-supremo/update/{id}', ['as' => 'admin.supremeCourt.update', 'uses' => 'Admin\SupremeCourtController@update']);
         /* Supreme Court */


          /* Court Of Relationship */
          Route::get('admin/tribunal-de-relacao/show', ['as' => 'admin.courteOfRelationship.show', 'uses' => 'Admin\CourteOfRelationshipController@show']);
          Route::get('admin/tribunal-de-relacao/edit/{id}', ['as' => 'admin.courteOfRelationship.edit', 'uses' => 'Admin\CourteOfRelationshipController@edit']);
          Route::put('admin/tribunal-de-relacao/update/{id}', ['as' => 'admin.courteOfRelationship.update', 'uses' => 'Admin\CourteOfRelationshipController@update']);
          /* Court Of Relationship */


          /* Court Of Relationship */
          Route::get('admin/tribunal-da-primeira-instancia/show', ['as' => 'admin.courtsFirstInstance.show', 'uses' => 'Admin\CourtsFirstInstanceController@show']);
          Route::get('admin/tribunal-da-primeira-instancia/edit/{id}', ['as' => 'admin.courtsFirstInstance.edit', 'uses' => 'Admin\CourtsFirstInstanceController@edit']);
          Route::put('admin/tribunal-da-primeira-instancia/update/{id}', ['as' => 'admin.courtsFirstInstance.update', 'uses' => 'Admin\CourtsFirstInstanceController@update']);
          /* Court Of Relationship */






        /* FIrst Slide */
        Route::get('admin/imagem/index', ['as' => 'admin.firstSlide.index', 'uses' => 'Admin\FirstSlideController@list']);
        Route::get('admin/imagem/show/{id}', ['as' => 'admin.firstSlide.show', 'uses' => 'Admin\FirstSlideController@show']);
        Route::get('admin/imagem/create', ['as' => 'admin.firstSlide.create', 'uses' => 'Admin\FirstSlideController@create']);
        Route::post('admin/imagem/store', ['as' => 'admin.firstSlide.store', 'uses' => 'Admin\FirstSlideController@store']);
        Route::get('admin/imagem/edit/{id}', ['as' => 'admin.firstSlide.edit', 'uses' => 'Admin\FirstSlideController@edit']);
        Route::put('admin/imagem/update/{id}', ['as' => 'admin.firstSlide.update', 'uses' => 'Admin\FirstSlideController@update']);
        Route::get('admin/imagem/delete/{id}', ['as' => 'admin.firstSlide.delete', 'uses' => 'Admin\FirstSlideController@destroy']);
        /* end First Slide*/




        /* Supreme Court Image */
        Route::get('admin/tribunal-supremo-imagem/index', ['as' => 'admin.supremeCourtImage.index', 'uses' => 'Admin\SupremeCourtImageController@list']);
        Route::get('admin/tribunal-supremo-imagem/show/{id}', ['as' => 'admin.supremeCourtImage.show', 'uses' => 'Admin\SupremeCourtImageController@show']);
        Route::get('admin/tribunal-supremo-imagem/create', ['as' => 'admin.supremeCourtImage.create', 'uses' => 'Admin\SupremeCourtImageController@create']);
        Route::post('admin/tribunal-supremo-imagem/store', ['as' => 'admin.supremeCourtImage.store', 'uses' => 'Admin\SupremeCourtImageController@store']);
        Route::get('admin/tribunal-supremo-imagem/edit/{id}', ['as' => 'admin.supremeCourtImage.edit', 'uses' => 'Admin\SupremeCourtImageController@edit']);
        Route::put('admin/tribunal-supremo-imagem/update/{id}', ['as' => 'admin.supremeCourtImage.update', 'uses' => 'Admin\SupremeCourtImageController@update']);
        Route::get('admin/tribunal-supremo-imagem/delete/{id}', ['as' => 'admin.supremeCourtImage.delete', 'uses' => 'Admin\SupremeCourtImageController@destroy']);
        /* end  Supreme Court Image*/


        /* Relationship  Court Image*/
        Route::get('admin/tribunal-da-relacao-imagem/index', ['as' => 'admin.courtsOfRelationshipImage.index', 'uses' => 'Admin\CourteOfRelationshipImageController@list']);
        Route::get('admin/tribunal-da-relacao-imagem/show/{id}', ['as' => 'admin.courtsOfRelationshipImage.show', 'uses' => 'Admin\CourteOfRelationshipImageController@show']);
        Route::get('admin/tribunal-da-relacao-imagem/create', ['as' => 'admin.courtsOfRelationshipImage.create', 'uses' => 'Admin\CourteOfRelationshipImageController@create']);
        Route::post('admin/tribunal-da-relacao-imagem/store', ['as' => 'admin.courtsOfRelationshipImage.store', 'uses' => 'Admin\CourteOfRelationshipImageController@store']);
        Route::get('admin/tribunal-da-relacao-imagem/edit/{id}', ['as' => 'admin.courtsOfRelationshipImage.edit', 'uses' => 'Admin\CourteOfRelationshipImageController@edit']);
        Route::put('admin/tribunal-da-relacao-imagem/update/{id}', ['as' => 'admin.courtsOfRelationshipImage.update', 'uses' => 'Admin\CourteOfRelationshipImageController@update']);
        Route::get('admin/tribunal-da-relacao-imagem/delete/{id}', ['as' => 'admin.courtsOfRelationshipImage.delete', 'uses' => 'Admin\CourteOfRelationshipImageController@destroy']);
        /* end  Relationship  Court Image*/


        /* Relationship  Court Image*/
        Route::get('admin/tribunal-da-primeira-instancia-imagem/index', ['as' => 'admin.courtsFirstInstanceImage.index', 'uses' => 'Admin\CourtsFirstInstanceImageController@list']);
        Route::get('admin/tribunal-da-primeira-instancia-imagem/show/{id}', ['as' => 'admin.courtsFirstInstanceImage.show', 'uses' => 'Admin\CourtsFirstInstanceImageController@show']);
        Route::get('admin/tribunal-da-primeira-instancia-imagem/create', ['as' => 'admin.courtsFirstInstanceImage.create', 'uses' => 'Admin\CourtsFirstInstanceImageController@create']);
        Route::post('admin/tribunal-da-primeira-instancia-imagem/store', ['as' => 'admin.courtsFirstInstanceImage.store', 'uses' => 'Admin\CourtsFirstInstanceImageController@store']);
        Route::get('admin/tribunal-da-primeira-instancia-imagem/edit/{id}', ['as' => 'admin.courtsFirstInstanceImage.edit', 'uses' => 'Admin\CourtsFirstInstanceImageController@edit']);
        Route::put('admin/tribunal-da-primeira-instancia-imagem/update/{id}', ['as' => 'admin.courtsFirstInstanceImage.update', 'uses' => 'Admin\CourtsFirstInstanceImageController@update']);
        Route::get('admin/tribunal-da-primeira-instancia-imagem/delete/{id}', ['as' => 'admin.courtsFirstInstanceImage.delete', 'uses' => 'Admin\CourtsFirstInstanceImageController@destroy']);
        /* end  Relationship  Court Image*/


        /* document */
        Route::get('admin/documentos/index', ['as' => 'admin.documents.index', 'uses' => 'Admin\DocumentController@list']);
        Route::get('admin/documentos/show/{id}', ['as' => 'admin.documents.show', 'uses' => 'Admin\DocumentController@show']);
        Route::get('admin/documentos/create', ['as' => 'admin.documents.create', 'uses' => 'Admin\DocumentController@create']);
        Route::post('admin/documentos/store', ['as' => 'admin.documents.store', 'uses' => 'Admin\DocumentController@store']);
        Route::get('admin/documentos/edit/{id}', ['as' => 'admin.documents.edit', 'uses' => 'Admin\DocumentController@edit']);
        Route::put('admin/documentos/update/{id}', ['as' => 'admin.documents.update', 'uses' => 'Admin\DocumentController@update']);
        Route::get('admin/documentos/delete/{id}', ['as' => 'admin.documents.delete', 'uses' => 'Admin\DocumentController@destroy']);
        /* end document */



         /* Category*/
         Route::get('admin/categoria/index', ['as' => 'admin.category.index', 'uses' => 'Admin\CategoryController@list']);
         Route::get('admin/categoria/show/{id}', ['as' => 'admin.category.show', 'uses' => 'Admin\CategoryController@show']);
         Route::get('admin/categoria/create', ['as' => 'admin.category.create', 'uses' => 'Admin\CategoryController@create']);
         Route::post('admin/categoria/store', ['as' => 'admin.category.store', 'uses' => 'Admin\CategoryController@store']);
         Route::get('admin/categoria/edit/{id}', ['as' => 'admin.category.edit', 'uses' => 'Admin\CategoryController@edit']);
         Route::put('admin/categoria/update/{id}', ['as' => 'admin.category.update', 'uses' => 'Admin\CategoryController@update']);
         Route::get('admin/categoria/delete/{id}', ['as' => 'admin.category.delete', 'uses' => 'Admin\CategoryController@destroy']);
         /* end Category*/

         /* Information note */

         Route::get('admin/nota_informativa/show', ['as' => 'admin.note.show', 'uses' => 'Admin\InformationNoteController@show']);
         Route::get('admin/nota_informativa/edit', ['as' => 'admin.note.edit', 'uses' => 'Admin\InformationNoteController@edit']);
         Route::put('admin/nota_informativa/update', ['as' => 'admin.note.update', 'uses' => 'Admin\InformationNoteController@update']);


         /* end Information note */
         /* Plenary */
        Route::get('admin/plenary/index', ['as' => 'admin.plenary.index', 'uses' => 'Admin\PlenaryController@list']);
        Route::get('admin/plenary/show/{id}', ['as' => 'admin.plenary.show', 'uses' => 'Admin\PlenaryController@show']);
        Route::get('admin/plenary/create', ['as' => 'admin.plenary.create', 'uses' => 'Admin\PlenaryController@create']);
        Route::post('admin/plenary/store', ['as' => 'admin.plenary.store', 'uses' => 'Admin\PlenaryController@store']);
        Route::get('admin/plenary/edit/{id}', ['as' => 'admin.plenary.edit', 'uses' => 'Admin\PlenaryController@edit']);
        Route::put('admin/plenary/update/{id}', ['as' => 'admin.plenary.update', 'uses' => 'Admin\PlenaryController@update']);
        Route::get('admin/plenary/delete/{id}', ['as' => 'admin.plenary.delete', 'uses' => 'Admin\PlenaryController@destroy']);
        /* end Plenary */

         /* commission */
         Route::get('admin/comissao_permanente/index', ['as' => 'admin.commission.index', 'uses' => 'Admin\StandingCommissionController@list']);
         Route::get('admin/comissao_permanente/show/{id}', ['as' => 'admin.commission.show', 'uses' => 'Admin\StandingCommissionController@show']);
         Route::get('admin/comissao_permanente/create', ['as' => 'admin.commission.create', 'uses' => 'Admin\StandingCommissionController@create']);
         Route::post('admin/comissao_permanente/store', ['as' => 'admin.commission.store', 'uses' => 'Admin\StandingCommissionController@store']);
         Route::get('admin/comissao_permanente/edit/{id}', ['as' => 'admin.commission.edit', 'uses' => 'Admin\StandingCommissionController@edit']);
         Route::put('admin/comissao_permanente/update/{id}', ['as' => 'admin.commission.update', 'uses' => 'Admin\StandingCommissionController@update']);
         Route::get('admin/comissao_permanente/delete/{id}', ['as' => 'admin.commission.delete', 'uses' => 'Admin\StandingCommissionController@destroy']);
         /* end commission */

        /* news */
        Route::get('admin/news/index', ['as' => 'admin.news.index', 'uses' => 'Admin\NewsController@list']);
        Route::get('admin/news/show/{id}', ['as' => 'admin.news.show', 'uses' => 'Admin\NewsController@show']);

        Route::get('admin/news/create', ['as' => 'admin.news.create', 'uses' => 'Admin\NewsController@create']);
        Route::post('admin/news/store', ['as' => 'admin.news.store', 'uses' => 'Admin\NewsController@store']);

        Route::get('admin/news/edit/{id}', ['as' => 'admin.news.edit', 'uses' => 'Admin\NewsController@edit']);
        Route::put('admin/news/update/{id}', ['as' => 'admin.news.update', 'uses' => 'Admin\NewsController@update']);

        Route::get('admin/news/delete/{id}', ['as' => 'admin.news.delete', 'uses' => 'Admin\NewsController@destroy']);
        /* end news */

        /* imageNews */
        Route::get('admin/imageNews/create/{id}', ['as' => 'admin.imageNews.create', 'uses' => 'Admin\ImageNewsController@create']);
        Route::post('admin/imageNews/store/{id}', ['as' => 'admin.imageNews.store', 'uses' => 'Admin\ImageNewsController@store']);

        Route::get('admin/imageNews/delete/{id}', ['as' => 'admin.imageNews.delete', 'uses' => 'Admin\ImageNewsController@destroy']);
        /* End imageNews */

        /* configuration */
        Route::get('admin/configuration/show', ['as' => 'admin.configuration.show', 'uses' => 'Admin\ConfigurationController@show']);

        Route::get('admin/configuration/edit/{id}', ['as' => 'admin.configuration.edit', 'uses' => 'Admin\ConfigurationController@edit']);
        Route::put('admin/configuration/update/{id}', ['as' => 'admin.configuration.update', 'uses' => 'Admin\ConfigurationController@update']);
        /* end configuration */

        /* video */
        Route::get('admin/video/index', ['as' => 'admin.video.index', 'uses' => 'Admin\VideoController@list']);
        Route::get('admin/video/show/{id}', ['as' => 'admin.video.show', 'uses' => 'Admin\VideoController@show']);

        Route::get('admin/video/create', ['as' => 'admin.video.create', 'uses' => 'Admin\VideoController@create']);
        Route::post('admin/video/store', ['as' => 'admin.video.store', 'uses' => 'Admin\VideoController@store']);

        Route::get('admin/video/edit/{id}', ['as' => 'admin.video.edit', 'uses' => 'Admin\VideoController@edit']);
        Route::put('admin/video/update/{id}', ['as' => 'admin.video.update', 'uses' => 'Admin\VideoController@update']);

        Route::get('admin/video/delete/{id}', ['as' => 'admin.video.delete', 'uses' => 'Admin\VideoController@destroy']);
        /* end video */


        Route::get('admin/sobre-csmj/show', ['as' => 'admin.abouteCsmj.show', 'uses' => 'Admin\AbouteCsmjController@show']);
        Route::get('admin/sobre-csmj/edit/{id}', ['as' => 'admin.abouteCsmj.edit', 'uses' => 'Admin\AbouteCsmjController@edit']);
        Route::put('admin/sobre-csmj/update/{id}', ['as' => 'admin.abouteCsmj.update', 'uses' => 'Admin\AbouteCsmjController@update']);
        /* member */



        /* video */
        Route::get('admin/vogal/index', ['as' => 'admin.vowel.index', 'uses' => 'Admin\VowelController@list']);
        Route::get('admin/vogal/show/{id}', ['as' => 'admin.vowel.show', 'uses' => 'Admin\VowelController@show']);

        Route::get('admin/vogal/create', ['as' => 'admin.vowel.create', 'uses' => 'Admin\VowelController@create']);
        Route::post('admin/vogal/store', ['as' => 'admin.vowel.store', 'uses' => 'Admin\VowelController@store']);

        Route::get('admin/vogal/edit/{id}', ['as' => 'admin.vowel.edit', 'uses' => 'Admin\VowelController@edit']);
        Route::put('admin/vogal/update/{id}', ['as' => 'admin.vowel.update', 'uses' => 'Admin\VowelController@update']);

        Route::get('admin/vogal/delete/{id}', ['as' => 'admin.vowel.delete', 'uses' => 'Admin\VowelController@destroy']);
        /* end video */


  /* imageNews */
  Route::get('admin/imageNews-csmj/create/{id}', ['as' => 'admin.imageNewscsmj.create', 'uses' => 'Admin\ImageGalleryCsmjController@create']);
  Route::post('admin/imageNews-csmj/store/{id}', ['as' => 'admin.imageNewscsmj.store', 'uses' => 'Admin\ImageGalleryCsmjController@store']);

  Route::get('admin/imageNews-csmj/delete/{id}', ['as' => 'admin.imageNewscsmj.delete', 'uses' => 'Admin\ImageGalleryCsmjController@destroy']);
  /* End imageNews */

/* gallery */
Route::get('admin/gallery-csmj/index', ['as' => 'admin.galleryCsmj.index', 'uses' => 'Admin\GalleryCsmjController@list']);
Route::get('admin/gallery-csmj/show/{id}', ['as' => 'admin.galleryCsmj.show', 'uses' => 'Admin\GalleryCsmjController@show']);
Route::get('admin/gallery-csmj/create', ['as' => 'admin.galleryCsmj.create', 'uses' => 'Admin\GalleryCsmjController@create']);
Route::post('admin/gallery-csmj/store', ['as' => 'admin.galleryCsmj.store', 'uses' => 'Admin\GalleryCsmjController@store']);
Route::get('admin/gallery-csmj/edit/{id}', ['as' => 'admin.galleryCsmj.edit', 'uses' => 'Admin\GalleryCsmjController@edit']);
Route::put('admin/gallery-csmj/update/{id}', ['as' => 'admin.galleryCsmj.update', 'uses' => 'Admin\GalleryCsmjController@update']);
Route::get('admin/gallery-csmj/delete/{id}', ['as' => 'admin.galleryCsmj.delete', 'uses' => 'Admin\GalleryCsmjController@destroy']);
/* end gallery */


/* candidaturas */
//Route::get('admin/candidaturas/show/{id}', ['as' => 'admin.candidaturas.show', 'uses' => 'Admin\CandidaturasController@show']);
Route::get('admin/candidaturas',['as' => 'admin.candidaturas.index', 'uses' => 'Admin\CandidaturasController@list']);
Route::get('admin/candidaturas/show/{id}', ['as' => 'admin.candidaturas.show', 'uses' => 'Admin\CandidaturasController@show']);




/* end candidaturas */

         /* video csmj */
         Route::get('admin/video-csmj/index', ['as' => 'admin.videoCsmcj.index', 'uses' => 'Admin\VideoCsmcjController@list']);
         Route::get('admin/video-csmj/show/{id}', ['as' => 'admin.videoCsmcj.show', 'uses' => 'Admin\VideoCsmcjController@show']);
         Route::get('admin/video-csmj/create', ['as' => 'admin.videoCsmcj.create', 'uses' => 'Admin\VideoCsmcjController@create']);
         Route::post('admin/video-csmj/store', ['as' => 'admin.videoCsmcj.store', 'uses' => 'Admin\VideoCsmcjController@store']);
         Route::get('admin/video-csmj/edit/{id}', ['as' => 'admin.videoCsmcj.edit', 'uses' => 'Admin\VideoCsmcjController@edit']);
         Route::put('admin/video-csmj/update/{id}', ['as' => 'admin.videoCsmcj.update', 'uses' => 'Admin\VideoCsmcjController@update']);
         Route::get('admin/video-csmj/delete/{id}', ['as' => 'admin.videoCsmcj.delete', 'uses' => 'Admin\VideoCsmcjController@destroy']);
         /* end csmj */
    });
});
