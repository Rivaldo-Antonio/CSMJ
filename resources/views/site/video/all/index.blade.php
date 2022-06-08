@extends('layouts.merge.site')
@section('titulo', ' Galeria de Vídeos')
@section('content')
    <main>
        <div class="slider-area">
            <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-5 col-lg-6 col-md-8">
                            <div class="hero-caption hero-caption2">
                                <h2>Galeria de Vídeos</h2>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="blog_area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mb-5 mb-lg-0">
                        <div class="blog_left_sidebar">
                            <div class="row">

                                @foreach ($videos as $item)
                                <div class="col-lg-4 col-md-6 ">
                                    <div class="ud-single-blog ">
                                        <iframe class="img-fluid img-center " width="400 " height="250 "
                                            src="{{$item->link}}" frameborder="0 "
                                            allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture "
                                            allowfullscreen></iframe>
                                        <div class="ud-blog-content ">
                                            <h5 class="ud-blog-title p-4 ">{{$item->title}}</h5>
                                        </div>
                                    </div>
                                </div>
                                @endforeach

                            </div>


                            <nav class="blog-pagination justify-content-center d-flex mt-0">
                              <b>  {{ $videos->links() }}</b>
                            </nav>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

@endsection
