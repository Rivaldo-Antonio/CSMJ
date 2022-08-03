<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\CourteOfRelationshipImage;
use Illuminate\Http\Request;

class CourteOfRelationshipImageController extends Controller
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
        $response['courtsOfRelationshipImage'] = CourteOfRelationshipImage::get();

        //Logger
        $this->Logger->log('info', 'Listou Imagens em Tribunal da Relação');
        return view('admin.courtsOfRelationshipImage.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        //Logger
        $this->Logger->log('info', 'Entrou em Cadastrar uma Imagem em Tribunal da Relação');
        return view('admin.courtsOfRelationshipImage.create.index');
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

        $file = $request->file('image')->store('courtsOfRelationshipImage');
        $courtsOfRelationshipImage = CourteOfRelationshipImage::create([
            'image' => $file,
        ]);
        //Logger
        $this->Logger->log('info', 'Cadastrou Imagem em Tribunal da Relação ' . $courtsOfRelationshipImage->id);
        return redirect("admin/tribunal-da-relacao-imagem/show/$courtsOfRelationshipImage->id")->with('create', '1');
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
        $response['courtsOfRelationshipImage'] = CourteOfRelationshipImage::find($id);
              //Logger
              $this->Logger->log('info', 'Visualizou Imagem em Tribunal da Relação com o identificador ' . $id);
        return view('admin.courtsOfRelationshipImage.details.index', $response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $response['courtsOfRelationshipImage'] = CourteOfRelationshipImage::find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em editar Imagem em Tribunal da Relação com o identificador ' . $id);
        return view('admin.courtsOfRelationshipImage.edit.index', $response);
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
            $file = $file->store('courtsOfRelationshipImage');
        }else{
            $file = CourteOfRelationshipImage::find($id)->image;
        }

        CourteOfRelationshipImage::find($id)->update([
            'image' => $file,
        ]);
          //Logger
          $this->Logger->log('info', 'Editou Imagem em Tribunal da Relação   com o identificador ' . $id);

        return redirect("admin/tribunal-da-relacao-imagem/show/$id")->with('edit', '1');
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
           $this->Logger->log('info', 'Eliminou Imagem em Tribunal da Relação  com o identificador ' . $id);
        CourteOfRelationshipImage::find($id)->delete();
        return redirect()->back()->with('destroy', '1');
    }
}
