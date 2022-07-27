<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ExecutiveSecretary;
use Illuminate\Http\Request;

class ExecutiveSecretaryController extends Controller
{
    public function index()

    {
        $response['executiveSecretary'] = ExecutiveSecretary::find(1)->first();
        return view('site.executiveSecretary.index', $response);
    }
}
