@extends('layouts.merge.site')
@section('titulo', ' Notícia')
@section('content')

    <main>
        <div class="slider-area">
            <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="hero-caption hero-caption2">
                                <a href="{{ route('site.news') }}">
                                    <h2>Notícias</h2>
                                </a>
                                <p>{{ $news->title }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="blog_area single-post-area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 posts-list">
                        <div class="single-post">
                            <div class="feature-img">
                                <img class="img-fluid" src="/storage/{{ $news->path }}" alt="{{ $news->title }}"
                                    style="height:500px; width:1000px;" />
                            </div>
                            <div class=" blog_details ">
                                <h2>
                                    {{ $news->title }} </h2>
                                <ul class="blog-info-link mt-3 mb-4 ">
                                    <li>
                                        Por: {{ $news->typewriter }}
                                    </li>
                                    <li>
                                        Data: {{ date('d-m-Y', strtotime($news->date)) }}
                                    </li>
                                </ul>
                                <p>
                                    {!! html_entity_decode($news->body) !!}
                                </p>
                            </div>
                        </div>
                        <!-- Area de Notícias-->
                        <div class="services-area ">
                            <div class="container ">

                                <div class="row ">
                                    @foreach ($imagenews as $item)


                                    <div class="col-6 col-md-6 col-lg-6 mb-5 ">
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
                    <div class="col-lg-4 ">
                        <div class="blog_right_sidebar ">
                            <aside class="single_sidebar_widget popular_post_widget ">
                                <h3 class="widget_title ">Outras Notícias</h3>
                                @foreach ($lasted as $item)
                                    <div class="media post_item ">
                                        <img src="/storage/{{ $item->path }}" width="80" />
                                        <div class="media-body ">
                                            <a href="{!! url('/noticia/' . urlencode($item->title)) !!}">
                                                <h3><?php echo mb_substr( "$item->title", 0, 30, 'UTF-8' ); ?></h3>
                                            </a>
                                            <p>{{ date('d-m-Y', strtotime($item->date)) }}</p>
                                        </div>
                                    </div>

                                @endforeach
                            </aside>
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
