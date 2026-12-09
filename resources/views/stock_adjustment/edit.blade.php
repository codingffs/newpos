@extends('layouts.app')
@section('title', __('stock_adjustment.edit'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header pos-page-hero pos-page-hero--compact">
    <div class="pos-hero-decor" aria-hidden="true">
        <span class="pos-hero-orb pos-hero-orb-1"></span>
        <span class="pos-hero-orb pos-hero-orb-2"></span>
        <span class="pos-hero-grid"></span>
    </div>
    <div class="pos-hero-inner">
        <div class="pos-hero-left">
            <span class="pos-page-badge">
                <i class="fas fa-sliders-h"></i> @lang('stock_adjustment.stock_adjustments')
            </span>
            <h1 class="pos-hero-title">@lang('stock_adjustment.edit')</h1>
            <p class="pos-hero-subtitle">@lang('purchase.ref_no'): <strong>#{{ $stock_adjustment->ref_no }}</strong></p>
        </div>
        <div class="pos-hero-controls">
            <a class="btn pos-hero-btn pos-hero-btn-glass" href="{{action('StockAdjustmentController@index')}}">
                <i class="fas fa-arrow-left"></i> @lang('stock_adjustment.all_stock_adjustments')
            </a>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content pos-page-content no-print">
    {!! Form::open(['url' => action('StockAdjustmentController@update', [$stock_adjustment->id]), 'method' => 'PUT', 'id' => 'stock_adjustment_form']) !!}
        @include('stock_adjustment.partials.stock_adjustment_form_fields', ['stock_adjustment' => $stock_adjustment, 'products' => $products])
    {!! Form::close() !!}
</section>
@stop
@section('javascript')
    <script src="{{ asset('js/stock_adjustment.js?v=' . $asset_v) }}"></script>
    @include('stock_adjustment.partials.stock_adjustment_js')
    <script type="text/javascript">
        __page_leave_confirmation('#stock_adjustment_form');
    </script>
@endsection
