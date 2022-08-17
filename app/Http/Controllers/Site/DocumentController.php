<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response['document'] = Document::orderBy('id', 'desc')->paginate(9);
        return view('site.document.index', $response);
    }


    public function show($category)
    {
        //
        try {
            $response['showDocument'] = Document::orderBy('id', 'desc')->paginate(9);
            $response['category'] = Category::where([['category', urldecode($category)]])->first();
            return view('site.document.single.index', $response);
        } catch (\Throwable $th) {
            return redirect()->route('site.home');
        }
    }




    public function search(Request $request){
        $validation = $request->validate([
            'search' => 'string|min:1|max:255',
        ]);
        return redirect("/documentos/pesquisa/$request->search");


    }


    public function find($title){


        $response['document'] = Document::where('title','like',"%{$title}%")->orderBy('id', 'desc')->paginate(6);

        if(isset( $response['document'])){

            return view('site.document.single.index', $response);
        }
        else{return redirect()->route('site.news');}

    }


    function fetch(Request $request)
    {
        if($request->get('query'))
        {
            $query = $request->get('query');

            $data = Document::where('title', 'LIKE', "%{$query}%")->get();
            $output = '<ul class="dropdown-menu" style="display:block; width:100%;">';
            foreach($data as $row)
            {
                $output .= '
                <li><a class="dropdown-item" href="#">'.$row->title.'</a></li>
                ';
            }
            $output .= '</ul>';
            echo $output;
        }
    }

}
