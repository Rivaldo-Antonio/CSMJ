<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\Logger;
use App\Models\ImageNews;
use App\Models\News;

class ImageNewsController extends Controller
{

    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }
    public function create($id)
    {
        //
        $response['news'] = News::with(['images'])->find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em Adicionar Imagens em notícias com o Identificador ' . $id);
        return view('admin.imageNews.create.index', $response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id)
    {
        $validation = $request->validate([
            'images' => 'required|min:1',
        ]);
        for ($i = 0; $i < count($request->allFiles()['images']); $i++) {
            $file = $request->allFiles()['images'][$i];
            $ImageNews = ImageNews::create([
                'path' => $file->store("galleryNews/$id"),
                'fk_idnews' => $id
            ]);
        }
        //Logger
        $this->Logger->log('info', 'Cadastrou Imagens em Notícias com o Identificador ' . $id);
        return redirect("admin/news/show/$id")->with('create_image', '1');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ImageNews  $ImageGallery
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //Logger
        $this->Logger->log('info', 'Eliminou uma Imagem de Notícias com o identificador ' . $id);
        ImageNews::find($id)->delete();
        return redirect()->back()->with('destroy', '1');
    }
}
