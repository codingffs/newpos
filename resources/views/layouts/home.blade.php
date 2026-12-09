<!doctype html>
<html lang="{{ config('app.locale') }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="{{ asset('css/vendor.css') }}">

        <!-- Styles -->
        <style>
            body {
                min-height: 100vh;
                font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                background:
                    radial-gradient(circle at 15% 15%, rgba(59, 130, 246, 0.25), transparent 40%),
                    radial-gradient(circle at 85% 80%, rgba(20, 184, 166, 0.22), transparent 42%),
                    linear-gradient(145deg, #0f172a 0%, #1e293b 55%, #0f766e 100%);
                color: #f8fafc;
                position: relative;
                overflow-x: hidden;
            }
            body::before {
                content: "";
                position: fixed;
                inset: 0;
                background-image:
                    linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
                background-size: 36px 36px;
                pointer-events: none;
            }
            .navbar-default {
                background: rgba(15, 23, 42, 0.55);
                backdrop-filter: blur(12px);
                border: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .navbar-static-top {
                margin-bottom: 24px;
            }
            .navbar-default .navbar-nav > li > a {
                color: rgba(226, 232, 240, 0.9);
                font-weight: 600;
                font-size: 14px;
                border-radius: 10px;
                margin: 8px 4px;
                padding: 7px 14px;
                transition: background-color 0.16s ease, color 0.16s ease;
            }
            .navbar-default .navbar-nav > li > a:hover,
            .navbar-default .navbar-nav > li > a:focus {
                color: #ffffff;
                background: rgba(255, 255, 255, 0.1);
            }
            .navbar-default .navbar-brand {
                color: #ffffff;
                font-weight: 800;
                letter-spacing: -0.02em;
            }
            .navbar-default .navbar-brand:hover {
                color: #a5f3fc;
            }
            .navbar-default .navbar-toggle {
                border-color: rgba(255, 255, 255, 0.2);
            }
            .navbar-default .navbar-toggle .icon-bar {
                background-color: #ffffff;
            }
        </style>
    </head>

    <body>
        @include('layouts.partials.home_header')
        <div class="container">
            <div class="content">
                @yield('content')
            </div>
        </div>
        @include('layouts.partials.javascripts')

    <!-- Scripts -->
    <script src="{{ asset('js/login.js?v=' . $asset_v) }}"></script>
    @yield('javascript')
    </body>
</html>