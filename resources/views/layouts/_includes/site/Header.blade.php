<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta charset="utf-8">
    <title>CSMJ - @yield('titulo')</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="title" content="Portal Oficial do Conselho Superior de Magistratura Judicial" />
    <meta name="description" content="Portal Oficial do Conselho Superior de Magistratura Judicial" />
    <meta name="keywords" content="Portal Oficial do Conselho Superior de Magistratura Judicial" />

    <meta property="og:title"
        content="Portal Oficial do CSMJ, CSMJ, Comissão Nacional Eleitoral, Eleições, Partidos Políticos" />
    <meta property="og:site_name" content="Portal Oficial do Conselho Superior de Magistratura Judicial" />
    <meta property="og:description" content="Portal Oficial do Conselho Superior de Magistratura Judicial" />
    <meta property="og:type" content="article" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Fav and touch icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="/site/img/logo/INSIGNIA-DAREPÚBLICA-fundo.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/site/img/logo/INSIGNIA-DAREPÚBLICA-fundo.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/site/img/logo/INSIGNIA-DAREPÚBLICA-fundo.png">



    {{-- sweetalert --}}
    <link rel="stylesheet" href="/css/sweetalert2.css">
    <script src="/js/sweetalert2.all.min.js"></script>




    {{-- Files CSS & Fonts --}}

    <link rel="stylesheet" href="/site/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/site/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="/site/css/slicknav.css" />
    <link rel="stylesheet" href="/site/css/animate.min.css" />
    <link rel="stylesheet" href="/site/css/magnific-popup.css" />
    <link rel="stylesheet" href="/site/css/fontawesome-all.min.css" />
    <link rel="stylesheet" href="/site/css/themify-icons.css" />
    <link rel="stylesheet" href="/site/css/slick.css" />
    <link rel="stylesheet" href="/site/css/nice-select.css" />
    <link rel="stylesheet" href="/site/css/style.css" />
    <link rel="stylesheet" href="/site/css/estilo.css" />


    @include('extra._translate.index')

    {!! RecaptchaV3::initJs() !!}

    @yield('CSSJS')
</head>

<body>
