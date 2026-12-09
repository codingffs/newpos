@extends('layouts.app')
@section('title', __('stock_adjustment.stock_adjustments'))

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
                <i class="fas fa-sliders-h"></i> Inventory Control
            </span>
            <h1 class="pos-hero-title">@lang('stock_adjustment.stock_adjustments')</h1>
            <p class="pos-hero-subtitle">@lang('stock_adjustment.all_stock_adjustments')</p>
        </div>
        @can('purchase.create')
            <div class="pos-hero-controls">
                <a class="btn pos-hero-btn pos-hero-btn-primary" href="{{action('StockAdjustmentController@create')}}">
                    <i class="fa fa-plus"></i> @lang('messages.add')
                </a>
            </div>
        @endcan
    </div>
</section>

<!-- Main content -->
<section class="content pos-page-content">
    @component('components.widget', ['class' => 'box-primary', 'icon' => '<i class="fas fa-sliders-h"></i>', 'title' => __('stock_adjustment.all_stock_adjustments')])
        <div class="table-responsive">
            <table class="table table-bordered table-striped ajax_view" id="stock_adjustment_table" style="width: 100%;">
                <thead>
                    <tr>
                        <th>@lang('messages.date')</th>
                        <th>@lang('purchase.ref_no')</th>
                        <th>@lang('business.location')</th>
                        <th>@lang('stock_adjustment.adjustment_type')</th>
                        <th>@lang('stock_adjustment.total_amount')</th>
                        <th>@lang('stock_adjustment.total_amount_recovered')</th>
                        <th>@lang('stock_adjustment.reason_for_stock_adjustment')</th>
                        <th>@lang('lang_v1.added_by')</th>
                        <th>@lang('messages.action')</th>
                    </tr>
                </thead>
            </table>
        </div>
    @endcomponent

</section>
<!-- /.content -->
@stop
@section('javascript')
    <script src="{{ asset('js/stock_adjustment.js?v=' . $asset_v) }}"></script>
    @include('stock_adjustment.partials.stock_adjustment_js')
@endsection
