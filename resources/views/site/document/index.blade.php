@extends('layouts.merge.site')
@section('titulo', 'Documentos')
@section('content')

    <!-- ====== Banner Start ====== -->
    <div class="slider-area">
        <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6 col-md-8">
                        <div class="hero-caption hero-caption2">
                            <h2>Documentos</h2>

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



                    @isset($category)

                    @foreach ($category as $item)

                    <div class="col-md-4">
                        <a href="{!! url('/documentos/' . urlencode($item->category)) !!}" class="btn-category mt-3" style="margin-left: 5px;">{{$item->category}}</a>

                    </div>



                    @endforeach

                    @endisset



                </div>
            </div>
        </section>

    <!-- ====== estruture End ====== -->


@endsection
