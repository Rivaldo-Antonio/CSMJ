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
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {

        $response['note'] = InformationNote::find(1);

        //Logger
        $this->Logger->log('info', 'Visualizou nota informativa ');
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
            'botao' => 'string|min:2'
        ]);

        if ($middle = $request->file('link')) {
            $file = $middle->storeAs('note', 'Nota-à-imprenssa-' . uniqid(rand(1, 5)) . "." . $middle->extension());
        } else {
            $file =  InformationNote::find(1)->file;
        }
        InformationNote::find(1)->update([
            'link' => $file,
            'text' => $request->text,
            'botao' => $request->botao,
            'date' => $request->date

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
