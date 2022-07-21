@extends('layouts.merge.dashboard')
@section('titulo', 'Ver Mensagem do CSMJ')

@section('content')
    <div class="card mb-2">
        <div class="card-body">

            <div class="col-md-12">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="h5 page-title">
                            Acerca do CSMJ
                        </h2>
                    </div>
                    <div class="col-auto">
                        @isset($aboutCsmj)
                            <a type="button" class="btn btn-sm btn-primary text-white"
                                href="{{ route('admin.abouteCsmj.message.edit', $aboutCsmj->id) }}">
                                <span class="fe fe-edit fe-16 mr-2"></span>Editar o Texto
                            </a>
                        @endisset
                    </div>
                </div>
            </div>

        </div>
    </div>
    @isset($aboutCsmj)


        <div class="card shadow">
            <div class="card-body">

                <div class="container-fluid">
                    <div class="row m-4">

                        <div class="col-md-12 mb-2">

                            <b>Mensagem:</b><br>
                            <p class="mb-1 text-dark">
                                {!! html_entity_decode($aboutCsmj->aboute) !!}
                            </p>

                        </div>

                    </div> <!-- .row -->
                    <div class="row align-items-center">
                        <div class="col-md-7 mb-2">
                            <hr>
                            <p class="mb-1 text-dark"><b>Data de Cadastro:</b> {{ $aboutCsmj->created_at }}
                            </p>
                            <p class="mb-1 text-dark"><b>Última Actualização:</b> {{ $aboutCsmj->updated_at }}
                            </p>

                        </div>
                    </div>
                </div> <!-- .container-fluid -->
            </div>
        </div>
    @endisset


@endsection
