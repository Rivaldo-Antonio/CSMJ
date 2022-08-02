<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\SupremeCourt;
use Illuminate\Http\Request;

class SupremeCourtController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response['supremeCourt'] = SupremeCourt::find(1)->first();
        return view('site.supremeCourt.index', $response);
    }


}
