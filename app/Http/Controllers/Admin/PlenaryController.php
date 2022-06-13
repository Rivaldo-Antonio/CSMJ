<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Plenary;

class PlenaryController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function list()
    {

        $response['plenaries'] = Plenary::get();
        //Logger
        $this->Logger->log('info', 'Listou os Plenários');
        return view('admin.plenary.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //Logger
        $this->Logger->log('info', 'Entrou em Criar Plenários');
        return view('admin.plenary.create.index');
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
            'name' => 'string|min:5|max:255',
            'file' => 'mimes:pdf,docx,doc'
        ]);
        $middle = $request->file('file');
        $file = $middle->storeAs('plenary', 'Plenary-' . uniqid(rand(1, 5)) . "." . $middle->extension());
        $Plenary = Plenary::create([
            'file' => $file,
            'name' => $request->name

        ]);
        //Logger
        $this->Logger->log('info', 'Cadastrou um plenário com o nome de ' . $Plenary->name);

        return redirect("admin/plenary/show/$Plenary->id")->with('create', '1');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $response['plenary'] = Plenary::find($id);

        //Logger
        $this->Logger->log('info', 'Visualizou um plenário com o identificador ' . $id);
        return view('admin.plenary.details.index', $response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $response['plenary'] = Plenary::find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em editar um plenário com o identificador ' . $id);
        return view('admin.plenary.edit.index', $response);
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
            'name' => 'string|min:5|max:255',
            'file' => 'mimes:pdf,docx,doc'
        ]);


        if ($middle = $request->file('file')) {
            $file = $middle->storeAs('plenary', 'Plenary-' . uniqid(rand(1, 5)) . "." . $middle->extension());
        } else {
            $file =  Plenary::find($id)->file;
        }
        Plenary::find($id)->update([
            'file' => $file,
            'name' => $request->name

        ]);
        //Logger
        $this->Logger->log('info', 'Editou um plenário com o identificador ' . $id);
        return redirect("admin/plenary/show/$id")->with('edit', '1');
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
        $this->Logger->log('info', 'Eliminou um plenário com o identificador ' . $id);
        Plenary::find($id)->delete();
        return redirect()->back()->with('destroy', '1');
    }
}
