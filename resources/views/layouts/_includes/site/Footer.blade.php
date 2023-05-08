<!-- ====== Footer Start ====== -->
<footer>
    <div class="footer-wrappper ">
        <div class="footer-area footer-padding ">
            <div class="container ">
                <div class="footer-menu ">
                    <div class="row ">
                        <div class="col-md-6 col-lg-4 col-12 mt-3">
                            <img src="/site/img/logo/icon-cmj.png" width="300 " alt="Logo" style="">
                        </div>
                        <div class="col-md-6 col-lg-4 col-12 mt-3 ">
                            <h4 class="text-white">CSMJ</h4>

                            <ul>
                                <li><a href="{{ route('site.president') }} ">Presidente</a></li>
                                <li><a href="{{ route( 'site.advice') }} ">Conselho/Deliberações</a></li>
                                <li><a href="{{ route( 'site.executiveSecretary.index') }} ">Secretário Executivo</a></li>
                                <li><a href="{{ route( 'site.vowel') }} ">Vogais</a></li>

                            </ul>

                        </div>
                        <div class="col-md-6 col-lg-4 col-12 mt-3">
                            <h4 class="text-white ">Informações</h4>
                            <p>
                                <ul>
                                    <li><a href="{{ route( 'site.news') }} ">Notícias</a></li>
                                    <li><a href="{{ route( 'site.gallery') }} ">Galeria</a></li>
                                    <li><a href="{{ route( 'site.videos') }} ">Intervenções e Mensagens</a></li>
                                    <li><a href="{{ route( 'site.documents') }} ">Documentos</a></li>
                                </ul>
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom-area ">
            <div class="container ">
                <div class="bottom-top ">
                    <div class="row ">
                        <div class="col-lg-12 col-xl-12 col-sm-4 col-md-6">
                            <div class="d-flex justify-content-between flex-wrap align-items-rigth ">
                                <div class="footer-info-rigth  d-lg-block ">
                                    <ul class="text-white">
                                        <li class="">Telefone: {{ $configuration->telefone }} |  Email: {{ $configuration->email }} &nbsp;&nbsp; |  <a href="{{ route('site.policyPrivacy') }}">Termos de Uso &
                                            Políticas de Privacidade</a></li>
                                    </ul>
                                </div>
                                <div class="footer-info-right ">
                                    <ul class="footer-social mt-2">

                                        <li>
                                            <a href="javascript:trocarIdioma('pt')" data-toggle="tooltip" title="Português "><img src="/site/img/flag/pt.png " alt=" " width="20 "></a>
                                        </li>
                                        <li>
                                            <a href="javascript:trocarIdioma('en')" data-toggle="tooltip" title="Inglês "><img src="/site/img/flag/uk.png " alt=" " width="20 "></a>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-border ">
                    <div class="row align-items-center ">
                        <div class="col-xl-12 col-12">
                            <div class="footer-copy-right text-center text-white">
                                <small class="mb-0">
                                    Conselho Superior de Magistratura Judicial © Todos Direitos Reservados | By
                                    <a target="_blank" href="https://www.infosi.gov.ao/ ">INFOSI</a>
                                </small> <br>
                                <small class="mb-0">
                                    Rua 1º Congresso - Ex-Edifício da Assembleia Nacional

                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>



<div id="back-top">
    <a title="Go to Top" href="#"> <i class="fas fa-level-up-alt"></i></a>
</div>

<script src="/site/js/vendor/modernizr-3.5.0.min.js"></script>
<script src="/site/js/vendor/jquery-1.12.4.min.js"></script>
<script src="/site/js/popper.min.js"></script>
<script src="/site/js/bootstrap.min.js"></script>



<script src="/site/js/owl.carousel.min.js"></script>
<script src="/site/js/slick.min.js"></script>

<script src="/site/js/jquery.slicknav.min.js"></script>
<script src="/site/js/wow.min.js"></script>
<script src="/site/js/jquery.magnific-popup.js"></script>
<script src="/site/js/jquery.nice-select.min.js"></script>
<script src="/site/js/jquery.counterup.min.js"></script>
<script src="/site/js/waypoints.min.js"></script>
<script src="/site/js/contact.js"></script>

<script src="/site/js/jquery.form.js"></script>
<script src="/site/js/jquery.validate.min.js"></script>
<script src="/site/js/jquery.ajaxchimp.min.js"></script>
<script src="/site/js/plugins.js"></script>
<script src="/site/js/main.js"></script>




<script type="text/javascript">



    $(document).ready(function(){
    $('#search_01').keyup(function(){
        var query = $(this).val();
        var uri=window.location.href.substring(window.location.href.indexOf("documentos/") + 1);

        if(query != '')
        {
            var _token = $('input[name="_token"]').val();


            $.ajax({
                url:"{{ route('site.documents.result') }}",
                method:"POST",
                data:{query:query,uri:uri, _token:_token},
                success:function(data){
                $('#countryList').fadeIn();
                    $('#countryList').html(data);
                }
            });
        }
    });

    $(document).on('click', 'li', function(){
        $('#search_01').val($(this).text());
        $('#countryList').fadeOut();
    });

    });

</script>





<script type="text/javascript">


    $(document).ready(function(){

    $('#search').keyup(function(){
        var query = $(this).val();

        if(query != '')
        {
            var _token = $('input[name="_token"]').val();
            $.ajax({
                url:"{{ route('site.news.result') }}",
                method:"POST",
                data:{query:query, _token:_token},
                success:function(data){
                $('#countryList').fadeIn();
                    $('#countryList').html(data);
                }
            });
        }
    });

    $(document).on('click', 'li', function(){
        $('#search').val($(this).text());
        $('#countryList').fadeOut();
    });

    });

    </script>


<script>
    $(document).ready(() => {
        $('#slideshow .slick').slick({
            autoplay: true,
            autoplaySpeed: 6000,
            speed: 6000,
            fade: true,
            arrows: false,
            infinite: true,
            dots:false,




        });
    });

    $(document).ready(() => {
        $('#slideshow1 .slick').slick({
            autoplay: true,
            autoplaySpeed: 1000,
            speed: 1000,
            fade: false,
            arrows: false,
            infinite: true,




        });
    });
</script>

@if (session('helpCreate'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Mensagem enviada com sucesso!',
            showConfirmButton: false,
            timer: 2000
        })
    </script>
@endif



@yield('JS')

</body>

</html>
