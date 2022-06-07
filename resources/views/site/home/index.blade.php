@extends('layouts.merge.site')
@section('titulo', 'Oficial')
@section('content')

    <main class="pb">
        <!-- Area slide-->

        <section id="slideshow">
            <div class="slick">
                <div class="slider-home1"></div>
                <div class="slider-bg1"></div>
              

            </div>
        </section>


        <!-- Second Slide Area Start-->
        <section style="margin-top: -20px;">
            <div class="container ">
                <div class="row ">

                    <section id="slideshow1" class="row">
                        <div class="slick col-md-6 mt-0 mt-sm-4">
                            @foreach ($slideshows as $item)
                            <a href="{{ $item->link }}"
                                style='background-image:url("/storage/{{ $item->path }}");background-position:center;background-size:cover;height:500px;box-shadow: inset 0 0 0 1000px rgba(0,0,0, 0.7);border: 1px solid #FFF;'>

                                <h3 class="text-white "
                                    style="padding-top: 350px;padding-left: 15px; font-weight: bold; ">

                                    {{ $item->title }}

                                </h3>

                            </a>

                            @endforeach
                        </div>
                        <div class="col-md-6 ">
                            <div class="row align-items-center ">
                                @foreach ($lastedslideshows as $item)
                                <a href="{{ $item->link }}" class="col-12 col-md-6"
                                    style='background-image:url("/storage/{{ $item->path }}");background-position:center;background-size:cover;height:250px;width: 50%; box-shadow: inset 0 0 0 1000px rgba(0,0,0, 0.7); border: 1px solid #FFF;'>

                                    <h6 class="text-white "
                                        style="padding-top: 150px;padding-left: 15px; font-weight: bold; ">
                                        {{ $item->title }}
                                    </h6>
                                </a>

                                @endforeach

                            </div>
                        </div>
                    </section>



                </div>
            </div>
        </section>
        <div class="third-section ">
            <div class="container ">

                <div style="padding: 25px; " class="col-lg-12 right-side-alarm ">
                    <p class="text-white p-50 ">Divulga-se nota à imprensa sobre os processos referentes a <br> João
                        Rendeiro.
                        <br>
                        <small class="text-white float-right ">Lisboa, 30 de setembro de 2021</small>
                    </p>

                </div>


            </div>
        </div>
        <!-- Second Slide Area End-->

        <div class="fourth-section ">
            <div class="container ">
                <div class="row ">

                    <div class="col-12 col-md-3 col-lg-3 text-left ">
                        <img src="/site/img/gallery/dr-joel-leonardo.jpg " class="img-fluid "
                            style="height: 300px;width:600px; max-width:100%; ">
                    </div>

                    <div class="col-12 col-md-9 col-lg-9 ">
                        <p class="text-left text-justify ">
                        <h3>Mensagem do Presidente</h3>
                        Um dos pilares da democracia é a transparência. Nos dias de hoje, quando as novas tecnologias da
                        comunicação rompem as barreiras da burocracia e ampliam o diálogo entre os cidadãos e os
                        representantes das <a href="# ">Ler mais</a>
                        </p>
                    </div>
                </div>

            </div>
        </div>




        <!-- Area de Notícias-->
        <div class="services-area" style="margin-top: 40px;">
            <div class="container ">
                <div class="row justify-content-center ">
                    <div class="col-12">
                        <div class="section-tittle text-center ">
                            <h2><a href="blog.html">Notícias</a></h2>

                        </div>
                    </div>
                </div>
                <div class="row ">
                    @foreach ($news as $item)
                                    <article class="blog_item col-md-6 col-lg-4">
                                        <div class="blog_item_img">
                                            <a href="{!! url('/noticia/' . urlencode($item->title)) !!}">
                                                <div class="card-img rounded-0 img-fluid"
                                                    style='background-image:url("/storage/{{ $item->path }}");background-position:center;background-size:cover;height:240px;'>
                                                </div>
                                            </a>
                                            <a href="#" class="blog_item_date">
                                                <h3>{{ date('d', strtotime($item->date)) }}</h3>
                                                <p>{{ date('M', strtotime($item->date)) }}</p>
                                            </a>
                                        </div>
                                        <div class="blog_details">
                                            <a class="d-inline-block" href="{!! url('/noticia/' . urlencode($item->title)) !!}">
                                                <h2 class="blog-head">
                                                <?php echo mb_substr( "$item->title", 0, 30, 'UTF-8' ); ?>
                                                </h2>
                                            </a>


                                        </div>
                                    </article>
                                @endforeach

                </div>
            </div>
        </div>


        <!-- deliberações -->

        <div class="container ">
            <div class="row align-items-center slider-home1 ">
                <div class="col text-center ">
                    <a class="button trans-btn ">
                        Deliberações
                    </a>
                </div>

            </div>
        </div>

        <div id="about " class="about-area area-padding p-10 py-10 " style="margin: 0 auto !important; ">
            <div class="container ">
                <div class="row justify-content-center ">
                    <div class="col-12 ">
                        <div class="section-tittle text-center ">
                            <h2><a href="{{ route('site.news') }} ">Galeria de Vídeos</a></h2>

                        </div>
                    </div>
                </div>


            </div>
        </div>
        <section class="ud-blog-grids py-10 ">
            <div class="container ">
                <div class="row p-10 py-10 ">

                    {{-- @foreach ($videos as $item)

                    <div class="col-lg-4 col-md-6 ">
                        <div class="ud-single-blog ">
                            <iframe class="img-fluid img-center " width="400 " height="350 "
                                src="https://www.youtube.com/embed/mWlxb79Nmms " frameborder="0 "
                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture "
                                allowfullscreen></iframe>
                            <div class="ud-blog-content ">
                                <h5 class="ud-blog-title p-4 ">Titulo do video</h5>
                            </div>
                        </div>
                    </div>

    @endforeach --}}
                    <div class="col-lg-4 col-md-6 ">
                        <div class="ud-single-blog ">
                            <iframe class="img-fluid img-center " width="400 " height="250 "
                                src="https://www.youtube.com/embed/mWlxb79Nmms " frameborder="0 "
                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture "
                                allowfullscreen></iframe>
                            <div class="ud-blog-content ">
                                <h5 class="ud-blog-title p-4 ">Titulo do video</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 ">
                        <div class="ud-single-blog ">
                            <iframe class="img-fluid img-center " width="400 " height="250 "
                                src="https://www.youtube.com/embed/mWlxb79Nmms " frameborder="0 "
                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture "
                                allowfullscreen></iframe>
                            <div class="ud-blog-content ">
                                <h5 class="ud-blog-title p-4 ">Titulo do video</h5>
                            </div>
                        </div>
                    </div>


                </div>

            </div>
        </section>
        <!-- End About Section -->

    </main>




@endsection
