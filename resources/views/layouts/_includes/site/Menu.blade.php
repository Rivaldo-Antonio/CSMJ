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
                                       <li><a href="#">CSMJ</a>
                                           <ul class="submenu">
                                               <li><a href="#">Membros</a>
                                                   <ul class="submenu">
                                                       <li><a href="{{route('site.president')}}">Presidente</a></li>
                                                       <li><a href="#">Vogais</a></li>
                                                       <li><a href="#">Secretariado Exectivo</a></li>
                                                       <li><a href="#">Documentação</a>
                                                           <ul class="submenu">
                                                               <li><a href="deliberacoes.html">Plenário /
                                                                       Deliberações</a></li>
                                                               <li><a href="#">Comissão Permante / Deliberações</a></li>
                                                           </ul>
                                                       </li>
                                                   </ul>
                                               </li>

                                           </ul>
                                       </li>

                                       <li><a href="{{ route('site.news') }}">Notícias</a></li>

                                       <li><a href="#">Galería</a>
                                        <ul class="submenu">
                                            <li><a href="{{ route('site.gallery') }}">Galería de Imagens</a></li>
                                        </ul>
                                    </li>
                                       <li><a href="#">Tribunais</a>
                                           <ul class="submenu">
                                               <li><a href="#">Tribunal Supremo</a></li>
                                               <li><a href="#">Tibunal da Relação</a></li>
                                               <li><a href="#">Tribunal da 1ª Instância</a></li>
                                           </ul>
                                       </li>

                                       <li><a href="#">Jurisprudência</a></li>

                                       <li><a href="">Actividades</a>
                                           <ul class="submenu">
                                               <li><a href="#">Comunicação</a>
                                                   <ul class="submenu">
                                                       <li><a href="#">Comunicados </a></li>
                                                       <li><a href="#">Circulares</a></li>
                                                       <li><a href="#">Intervenções e Mensagens</a></li>
                                                       <li><a href="#">Actividade Inspectiva</a></li>
                                                       <li><a href="#">Calendário de Actividades</a></li>
                                                   </ul>
                                               </li>
                                           </ul>
                                       </li>

                                       <li><a href="{{ route('site.contact') }}">Espaço Utente</a></li>
                                       <li><a href="javascript:trocarIdioma( 'en') " data-toggle="tooltip " title="Inglês "><img src="/site/img/flag/uk.png " alt=" " width="20 "></a>
                                        <ul class="submenu" style="margin-left: -100px;">
                                            <li>
                                                <a href="javascript:trocarIdioma( 'pt') " data-toggle="tooltip " title="Português "><img src="/site/img/flag/pt.png " alt=" " width="20 "></a>
                                                
                                            </li>
                                        </ul>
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
