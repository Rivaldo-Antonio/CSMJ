@extends('layouts.merge.site')
@section('titulo', 'Vogais')
@section('content')

    <!-- ====== Banner Start ====== -->
    <div class="slider-area">
        <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6 col-md-8">
                        <div class="hero-caption hero-caption2">
                            @isset($vowel)
                            <h2>Vogais-{{$vowel->name}}</h2>
                            @endisset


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

                    @isset($vowel)

                  <div  class=" col-lg-5 col-md-5 ">
                    <div class="text-center">

                            <img style="height:400px; width:400px;" class="text-center" src="/storage/{{ $vowel->photo }}"
                            class="img-fluid d-block" />


                    </div>

                  </div>

                  <div class="col-lg-7 col-md-7">




                      <div class="mb-5 mb-lg-0">
                        <h4 class="">{{ $vowel->name }}</h4>
                        <h6 class="">{{ $vowel->function }}</h6>
                          <div style="text-align:justify;" class="col-md-12 text-dark my-5">
                            {!! html_entity_decode($vowel->description) !!}
                        </div>

                      </div>

                      @endisset

                  </div>

                </div>
            </div>
        </section>

    <!-- ====== estruture End ====== -->


@endsection
