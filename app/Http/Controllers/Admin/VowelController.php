<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\Vowel;
use Illuminate\Http\Request;

class VowelController extends Controller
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
    public function list()
    {
        $response['vowel'] = Vowel::orderBy('id', 'desc')->get();
        //Logger
        $this->Logger->log('info', 'Listou os Vogais');
        return view('admin.vowels.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //Logger
        $this->Logger->log('info', 'Entrou em Criar Vogal');
        return view('admin.vowels.create.index');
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
            'name' => 'required|min:2|max:255',
            'function' => 'max:255',
            'photo' => 'required|mimes:jpg,png,jpeg',
            'description' => 'min:3'
        ]);


        $file = $request->file('photo')->store('vowels');
        $vowel = Vowel::create([
            'photo' => $file,
            'name' => $request->name,
            'function' => $request->function,
            'description' => $request->description
        ]);
        //Logger
        $this->Logger->log('info', 'Cadastrou um Vogal com o nome ' . $vowel->name);
        return redirect("admin/vogal/show/$vowel->id")->with('create', '1');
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
        $response['vowel'] = Vowel::find($id);
        //Logger
        $this->Logger->log('info', 'Visualizou um Vogal com o identificador ' . $id);
        return view('admin.vowels.details.index', $response);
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
        $response['vowel'] = Vowel::find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em editar um Vogal com o identificador ' . $id);
        return view('admin.vowels.edit.index', $response);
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
            'name' => 'required|min:2|max:255',
            'function' => 'max:255',
            'photo' => 'mimes:jpg,png,jpeg',
            'description' => 'min:3'
        ]);

        if ($file = $request->file('photo')) {
            $file = $file->store('vowels');
        } else {
            $file = Vowel::find($id)->photo;
        }

        Vowel::find($id)->update([
            'photo' => $file,
            'name' => $request->name,
            'function' => $request->function,
            'description' => $request->description
        ]);
        //Logger
        $this->Logger->log('info', 'Editou um Vogal com o identificador ' . $id);
        return redirect("admin/vogal/show/$id")->with('edit', '1');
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
        $this->Logger->log('info', 'Eliminou um Vogal com o identificador ' . $id);
        Vowel::find($id)->delete();
        return redirect()->back()->with('destroy', '1');
    }
}
