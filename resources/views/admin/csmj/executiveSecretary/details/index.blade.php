@extends('layouts.merge.dashboard')
@section('titulo', 'Ver Secretário Executivo')

@section('content')
    <div class="card mb-2">
        <div class="card-body">

            <div class="col-md-12">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="h5 page-title">
                            Secretário Executivo
                        </h2>
                    </div>
                    <div class="col-auto">
                        @isset($executiveSecretary)
                            <a type="button" class="btn btn-sm btn-primary text-white"
                                href="{{ route('admin.executiveSecretary.edit', $executiveSecretary->id) }}">
                                <span class="fe fe-edit fe-16 mr-2"></span>Editar o Texto
                            </a>
                        @endisset
                    </div>
                </div>
            </div>

        </div>
    </div>
    @isset($executiveSecretary)


        <div class="card shadow">
            <div class="card-body">

                <div class="container-fluid">
                    <div class="row m-4">
                        @if ($executiveSecretary->file)
                            <div class="col-12 mb-4">
                                <div class="row">
                                    <div class="col-md-12 text-left mt-2">
                                        <h4>Foto do Secretário Executivo</h4>
                                    </div>
                                    <div class="col-md-12"
                                        style=';background-position:center;background-size:cover;' >

                                        <img src="/storage/{{ $executiveSecretary->file }}" class="img-fluid rounded" alt="">

                                    </div>

                                </div>
                            </div>
                        @endif
                        <div class="col-md-12 mb-2">

                            <b>Nome:</b>
                            <p class="mb-1 text-dark">
                            {{ $executiveSecretary->title }}
                            </p>


                        </div>
                        <div class="col-md-12 mb-2 ">

                            <b>Sobre o Secretário Executivo:</b>
                            <p class="mb-1 text-dark">
                                {!! html_entity_decode($executiveSecretary->information) !!}
                            </p>

                        </div>


                    </div> <!-- .row -->
                    <div class="row align-items-center">
                        <div class="col-md-7 mb-2">
                            <hr>
                            <p class="mb-1 text-dark"><b>Data de Cadastro:</b> {{ $executiveSecretary->created_at }}
                            </p>
                            <p class="mb-1 text-dark"><b>Última Actualização:</b> {{ $executiveSecretary->updated_at }}
                            </p>

                        </div>
                    </div>
                </div> <!-- .container-fluid -->
            </div>
        </div>
    @endisset


@endsection
