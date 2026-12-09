@php
    $is_edit = !empty($stock_adjustment);
    $existing_products = $products ?? [];
    $selected_location_id = old('location_id', $is_edit ? $stock_adjustment->location_id : null);
    $ref_no_val = old('ref_no', $is_edit ? $stock_adjustment->ref_no : null);
    $time_fmt = session('business.time_format') == 24 ? 'H:i' : 'h:i A';
    $date_fmt = (session('business.date_format') ?: 'm/d/Y') . ' ' . $time_fmt;
    $raw_date = $is_edit ? $stock_adjustment->transaction_date : 'now';
    $date_val = old('transaction_date', \Carbon::createFromTimestamp(strtotime($raw_date))->format($date_fmt));
    $type_val = old('adjustment_type', $is_edit ? $stock_adjustment->adjustment_type : null);
    $dec_sep = session('currency')['decimal_separator'] ?? '.';
    $th_sep = session('currency')['thousand_separator'] ?? ',';
    $recovered_val = old(
        'total_amount_recovered',
        $is_edit ? number_format((float)$stock_adjustment->total_amount_recovered, config('constants.currency_precision', 2), $dec_sep, $th_sep) : 0
    );
    $notes_val = old('additional_notes', $is_edit ? $stock_adjustment->additional_notes : null);
    $final_total_val = $is_edit ? (float)$stock_adjustment->final_total : 0;
@endphp

<div class="box box-solid">
    <div class="box-body">
        <div class="row">
            <div class="col-sm-3">
                <div class="form-group">
                    {!! Form::label('location_id', __('purchase.business_location').':*') !!}
                    {!! Form::select('location_id', $business_locations, $selected_location_id, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'required', 'id' => 'location_id']); !!}
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    {!! Form::label('ref_no', __('purchase.ref_no').':') !!}
                    {!! Form::text('ref_no', $ref_no_val, ['class' => 'form-control']); !!}
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    {!! Form::label('transaction_date', __('messages.date') . ':*') !!}
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </span>
                        {!! Form::text('transaction_date', $date_val, ['class' => 'form-control', 'readonly', 'required']); !!}
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    {!! Form::label('adjustment_type', __('stock_adjustment.adjustment_type') . ':*') !!} @show_tooltip(__('tooltip.adjustment_type'))
                    {!! Form::select('adjustment_type', [ 'normal' => __('stock_adjustment.normal'), 'abnormal' => __('stock_adjustment.abnormal')], $type_val, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'required']); !!}
                </div>
            </div>
        </div>
    </div>
</div> <!--box end-->

<div class="box box-solid">
    <div class="box-header">
        <i class="fas fa-boxes"></i>
        <h3 class="box-title">{{ __('stock_adjustment.search_products') }}</h3>
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2">
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="fa fa-search"></i>
                        </span>
                        {!! Form::text('search_product', null, [
                            'class' => 'form-control',
                            'id' => 'search_product_for_srock_adjustment',
                            'placeholder' => __('stock_adjustment.search_product'),
                            'disabled' => empty($selected_location_id),
                        ]); !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-10 col-sm-offset-1">
                <input type="hidden" id="product_row_index" value="{{ count($existing_products) }}">
                <input type="hidden" id="total_amount" name="final_total" value="{{ $final_total_val }}">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-condensed" id="stock_adjustment_product_table">
                        <thead>
                            <tr>
                                <th class="col-sm-4 text-center">@lang('sale.product')</th>
                                <th class="col-sm-2 text-center">@lang('sale.qty')</th>
                                <th class="col-sm-2 text-center">@lang('sale.unit_price')</th>
                                <th class="col-sm-2 text-center">@lang('sale.subtotal')</th>
                                <th class="col-sm-2 text-center"><i class="fa fa-trash" aria-hidden="true"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($existing_products as $product)
                                @include('stock_adjustment.partials.product_table_row', ['product' => $product, 'row_index' => $loop->index])
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="text-center">
                                <td colspan="3"></td>
                                <td>
                                    <div class="pull-right">
                                        <b>@lang('stock_adjustment.total_amount'):</b>
                                        <span id="total_adjustment">{{ @num_format($final_total_val) }}</span>
                                    </div>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> <!--box end-->

<div class="box box-solid">
    <div class="box-body">
        <div class="row">
            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('total_amount_recovered', __('stock_adjustment.total_amount_recovered') . ':') !!} @show_tooltip(__('tooltip.total_amount_recovered'))
                    {!! Form::text('total_amount_recovered', $recovered_val, ['class' => 'form-control input_number', 'placeholder' => __('stock_adjustment.total_amount_recovered')]); !!}
                </div>
            </div>
            <div class="col-sm-8">
                <div class="form-group">
                    {!! Form::label('additional_notes', __('stock_adjustment.reason_for_stock_adjustment') . ':') !!}
                    {!! Form::textarea('additional_notes', $notes_val, ['class' => 'form-control', 'placeholder' => __('stock_adjustment.reason_for_stock_adjustment'), 'rows' => 3]); !!}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary pos-submit-primary pull-right">
                    {{ $is_edit ? __('messages.update') : __('messages.save') }}
                </button>
            </div>
        </div>
    </div>
</div> <!--box end-->
