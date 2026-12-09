<script type="text/javascript">
$(document).ready(function() {
    if (
        typeof stock_adjustment_table !== 'undefined' &&
        $('#stock_adjustment_table').length &&
        stock_adjustment_table.settings()[0].aoColumns[0].data === 'action'
    ) {
        stock_adjustment_table.destroy();
        stock_adjustment_table = $('#stock_adjustment_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/stock-adjustments',
            columnDefs: [
                {
                    targets: 8,
                    orderable: false,
                    searchable: false,
                },
            ],
            aaSorting: [[0, 'desc']],
            columns: [
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'ref_no', name: 'ref_no' },
                { data: 'location_name', name: 'BL.name' },
                { data: 'adjustment_type', name: 'adjustment_type' },
                { data: 'final_total', name: 'final_total' },
                { data: 'total_amount_recovered', name: 'total_amount_recovered' },
                { data: 'additional_notes', name: 'additional_notes' },
                { data: 'added_by', name: 'u.first_name' },
                { data: 'action', name: 'action' },
            ],
            fnDrawCallback: function(oSettings) {
                __currency_convert_recursively($('#stock_adjustment_table'));
            },
        });
    }

    if ($('select#location_id').length && $('select#location_id').val()) {
        $('#search_product_for_srock_adjustment').removeAttr('disabled');
    }

    if ($('table#stock_adjustment_product_table tbody tr').length > 0 && typeof update_table_total === 'function') {
        update_table_total();
    }

    $('form#stock_adjustment_form').on('submit', function(e) {
        if ($('table#stock_adjustment_product_table tbody tr').length === 0) {
            e.preventDefault();
            toastr.warning("{{ __('stock_adjustment.no_products_added') }}");
            return false;
        }
    });

    $(document).ajaxError(function(event, jqxhr, settings) {
        if (settings && settings.type === 'DELETE' && settings.url && settings.url.indexOf('/stock-adjustments/') !== -1) {
            var msg = (jqxhr.responseJSON && jqxhr.responseJSON.msg)
                ? jqxhr.responseJSON.msg
                : "{{ __('messages.something_went_wrong') }}";
            toastr.error(msg);
        }
    });
});
</script>
