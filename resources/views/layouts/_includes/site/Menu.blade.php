   <!-- ====== Header Start ====== -->
   <header>
       <div class="header-area">
           <div class="main-header">

               <div class="header-bottom header-sticky" style="background-color: #951c12;">
                   <div class="container-fluid">

                       <div class="d-flex align-items-center justify-content-between flex-wrap position-relative">
                           <div class="left-side d-flex align-items-center">
                               <div class="logo my-2">
                                   <a href="{{ route('site.home') }}">
                                       <img src="/site/img/logo/icon-cmj.png" alt="" width="250" /></a>
                               </div>
                           </div>
                           <div class="right-side main-menu d-none d-lg-block">
                               <nav>
                                   <ul id="navigation">
                                       <li><a href="{{ route('site.home') }}">Home</a></li>
                                       <li><a style="cursor:auto" href="#">CSMJ</a>
                                                   <ul class="submenu">
                                                    <li><a href="{{route('site.aboute')}}">Sobre o CSMJ</a></li>
                                                       <li><a href="{{route('site.president')}}">Presidente</a></li>
                                                       <li><a href="{{route('site.vowel')}}">Vogais</a></li>
                                                       <li><a href="{{ route('site.executiveSecretary.index') }}">Secretário Executivo </a></li>
                                                       <li><a href="{{route('site.advice')}}">Conselho/Deliberações</a></li>
                                                   </ul>
                                       </li>

                                       <li><a href="{{ route('site.news') }}">Notícias</a></li>

                                       <li><a style="cursor:auto" href="#">Galeria</a>
                                        <ul class="submenu">
                                            <li><a href="{{ route('site.gallery') }}">Imagens</a></li>
                                            <li><a href="{{ route('site.videos') }}">Vídeos</a></li>
                                        </ul>
                                    </li>
                                       <li><a style="cursor:auto" href="#">Tribunais</a>
                                           <ul class="submenu">
                                               <li><a href="{{route('site.supremeCourt')}}">Tribunal Supremo</a></li>
                                               <li><a href="{{route('site.courteOfRelationship')}}">Tribunais da Relação</a></li>
                                               <li><a href="{{route('site.courtsFirstInstance')}}">Tribunais da 1ª Instância</a></li>
                                           </ul>
                                       </li>



                                       <li><a style="cursor:auto" href="#">Actividades</a>
                                                   <ul class="submenu">
                                                    <li><a href="{{ route('site.documents') }}">Documentos</a></li>
                                                    <li><a href="{{ route('site.videos') }}">Intervenções e Mensagens</a></li>
                                                   </ul>
                                       </li>

                                       <li><a href="{{ route('site.contact') }}"> Utente</a></li>
                                       <li><a href="javascript:trocarIdioma( 'en') " data-toggle="tooltip " title="Inglês "><img src="/site/img/flag/uk.png " alt=" " width="20 "></a>



                                    <li>                                            <a href="javascript:trocarIdioma('pt')" data-toggle="tooltip" title="Português "><img src="/site/img/flag/pt.png " alt=" " width="20 "></a>

                                    </li>
                                   </ul>
                               </nav>
                           </div>


                           <div class="col-12">
                               <div class="mobile_menu d-block d-lg-none"></div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </header>
   <!-- ====== Header End ====== -->
