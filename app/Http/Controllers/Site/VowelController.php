<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Vowel;
use Illuminate\Http\Request;

class VowelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        //
        $response['vowel'] = Vowel::orderBy('id', 'desc')->paginate(6);
        return view('site.vowel.index', $response);
    }

    public function show($name)
    {
        //
        try {
            $response['vowel'] = Vowel::where([['name', urldecode($name)]])->first();
            return view('site.vowel.single.index', $response);
        } catch (\Throwable $th) {
            return redirect()->route('site.home');
        }
    }

}
