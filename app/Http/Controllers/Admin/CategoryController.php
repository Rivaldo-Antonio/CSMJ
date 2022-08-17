<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function list()
    {
        $response['categories'] = Category::orderBy('id', 'desc')->get();
        //Logger
        $this->Logger->log('info', 'Listou Categorias');
        return view('admin.category.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //Logger
        $this->Logger->log('info', 'Entrou em Cadastrar Categorias');
        return view('admin.category.create.index');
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
            'category' => 'required|min:3|max:255'
        ]);
        $category = Category::create([
            'category' => $request->category
        ]);
        //Logger
        $this->Logger->log('info', 'Cadastrou Categoria com o Titulo' . $category->category);
        return redirect("admin/categoria/show/$category->id")->with('create', '1');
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
        $response['category'] = Category::find($id);
        //Logger
        $this->Logger->log('info', 'Visualizou Categoria com o identificador ' . $id);
        return view('admin.category.details.index', $response);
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
        $response['category'] = Category::find($id);
        //Logger
        $this->Logger->log('info', 'Entrou em editar uma Categoria com o identificador ' . $id);
        return view('admin.category.edit.index', $response);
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
            'category' => 'required|min:3|max:255'
        ]);

        Category::find($id)->update([
            'category' => $request->category
        ]);
        //Logger
        $this->Logger->log('info', 'Editou uma Categoria com o identificador ' . $id);
        return redirect("admin/categoria/show/$id")->with('edit', '1');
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
        $this->Logger->log('info', 'Eliminou uma Categoria com o identificador ' . $id);
        Category::find($id)->delete();
        return redirect()->back()->with('destroy', '1');
    }
}
