@extends('layouts.app')
@section('title', __( 'user.users' ))

@push('css')
    @include('layouts.partials.modern-page-css')
@endpush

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
                <i class="fas fa-users-cog"></i> Team &amp; Access
            </span>
            <h1 class="pos-hero-title">@lang( 'user.users' )</h1>
            <p class="pos-hero-subtitle">@lang( 'user.manage_users' )</p>
        </div>
        @can('user.create')
            <div class="pos-hero-controls">
                <a class="btn pos-hero-btn pos-hero-btn-primary" href="{{action('ManageUserController@create')}}">
                    <i class="fas fa-user-plus"></i> @lang( 'messages.add' )
                </a>
            </div>
        @endcan
    </div>
</section>

<!-- Main content -->
<section class="content pos-page-content">
    @component('components.widget', ['class' => 'box-primary', 'icon' => '<i class="fas fa-users"></i>', 'title' => __( 'user.all_users' )])
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="users_table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>@lang( 'business.username' )</th>
                            <th>@lang( 'user.name' )</th>
                            <th>@lang( 'user.role' )</th>
                            <th>@lang( 'business.email' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade user_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->
@stop
@section('javascript')
<script type="text/javascript">
    //Roles table
    $(document).ready( function(){
        var users_table = $('#users_table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '/users',
                    columnDefs: [ {
                        "targets": [4],
                        "orderable": false,
                        "searchable": false
                    } ],
                    "columns":[
                        {"data":"username"},
                        {"data":"full_name"},
                        {"data":"role"},
                        {"data":"email"},
                        {"data":"action"}
                    ]
                });
        $(document).on('click', 'button.delete_user_button', function(){
            swal({
              title: LANG.sure,
              text: LANG.confirm_delete_user,
              icon: "warning",
              buttons: true,
              dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    var href = $(this).data('href');
                    var data = $(this).serialize();
                    $.ajax({
                        method: "DELETE",
                        url: href,
                        dataType: "json",
                        data: data,
                        success: function(result){
                            if(result.success == true){
                                toastr.success(result.msg);
                                users_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                }
             });
        });
        
    });
    
    
</script>
@endsection
