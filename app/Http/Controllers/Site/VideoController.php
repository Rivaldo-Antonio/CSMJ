<?php

namespace App\Http\Controllers\Site;

use App\Models\Video;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VideoController extends Controller
{
    public function index(){
        $response['videos'] = Video::orderBy('id', 'desc')->paginate(6);
    return view('site.video.all.index', $response);
    }
}
