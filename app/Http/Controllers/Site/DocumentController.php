<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{

    public function index()
    {
        $response['document'] = Document::orderBy('id', 'desc')->paginate(9);
        return view('site.document.index', $response);
    }


    public function show($category)
    {

        try {
            $response['document'] = Document::where([['category', urldecode($category)]])->paginate(9);

            return view('site.document.single.index', $response);
        } catch (\Throwable $th) {
            return redirect()->route('site.home');
        }
    }




    public function search(Request $request,$category){
        $validation = $request->validate([
            'search_01' => 'string|min:1|max:255',
        ]);
        return redirect("/documentos/pesquisa/$request->search_01/$category");


    }


    public function find($title,$category){

        $response['document'] = Document::where('title','LIKE',"%{$title}%")->where('category','LIKE',$category)->orwhere('created_at','LIKE',"%{$title}%")->orderBy('id', 'desc')->paginate(6);

        return view('site.document.single.index', $response);


    }


    function fetch(Request $request)
    {
        if($request->get('query'))
        {
            $query = $request->get('query');

            $url= explode("ocumentos/",$request->get('uri') );



            $data = Document::where('title', 'LIKE', "%{$query}%")->where('category','LIKE',"%{$url[1]}%")->get();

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
