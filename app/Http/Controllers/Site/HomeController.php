<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\President;
use App\Models\SlideShow;
use App\Models\Video;

class HomeController extends Controller
{


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        $response['lastedslideshows'] = SlideShow::orderBy('id', 'desc')->limit(4)->get();
        $response['slideshows'] = SlideShow::orderBy('id', 'asc')->get();
        $response['news'] = News::where([['state', 'Autorizada']])->orderBy('id', 'desc')->limit(6)->get();
        $response['videos'] = Video::orderBy('id', 'desc')->limit(3)->get();
        $response['president'] = President::find(1)->first();

        return view('site.home.index', $response);
    }
}
