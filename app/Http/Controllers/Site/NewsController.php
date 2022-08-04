<?php

namespace App\Http\Controllers\Site;

use App\Models\News;
use App\Models\ImageNews;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $response['news'] = News::where([['state', 'Autorizada']])->orderBy('id', 'desc')->paginate(6);
        return view('site.news.all.index', $response);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $title
     * @return \Illuminate\Http\Response
     */
    public function show($title)
    {
        //
        try {
            $response['news'] = News::where([['state', 'Autorizada'], ['title', urldecode($title)]])->first();
            $response['lasted'] = News::where([['state', 'Autorizada'], ['title', '!=', urldecode($title)]])->orderBy('id', 'desc')->limit(4)->get();
            $response['imagenews'] = ImageNews::where('fk_idnews',$response['news']->id)->limit(6)->get();


            return view('site.news.single.index', $response);
        } catch (\Throwable $th) {
            return redirect()->route('site.news');
        }
    }


    public function search(Request $request){
        $validation = $request->validate([
            'search' => 'string|min:1|max:255',

        ]);
        return redirect("/noticia/pesquisa/$request->search");


    }

    public function find($title){


        $response['news'] = News::where('title','like',"%{$title}%")->orderBy('id', 'desc')->paginate(6);

        if(isset( $response['news'])){

            return view('site.news.all.index', $response);
        }
        else{return redirect()->route('site.news');}

    }


    function fetch(Request $request)
    {
        if($request->get('query'))
        {
            $query = $request->get('query');

            $data = News::where('title', 'LIKE', "%{$query}%")->get();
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
