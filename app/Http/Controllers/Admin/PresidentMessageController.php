<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessagePresident;
use Illuminate\Http\Request;
use App\Classes\Logger;

class PresidentMessageController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }
    public function show()
    {
        $response['presidents'] = MessagePresident::first();
           //Logger
           $this->Logger->log('info', 'Visualizou a mensagem do Presidente');
        return view('admin.csmj.president.message.details.index', $response);
    }

    public function edit($id)
    {
        $response['presidents'] = MessagePresident::find($id);
          //Logger
          $this->Logger->log('info', 'Entrou em editar a Mensagem do Presidente');
        return view('admin.csmj.president.message.edit.index', $response);
    }

    public function update(Request $request, $id)
    {
        $validation = $request->validate([
            'information' => 'required|min:20'

        ]);


        MessagePresident::find($id)->update([
            'information' => $request->information,
        ]);
         //Logger
         $this->Logger->log('info', 'Editou a Mensagem do Presidente');
        return redirect()->route('admin.president.message.show')->with('edit', '1');
    }
}
