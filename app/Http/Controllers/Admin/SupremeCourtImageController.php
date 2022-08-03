<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\SupremeCourtImage;
use Illuminate\Http\Request;

class SupremeCourtImageController extends Controller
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
        $response['supremeCourtImage'] = SupremeCourtImage::get();

        //Logger
        $this->Logger->log('info', 'Listou Imagens');
        return view('admin.supremeCourtImage.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        //Logger
        $this->Logger->log('info', 'Entrou em Cadastrar uma Imagem em Tribunal Supremo');
        return view('admin.supremeCourtImage.create.index');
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

        $file = $request->file('image')->store('supremeCourtImage');
        $supremeCourtImage = SupremeCourtImage::create([
            'image' => $file,
        ]);
        //Logger
        $this->Logger->log('info', 'Cadastrou Imagem em Tribunal SUpremo ' . $supremeCourtImage->id);
        return redirect("admin/tribunal-supremo-imagem/show/$supremeCourtImage->id")->with('create', '1');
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
        $response['supremeCourtImage'] = SupremeCourtImage::find($id);
              //Logger
              $this->Logger->log('info', 'Visualizou Imagem em Tribunal Supremo com o identificador ' . $id);
        return view('admin.supremeCourtImage.details.index', $response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $response['supremeCourtImage'] = supremeCourtImage::find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em editar Imagem em tribunal Supremo com o identificador ' . $id);
        return view('admin.supremeCourtImage.edit.index', $response);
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
            $file = $file->store('supremeCourtImage');
        }else{
            $file = SupremeCourtImage::find($id)->image;
        }

        SupremeCourtImage::find($id)->update([
            'image' => $file,
        ]);
          //Logger
          $this->Logger->log('info', 'Editou Imagem em Tribunal Supremo com o identificador ' . $id);

        return redirect("admin/tribunal-supremo-imagem/show/$id")->with('edit', '1');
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
           $this->Logger->log('info', 'Eliminou Imagem em Tribunal Supremo  com o identificador ' . $id);
        SupremeCourtImage::find($id)->delete();
        return redirect()->back()->with('destroy', '1');
    }
}
