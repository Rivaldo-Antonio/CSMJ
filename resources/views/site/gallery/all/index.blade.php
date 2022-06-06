@extends('layouts.merge.site')
@section('titulo', ' Galería')
@section('content')
    <main>
        <div class="slider-area">
            <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-5 col-lg-6 col-md-8">
                            <div class="hero-caption hero-caption2">
                                <h2>Galería</h2>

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

                                @foreach ($galleries as $item)
                                    <article class="blog_item col-md-6 col-lg-4">
                                        <div class="blog_item_img">
                                            <a href="{{route('site.gallery.show',$item->name)}}">
                                                <div class="card-img rounded-0 img-fluid"
                                                    style='background-image:url("/storage/{{ $item->cover }}");background-position:center;background-size:cover;height:300px;box-shadow: inset 0 0 0 1000px rgba(0,0,0, 0.7);'>
                                                </div>
                                            </a>

                                        </div>
                                        <div class="blog_details">
                                            <a class="d-inline-block" href="{{route('site.gallery.show',$item->name)}}">
                                                <h2 class="blog-head">
                                                    <?php echo mb_substr( "$item->name", 0, 30, 'UTF-8' ); ?>
                                                </h2>
                                            </a>


                                        </div>
                                    </article>
                                @endforeach

                            </div>


                            <nav class="blog-pagination justify-content-center d-flex mt-0">
                              <b>  {{ $galleries->links() }}</b>
                            </nav>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

@endsection
