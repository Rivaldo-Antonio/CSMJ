@extends('layouts.merge.dashboard')
@section('titulo', 'Detalhes da Imagem em Tribunal da Relação')

@section('content')
    <div class="card mb-2">
        <div class="card-body">
            <h2 class="h5 page-title">
                <a href="{{ route('admin.courtsOfRelationshipImage.index') }}">
                    <u>Listar Imagens de Tribunal da da Relação</u>
                </a>
                > Imagem com o Ticket
                {{ $courtsOfRelationshipImage->id }}
            </h2>
        </div>
    </div>
    <div class="card shadow">
        <div class="card-body">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12">

                        <div class="row align-items-center m-5">

                            <h4>Imagem com o ID: {{ $courtsOfRelationshipImage->id }}</h4>

                        </div>

                        <div class="row align-items-center m-5">
                            <div class="col-md-7 mb-2">
                                <hr>
                                <p class="mb-1 text-dark"><b>Data de Cadastro:</b> {{ $courtsOfRelationshipImage->created_at }}
                                </p>
                                <p class="mb-1 text-dark"><b>Última Actualização:</b> {{ $courtsOfRelationshipImage->updated_at }}
                                </p>

                            </div>
                        </div>



                    </div> <!-- /.col-12 -->
                </div> <!-- .row -->
            </div> <!-- .container-fluid -->


        </div>
    </div>

    @isset($courtsOfRelationshipImage)
    <div class="card shadow mt-2">
        <div class="card-body">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-10">
                        <div class="row align-items-center my-4">
                            <div class="col">
                                <h2 class="page-title">Imagem</h2>
                            </div>

                        </div>
                        <div class="card-deck mb-4">

                            <div class="card border-0 bg-transparent">
                                <div class="card-img-top img-fluid rounded"
                                    style='background-position:center;background-size:cover;'>

                                    <img src="/storage/{{ $courtsOfRelationshipImage->image }}" class="img-fluid rounded" alt="">
                                </div>

                            </div> <!-- .card -->


                        </div> <!-- .card-deck -->


                    </div>
                </div> <!-- .row -->
            </div> <!-- .container-fluid -->
        </div>
    </div>
    @endisset



@endsection
