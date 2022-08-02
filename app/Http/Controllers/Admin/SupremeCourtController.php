<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\SupremeCourt;
use Illuminate\Http\Request;

class SupremeCourtController extends Controller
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function list()
    {
        $response['supremeCourt'] = SupremeCourt::orderBy('id', 'desc')->get();
        //Logger
        $this->Logger->log('info', 'Listou Tribunais Supremo');
        return view('admin.supremeCourt.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //Logger
        $this->Logger->log('info', 'Entrou em Criar Tribunal Supremo');
        return view('admin.supremeCourt.create.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
        $response['supremeCourt'] = SupremeCourt::find($id);
        //Logger
        $this->Logger->log('info', 'Visualizou Tribunal Supremo com o identificador ' . $id);
        return view('admin.supremeCourt.details.index', $response);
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
        $response['supremeCOurt'] = SupremeCourt::find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em editar Tribunal com o identificador ' . $id);
        return view('admin.supremeCourt.edit.index', $response);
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
            'image' =>  'mimes:jpg,png,jpeg',
            'description' =>  'nullable|min:3'
        ]);

        if ($file = $request->file('image')) {
            $file = $file->store('image');
        } else {
            $file = SupremeCourt::find($id)->file;
        }

        SupremeCourt::find($id)->update([
            'title' => $request->title,
            'description'=> $request->description,
            'image' => $file
        ]);
        //Logger
        $this->Logger->log('info', 'Editou Tribunal com o identificador ' . $id);
        return redirect("admin/tribunal-supremo/show/$id")->with('edit', '1');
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
        $this->Logger->log('info', 'Eliminou Tribunal com o identificador ' . $id);
        SupremeCourt::find($id)->delete();
        return redirect()->back()->with('destroy', '1');
    }
}
