@extends('layouts.merge.dashboard')
@section('titulo', 'Detalhes da Imagem em Tribunal Supremo')

@section('content')
    <div class="card mb-2">
        <div class="card-body">
            <h2 class="h5 page-title">
                <a href="{{ route('admin.supremeCourtImage.index') }}">
                    <u>Listar Imagens de Tribunal Supremo</u>
                </a>
                > Imagem com o Ticket
                {{ $supremeCourtImage->id }}
            </h2>
        </div>
    </div>
    <div class="card shadow">
        <div class="card-body">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12">



                        <div class="row align-items-center m-5">

                            <h4>Imagem com o ID: {{ $supremeCourtImage->id }}</h4>



                        </div>

                        <div class="row align-items-center m-5">
                            <div class="col-md-7 mb-2">
                                <hr>
                                <p class="mb-1 text-dark"><b>Data de Cadastro:</b> {{ $supremeCourtImage->created_at }}
                                </p>
                                <p class="mb-1 text-dark"><b>Última Actualização:</b> {{ $supremeCourtImage->updated_at }}
                                </p>

                            </div>
                        </div>



                    </div> <!-- /.col-12 -->
                </div> <!-- .row -->
            </div> <!-- .container-fluid -->


        </div>
    </div>

    @isset($supremeCourtImage)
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

                                    <img class="img-fluid rounded" src="/storage/{{ $supremeCourtImage->image }}" alt="">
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
