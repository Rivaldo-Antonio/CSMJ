@extends('layouts.merge.site')
@section('titulo', 'Tribunais da 1ª Instância')
@section('content')

    <!-- ====== Banner Start ====== -->
    <div class="slider-area">
        <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6 col-md-8">
                        <div class="hero-caption hero-caption2">
                            <h2>Tribunais da 1ª Instância</h2>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ====== Banner End ====== -->

    <!-- ====== estruture Start ====== -->


        <section class="ud-blog-details mb-5">
            <div class="container">
                <div class="row d-flex mt-5">


                  <div class="col-lg-12 col-md-7">
                      <div class="mb-5 mb-lg-0">
                        <h3 class="">{{ $courtsFirstInstance->title }}</h3>
                          <div style="text-align:justify;" class="col-md-12 text-dark my-5">
                            {!! html_entity_decode($courtsFirstInstance->description) !!}
                        </div>

                      </div>
                  </div>

                  <div class="section-tittle text-center ">
                    <h2><a >Imagens</a></h2>

                </div>


                    <div class="col-lg-12  mb-lg-0">
                        <div class="blog_left_sidebar">
                            <div class="row">

                                @foreach ($images as $item)
                                    <article class="blog_item col-md-6 col-lg-4">
                                        <div class="blog_item_img">

                                                <div class="card-img rounded img-fluid"
                                                    style='background-image:url("/storage/{{ $item->image }}");background-position:center;background-size:cover;height:300px;'>
                                                </div>


                                        </div>

                                    </article>
                                @endforeach

                                <nav class="blog-pagination justify-content-center d-flex mt-0">
                                    <b>  {{ $images->links() }}</b>
                                  </nav>

                            </div>



                        </div>
                    </div>

                </div>
            </div>
        </section>

    <!-- ====== estruture End ====== -->


@endsection
