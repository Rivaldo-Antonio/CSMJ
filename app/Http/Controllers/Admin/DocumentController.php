<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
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
    public function list()
    {
        $response['document'] = Document::orderBy('id', 'desc')->get();
        //Logger
        $this->Logger->log('info', 'Listou Documentos');

        return view('admin.documents.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //Logger

        $this->Logger->log('info', 'Entrou em Criar Documentos');
        return view('admin.documents.create.index');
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
            'title' => 'required|min:6|max:255',
            'category' => 'required|min:3|max:255',
            'file' =>  'mimes:pdf,docx,xlsx,jpg,png,jpeg'
        ]);
        $file = $request->file('file')->store('Document');
        $document = Document::create([
            'title' => $request->title,
            'category' => $request->category,
            'file' => $file
        ]);
        //Logger
        $this->Logger->log('info', 'Cadastrou Documento com o Titulo' . $document->title);
        return redirect("admin/documentos/show/$document->id")->with('create', '1');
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
        $response['document'] = Document::find($id);
        //Logger
        $this->Logger->log('info', 'Visualizou Documento com o identificador ' . $id);
        return view('admin.documents.details.index', $response);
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

        $response['document'] = Document::find($id);

        //Logger
        $this->Logger->log('info', 'Entrou em editar um Documento com o identificador ' . $id);
        return view('admin.documents.edit.index', $response);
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
            'category' => 'required|min:3|max:255',
            'file' =>  'mimes:pdf,docx,xlsx,jpg,png,jpeg'
        ]);

        if ($file = $request->file('file')) {
            $file = $file->store('file');
        } else {
            $file = Document::find($id)->file;
        }

        Document::find($id)->update([
            'title' => $request->title,
            'category' => $request->category,
            'file' => $file
        ]);
        //Logger
        $this->Logger->log('info', 'Editou um Documento com o identificador ' . $id);
        return redirect("admin/documentos/show/$id")->with('edit', '1');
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
        $this->Logger->log('info', 'Eliminou um Documento com o identificador ' . $id);
        Document::find($id)->delete();
        return redirect()->back()->with('destroy', '1');
    }
}
