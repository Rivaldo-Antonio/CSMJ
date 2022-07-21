<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExecutiveSecretaryController extends Controller
{
    public function index()

    {

        die();
        $response['president'] = President::find(1)->first();
        return view('site.president.index', $response);
    }
    public function message()

    {
        $response['president'] = President::find(1)->first();
        $response['messagepresident'] = MessagePresident::find(1)->first();
        return view('site.president.message', $response);
    }
}
