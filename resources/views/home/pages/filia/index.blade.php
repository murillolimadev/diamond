@extends('home.layouts.app')
@section('title', 'Filia-se')
@section('content')
    <div class="row">
        <div class="col-md-12">
            @if ($errors->any())
                <div class="alert alert-danger text-center" style="margin: 10px;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li style="text-align: center">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (session('msg'))
                <div class="row text-center">
                    <div class="col-md-12" \>
                        <div class="alert text-center" style="color: white; margin: 10px; background-color: teal;">
                            {{ session('msg') }}
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">

            <div class="trending__product">
                <div class="row" style="margin-top: 20px">
                    <div class="col-lg-12">

                        <div class="login__form">
                            <h3>Filia-se</h3>

                            <form action="{{ route('home.pages.filia.store') }}" method="POST">
                                @csrf
                                <div class="input__item">
                                    <input type="text" name="name" placeholder="Nome completo">
                                    <span class="icon_profile"></span>
                                </div>
                                <div class="input__item">
                                    <input type="date" name="date" placeholder="Data nascimento">
                                    <span class="icon_datetime"></span>
                                </div>
                                <div class="input__item">
                                    <input type="text" name="tel" placeholder="Telefone">
                                    <span class="icon_phone"></span>
                                </div>
                                <div class="input__item">
                                    <input type="text" name="cep" placeholder="CEP">
                                    <span class="icon_date"></span>
                                </div>
                                <button type="submit" class="site-btn">Enviar</button>

                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-8">
            <div class="product__sidebar" style="margin-top: 20px">
                <div class="product__sidebar__view">
                    <div class="section-title">
                        <h5>Top Views</h5>
                    </div>
                    @foreach ($random as $item)
                        <a href="{{ route('home.pages.diamond.view', [$item->slug ?? '']) }}">
                            <div class="product__sidebar__view__item set-bg mix day years">
                                <img src="{{ asset('upload/' . $item->img) }}" alt="">
                                <div class="ep">{{ $item->valor }}</div>
                                <div class="view"><i class="fa fa-eye"></i> {{ count($item->views) }}</div>
                                {{-- <h5>{{ $item->name }}</h5> --}}
                            </div>
                        </a>
                    @endforeach
                    <div class="filter__gallery">

                    </div>
                </div>

            </div>

            <!-- Product Section End -->



            <!-- Search model Begin -->
            <div class="search-model">
                <div class="h-100 d-flex align-items-center justify-content-center">
                    <div class="search-close-switch"><i class="icon_close"></i></div>
                    <form class="search-model-form">
                        <input type="text" id="search-input" placeholder="Search here.....">
                    </form>
                </div>
            </div>
            <!-- Search model end -->
        </div>
    </div>
    </div>

@endsection
