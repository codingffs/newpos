@extends('layouts.auth2')
@section('title', __('lang_v1.login'))

@section('content')
    @php
        $username = old('username');
        $password = null;
        if(config('app.env') == 'demo'){
            $username = 'admin';
            $password = '123456';

            $demo_types = array(
                'all_in_one' => 'admin',
                'super_market' => 'admin',
                'pharmacy' => 'admin-pharmacy',
                'electronics' => 'admin-electronics',
                'services' => 'admin-services',
                'restaurant' => 'admin-restaurant',
                'superadmin' => 'superadmin',
                'woocommerce' => 'woocommerce_user',
                'essentials' => 'admin-essentials',
                'manufacturing' => 'manufacturer-demo',
            );

            if( !empty($_GET['demo_type']) && array_key_exists($_GET['demo_type'], $demo_types) ){
                $username = $demo_types[$_GET['demo_type']];
            }
        }
        $app_name = trim(config('app.name', 'Retail POS'));
    @endphp

    <div class="pos-login-wrapper">
        <div class="pos-login-card">
            <div class="pos-mobile-brand visible-xs">
                <a href="/" class="pos-mobile-brand-link">
                    @if(file_exists(public_path('uploads/logo.png')))
                        <img src="/uploads/logo.png" alt="{{ $app_name }}" class="pos-mobile-logo">
                    @else
                        <span class="pos-mobile-emblem"><i class="fas fa-cash-register"></i></span>
                        <span>{{ $app_name }}</span>
                    @endif
                </a>
            </div>

            <div class="pos-card-header">
                <span class="pos-card-badge">
                    <i class="fas fa-shield-alt"></i> {{ $app_name }}
                </span>
                <h2 class="pos-card-title">@lang('lang_v1.login')</h2>
                <p class="pos-card-subtitle">Welcome back! Enter your credentials to continue.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" id="login-form" class="pos-login-form">
                {{ csrf_field() }}

                <div class="form-group pos-form-group {{ $errors->has('username') ? 'has-error' : '' }}">
                    <label for="username" class="pos-field-label">@lang('lang_v1.username')</label>
                    <div class="pos-input-wrap">
                        <span class="pos-input-icon" aria-hidden="true">
                            <i class="fas fa-user"></i>
                        </span>
                        <input
                            id="username"
                            type="text"
                            class="form-control pos-input"
                            name="username"
                            value="{{ $username }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="@lang('lang_v1.username')"
                        >
                    </div>
                    @if ($errors->has('username'))
                        <span class="help-block pos-error-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <strong>{{ $errors->first('username') }}</strong>
                        </span>
                    @endif
                </div>

                <div class="form-group pos-form-group {{ $errors->has('password') ? 'has-error' : '' }}">
                    <div class="pos-label-row">
                        <label for="password" class="pos-field-label">@lang('lang_v1.password')</label>
                        @if(config('app.env') != 'demo')
                            <a href="{{ route('password.request') }}" class="pos-forgot-link">
                                @lang('lang_v1.forgot_your_password')
                            </a>
                        @endif
                    </div>
                    <div class="pos-input-wrap">
                        <span class="pos-input-icon" aria-hidden="true">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input
                            id="password"
                            type="password"
                            class="form-control pos-input pos-input-password"
                            name="password"
                            value="{{ $password }}"
                            required
                            autocomplete="current-password"
                            placeholder="@lang('lang_v1.password')"
                        >
                        <button
                            type="button"
                            class="pos-toggle-password"
                            id="toggle-password"
                            aria-label="Toggle password visibility"
                            title="Show password"
                        >
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @if ($errors->has('password'))
                        <span class="help-block pos-error-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                    @endif
                </div>

                <div class="form-group pos-remember-group">
                    <div class="checkbox icheck pos-icheck">
                        <label class="pos-remember-label">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span>@lang('lang_v1.remember_me')</span>
                        </label>
                    </div>
                </div>

                <div class="form-group pos-submit-group">
                    <button type="submit" class="btn btn-primary btn-block pos-submit-btn" id="login-submit-btn">
                        <span class="pos-btn-text">@lang('lang_v1.login')</span>
                        <i class="fas fa-arrow-right pos-btn-icon"></i>
                    </button>
                </div>
            </form>

            @if(config('constants.allow_registration'))
                <div class="pos-card-footer">
                    <span>{{ __('business.not_yet_registered') }}</span>
                    <a href="{{ route('business.getRegister') }}@if(!empty(request()->lang)){{'?lang=' . request()->lang}} @endif" class="pos-card-register-link">
                        {{ __('business.register_now') }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    @if(config('app.env') == 'demo')
    <div class="pos-demo-section">
        @component('components.widget', ['class' => 'box-primary pos-demo-box', 'header' => '<h4 class="text-center">Demo Shops <small><i> Demos are for example purpose only, this application <u>can be used in many other similar businesses.</u></i></small></h4>'])

            <a href="?demo_type=all_in_one" class="btn btn-app bg-olive demo-login" data-toggle="tooltip" title="Showcases all feature available in the application." data-admin="{{$demo_types['all_in_one']}}"> <i class="fas fa-star"></i> All In One</a>

            <a href="?demo_type=pharmacy" class="btn bg-maroon btn-app demo-login" data-toggle="tooltip" title="Shops with products having expiry dates." data-admin="{{$demo_types['pharmacy']}}"><i class="fas fa-medkit"></i>Pharmacy</a>

            <a href="?demo_type=services" class="btn bg-orange btn-app demo-login" data-toggle="tooltip" title="For all service providers like Web Development, Restaurants, Repairing, Plumber, Salons, Beauty Parlors etc." data-admin="{{$demo_types['services']}}"><i class="fas fa-wrench"></i>Multi-Service Center</a>

            <a href="?demo_type=electronics" class="btn bg-purple btn-app demo-login" data-toggle="tooltip" title="Products having IMEI or Serial number code."  data-admin="{{$demo_types['electronics']}}" ><i class="fas fa-laptop"></i>Electronics & Mobile Shop</a>

            <a href="?demo_type=super_market" class="btn bg-navy btn-app demo-login" data-toggle="tooltip" title="Super market & Similar kind of shops." data-admin="{{$demo_types['super_market']}}" ><i class="fas fa-shopping-cart"></i> Super Market</a>

            <a href="?demo_type=restaurant" class="btn bg-red btn-app demo-login" data-toggle="tooltip" title="Restaurants, Salons and other similar kind of shops." data-admin="{{$demo_types['restaurant']}}"><i class="fas fa-utensils"></i> Restaurant</a>
            <hr>

            <i class="icon fas fa-plug"></i> Premium optional modules:<br><br>

            <a href="?demo_type=superadmin" class="btn bg-red-active btn-app demo-login" data-toggle="tooltip" title="SaaS & Superadmin extension Demo" data-admin="{{$demo_types['superadmin']}}"><i class="fas fa-university"></i> SaaS / Superadmin</a>

            <a href="?demo_type=woocommerce" class="btn bg-woocommerce btn-app demo-login" data-toggle="tooltip" title="WooCommerce demo user - Open web shop in minutes!!" style="color:white !important" data-admin="{{$demo_types['woocommerce']}}"> <i class="fab fa-wordpress"></i> WooCommerce</a>

            <a href="?demo_type=essentials" class="btn bg-navy btn-app demo-login" data-toggle="tooltip" title="Essentials & HRM (human resource management) Module Demo" style="color:white !important" data-admin="{{$demo_types['essentials']}}">
                    <i class="fas fa-check-circle"></i>
                    Essentials & HRM</a>

            <a href="?demo_type=manufacturing" class="btn bg-orange btn-app demo-login" data-toggle="tooltip" title="Manufacturing module demo" style="color:white !important" data-admin="{{$demo_types['manufacturing']}}">
                    <i class="fas fa-industry"></i>
                    Manufacturing Module</a>

            <a href="?demo_type=superadmin" class="btn bg-maroon btn-app demo-login" data-toggle="tooltip" title="Project module demo" style="color:white !important" data-admin="{{$demo_types['superadmin']}}">
                    <i class="fas fa-project-diagram"></i>
                    Project Module</a>

            <a href="?demo_type=services" class="btn btn-app demo-login" data-toggle="tooltip" title="Advance repair module demo" style="color:white !important; background-color: #bc8f8f" data-admin="{{$demo_types['services']}}">
                    <i class="fas fa-wrench"></i>
                    Advance Repair Module</a>

            <a href="{{url('docs')}}" target="_blank" class="btn btn-app" data-toggle="tooltip" title="Connector Module / API Documentation" style="color:white !important; background-color: #2dce89">
                    <i class="fas fa-network-wired"></i>
                    Connector Module / API Documentation</a>
        @endcomponent
    </div>
    @endif
@stop
@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        $('#change_lang').change( function(){
            window.location = "{{ route('login') }}?lang=" + $(this).val();
        });

        $('#toggle-password').on('click', function () {
            var $pwd = $('#password');
            var $icon = $(this).find('i');
            if ($pwd.attr('type') === 'password') {
                $pwd.attr('type', 'text');
                $icon.removeClass('fa-eye').addClass('fa-eye-slash');
                $(this).attr('title', 'Hide password');
            } else {
                $pwd.attr('type', 'password');
                $icon.removeClass('fa-eye-slash').addClass('fa-eye');
                $(this).attr('title', 'Show password');
            }
        });

        $('#login-form').on('submit', function () {
            var $btn = $('#login-submit-btn');
            if (!$btn.prop('disabled')) {
                $btn.prop('disabled', true).addClass('is-loading');
                $btn.find('.pos-btn-icon').removeClass('fa-arrow-right').addClass('fa-spinner fa-spin');
            }
        });

        $('a.demo-login').click( function (e) {
           e.preventDefault();
           $('#username').val($(this).data('admin'));
           $('#password').val("{{$password}}");
           $('form#login-form').submit();
        });
    })
</script>
@endsection
