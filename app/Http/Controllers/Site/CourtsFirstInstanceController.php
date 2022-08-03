<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CourtsFirstInstance;
use Illuminate\Http\Request;

class CourtsFirstInstanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response['courtsFirstInstance'] = CourtsFirstInstance::find(1)->first();
        return view('site.courtsFirstInstance.index', $response);
    }


}
