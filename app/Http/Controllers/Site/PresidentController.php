<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\President;
use Illuminate\Http\Request;

class PresidentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()

    {
        $response['president'] = President::find(1)->first();
        return view('site.president.index', $response);
    }
    public function message()

    {
        $response['president'] = President::find(1)->first();
        return view('site.president.message', $response);
    }
}
