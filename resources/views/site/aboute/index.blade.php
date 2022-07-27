@extends('layouts.merge.site')
@section('titulo', 'Sobre o CSMJ')
@section('content')

    <!-- ====== Banner Start ====== -->
    <div class="slider-area">
        <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6 col-md-8">
                        <div class="hero-caption hero-caption2">
                            <h2>Sobre o CSMJ</h2>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="about " class="about-area area-padding p-10 py-10 " style="margin: 0 auto !important; ">

        <div class="container ">
            <div class="row justify-content-center ">
                <div class="col-12 ">

                    @isset($information)
                    <div style="text-align:justify;" class="col-md-12 text-dark my-5">
                        {!! html_entity_decode($information->aboute) !!}
                    </div>
                    @endisset




                    <div class="section-tittle text-center ">
                        <h2><a >Imagens</a></h2>

                    </div>
                </div>
            </div>


        </div>
    </div>
    <section class="blog_area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12  mb-lg-0">
                    <div class="blog_left_sidebar">
                        <div class="row">

                            @foreach ($gallerycsmjs as $item)
                                <article class="blog_item col-md-6 col-lg-4">
                                    <div class="blog_item_img">
                                        <a href="{{route('site.galleryCsmj.show',$item->name)}}">
                                            <div class="card-img rounded img-fluid"
                                                style='background-image:url("/storage/{{ $item->cover }}");background-position:center;background-size:cover;height:300px;'>
                                            </div>
                                        </a>

                                    </div>
                                    <div class="blog_details" style="margin-top: -40px;">
                                        <a class="d-inline-block" href="{{route('site.galleryCsmj.show',$item->name)}}">
                                            <h2 style="color: #333 !important; font-weight:bold;" class="blog-head">
                                                {{ mb_substr( "$item->name", 0, 30, 'UTF-8' )}}
                                            </h2>
                                        </a>


                                    </div>
                                </article>
                            @endforeach

                        </div>


                        <nav class="blog-pagination justify-content-center d-flex mt-0">
                          <b>  {{ $gallerycsmjs->links() }}</b>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <div id="about " class="about-area area-padding p-10 py-10 " style="margin: 0 auto !important; ">
        <div class="container ">
            <div class="row justify-content-center ">
                <div class="col-12 ">
                    <div class="section-tittle text-center ">
                        <h2><a >Vídeos</a></h2>

                    </div>
                </div>
            </div>


        </div>
    </div>
    <section class="ud-blog-grids py-10 ">
        <div class="container ">
            <div class="row p-10 py-10 ">

                @foreach ($videocsmj as $item)
                            <div class="col-lg-4 col-md-6">
                                <div class="ud-single-blog ">
                                    <iframe class="img-fluid img-center " width="400 " height="250 "
                                        src="{{$item->link}}" frameborder="0 "
                                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture "
                                        allowfullscreen></iframe>
                                    <div class="ud-blog-content ">
                                        <h5 style="color: #333 !important; font-weight:bold;" class="ud-blog-title p-4 ">{{$item->title}}</h5>
                                    </div>
                                </div>
                            </div>
                            @endforeach




            </div>

        </div>
    </section>
    <!-- End About Section -->

@endsection
