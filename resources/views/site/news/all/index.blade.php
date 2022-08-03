@extends('layouts.merge.site')
@section('titulo', ' Notícias')
@section('content')
    <main>
        <div class="slider-area">
            <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-5 col-lg-6 col-md-8">
                            <div class="hero-caption hero-caption2">
                                <h2>Notícias</h2>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<style>
    .test-page {
        position: absolute;
        right: 100px;

    }
</style>

        <section class="blog_area section-padding">
        <center >
            @if ($errors->any())
<div class="alert alert-danger" role="alert">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
            <form action="{{ route ('site.news.search') }}" method="post">
                @csrf
                <div class='page test-page' >


                <div class="col-9 col-lg-9">

                    <div class="input-group">
                        <input  type="search" name="search"  class="form-control form-control-sm" required placeholder="Pesquisar" aria-label="Search" aria-describedby="search-addon" />
                        <button style="border-radius:5px;" type="submit" class="btn btn-sm">Pesquisar</button>
                      </div>
                </div>
            </div>
              </form>
            </center><br><br><br><br><br>

            <div class="container ">
                <div class="row">
                    <div class="col-lg-12  mb-lg-0">
                        <div class="blog_left_sidebar">
                            <div class="row">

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


                            <nav class="blog-pagination justify-content-center d-flex mt-0">
                              <b>  {{ $news->links() }}</b>
                            </nav>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>




<script>

 $('#search').on('keyup',function(){
     var query=$(this).val();

     $.ajax({
        url:"search",
        type:"GET",
        data:{'search':query},
        success:function(data){
            $('.blog_item').html(data);
        }
 });

</script>

@endsection


