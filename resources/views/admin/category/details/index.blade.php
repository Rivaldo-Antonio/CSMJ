@extends('layouts.merge.dashboard')
@section('titulo', 'Ver Categoria')

@section('content')
    <div class="card mb-2">
        <div class="card-body">

            <div class="col-md-12">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="h5 page-title">
                            Categoria
                        </h2>
                    </div>

                </div>
            </div>

        </div>
    </div>


        <div class="card shadow">
            <div class="card-body">

                <div class="container-fluid">
                    <div class="row m-4">

                        <div class="col-md-12 mb-2">

                            @isset($category->category)

                            <b>Categoria:</b>
                            <p class="mb-1 text-dark">
                                {{$category->category}}
                            </p>
                            @endisset

                        </div>

                    </div> <!-- .row -->
                    <div class="row align-items-center">
                        <div class="col-md-7 mb-2">
                            <hr>
                            <p class="mb-1 text-dark"><b>Data de Cadastro:</b> {{ $category->created_at }}
                            </p>
                            <p class="mb-1 text-dark"><b>Última Actualização:</b> {{ $category->updated_at }}
                            </p>

                        </div>
                    </div>
                </div> <!-- .container-fluid -->
            </div>
        </div>


@endsection
