@extends('layouts.merge.site')
@section('titulo', 'Presidente')
@section('content')

    <!-- ====== Banner Start ====== -->
    <div class="slider-area">
        <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6 col-md-8">
                        <div class="hero-caption hero-caption2">
                            <h2>Presidente</h2>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ====== Banner End ====== -->

    <!-- ====== estruture Start ====== -->

    @foreach ($presidents as $item)
        <section class="ud-blog-details mb-5">
            <div class="container">
                <div class="row d-flex mt-5">



                  <div  class=" col-lg-5 col-md-5 col-12">
                    <div class="text-center">
                        <img style="height:300px; width:400px;" class="text-center" src="/storage/{{ $item->file }}"
                            class="img-fluid d-block" />
                    </div>

                  </div>

                  <div class="col-lg-5 col-md-5 col-12">
                      <div class="mb-5 mb-lg-0">
                        <h3 class="">{{ $item->title }}</h3>

                          <b>Email: {{$item->email}}</b> <br>
                          <b>Contacto: {{$item->contact}}</b><br>
                          <b>Endereço: {{$item->address}}</b>
                          <div style="text-align:justify;" class="col-md-12 text-dark my-5">
                            {!! html_entity_decode($item->information) !!}
                        </div>

                      </div>
                  </div>

                </div>
            </div>
        </section>
    @endforeach
    <!-- ====== estruture End ====== -->


@endsection
