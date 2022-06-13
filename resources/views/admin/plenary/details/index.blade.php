@extends('layouts.merge.dashboard')
@section('titulo', 'Ver Plenário')

@section('content')
    <div class="card mb-2">
        <div class="card-body">

            <div class="col-md-12">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="h5 page-title">
                            Plenário
                        </h2>
                    </div>
                    <div class="col-auto">
                        @isset($plenary)
                            <a type="button" class="btn btn-sm btn-primary text-white"
                                href="{{ route('admin.plenary.edit',$plenary->id) }}">
                                <span class="fe fe-edit fe-16 mr-2"></span>Editar o Texto
                            </a>
                        @endisset
                    </div>
                </div>
            </div>

        </div>
    </div>
    @isset($plenary)


        <div class="card shadow">
            <div class="card-body">

                <div class="container-fluid">
                    <div class="row m-4">

                        <div class="col-md-12 mb-2">
                            <b>Nome:</b>
                            <p class="mb-1 text-dark">
                                {{$plenary->name}}
                            </p>
                            <b>Link:</b>
                            <p class="mb-1 text-dark">
                              <a href="/storage/{{$plenary->file}}" target="_blank" style="text-decoration: underline;">Ler</a>
                            </p>


                        </div>

                    </div> <!-- .row -->
                    <div class="row align-items-center">
                        <div class="col-md-7 mb-2">
                            <hr>
                            <p class="mb-1 text-dark"><b>Data de Cadastro:</b> {{ $plenary->created_at }}
                            </p>
                            <p class="mb-1 text-dark"><b>Última Actualização:</b> {{ $plenary->updated_at }}
                            </p>

                        </div>
                    </div>
                </div> <!-- .container-fluid -->
            </div>
        </div>
    @endisset


@endsection
