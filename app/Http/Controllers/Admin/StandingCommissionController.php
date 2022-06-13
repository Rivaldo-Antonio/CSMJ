<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\StandingCommission;

class StandingCommissionController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function list()
    {

        $response['commissions'] = StandingCommission::get();
        //Logger
        $this->Logger->log('info', 'Listou as Comissões Permanentes');
        return view('admin.commission.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //Logger
        $this->Logger->log('info', 'Entrou em Criar Comissões Permanentes');
        return view('admin.commission.create.index');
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
        $file = $middle->storeAs('commission', 'Commission-' . uniqid(rand(1, 5)) . "." . $middle->extension());
        $Commission = StandingCommission::create([
            'file' => $file,
            'name' => $request->name

        ]);
        //Logger
        $this->Logger->log('info', 'Cadastrou uma comissão com o nome de ' . $Commission->name);

        return redirect("admin/comissao_permanente/show/$Commission->id")->with('create', '1');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $response['commission'] = StandingCommission::find($id);

        //Logger
        $this->Logger->log('info', 'Visualizou uma comissão com o identificador ' . $id);
        return view('admin.commission.details.index', $response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $response['commission'] = StandingCommission::find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em editar uma comissão com o identificador ' . $id);
        return view('admin.commission.edit.index', $response);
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
            $file = $middle->storeAs('commission', 'Commission-' . uniqid(rand(1, 5)) . "." . $middle->extension());
        } else {
            $file =  StandingCommission::find($id)->file;
        }
        StandingCommission::find($id)->update([
            'file' => $file,
            'name' => $request->name

        ]);
        //Logger
        $this->Logger->log('info', 'Editou uma comissão com o identificador ' . $id);
        return redirect("admin/comissao_permanente/show/$id")->with('edit', '1');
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
        $this->Logger->log('info', 'Eliminou uma commisão com o identificador ' . $id);
        StandingCommission::find($id)->delete();
        return redirect()->back()->with('destroy', '1');
    }
}
