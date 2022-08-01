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
                            <h2>Vogais</h2>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ====== Banner End ====== -->

    <!-- ====== estruture Start ====== -->


        <section class="ud-vowel-details mb-5">
            <div class="container">

                    <div class="row  justify-content-center mx-auto">

                        <h3>Juízes Conselheiros</h3>
                        @foreach ($vowel as $item)


                        <div style="margin-top: 30px;" class="col-md-4">

                            <a style="cursor: pointer;" href="{!! url('/vogais/' . urlencode($item->name)) !!}">
                                <div class=" shadow-md border-dark ">
                                    <div class="mb-2"
                                        style='background-image:url("/storage/{{ $item->photo }}");background-position:center;background-size:cover;height:300px;'>
                                    </div>
                                    <div class="p-4">

                                        <h4 style="font-weight: bold;">{{ $item->name }}</h4>
                                        <h6 id="vowel-function" style="">{{ $item->function }}</h6>
                                    </div>
                                </div>
                            </a>


                        </div>




                        @endforeach

                        <nav class="blog-pagination justify-content-center d-flex mt-0">
                            <b>  {{ $vowel->links() }}</b>
                          </nav>

                    </div>





                </div>
            </div>
        </section>

    <!-- ====== estruture End ====== -->


@endsection
