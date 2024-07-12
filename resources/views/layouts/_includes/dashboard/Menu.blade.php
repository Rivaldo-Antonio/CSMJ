<nav class="topnav navbar navbar-light bg-white">
    <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
        <i class="fe fe-menu navbar-toggler-icon"></i>
    </button>

    <ul class="nav">
        <li class="nav-item">
            <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="light">
                <i class="fe fe-sun fe-16"></i>
            </a>
        </li>

        <li class="nav-item dropdown">

            <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink"
                role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="fe fe-user fe-16"></span>

            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="{{ route('admin.user.show', Auth::User()->id) }}">Perfil</a>
                <a class="dropdown-item" href="{{ route('admin.user.edit', Auth::user()->id) }}">Configurações</a>
                <a class="nav-link text-danger" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Terminar a Sessão
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST">
            @csrf
        </form>
    </ul>
</nav>

@if (null !== Auth::user())
    <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
        <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
            <i class="fe fe-x"><span class="sr-only"></span></i>
        </a>
        <nav class="vertnav navbar navbar-light">
            <!-- nav bar -->
            <div class="w-100  d-flex">
                <a class="navbar-brand mx-auto  flex-fill text-center" href="{{ route('admin.home') }}">
                    <img rel="icon" src="/site/img/logo/icon-cmj.png" style="width:220px; margin:auto" />

                </a>
            </div>

            <ul class="navbar-nav flex-fill w-100 mb-2">
                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Painel</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{ route('admin.home') }}">
                            <i class="fe fe-home fe-16"></i>
                            <span class="ml-3 item-text">Painel</span>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{ route('site.home') }}" target="_blank">
                            <i class="fe fe-globe fe-16"></i>
                            <span class="ml-3 item-text">Site</span>
                        </a>
                    </li>
                </ul>

                @if ('Editor' == Auth::user()->level || 'Administrador' == Auth::user()->level)
                    {{-- Menu de Slideshows --}}
                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span> O CSMJ</span>
                    </p>


                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('admin.president.show') }}">

                                <i class="fe fe-award fe-16"></i>
                                <span class="ml-3 item-text">Presidente</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('admin.president.message.show') }}">

                                <i class="fe fe-file-text fe-16"></i>
                                <span class="ml-3 item-text">Mensagem do Presidente</span>
                            </a>
                        </li>

                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('admin.executiveSecretary.show') }}">

                                <i class="fe fe-award fe-16"></i>
                                <span class="ml-3 item-text">Secretário Executivo</span>
                            </a>
                        </li>
                    </ul>



                    <li class="nav-item dropdown">
                        <a href="#vowel" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                            <i class="fe fe-award fe-16"></i>
                            <span class="ml-3 item-text">Vogais</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="vowel">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.vowel.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Vogal</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.vowel.index') }}">
                                    <span class="ml-1 item-text">Listar Vogais</span>
                                </a>
                            </li>
                        </ul>
                    </li>




                    <li class="nav-item dropdown">
                        <a href="#plenary" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-file-text fe-16"></i>
                            <span class="ml-3 item-text">Plenário</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="plenary">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.plenary.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Plenário</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.plenary.index') }}">
                                    <span class="ml-1 item-text">Listar Plenário</span>
                                </a>
                            </li>
                        </ul>
                    </li>



                    <li class="nav-item dropdown">
                        <a href="#commission" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-file-text fe-16"></i>
                            <span class="ml-3 item-text">Comissão Permanente</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="commission">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.commission.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Comissão</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.commission.index') }}">
                                    <span class="ml-1 item-text">Listar Comissão</span>
                                </a>
                            </li>
                        </ul>
                    </li>



                    {{-- Menu de Slideshows --}}
                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span> Sobre O CSMJ</span>
                    </p>


                    <ul class="navbar-nav flex-fill w-100 mb-2">

                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('admin.abouteCsmj.show') }}">

                                <i class="fe fe-file-text fe-16"></i>
                                <span class="ml-3 item-text">Sobre O CSMJ </span>
                            </a>
                        </li>


                        <li class="nav-item dropdown">
                            <a href="#galleryCsmj" data-toggle="collapse" aria-expanded="false"
                                class="dropdown-toggle nav-link">
                                <i class="fe fe-image fe-16"></i>
                                <span class="ml-3 item-text"> Galerias</span>
                            </a>
                            <ul class="collapse list-unstyled pl-4 w-100" id="galleryCsmj">

                                <li class="nav-item">
                                    <a class="nav-link pl-3" href="{{ route('admin.galleryCsmj.create') }}">
                                        <span class="ml-1 item-text">Cadastrar Galeria</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link pl-3" href="{{ route('admin.galleryCsmj.index') }}">
                                        <span class="ml-1 item-text">Listar Galerias</span>
                                    </a>
                                </li>
                            </ul>
                        </li>


                        <li class="nav-item dropdown">
                            <a href="#videoCsmcj" data-toggle="collapse" aria-expanded="false"
                                class="dropdown-toggle nav-link">
                                <i class="fe fe-video fe-16"></i>
                                <span class="ml-3 item-text"> Vídeos </span>
                            </a>
                            <ul class="collapse list-unstyled pl-4 w-100" id="videoCsmcj">

                                <li class="nav-item">
                                    <a class="nav-link pl-3" href="{{ route('admin.videoCsmcj.create') }}">
                                        <span class="ml-1 item-text">Cadastrar Video</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link pl-3" href="{{ route('admin.videoCsmcj.index') }}">
                                        <span class="ml-1 item-text">Listar Vídeos </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>


                    {{-- Menu de Slideshows --}}
                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span>Actividades</span>
                    </p>

                    <li class="nav-item dropdown">
                        <a href="#documents" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-file-text fe-16"></i>
                            <span class="ml-3 item-text">Documentos</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="documents">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.documents.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Documentos</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.documents.index') }}">
                                    <span class="ml-1 item-text">Listar Documentos</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a href="#category" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-grid fe-16"></i>
                            <span class="ml-3 item-text">Categoria de Documentos</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="category">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.category.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Categoria</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.category.index') }}">
                                    <span class="ml-1 item-text">Listar Categorias</span>
                                </a>
                            </li>
                        </ul>
                    </li>



                    {{-- Menu de Slideshows --}}
                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span>Tribunal Supremo</span>

                    </p>


                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('admin.supremeCourt.show') }}">

                                <i class="fe fe-award fe-16"></i>
                                <span class="ml-3 item-text">Tribunal Supremo</span>
                            </a>
                        </li>

                    </ul>
                    <li class="nav-item dropdown">
                        <a href="#supremeCourtImage" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-image fe-16"></i>
                            <span class="ml-3 item-text"> Imagens</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="supremeCourtImage">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.supremeCourtImage.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Imagem</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.supremeCourtImage.index') }}">
                                    <span class="ml-1 item-text">Listar Imagens</span>
                                </a>
                            </li>
                        </ul>
                    </li>


                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span>Tribunais da Relação</span>

                    </p>

                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('admin.courteOfRelationship.show') }}">

                                <i class="fe fe-award fe-16"></i>
                                <span class="ml-3 item-text">Tribunal da Relação</span>
                            </a>
                        </li>

                    </ul>

                    <li class="nav-item dropdown">
                        <a href="#courtsOfRelationshipImage" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-image fe-16"></i>
                            <span class="ml-3 item-text"> Imagens</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="courtsOfRelationshipImage">

                            <li class="nav-item">
                                <a class="nav-link pl-3"
                                    href="{{ route('admin.courtsOfRelationshipImage.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Imagem</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.courtsOfRelationshipImage.index') }}">
                                    <span class="ml-1 item-text">Listar Imagens</span>
                                </a>
                            </li>
                        </ul>
                    </li>



                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span>Tribunais da 1ª Instância</span>

                    </p>

                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('admin.courtsFirstInstance.show') }}">

                                <i class="fe fe-award fe-16"></i>
                                <span class="ml-3 item-text">Tribunal da 1ª Instância</span>
                            </a>
                        </li>

                    </ul>


                    <li class="nav-item dropdown">
                        <a href="#courtsFirstInstanceImage" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-image fe-16"></i>
                            <span class="ml-3 item-text"> Imagens</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="courtsFirstInstanceImage">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.courtsFirstInstanceImage.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Imagem</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.courtsFirstInstanceImage.index') }}">
                                    <span class="ml-1 item-text">Listar Imagens</span>
                                </a>
                            </li>
                        </ul>
                    </li>


                    {{-- Menu de Notícias --}}
                    <p class="text-muted nav-heading mt-4 mb-1">
                        <span> Notícias </span>
                    </p>
                    {{-- categoria de Notícias --}}

                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('admin.note.show') }}">

                                <i class="fe fe-file-text fe-16"></i>
                                <span class="ml-3 item-text">Nota à Imprensa</span>
                            </a>
                        </li>

                    </ul>

                    <li class="nav-item dropdown">
                        <a href="#news" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-rss fe-16"></i>
                            <span class="ml-3 item-text">Notícias</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="news">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.news.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Notícia</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.news.index') }}">
                                    <span class="ml-1 item-text">Listar Notícias</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Menu de Multimédia --}}
                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span> Multimédia </span>
                    </p>


                    <li class="nav-item dropdown">
                        <a href="#FirstSlide" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-image fe-16"></i>
                            <span class="ml-3 item-text"> Slideshow Inicial</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="FirstSlide">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.firstSlide.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Slideshow</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.firstSlide.index') }}">
                                    <span class="ml-1 item-text">Listar Slideshow</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a href="#slideshow" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-image fe-16"></i>
                            <span class="ml-3 item-text"> Slideshows</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="slideshow">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.slideshow.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Slideshow</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.slideshow.index') }}">
                                    <span class="ml-1 item-text">Listar Slideshows</span>
                                </a>
                            </li>
                        </ul>
                    </li>


                    <li class="nav-item dropdown">
                        <a href="#gallery" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-image fe-16"></i>
                            <span class="ml-3 item-text"> Galerias</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="gallery">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.gallery.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Galeria</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.gallery.index') }}">
                                    <span class="ml-1 item-text">Listar Galerias</span>
                                </a>
                            </li>
                        </ul>
                    </li>


                    <li class="nav-item dropdown">
                        <a href="#video" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-video fe-16"></i>
                            <span class="ml-3 item-text"> Vídeos </span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="video">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.video.create') }}">
                                    <span class="ml-1 item-text">Cadastrar Video</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.video.index') }}">
                                    <span class="ml-1 item-text">Listar Vídeos </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if ('Administrador' == Auth::user()->level)
                    {{-- Menu de Utilizadores --}}
                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span> Utilizadores</span>
                    </p>
                    <li class="nav-item dropdown">
                        <a href="#user" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-user-plus fe-16"></i>
                            <span class="ml-3 item-text"> Utilizadores</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="user">

                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('register') }}">
                                    <span class="ml-1 item-text">Cadastrar Utilizador</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('admin.user.index') }}">
                                    <span class="ml-1 item-text">Listar Utilizadores</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif


                @if ('Editor' == Auth::user()->level || 'Administrador' == Auth::user()->level)
                    {{-- Menu de Configurações --}}
                    <p class="text-muted nav-heading mt-4 mb-1">
                        <span>Configurações</span>
                    </p>
                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('admin.configuration.show') }}">

                                <i class="fe fe-settings fe-16"></i>
                                <span class="ml-3 item-text">Configurações</span>
                            </a>
                        </li>
                    </ul>
                @endif

            </ul>

        </nav>
    </aside>

@endif
