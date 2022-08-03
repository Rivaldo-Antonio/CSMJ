<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CourteOfRelationship;
use App\Models\CourteOfRelationshipImage;
use Illuminate\Http\Request;

class CourteOfRelationshipController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response['images'] = CourteOfRelationshipImage::orderBy('id', 'desc')->paginate(6);
        $response['courteOfRelationship'] = CourteOfRelationship::find(1)->first();
        return view('site.courteOfRelationship.index', $response);
    }
}
