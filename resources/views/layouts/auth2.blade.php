<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - {{ trim(config('app.name', 'POS')) }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @include('layouts.partials.css')
    @include('layouts.partials.auth-css')

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

@inject('request', 'Illuminate\Http\Request')
@php
    $is_login_page = $request->segment(1) == 'login' || request()->routeIs('login');
    $app_name = trim(config('app.name', 'Retail POS'));
@endphp

<body class="auth2-body {{ $is_login_page ? 'auth-page-login' : '' }}">
    @if (session('status'))
        <input type="hidden" id="status_span" data-status="{{ session('status.success') }}" data-msg="{{ session('status.msg') }}">
    @endif
    <div class="container-fluid auth2-container">
        <div class="row eq-height-row auth2-row">
            <div class="col-md-5 col-sm-5 hidden-xs left-col eq-height-col">
                <div class="left-col-bg-decor" aria-hidden="true">
                    <span class="auth-orb auth-orb-1"></span>
                    <span class="auth-orb auth-orb-2"></span>
                    <span class="auth-grid-overlay"></span>
                </div>
                <div class="left-col-content login-header">
                    <div class="auth-brand-top">
                        <a href="/" class="auth-brand-link">
                            @if(file_exists(public_path('uploads/logo.png')))
                                <img src="/uploads/logo.png" class="img-rounded auth-brand-logo" alt="{{ $app_name }}">
                            @else
                                <span class="auth-brand-emblem">
                                    <i class="fas fa-cash-register"></i>
                                </span>
                                <span class="auth-brand-name">{{ $app_name }}</span>
                            @endif
                        </a>
                        @if(!empty(config('constants.app_title')))
                            <p class="auth-brand-subtitle">{{ config('constants.app_title') }}</p>
                        @endif
                    </div>

                    <div class="auth-hero-copy">
                        <span class="auth-hero-pill">
                            <i class="fas fa-sparkles"></i> Smart Point of Sale
                        </span>
                        <h1 class="auth-hero-title">Powering Modern Retail &amp; Billing</h1>
                        <p class="auth-hero-desc">
                            Manage sales, inventory, customers, and multi-branch reports from one fast, intuitive workspace.
                        </p>

                        <div class="auth-feature-list">
                            <div class="auth-feature-item">
                                <span class="auth-feature-icon"><i class="fas fa-bolt"></i></span>
                                <div class="auth-feature-text">
                                    <strong>Lightning-Fast Checkout</strong>
                                    <span>Barcode &amp; shortcut ready POS terminal</span>
                                </div>
                            </div>
                            <div class="auth-feature-item">
                                <span class="auth-feature-icon"><i class="fas fa-boxes"></i></span>
                                <div class="auth-feature-text">
                                    <strong>Real-Time Inventory</strong>
                                    <span>Track stock levels &amp; alerts effortlessly</span>
                                </div>
                            </div>
                            <div class="auth-feature-item">
                                <span class="auth-feature-icon"><i class="fas fa-chart-line"></i></span>
                                <div class="auth-feature-text">
                                    <strong>Actionable Analytics</strong>
                                    <span>Daily profit, tax &amp; sales insights</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="auth-brand-footer">
                        <span>&copy; {{ date('Y') }} {{ $app_name }}</span>
                        <span class="auth-footer-dot">&bull;</span>
                        <span>Secure Terminal Access</span>
                    </div>
                </div>
            </div>
            <div class="col-md-7 col-sm-7 col-xs-12 right-col eq-height-col">
                <div class="auth-right-shell">
                    <div class="auth-topbar">
                        <div class="auth-topbar-lang">
                            <div class="auth-lang-wrap">
                                <i class="fas fa-globe auth-lang-icon"></i>
                                <select class="form-control input-sm auth-lang-select" id="change_lang" aria-label="Select Language">
                                @foreach(config('constants.langs') as $key => $val)
                                    <option value="{{$key}}"
                                        @if( (empty(request()->lang) && config('app.locale') == $key)
                                        || request()->lang == $key)
                                            selected
                                        @endif
                                    >
                                        {{$val['full_name']}}
                                    </option>
                                @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="auth-topbar-actions">
                            @if(!($request->segment(1) == 'business' && $request->segment(2) == 'register'))
                                @if(config('constants.allow_registration'))
                                    <span class="auth-topbar-hint hidden-xs">{{ __('business.not_yet_registered') }}</span>
                                    <a href="{{ route('business.getRegister') }}@if(!empty(request()->lang)){{'?lang=' . request()->lang}} @endif" class="btn auth-register-btn">
                                        {{ __('business.register_now') }}
                                    </a>
                                    @if(Route::has('pricing') && config('app.env') != 'demo' && $request->segment(1) != 'pricing')
                                        <a href="{{ action('\Modules\Superadmin\Http\Controllers\PricingController@index') }}" class="auth-pricing-link">@lang('superadmin::lang.pricing')</a>
                                    @endif
                                @endif
                            @endif
                            @if($request->segment(1) != 'login')
                                <span class="text-white">{{ __('business.already_registered')}} </span>
                                <a href="{{ action('Auth\LoginController@login') }}@if(!empty(request()->lang)){{'?lang=' . request()->lang}} @endif" class="auth-signin-link">{{ __('business.sign_in') }}</a>
                            @endif
                        </div>
                    </div>

                    <div class="auth-main-content">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    @include('layouts.partials.javascripts')
    
    <!-- Scripts -->
    <script src="{{ asset('js/login.js?v=' . $asset_v) }}"></script>
    
    @yield('javascript')

    <script type="text/javascript">
        $(document).ready(function(){
            $('.select2_register').select2();

            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' // optional
            });
        });
    </script>
</body>

</html>