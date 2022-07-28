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

                    @foreach ($document as $item)
                    <div class="col-md-4">
                        <div style="text-align:justify;" class=" mt-2 text-justify">
                            <h5 style="cursor: pointer;font-weight:bold !important;" class="text-dark">
                                {{ $item->title }}
                            </h5>

                            <p style=""><a style="color: #333 !important;" target="_blank" href="/storage/{{ $item->file }}">Baixar
                                documento</a></p>

                        </div>
                    </div>
                    @endforeach

                    <nav class="blog-pagination justify-content-center d-flex mt-0">
                        <b>  {{ $document->links() }}</b>
                      </nav>



                </div>
            </div>
        </section>

    <!-- ====== estruture End ====== -->


@endsection
