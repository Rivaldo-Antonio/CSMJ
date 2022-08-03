<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\CourteOfRelationship;
use Illuminate\Http\Request;

class CourteOfRelationshipController extends Controller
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
        $response['courteOfRelationship'] = CourteOfRelationship::first();
        //Logger
        $this->Logger->log('info', 'Visualizou Tribunal de Relação com o identificador ');
        return view('admin.courtsOfRelationship.details.index', $response);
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
        $response['courteOfRelationship'] = CourteOfRelationship::find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em editar Tribunal da Relação com o identificador ' . $id);
        return view('admin.courtsOfRelationship.edit.index', $response);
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



        CourteOfRelationship::find($id)->update([
            'title' => $request->title,
            'description'=> $request->description
        ]);
        //Logger
        $this->Logger->log('info', 'Editou Tribunal de Relação com o identificador ' . $id);
        return redirect("admin/tribunal-de-relacao/show")->with('edit', '1');
    }

}
