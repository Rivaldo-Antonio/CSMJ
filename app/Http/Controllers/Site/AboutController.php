<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AboutCsmj;
use App\Models\Gallerycsmj;
use App\Models\Videocsmj;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $response['information']= AboutCsmj::first();
        $response['videocsmj']= Videocsmj::get();
        $response['gallerycsmjs']= Gallerycsmj::with('images')->paginate(6);
       return view('site.aboute.index',$response);
    }

}
