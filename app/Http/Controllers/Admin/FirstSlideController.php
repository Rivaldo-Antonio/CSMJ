<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\FirstSlide;
use Illuminate\Http\Request;

class FirstSlideController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }
    public function list()
    {
        //
        $response['FirstSlide'] = FirstSlide::get();

        //Logger
        $this->Logger->log('info', 'Listou Imagens');
        return view('admin.firstSlide.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        //Logger
        $this->Logger->log('info', 'Entrou em Criar uma Imagem');
        return view('admin.firstSlide.create.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validation = $request->validate([
            'image' => 'required|mimes:jpg,png,jpeg'
        ]);

        $file = $request->file('image')->store('FirstSlide');
        $FirstSlide = FirstSlide::create([
            'image' => $file,
        ]);
        //Logger
        $this->Logger->log('info', 'Cadastrou Imagem do Slideshow com o id ' . $FirstSlide->id);
        return redirect("admin/imagem/show/$FirstSlide->id")->with('create', '1');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
        $response['FirstSlide'] = FirstSlide::find($id);
              //Logger
              $this->Logger->log('info', 'Visualizou Imagem com o identificador ' . $id);
        return view('admin.firstSlide.details.index', $response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $response['FirstSlide'] = FirstSlide::find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em editar Imagem com o identificador ' . $id);
        return view('admin.firstSlide.edit.index', $response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validation = $request->validate([
            'image' => 'mimes:jpg,png,jpeg'
        ]);

        if($file = $request->file('image')){
            $file = $file->store('FirstSlide');
        }else{
            $file = FirstSlide::find($id)->image;
        }

        FirstSlide::find($id)->update([
            'image' => $file,
        ]);
          //Logger
          $this->Logger->log('info', 'Editou Imagem com o identificador ' . $id);

        return redirect("admin/imagem/show/$id")->with('edit', '1');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
           //Logger
           $this->Logger->log('info', 'Eliminou Imagem  com o identificador ' . $id);
        FirstSlide::find($id)->delete();
        return redirect()->back()->with('destroy', '1');
    }
}
