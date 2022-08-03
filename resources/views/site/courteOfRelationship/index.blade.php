@extends('layouts.merge.site')
@section('titulo', 'Tribunais da Relação')
@section('content')

    <!-- ====== Banner Start ====== -->
    <div class="slider-area">
        <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6 col-md-8">
                        <div class="hero-caption hero-caption2">
                            <h2>Tribunais da Relação</h2>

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
                        <h3 class="">{{ $courteOfRelationship->title }}</h3>
                          <div style="text-align:justify;" class="col-md-12 text-dark my-5">
                            {!! html_entity_decode($courteOfRelationship->description) !!}
                        </div>

                      </div>
                  </div>

                </div>
            </div>
        </section>

    <!-- ====== estruture End ====== -->


@endsection
