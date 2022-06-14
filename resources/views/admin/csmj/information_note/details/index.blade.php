@extends('layouts.merge.dashboard')
@section('titulo', 'Ver Nota à Imprensa')

@section('content')
    <div class="card mb-2">
        <div class="card-body">

            <div class="col-md-12">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="h5 page-title">
                            Nota à Imprensa
                        </h2>
                    </div>
                    <div class="col-auto">
                        @isset($note)
                            <a type="button" class="btn btn-sm btn-primary text-white"
                                href="{{ route('admin.note.edit') }}">
                                <span class="fe fe-edit fe-16 mr-2"></span>Editar o Texto
                            </a>
                        @endisset
                    </div>
                </div>
            </div>

        </div>
    </div>
    @isset($note)


        <div class="card shadow">
            <div class="card-body">

                <div class="container-fluid">
                    <div class="row m-4">

                        <div class="col-md-12 mb-2">
                            <b>Link:</b>
                            <p class="mb-1 text-dark">
                              <a href="/storage/{{$note->link}}" target="_blank" style="text-decoration: underline;">{{$note->botao}}</a>
                            </p>
                            <b>Texto:</b><br>
                            <p class="mb-1 text-dark">
                                {!! html_entity_decode($note->text) !!}
                            </p>

                        </div>

                    </div> <!-- .row -->
                    <div class="row align-items-center">
                        <div class="col-md-7 mb-2">
                            <hr>
                            <p class="mb-1 text-dark"><b>Data de Cadastro:</b> {{ $note->created_at }}
                            </p>
                            <p class="mb-1 text-dark"><b>Última Actualização:</b> {{ $note->updated_at }}
                            </p>

                        </div>
                    </div>
                </div> <!-- .container-fluid -->
            </div>
        </div>
    @endisset


@endsection
