<script type="text/javascript">
    base_path = "{{url('/')}}";
    //used for push notification
    APP = {};
    APP.PUSHER_APP_KEY = '{{config('broadcasting.connections.pusher.key')}}';
    APP.PUSHER_APP_CLUSTER = '{{config('broadcasting.connections.pusher.options.cluster')}}';
    APP.INVOICE_SCHEME_SEPARATOR = '{{config('constants.invoice_scheme_separator')}}';
    //variable from app service provider
    APP.PUSHER_ENABLED = '{{$__is_pusher_enabled}}';
    @auth
        @php
            $user = Auth::user();
        @endphp
        APP.USER_ID = "{{$user->id}}";
    @else
        APP.USER_ID = '';
    @endauth
</script>

<!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js?v=$asset_v"></script>
<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js?v=$asset_v"></script>
<![endif]-->
<script src="{{ asset('js/vendor.js?v=' . $asset_v) }}"></script>

@if(file_exists(public_path('js/lang/' . session()->get('user.language', config('app.locale')) . '.js')))
    <script src="{{ asset('js/lang/' . session()->get('user.language', config('app.locale') ) . '.js?v=' . $asset_v) }}"></script>
@else
    <script src="{{ asset('js/lang/en.js?v=' . $asset_v) }}"></script>
@endif
@php
    $business_date_format = session('business.date_format', config('constants.default_date_format'));
    $datepicker_date_format = str_replace('d', 'dd', $business_date_format);
    $datepicker_date_format = str_replace('m', 'mm', $datepicker_date_format);
    $datepicker_date_format = str_replace('Y', 'yyyy', $datepicker_date_format);

    $moment_date_format = str_replace('d', 'DD', $business_date_format);
    $moment_date_format = str_replace('m', 'MM', $moment_date_format);
    $moment_date_format = str_replace('Y', 'YYYY', $moment_date_format);

    $business_time_format = session('business.time_format');
    $moment_time_format = 'HH:mm';
    if($business_time_format == 12){
        $moment_time_format = 'hh:mm A';
    }

    $common_settings = !empty(session('business.common_settings')) ? session('business.common_settings') : [];

    $default_datatable_page_entries = !empty($common_settings['default_datatable_page_entries']) ? $common_settings['default_datatable_page_entries'] : 25;
@endphp

<script>
    moment.tz.setDefault('{{ Session::get("business.time_zone") }}');
    $(document).ready(function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        @if(config('app.debug') == false)
            $.fn.dataTable.ext.errMode = 'throw';
        @endif
    });
    
    var financial_year = {
        start: moment('{{ Session::get("financial_year.start") }}'),
        end: moment('{{ Session::get("financial_year.end") }}'),
    }
    @if(file_exists(public_path('AdminLTE/plugins/select2/lang/' . session()->get('user.language', config('app.locale')) . '.js')))
    //Default setting for select2
    $.fn.select2.defaults.set("language", "{{session()->get('user.language', config('app.locale'))}}");
    @endif

    var datepicker_date_format = "{{$datepicker_date_format}}";
    var moment_date_format = "{{$moment_date_format}}";
    var moment_time_format = "{{$moment_time_format}}";

    var app_locale = "{{session()->get('user.language', config('app.locale'))}}";

    var non_utf8_languages = [
        @foreach(config('constants.non_utf8_languages') as $const)
        "{{$const}}",
        @endforeach
    ];

    var __default_datatable_page_entries = "{{$default_datatable_page_entries}}";

    var __new_notification_count_interval = "{{config('constants.new_notification_count_interval', 60)}}000";
</script>

@if(file_exists(public_path('js/lang/' . session()->get('user.language', config('app.locale')) . '.js')))
    <script src="{{ asset('js/lang/' . session()->get('user.language', config('app.locale') ) . '.js?v=' . $asset_v) }}"></script>
@else
    <script src="{{ asset('js/lang/en.js?v=' . $asset_v) }}"></script>
@endif

<script src="{{ asset('js/functions.js?v=' . $asset_v) }}"></script>
<script src="{{ asset('js/common.js?v=' . $asset_v) }}"></script>
<script src="{{ asset('js/app.js?v=' . $asset_v) }}"></script>
<script src="{{ asset('js/help-tour.js?v=' . $asset_v) }}"></script>
<script src="{{ asset('js/documents_and_note.js?v=' . $asset_v) }}"></script>

<!-- TODO -->
@if(file_exists(public_path('AdminLTE/plugins/select2/lang/' . session()->get('user.language', config('app.locale')) . '.js')))
    <script src="{{ asset('AdminLTE/plugins/select2/lang/' . session()->get('user.language', config('app.locale') ) . '.js?v=' . $asset_v) }}"></script>
@endif
@php
    $validation_lang_file = 'messages_' . session()->get('user.language', config('app.locale') ) . '.js';
@endphp
@if(file_exists(public_path() . '/js/jquery-validation-1.16.0/src/localization/' . $validation_lang_file))
    <script src="{{ asset('js/jquery-validation-1.16.0/src/localization/' . $validation_lang_file . '?v=' . $asset_v) }}"></script>
@endif

@if(!empty($__system_settings['additional_js']))
    {!! $__system_settings['additional_js'] !!}
@endif
@yield('javascript')

@if(Module::has('Essentials'))
  @includeIf('essentials::layouts.partials.footer_part')
@endif

<script type="text/javascript">
    $(document).ready( function(){
        var locale = "{{session()->get('user.language', config('app.locale'))}}";
        var isRTL = @if(in_array(session()->get('user.language', config('app.locale')), config('constants.langs_rtl'))) true; @else false; @endif

        $('#calendar').fullCalendar('option', {
            locale: locale,
            isRTL: isRTL
        });

        function wrapDataTableInScroll($table) {
            if (!$table || !$table.length) return;
            var $wrapper = $table.closest('.dataTables_wrapper');
            if ($wrapper.length && $table.parent().is('.dataTables_wrapper')) {
                $table.wrap('<div class="pos-dt-scroll-wrap"></div>');
                $table.closest('.table-responsive').addClass('pos-dt-has-scroll');
            }
        }

        $(document).on('init.dt', function(e, settings) {
            if (settings && settings.nTable) {
                wrapDataTableInScroll($(settings.nTable));
            }
        });

        $('table.dataTable').each(function() {
            wrapDataTableInScroll($(this));
        });

        function positionTableDropdown($btnGroup) {
            var $toggle = $btnGroup.find('> .dropdown-toggle');
            var $menu = $btnGroup.find('> .dropdown-menu');
            if (!$toggle.length || !$menu.length) return;

            var rect = $toggle[0].getBoundingClientRect();
            $menu.css({
                position: 'fixed',
                zIndex: 9999,
                left: '0px',
                top: '0px',
                right: 'auto',
                bottom: 'auto',
                margin: '0'
            });

            var menuW = $menu.outerWidth() || 190;
            var menuH = $menu.outerHeight() || 220;
            var winW = window.innerWidth;
            var winH = window.innerHeight;

            var top = (rect.bottom + 6 + menuH > winH && rect.top - 6 - menuH > 8)
                ? (rect.top - menuH - 6)
                : (rect.bottom + 6);
            var left = $menu.hasClass('dropdown-menu-right')
                ? (rect.right - menuW)
                : rect.left;
            left = Math.max(8, Math.min(left, winW - menuW - 8));

            $menu.css({
                top: top + 'px',
                left: left + 'px'
            });
        }

        function closeOpenTableDropdowns() {
            $('table .btn-group.open, .pos-dt-scroll-wrap .btn-group.open, .dataTables_scrollBody .btn-group.open, .table-responsive .btn-group.open').each(function() {
                $(this).removeClass('open');
                $(this).find('> .dropdown-toggle').attr('aria-expanded', 'false');
                $(this).find('> .dropdown-menu').css({
                    position: '',
                    top: '',
                    left: '',
                    right: '',
                    bottom: '',
                    zIndex: '',
                    margin: ''
                });
            });
        }

        var tableDropdownSelector = 'table .btn-group, table .dropdown, .table-responsive .btn-group, .pos-dt-scroll-wrap .btn-group, .dataTables_scrollBody .btn-group';

        $(document).on('shown.bs.dropdown', tableDropdownSelector, function() {
            positionTableDropdown($(this));
        });

        $(document).on('hide.bs.dropdown', tableDropdownSelector, function() {
            $(this).find('> .dropdown-menu').css({
                position: '',
                top: '',
                left: '',
                right: '',
                bottom: '',
                zIndex: '',
                margin: ''
            });
        });

        $(window).on('resize', closeOpenTableDropdowns);
        document.addEventListener('scroll', function(e) {
            if (e && e.target && $(e.target).closest('.dropdown-menu').length) return;
            closeOpenTableDropdowns();
        }, true);
    });
</script>