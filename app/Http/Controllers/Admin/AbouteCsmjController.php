<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\AboutCsmj;
use Illuminate\Http\Request;

class AbouteCsmjController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }
    public function show()
    {
        $response['aboutCsmj'] = AboutCsmj::first();
           //Logger
           $this->Logger->log('info', 'Visualizou a mensagem do csmj');
          
        return view('admin.abouteCsmj.message.details.index', $response);
    }

    public function edit($id)
    {
        $response['presidents'] = AboutCsmj::find($id);
          //Logger
          $this->Logger->log('info', 'Entrou em editar a Mensagem do Presidente');
        return view('admin.abouteCsmj.message.edit.index', $response);
    }

    public function update(Request $request, $id)
    {
        $validation = $request->validate([
            'information' => 'required|min:20'

        ]);


        AboutCsmj::find($id)->update([
            'information' => $request->information,
        ]);
         //Logger
         $this->Logger->log('info', 'Editou a Mensagem do Presidente');
        return redirect()->route('admin.abouteCsmj.message.show')->with('edit', '1');
    }
}
