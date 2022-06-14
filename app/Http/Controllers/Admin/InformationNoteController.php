<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\Logger;
use App\Models\InformationNote;

class InformationNoteController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validation = $request->validate([
            'text' => 'string|min:5|max:255',
            'link' => 'mimes:pdf,docx,doc,jpg,png,jpeg',

        ]);
        $middle = $request->file('link');
        $file = $middle->storeAs('note', 'Information-Note-' . uniqid(rand(1, 5)) . "." . $middle->extension());
        $Note = InformationNote::create([
            'link' => $file,
            'text' => $request->text,
            'date' => $request->date,

        ]);
        //Logger
        $this->Logger->log('info', 'Cadastrou uma nota informativa com o titulo ' . $Note->title);

        return redirect("admin/nota_informativa/show/$Note->id")->with('create', '1');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {

        $response['note'] = InformationNote::find(1);

        //Logger
        $this->Logger->log('info', 'Visualizou nota informativa com ');
        return view('admin.csmj.information_note.details.index', $response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {

        $response['note'] = InformationNote::find(1);
        //Logger
        $this->Logger->log('info', 'Entrou em editar Nota Informativa ');
        return view('admin.csmj.information_note.edit.index', $response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $validation = $request->validate([
            'text' => 'string|min:5|max:255',
            'link' => 'mimes:pdf,docx,doc,jpg,png,jpeg',
        ]);

        if ($middle = $request->file('link')) {
            $file = $middle->storeAs('note', 'Information-Note-' . uniqid(rand(1, 5)) . "." . $middle->extension());
        } else {
            $file =  InformationNote::find(1)->file;
        }
        InformationNote::find(1)->update([
            'link' => $file,
            'text' => $request->text,
            'date' => $request->date,
        ]);
        //Logger
        $this->Logger->log('info', 'Editou Nota Informativa ');
        return redirect()->route('admin.note.show')->with('edit', '1');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

}
