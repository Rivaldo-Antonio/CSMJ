@extends('layouts.merge.dashboard')
@section('titulo', ' Detalhes do Candidato')

@section('content')
    <div class="card mb-2">
        <div class="card-body">
            <h2 class="h5 page-title">
               // Detalhes do Candidato {{ $candidatura->nome }}   
            </h2>
        </div>
    </div>
    <div class="card shadow mb-4">
        <div class="card-body">

            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <h2 class="h3 mb-4 page-title">Nome: {{ $candidatura->nome }} {{ $candidatura->sobrenome }}  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Código:{{ $candidatura->codigo }}</h2>
                        
                        <br><br>
                        <div class="row mt-5 align-items-center">
                            <div class="col-md-3 text-center mb-5">
                             
                           <a href="{{ $candidatura->bilhete }}" target="_blank">
                                <div class=" rounded-circle ml-5 bg-primary" style="height: 75px; width:75px;">
                               
                                    <h1 class="text-white p-5 " style="font-size: 45px"></h1>
                                </div>
                                </a>
                            </div>
                            
                            <div class="col-md-3 text-center mb-5">
                            <a href="{{ $candidatura->certificado }}" target="_blank">
                                <div class=" rounded-circle ml-5 bg-primary" style="height: 75px; width:75px;">
                                    <h1 class="text-white p-5 " style="font-size: 45px"></h1>
                                </div>
                                </a>
                            </div>
                            <div class="col-md-3 text-center mb-5">
                            <a href="{{ $candidatura->requerimento }}" target="_blank">
                                <div class=" rounded-circle ml-5 bg-primary" style="height: 75px; width:75px;">
                                    <h1 class="text-white p-5 " style="font-size: 45px"></h1>
                                </div>
                                </a>
                            </div>
                            <div class="col">
                                <div class="row align-items-center">
                                    <div class="col-md-7">
                                        <h4 class="mb-1">{{ $candidatura->email }}</h4>
                                        <p class="small mb-3">
                                            <span class="badge badge-dark">Data de Criação: {{ $candidatura->created_at }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <h4 class="mb-1">
                                            
                                  
                                    

                                        </h4>
                                    </div>
                                    {{-- <div class="col">
                                        <p class="small mb-0 text-muted">Nec Urna Suscipit Ltd</p>
                                        <p class="small mb-0 text-muted">P.O. Box 464, 5975 Eget Avenue</p>
                                        <p class="small mb-0 text-muted">(537) 315-1481</p>
                                    </div> --}}
                                </div>
                            </div>
                        </div>



                    </div> <!-- /.col-12 -->
                </div> <!-- .row -->
            </div> <!-- .container-fluid -->


        </div>
    </div>


   


@endsection
