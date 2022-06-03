@extends('layouts.merge.site')
@section('titulo', 'Contactos')
@section('content')

    <main>
        <div class="slider-area">
            <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-5 col-lg-6 col-md-8">
                            <div class="hero-caption hero-caption2">
                                <h2>Contactos</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="contact-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h2 class="contact-title">Entre em Contacto</h2>
                    </div>
                    <div class="col-lg-7"
                        @if ($errors->any()) <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div> @endif>
                        <form class="form-contact contact_form" method="post" action="{{ route('site.help.email') }}" id="contactForm"
                            >
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input class="form-control valid" name="name" id="name" type="text"
                                            onfocus="this.placeholder = ''" onblur="this.placeholder = 'Nome'"
                                            placeholder="Nome" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input class="form-control valid" name="email" id="email" type="email"
                                            onfocus="this.placeholder = ''" onblur="this.placeholder = 'Email'"
                                            placeholder="Email" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input class="form-control valid" name="subject" id="subject" type="subject"
                                            onfocus="this.placeholder = ''" onblur="this.placeholder = 'Assunto'"
                                            placeholder="Assunto" />
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <textarea class="form-control w-100" name="msg" id="msg" cols="30" rows="9" onfocus="this.placeholder = ''"
                                            onblur="this.placeholder = 'Mensagem'" placeholder="Mensagem"></textarea>
                                    </div>
                                </div>
                                <div class="form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                                    <div class="col-md-12">
                                        {!! RecaptchaV3::field('register') !!}
                                        @if ($errors->has('g-recaptcha-response'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <button type="submit" class="button button-contactForm boxed-btn">
                                    Enviar Mensagem
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-4 offset-lg-2">
                        <div class="media contact-info">
                            <span class="contact-info__icon"><i class="ti-home"></i></span>
                            <div class="media-body">
                                <h3>Luanda, Angola</h3>
                                <p>
                                    {{ $configuration->adress }}
                                </p>
                            </div>
                        </div>
                        <div class="media contact-info">
                            <span class="contact-info__icon"><i class="ti-tablet"></i></span>
                            <div class="media-body">
                                <h3>Telf: </h3>
                                <p>
                                    {{ $configuration->telefone }}
                                </p>
                            </div>
                        </div>
                        <div class="media contact-info">
                            <span class="contact-info__icon"><i class="ti-email"></i></span>
                            <div class="media-body">
                                <h3>
                                    <a href="#" class="__cf_email__"
                                        data-cfemail="d0a3a5a0a0bfa2a490b3bfbcbfa2bcb9b2feb3bfbd">
                                        Email: {{ $configuration->email }}</a>
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">

                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63080.28578597088!2d13.205468917135576!3d-8.831281724961752!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xa8c29f3668c3cce6!2zUGFsw6FjaW8gZGEgSnVzdGnDp2E!5e0!3m2!1spt-PT!2sao!4v1628881278752!5m2!1spt-PT!2sao"
                            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            class=" lazy-loaded"
                            data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63080.28578597088!2d13.205468917135576!3d-8.831281724961752!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xa8c29f3668c3cce6!2zUGFsw6FjaW8gZGEgSnVzdGnDp2E!5e0!3m2!1spt-PT!2sao!4v1628881278752!5m2!1spt-PT!2sao">
                            <noscript>
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63080.28578597088!2d13.205468917135576!3d-8.831281724961752!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xa8c29f3668c3cce6!2zUGFsw6FjaW8gZGEgSnVzdGnDp2E!5e0!3m2!1spt-PT!2sao!4v1628881278752!5m2!1spt-PT!2sao"
                                    width="600" height="450" style="border:0;" allowfullscreen=""
                                    loading="lazy"></noscript></iframe>
                    </div>
                </div>
            </div>
        </section>
    </main>






@endsection
