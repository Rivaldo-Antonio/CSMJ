<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\CourtsFirstInstance;
use Illuminate\Http\Request;

class CourtsFirstInstanceController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        //
        $response['courtsFirstInstance'] = CourtsFirstInstance::first();
        //Logger
        $this->Logger->log('info', 'Visualizou Tribunal da 1ª Instância com o identificador ');
        return view('admin.courtsFirstInstance.details.index', $response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $response['courtsFirstInstance'] = CourtsFirstInstance::find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em editar  Tribunal da 1ª Instância com o identificador ' . $id);
        return view('admin.courtsFirstInstance.edit.index', $response);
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
            'title' => 'required|min:6|max:255',
            'description' =>  'nullable|min:3'
        ]);



        CourtsFirstInstance::find($id)->update([
            'title' => $request->title,
            'description'=> $request->description
        ]);
        //Logger
        $this->Logger->log('info', 'Editou Tribunal da 1ª Instância com o identificador ' . $id);
        return redirect("admin/tribunal-da-primeira-instancia/show")->with('edit', '1');
    }
}
