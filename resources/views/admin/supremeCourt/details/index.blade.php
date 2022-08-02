@extends('layouts.merge.dashboard')
@section('titulo', 'Ver Tribunal Supremo')

@section('content')
    <div class="card mb-2">
        <div class="card-body">

            <div class="col-md-12">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="h5 page-title">
                            Tribunal Supremo
                        </h2>
                    </div>

                    <div class="col-auto">
                        @isset($supremeCourt)
                            <a type="button" class="btn btn-sm btn-primary text-white"
                                href="{{ route('admin.supremeCourt.edit', $supremeCourt->id) }}">
                                <span class="fe fe-edit fe-16 mr-2"></span>Editar o Texto
                            </a>
                        @endisset
                    </div>

                </div>
            </div>

        </div>
    </div>

    @isset($supremeCourt)


        <div class="card shadow">
            <div class="card-body">

                <div class="container-fluid">
                    <div class="row m-4">
                        @if ($supremeCourt->file)
                            <div class="col-12 mb-4">
                                <div class="row">
                                    <div class="col-md-12 text-left mt-2">
                                        <h4>Foto de Capa</h4>
                                    </div>
                                    <div class="col-md-12"
                                        style='background-image:url("/storage/{{ $supremeCourt->file }}");background-position:center;background-size:cover; height:500px;' >
                                    </div>

                                </div>
                            </div>
                        @endif
                        <div class="mb-2 ">

                            <b>Título:</b>
                            <p class="mb-1 text-dark col-md-4">
                            <h4> {{ $supremeCourt->title }}</h4>
                            </p>


                        </div>
                        <div class="col-md-12 mb-2 ">

                            <b>Sobre o Presidente:</b>
                            <p class="mb-1 text-dark">
                                {!! html_entity_decode($supremeCourt->description) !!}
                            </p>



                        </div>


                    </div> <!-- .row -->
                    <div class="row align-items-center">
                        <div class="col-md-7 mb-2">
                            <hr>
                            <p class="mb-1 text-dark"><b>Data de Cadastro:</b> {{ $supremeCourt->created_at }}
                            </p>
                            <p class="mb-1 text-dark"><b>Última Actualização:</b> {{ $supremeCourt->updated_at }}
                            </p>

                        </div>
                    </div>
                </div> <!-- .container-fluid -->
            </div>
        </div>
    @endisset


@endsection
