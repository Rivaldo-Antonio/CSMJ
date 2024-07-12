<?php

namespace App\Http\Controllers\Site;

use App\Models\News;
use App\Models\Video;
use App\Models\President;
use App\Models\SlideShow;
use App\Models\MessagePresident;
use App\Http\Controllers\Controller;
use App\Models\FirstSlide;
use App\Models\InformationNote;
use Carbon\Carbon;

class HomeController extends Controller
{


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        Carbon::setLocale('pt_BR');
        $response['actualDate'] = Carbon::now()->translatedFormat('l, d \d\e F \d\e Y');


        $response['lastedslideshows'] = SlideShow::orderBy('id', 'desc')->limit(4)->get();
        $response['firstSlide'] = FirstSlide::orderBy('id', 'desc')->get();
        $response['slideshows'] = SlideShow::orderBy('id', 'desc')->limit(10)->get();
        $response['news'] = News::where([['state', 'Autorizada']])->orderBy('id', 'desc')->limit(6)->get();
        $response['videos'] = Video::orderBy('id', 'desc')->limit(3)->get();
        $response['president'] = President::find(1)->first();
        $response['messagepresident'] = MessagePresident::find(1)->first();
        $response['note'] = InformationNote::find(1)->first();

        return view('site.home.index', $response);
    }
}
