@extends('layouts.merge.site')
@section('titulo', ' Conselho / Deliberações')
@section('content')
    <main>
        <div class="slider-area">
            <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-5 col-lg-6 col-md-8">
                            <div class="hero-caption hero-caption2">
                                <h2>Conselho / Deliberações</h2>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="blog_area section-padding">
            <div class="container">

                <div class="row">
                    <div class="col-md-6">
                        <div class="row justify-content-center ">
                            <div class="col-12 ">
                                <div class="section-tittle text-center ">
                                    <h2 style="border-bottom: 1px solid red; margin-bottom:50px;"><a href="{{route('site.advice')}}">Plenário</a></h2>

                                </div>
                            </div>
                        </div>
                        <div class="text-center block">
                            @foreach ($plenary as $item )
                                <a href="/storage/{{$item->file}}" target="_blank"><b>{{$item->name}}</b></a><br>
                            @endforeach
                        </div>
                        <nav class="blog-pagination justify-content-center d-flex mt-0 mb-4">
                            <b>  {{ $plenary->links() }}</b>
                          </nav>
                    </div>

                    <div class="col-md-6 ">
                        <div class="row justify-content-center ">
                            <div class="col-12 ">
                                <div class="section-tittle text-center ">
                                    <h2 style="border-bottom: 1px solid red;  "><a href="{{route('site.advice')}} ">Comissão Permanente</a></h2>

                                </div>
                            </div>
                        </div>
                        <div class="text-center " >
                            @foreach ($commission as $item )
                            <a href="/storage/{{$item->file}}" target="_blank" ><b>{{$item->name}}</b></a><br>
                            @endforeach
                        </div>
                        <nav class="blog-pagination justify-content-center d-flex mt-0">
                            <b>  {{ $commission->links() }}</b>
                          </nav>
                    </div>




                </div>
            </div>
        </section>


    </main>

@endsection
