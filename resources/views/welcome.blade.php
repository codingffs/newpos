@extends('layouts.home')
@section('title', trim(config('app.name', 'Radhika Polra')))

@section('content')
    <style type="text/css">
        .pos-welcome-hero {
            min-height: calc(100vh - 130px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 0 48px;
        }
        .pos-welcome-card {
            width: 100%;
            max-width: 760px;
            text-align: center;
            padding: 54px 40px;
            border-radius: 24px;
            background: rgba(15, 23, 42, 0.52);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
            box-shadow: 0 28px 60px -18px rgba(15, 23, 42, 0.55);
        }
        .pos-welcome-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #a5f3fc;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 18px;
        }
        .pos-welcome-title {
            margin: 0 0 14px;
            font-size: 52px;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.12;
            color: #ffffff;
        }
        .pos-welcome-tagline {
            margin: 0 auto 30px;
            max-width: 540px;
            font-size: 17px;
            line-height: 1.6;
            color: rgba(226, 232, 240, 0.85);
            font-weight: 400;
        }
        .pos-welcome-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .pos-welcome-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 13px 28px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 12px 26px -6px rgba(37, 99, 235, 0.55);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .pos-welcome-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 30px -6px rgba(37, 99, 235, 0.65);
        }
        .pos-welcome-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 24px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none !important;
            transition: background-color 0.18s ease, transform 0.18s ease;
        }
        .pos-welcome-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: translateY(-2px);
        }
        @media only screen and (max-width: 600px) {
            .pos-welcome-card {
                padding: 36px 22px;
            }
            .pos-welcome-title {
                font-size: 34px;
            }
            .pos-welcome-tagline {
                font-size: 15px;
            }
        }
    </style>

    <div class="pos-welcome-hero">
        <div class="pos-welcome-card">
            <span class="pos-welcome-pill">
                <i class="fas fa-cash-register"></i> Smart Point of Sale
            </span>
            <h1 class="pos-welcome-title">{{ trim(config('app.name', 'Radhika Polra')) }}</h1>
            <p class="pos-welcome-tagline">
                {{ env('APP_TITLE', '') ?: 'Fast billing, real-time inventory tracking, and multi-branch retail analytics in one unified workspace.' }}
            </p>
            <div class="pos-welcome-actions">
                @if(Auth::check())
                    <a href="{{ action('HomeController@index') }}" class="pos-welcome-btn-primary">
                        <span>@lang('home.home')</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                @else
                    @if(Route::has('login'))
                        <a href="{{ route('login') }}" class="pos-welcome-btn-primary">
                            <span>@lang('lang_v1.login')</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    @endif
                    @if(config('constants.allow_registration'))
                        <a href="{{ route('business.getRegister') }}" class="pos-welcome-btn-secondary">
                            <i class="fas fa-store"></i>
                            <span>@lang('lang_v1.register')</span>
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
