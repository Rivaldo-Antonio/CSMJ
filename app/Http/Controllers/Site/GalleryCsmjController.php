<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Gallerycsmj;
use Illuminate\Http\Request;

class GalleryCsmjController extends Controller
{
    public function index()
    {
        //
        $response['galleries'] = Gallerycsmj::orderBy('id', 'desc')->paginate(6);
        return view('site.galleryCsmj.all.index', $response);
    }



    public function show($name)
    {
        //
        try {
            $response['gallery'] = Gallerycsmj::with('images')->where([['name', urldecode($name)]])->first();
            return view('site.galleryCsmj.single.index', $response);
        } catch (\Throwable $th) {
            return redirect()->route('site.gallery');
        }
    }
}
