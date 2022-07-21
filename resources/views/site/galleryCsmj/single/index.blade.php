@extends('layouts.merge.site')
@section('titulo', ' Detalhes da Galeria')
@section('content')

    <main>
        <div class="slider-area">
            <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="hero-caption hero-caption2">
                                <a href="{{ route('site.gallery') }}">
                                    <h2>Galeria sobre o CSMJ</h2>
                                </a>
                                <p>{{ $gallery->name }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="blog_area single-post-area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 posts-list">


                        <div class="services-area ">
                            <div class="container ">

                                <div class="row ">
                                    @foreach ($gallery->images as $item)


                                    <div class="col-6 col-md-4 col-lg-4 mb-5 ">
                                        <div class="single-services ">
                                            <div class="services-img ">
                                                <a class="fancybox "
                                                    href="/storage/{{ $item->path }} "
                                                    data-fancybox="gallery1 ">
                                                    <img src="/storage/{{ $item->path }}"
                                                        alt=" " style='background-position:center;background-size:cover;height:300px;'/>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    @endforeach




                                    <!--Limit de 6-->
                                </div>

                            </div>
                        </div>
                    </div>

            </div>
        </section>

    </main>

  {{-- FancyBox to make ImageGallery --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.css" />
{{-- FancyBox to make ImageGallery --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
@endsection
