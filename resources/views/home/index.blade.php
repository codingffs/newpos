@extends('layouts.app')
@section('title', __('home.home'))

@push('css')
    @include('home.partials.home-css')
@endpush

@section('content')
@php
    $can_view_dashboard = auth()->user()->can('dashboard.data');
    $business_display_name = Session::get('business.name') ?: trim(config('app.name', 'Radhika Polra'));
@endphp

<!-- Content Header (Page header) -->
<section class="content-header content-header-custom pos-home-hero {{ !$can_view_dashboard ? 'pos-home-hero--compact' : '' }}">
    <div class="pos-hero-decor" aria-hidden="true">
        <span class="pos-hero-orb pos-hero-orb-1"></span>
        <span class="pos-hero-orb pos-hero-orb-2"></span>
        <span class="pos-hero-grid"></span>
    </div>
    <div class="pos-hero-inner">
        <div class="pos-hero-left">
            <span class="pos-home-badge">
                <i class="fas fa-store"></i> {{ $business_display_name }}
            </span>
            <h1 class="pos-hero-title">{{ __('home.welcome_message', ['name' => Session::get('user.first_name')]) }}</h1>
            <p class="pos-hero-subtitle">
                <i class="fas fa-calendar-alt"></i>
                <span>{{ \Carbon::now()->format('l, d M Y') }}</span>
                <span>&bull;</span>
                <span>Store Performance Overview</span>
            </p>
        </div>

        @if($can_view_dashboard)
            <div class="pos-hero-controls no-print">
                @if(count($all_locations) > 1)
                    <div class="pos-location-wrap">
                        {!! Form::select('dashboard_location', $all_locations, null, ['class' => 'form-control select2', 'placeholder' => __('lang_v1.select_location'), 'id' => 'dashboard_location']); !!}
                    </div>
                @endif
                <div class="btn-group pos-date-pills" data-toggle="buttons">
                    <label class="btn pos-date-btn active">
                        <input type="radio" name="date-filter"
                        data-start="{{ date('Y-m-d') }}"
                        data-end="{{ date('Y-m-d') }}"
                        checked> {{ __('home.today') }}
                    </label>
                    <label class="btn pos-date-btn">
                        <input type="radio" name="date-filter"
                        data-start="{{ $date_filters['this_week']['start']}}"
                        data-end="{{ $date_filters['this_week']['end']}}"
                        > {{ __('home.this_week') }}
                    </label>
                    <label class="btn pos-date-btn">
                        <input type="radio" name="date-filter"
                        data-start="{{ $date_filters['this_month']['start']}}"
                        data-end="{{ $date_filters['this_month']['end']}}"
                        > {{ __('home.this_month') }}
                    </label>
                    <label class="btn pos-date-btn">
                        <input type="radio" name="date-filter"
                        data-start="{{ $date_filters['this_fy']['start']}}"
                        data-end="{{ $date_filters['this_fy']['end']}}"
                        > {{ __('home.this_fy') }}
                    </label>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Main content -->
<section class="content content-custom pos-home-content {{ !$can_view_dashboard ? 'pos-home-content--no-overlap' : '' }} no-print">
    @if($can_view_dashboard)
        <div class="pos-kpi-grid">
            <div class="pos-kpi-card pos-kpi-purchase">
                <div class="pos-kpi-top">
                    <span class="pos-kpi-label">{{ __('home.total_purchase') }}</span>
                    <span class="pos-kpi-icon"><i class="fas fa-shopping-bag"></i></span>
                </div>
                <div class="pos-kpi-value total_purchase"><i class="fas fa-sync fa-spin fa-fw"></i></div>
            </div>

            <div class="pos-kpi-card pos-kpi-sell">
                <div class="pos-kpi-top">
                    <span class="pos-kpi-label">{{ __('home.total_sell') }}</span>
                    <span class="pos-kpi-icon"><i class="fas fa-chart-line"></i></span>
                </div>
                <div class="pos-kpi-value total_sell"><i class="fas fa-sync fa-spin fa-fw"></i></div>
            </div>

            <div class="pos-kpi-card pos-kpi-purchase-due">
                <div class="pos-kpi-top">
                    <span class="pos-kpi-label">{{ __('home.purchase_due') }}</span>
                    <span class="pos-kpi-icon"><i class="fas fa-file-invoice-dollar"></i></span>
                </div>
                <div class="pos-kpi-value purchase_due"><i class="fas fa-sync fa-spin fa-fw"></i></div>
            </div>

            <div class="pos-kpi-card pos-kpi-invoice-due">
                <div class="pos-kpi-top">
                    <span class="pos-kpi-label">{{ __('home.invoice_due') }}</span>
                    <span class="pos-kpi-icon"><i class="fas fa-receipt"></i></span>
                </div>
                <div class="pos-kpi-value invoice_due"><i class="fas fa-sync fa-spin fa-fw"></i></div>
            </div>

            <div class="pos-kpi-card pos-kpi-expense">
                <div class="pos-kpi-top">
                    <span class="pos-kpi-label">{{ __('lang_v1.expense') }}</span>
                    <span class="pos-kpi-icon"><i class="fas fa-wallet"></i></span>
                </div>
                <div class="pos-kpi-value total_expense"><i class="fas fa-sync fa-spin fa-fw"></i></div>
            </div>
        </div>
        @if(!empty($widgets['after_sale_purchase_totals']))
            @foreach($widgets['after_sale_purchase_totals'] as $widget)
                {!! $widget !!}
            @endforeach
        @endif
        @if(!empty($all_locations))
          	<!-- sales chart start -->
          	<div class="row">
          		<div class="col-sm-12">
                    @component('components.widget', ['class' => 'box-primary', 'icon' => '<i class="fas fa-chart-area"></i>', 'title' => __('home.sells_last_30_days')])
                      {!! $sells_chart_1->container() !!}
                    @endcomponent
          		</div>
          	</div>
        @endif
        @if(!empty($widgets['after_sales_last_30_days']))
            @foreach($widgets['after_sales_last_30_days'] as $widget)
                {!! $widget !!}
            @endforeach
        @endif
        @if(!empty($all_locations))
          	<div class="row">
          		<div class="col-sm-12">
                    @component('components.widget', ['class' => 'box-primary', 'icon' => '<i class="fas fa-chart-bar"></i>', 'title' => __('home.sells_current_fy')])
                      {!! $sells_chart_2->container() !!}
                    @endcomponent
          		</div>
          	</div>
        @endif
      	<!-- sales chart end -->
        @if(!empty($widgets['after_sales_current_fy']))
            @foreach($widgets['after_sales_current_fy'] as $widget)
                {!! $widget !!}
            @endforeach
        @endif
      	<!-- products less than alert quntity -->
      	<div class="row">
            <div class="col-sm-6">
                @component('components.widget', ['class' => 'box-warning'])
                  @slot('icon')
                    <i class="fa fa-exclamation-triangle text-yellow" aria-hidden="true"></i>
                  @endslot
                  @slot('title')
                    {{ __('lang_v1.sales_payment_dues') }} @show_tooltip(__('lang_v1.tooltip_sales_payment_dues'))
                  @endslot
                  <table class="table table-bordered table-striped" id="sales_payment_dues_table" style="width: 100%;">
                    <thead>
                      <tr>
                        <th>@lang( 'contact.customer' )</th>
                        <th>@lang( 'sale.invoice_no' )</th>
                        <th>@lang( 'home.due_amount' )</th>
                        <th>@lang( 'messages.action' )</th>
                      </tr>
                    </thead>
                  </table>
                @endcomponent
            </div>
            <div class="col-sm-6">
                @component('components.widget', ['class' => 'box-warning'])
                @slot('icon')
                <i class="fa fa-exclamation-triangle text-yellow" aria-hidden="true"></i>
                @endslot
                @slot('title')
                {{ __('lang_v1.purchase_payment_dues') }} @show_tooltip(__('tooltip.payment_dues'))
                @endslot
                <table class="table table-bordered table-striped" id="purchase_payment_dues_table" style="width: 100%;">
                    <thead>
                      <tr>
                        <th>@lang( 'purchase.supplier' )</th>
                        <th>@lang( 'purchase.ref_no' )</th>
                        <th>@lang( 'home.due_amount' )</th>
                        <th>@lang( 'messages.action' )</th>
                      </tr>
                    </thead>
                </table>
                @endcomponent
            </div>
        </div>
        <div class="row">
            <div class="@if((session('business.enable_product_expiry') != 1) && auth()->user()->can('stock_report.view')) col-sm-12 @else col-sm-6 @endif">
                @component('components.widget', ['class' => 'box-warning'])
                  @slot('icon')
                    <i class="fa fa-exclamation-triangle text-yellow" aria-hidden="true"></i>
                  @endslot
                  @slot('title')
                    {{ __('home.product_stock_alert') }} @show_tooltip(__('tooltip.product_stock_alert'))
                  @endslot
                  <table class="table table-bordered table-striped" id="stock_alert_table" style="width: 100%;">
                    <thead>
                      <tr>
                        <th>@lang( 'sale.product' )</th>
                        <th>@lang( 'business.location' )</th>
                        <th>@lang( 'report.current_stock' )</th>
                      </tr>
                    </thead>
                  </table>
                @endcomponent
            </div>
            @can('stock_report.view')
                @if(session('business.enable_product_expiry') == 1)
                  <div class="col-sm-6">
                      @component('components.widget', ['class' => 'box-warning'])
                          @slot('icon')
                            <i class="fa fa-exclamation-triangle text-yellow" aria-hidden="true"></i>
                          @endslot
                          @slot('title')
                            {{ __('home.stock_expiry_alert') }} @show_tooltip( __('tooltip.stock_expiry_alert', [ 'days' =>session('business.stock_expiry_alert_days', 30) ]) )
                          @endslot
                          <input type="hidden" id="stock_expiry_alert_days" value="{{ \Carbon::now()->addDays(session('business.stock_expiry_alert_days', 30))->format('Y-m-d') }}">
                          <table class="table table-bordered table-striped" id="stock_expiry_alert_table" style="width: 100%;">
                            <thead>
                              <tr>
                                  <th>@lang('business.product')</th>
                                  <th>@lang('business.location')</th>
                                  <th>@lang('report.stock_left')</th>
                                  <th>@lang('product.expires_in')</th>
                              </tr>
                            </thead>
                          </table>
                      @endcomponent
                  </div>
                @endif
            @endcan
      	</div>
        @if(auth()->user()->can('list_quotations'))
        <div class="row">
            <div class="col-sm-12">
                @component('components.widget', ['class' => 'box-warning'])
                    @slot('icon')
                        <i class="fas fa-list-alt text-yellow fa-lg" aria-hidden="true"></i>
                    @endslot
                    @slot('title')
                        {{__('lang_v1.sales_order')}}
                    @endslot
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped ajax_view" id="sales_order_table">
                            <thead>
                                <tr>
                                    <th>@lang('messages.action')</th>
                                    <th>@lang('messages.date')</th>
                                    <th>@lang('restaurant.order_no')</th>
                                    <th>@lang('sale.customer_name')</th>
                                    <th>@lang('lang_v1.contact_no')</th>
                                    <th>@lang('sale.location')</th>
                                    <th>@lang('sale.status')</th>
                                    <th>@lang('lang_v1.shipping_status')</th>
                                    <th>@lang('lang_v1.quantity_remaining')</th>
                                    <th>@lang('lang_v1.added_by')</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                @endcomponent
            </div>
        </div>
    @endif

        @if(!empty($common_settings['enable_purchase_order']))
        <div class="row">
          <div class="col-sm-12">
              @component('components.widget', ['class' => 'box-warning'])
                  @slot('icon')
                      <i class="fas fa-list-alt text-yellow fa-lg" aria-hidden="true"></i>
                  @endslot
                  @slot('title')
                      @lang('lang_v1.purchase_order')
                  @endslot
                <div class="table-responsive">
                  <table class="table table-bordered table-striped ajax_view" id="purchase_order_table" style="width: 100%;">
                      <thead>
                          <tr>
                              <th>@lang('messages.action')</th>
                              <th>@lang('messages.date')</th>
                              <th>@lang('purchase.ref_no')</th>
                              <th>@lang('purchase.location')</th>
                              <th>@lang('purchase.supplier')</th>
                              <th>@lang('sale.status')</th>
                              <th>@lang('lang_v1.quantity_remaining')</th>
                              <th>@lang('lang_v1.added_by')</th>
                          </tr>
                      </thead>
                  </table>
                  </div>
                  @endcomponent
              </div>
          </div>
        @endif
        @if(!empty($widgets['after_dashboard_reports']))
          @foreach($widgets['after_dashboard_reports'] as $widget)
            {!! $widget !!}
          @endforeach
        @endif
    @endif
</section>
<!-- /.content -->
<div class="modal fade payment_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>
<div class="modal fade edit_pso_status_modal" tabindex="-1" role="dialog"></div>
<div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>
@stop
@section('javascript')
    <script src="{{ asset('js/home.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    @includeIf('sales_order.common_js')
    @includeIf('purchase_order.common_js')
    @if(!empty($all_locations))
        {!! $sells_chart_1->script() !!}
        {!! $sells_chart_2->script() !!}
    @endif
    <script type="text/javascript">
        sales_order_table = $('#sales_order_table').DataTable({
          processing: true,
          serverSide: true,
          scrollY: "75vh",
          scrollX:        true,
          scrollCollapse: true,
          aaSorting: [[1, 'desc']],
          "ajax": {
              "url": '/sells?sale_type=sales_order',
              "data": function ( d ) {
                  d.for_dashboard_sales_order = true;
              }
          },
          columnDefs: [ {
              "targets": 7,
              "orderable": false,
              "searchable": false
          } ],
          columns: [
              { data: 'action', name: 'action'},
              { data: 'transaction_date', name: 'transaction_date'  },
              { data: 'invoice_no', name: 'invoice_no'},
              { data: 'conatct_name', name: 'conatct_name'},
              { data: 'mobile', name: 'contacts.mobile'},
              { data: 'business_location', name: 'bl.name'},
              { data: 'status', name: 'status'},
              { data: 'shipping_status', name: 'shipping_status'},
              { data: 'so_qty_remaining', name: 'so_qty_remaining', "searchable": false},
              { data: 'added_by', name: 'u.first_name'},
          ]
      });
        @if(!empty($common_settings['enable_purchase_order']))
        $(document).ready( function(){
          //Purchase table
          purchase_order_table = $('#purchase_order_table').DataTable({
              processing: true,
              serverSide: true,
              aaSorting: [[1, 'desc']],
              scrollY: "75vh",
              scrollX:        true,
              scrollCollapse: true,
              ajax: {
                  url: '{{action("PurchaseOrderController@index")}}',
                  data: function(d) {
                      d.from_dashboard = true;
                  },
              },
              columns: [
                  { data: 'action', name: 'action', orderable: false, searchable: false },
                  { data: 'transaction_date', name: 'transaction_date' },
                  { data: 'ref_no', name: 'ref_no' },
                  { data: 'location_name', name: 'BS.name' },
                  { data: 'name', name: 'contacts.name' },
                  { data: 'status', name: 'transactions.status' },
                  { data: 'po_qty_remaining', name: 'po_qty_remaining', "searchable": false},
                  { data: 'added_by', name: 'u.first_name' }
              ]
          });
        })
        @endif
    </script>
@endsection

