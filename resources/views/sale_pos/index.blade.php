@extends('layouts.app')
@section('title', __( 'sale.list_pos'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header pos-page-hero pos-page-hero--compact no-print">
    <div class="pos-hero-decor" aria-hidden="true">
        <span class="pos-hero-orb pos-hero-orb-1"></span>
        <span class="pos-hero-orb pos-hero-orb-2"></span>
        <span class="pos-hero-grid"></span>
    </div>
    <div class="pos-hero-inner">
        <div class="pos-hero-left">
            <span class="pos-page-badge">
                <i class="fas fa-cash-register"></i> @lang('sale.list_pos')
            </span>
            <h1 class="pos-hero-title">@lang('sale.pos_sale')</h1>
            <p class="pos-hero-subtitle">Review point-of-sale bills, payments, and receipts.</p>
        </div>
        @can('sell.create')
            <div class="pos-hero-controls">
                <a class="btn pos-hero-btn pos-hero-btn-primary" href="{{action('SellPosController@create')}}">
                    <i class="fa fa-plus"></i> @lang('messages.add')
                </a>
            </div>
        @endcan
    </div>
</section>

<!-- Main content -->
<section class="content pos-page-content no-print">
    @component('components.filters', ['title' => __('report.filters')])
        @include('sell.partials.sell_list_filters')
    @endcomponent

    @component('components.widget', ['class' => 'box-primary', 'icon' => '<i class="fas fa-cash-register"></i>', 'title' => __( 'sale.list_pos')])
        @can('sell.view')
            <input type="hidden" name="is_direct_sale" id="is_direct_sale" value="0">
            @include('sale_pos.partials.sales_table')
        @endcan
    @endcomponent
</section>
<!-- /.content -->
<div class="modal fade payment_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>

<div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>

<div class="modal fade register_details_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>
<div class="modal fade close_register_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>

<!-- This will be printed -->
<!-- <section class="invoice print_section" id="receipt_section">
</section> -->


@stop

@section('javascript')
@include('sale_pos.partials.sale_table_javascript')
<script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
@endsection