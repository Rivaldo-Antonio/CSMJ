<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\President;
use Illuminate\Http\Request;

class PresidentController extends Controller
{


    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }
    public function show()
    {
        $response['presidents'] = President::first();
           //Logger
           $this->Logger->log('info', 'Visualizou o Presidente');
        return view('admin.csmj.president.details.index', $response);
    }

    public function edit($id)
    {
        $response['presidents'] = President::find($id);
          //Logger
          $this->Logger->log('info', 'Entrou em editar o Presidente');
        return view('admin.csmj.president.edit.index', $response);
    }

    public function update(Request $request, $id)
    {
        $validation = $request->validate([
            'title' => 'required|min:5|max:255',
            'information' => 'required|min:20',
            'file' =>  'mimes:jpg,png,jpeg',
            'email' => 'nullable|min:5|email',
            'contact' =>'nullable|min:5|numeric',
            'address' => 'nullable|min:3|string',
            'about' => 'nullable|min:3'

        ]);

        if($file = $request->file('file')){
            $file = $file->store('presidents');
        }else{
            $file = President::find($id)->file;
        }

        President::find($id)->update([
            'title' => $request->title,
            'information' => $request->information,
            'about' => $request->about,
            'file' => $file,
            'email' => $request->email,
            'contact' => $request->contact,
            'address' => $request->address

        ]);
         //Logger
         $this->Logger->log('info', 'Editou o Presidente');
        return redirect()->route('admin.president.show')->with('edit', '1');
    }
}
