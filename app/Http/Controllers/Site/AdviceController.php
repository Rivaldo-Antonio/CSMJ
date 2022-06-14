<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Plenary;
use App\Models\StandingCommission;
use Illuminate\Http\Request;

class AdviceController extends Controller
{
   public function index(){
    $response['plenary'] = Plenary::orderBy('id', 'desc')->paginate(12);
    $response['commission'] = StandingCommission::orderBy('id', 'desc')->paginate(12);
    return view('site.advice.index',$response);
   }
}
