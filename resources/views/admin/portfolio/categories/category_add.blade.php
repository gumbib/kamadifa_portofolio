
@extends('layouts.app')

@section('PageTitle', __('messages.manage_portfolio_categories'))

@section('css')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{asset('backend/assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{asset('backend/assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
@endsection

@section('content')
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ __('messages.manage_portfolio_categories') }}</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <!-- Add Category Form -->
            <div class="col-md-4">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.add_new_category') }}</h3>
                    </div>
                    <div class="card-body">
                        <form id="portfolio_category_form" action="{{route('portfolio-category-create')}}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="category_name">{{ __('messages.category_name') }}</label>
                                <input name="category_name" type="text" id="category_name" class="form-control"
                                       placeholder="{{ __('messages.enter_category_name') }}">
                                <small style="color: #e20000" class="error" id="category_name-error"></small>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-plus mr-1"></i> {{ __('messages.add_category') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Category List -->
            <div class="col-md-8">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.portfolio_categories') }}</h3>
                    </div>
                    <div class="card-body">
                        @if(isset($categories) && count($categories) > 0)
                            <table id="categoryTable" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th style="width: 40px">#</th>
                                    <th>{{ __('messages.name') }}</th>
                                    <th style="width: 180px">{{ __('messages.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($categories as $key => $item)
                                    <tr class="row-id-{{$item->id}}" id="row-{{$item->id}}">
                                        <td>{{$loop->index + 1}}</td>
                                        <td>
                                            <span class="category-name-display" id="display-{{$item->id}}">{{$item->category_name}}</span>
                                            <input type="text" class="form-control category-name-edit d-none"
                                                   id="edit-input-{{$item->id}}" value="{{$item->category_name}}">
                                        </td>
                                        <td>
                                            <!-- Edit / Save buttons -->
                                            <button class="btn btn-sm btn-info edit-btn" data-id="{{$item->id}}" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-success save-btn d-none" data-id="{{$item->id}}" title="Save">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn btn-sm btn-secondary cancel-btn d-none" data-id="{{$item->id}}" title="Cancel">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <!-- Delete button -->
                                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{$item->id}}" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted">{{ __('messages.no_categories_yet') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('AjaxScript')
    <script src="https://code.jquery.com/jquery-3.6.1.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        $(document).ready(function(){

            // ── ADD CATEGORY ──
            $('#portfolio_category_form').on('submit', function(event){
                event.preventDefault();
                $('#portfolio_category_form *').filter(':input.is-invalid').each(function(){ this.classList.remove('is-invalid'); });
                $('#portfolio_category_form *').filter('.error').each(function(){ this.innerHTML = ''; });

                $.ajax({
                    url: "{{route('portfolio-category-create')}}",
                    method: 'POST',
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(response){
                        Swal.fire({ icon: 'success', title: response.msg, confirmButtonText: 'OK' })
                            .then(() => { location.reload(); });
                    },
                    error: function(response){
                        var res = $.parseJSON(response.responseText);
                        $.each(res.errors, function(key, err){
                            $('#' + key + '-error').text(err[0]);
                            $('#' + key).addClass('is-invalid');
                        });
                    }
                });
            });

            // ── INLINE EDIT ──
            $('.edit-btn').click(function(){
                var id = $(this).data('id');
                $('#display-' + id).addClass('d-none');
                $('#edit-input-' + id).removeClass('d-none');
                $(this).addClass('d-none');
                $('#row-' + id + ' .save-btn').removeClass('d-none');
                $('#row-' + id + ' .cancel-btn').removeClass('d-none');
            });

            $('.cancel-btn').click(function(){
                var id = $(this).data('id');
                $('#edit-input-' + id).addClass('d-none').val($('#display-' + id).text());
                $('#display-' + id).removeClass('d-none');
                $(this).addClass('d-none');
                $('#row-' + id + ' .save-btn').addClass('d-none');
                $('#row-' + id + ' .edit-btn').removeClass('d-none');
            });

            $('.save-btn').click(function(){
                var id = $(this).data('id');
                var newName = $('#edit-input-' + id).val();

                $.ajax({
                    type: 'POST',
                    url: '{{route("portfolio-category-update")}}',
                    data: { '_token': '{{csrf_token()}}', 'id': id, 'category_name': newName },
                    success: function(response){
                        Swal.fire({ icon: 'success', title: response.msg })
                            .then(() => { location.reload(); });
                    },
                    error: function(response){
                        var res = $.parseJSON(response.responseText);
                        var msg = res.errors ? Object.values(res.errors).flat().join('\n') : res.message;
                        Swal.fire({ icon: 'error', title: 'Error', text: msg });
                    }
                });
            });

            // ── DELETE ──
            $('.delete-btn').click(function(){
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This category will be permanently deleted.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'POST',
                            url: '{{route("portfolio-category-remove")}}',
                            data: { '_token': '{{csrf_token()}}', 'id': id },
                            success: function(response){
                                Swal.fire({ icon: 'success', title: response.msg })
                                    .then(() => { $('.row-id-' + id).remove(); });
                            },
                            error: function(response){
                                var res = $.parseJSON(response.responseText);
                                Swal.fire({ icon: 'error', title: 'Cannot Delete', text: res.msg });
                            }
                        });
                    }
                });
            });

        });
    </script>
@endsection

@section('js')
    <!-- DataTables -->
    <script src="{{asset('backend/assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('backend/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('backend/assets/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('backend/assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
    <script>
        $(function () {
            $("#categoryTable").DataTable({
                "responsive": true, "lengthChange": false, "autoWidth": false, "paging": false
            });
        });
    </script>
@endsection
