<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\ExecutiveSecretary;
use Illuminate\Http\Request;

class ExecutiveSecretaryController extends Controller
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
    public function show()
    {


        $response['executiveSecretary'] = ExecutiveSecretary::first();
           //Logger
           $this->Logger->log('info', 'Visualizou o Secretário Executivo');
        return view('admin.csmj.executiveSecretary.details.index', $response);
    }

    public function edit($id)
    {
        $response['executiveSecretary'] = ExecutiveSecretary::find($id);
          //Logger
          $this->Logger->log('info', 'Entrou em editar o Secretário Executive');
        return view('admin.csmj.executiveSecretary.edit.index', $response);
    }

    public function update(Request $request, $id)
    {
        $validation = $request->validate([
            'title' => 'required|min:5|max:255',
            'file' =>  'mimes:jpg,png,jpeg',
            'information' => 'nullable|min:3'

        ]);

        if($file = $request->file('file')){
            $file = $file->store('information');
        }else{
            $file = ExecutiveSecretary::find($id)->file;
        }

        ExecutiveSecretary::find($id)->update([
            'title' => $request->title,
            'information' => $request->information,
            'file' => $file
        ]);
         //Logger
         $this->Logger->log('info', 'Editou o Secretário Executivo');
        return redirect()->route('admin.executiveSecretary.show')->with('edit', '1');
    }
}
