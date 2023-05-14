@extends('layouts/layoutMaster')

@section('title', 'Warehouse Management')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/app-invoice.css')}}" />
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            ajax_submit('#logistic', function(response) {
                if (response.success) {
                    location.reload();
                }
            });

            $('.show').click(function() {
                $(this).html(`<i class="fas fa-spinner fa-spin"></i>`);
                let button = $(this);
                $.get($(this).data("url"), function(response) {
                    $('#orderModal').modal('show');
                    $(button).html(`<i class="text-info fas fa-eye"></i>`);
                    $('#invoice_number').html(response.data.invoice_number)
                    $('#tanggal_pesan').html(response.data.created_at_frmtd)
                    $('#status').html(response.data.status_display)
                    $('#user_name').html(response.data.user.name);
                    $('#nrp').html(response.data.user.username);
                    $('#unit').html(response.data.user.employee ?  (response.data.user.employee.position ? response.data.user.employee.position.name : '-') : '-');
                    let item ='';
                    $.each(response.data.detail,function (key,value) {
                        item +=`<tr>`;
                            item +=`<td class="text-nowrap">${value.warehouse.product_name}</td>`;
                            item +=`<td class="text-nowrap">${value.warehouse.category.category_name}</td>`;
                            item +=`<td class="text-nowrap">${value.warehouse.type.type_name}</td>`;
                            item +=`<td class="text-nowrap">${value.quantity}</td>`;
                            item +=`<td class="text-nowrap">${value.warehouse.units.unit_name}</td>`;
                        item += `</tr>`;
                    });
                    $('#items').html(item);
                    $('#print').attr('href', baseUrl + '/order/' + response.data.invoice_number + '/pdf') 
                });
            });
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
                <h5>
                    Pesanan Masuk
                </h5>
            </div>
            <div>
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search"
                            value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <div class="table-responsive">
                <table class="table table-striped table-hover border-top">
                    <thead>
                        <tr>
                            <th>nomor faktur</th>
                            <th>Nama Pembuat</th>
                            <th>Unit Pembuat</th>
                            <th>Status</th>
                            <th>Tanggal Transaksi</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->invoice_number }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->user->employee->position->name ?? '-' }}</td>
                            <td>{!! $item->status_display !!}</td>
                            <td>{{ tgl(date('Y-m-d',strtotime($item->created_at))) }}</td>
                            <td>
                                <a class="btn show" href="#orderModal" data-url="{{ route('order.show', $item->invoice_number) }}" title="Show Invoice">
                                    <i class="text-info fas fa-eye"></i>
                                </a>
                                @if ($item->status == 0)
                                @permission('order-edit')
                                <form action="{{ route('order.update', $item->id) }}" method="post" id="logistic">
                                    @csrf
                                    @method('put')
                                    <button class="btn" type="submit" title="confirm status">
                                        <i class="text-success far fa-check-circle"></i>
                                    </button>
                                </form>
                                @endpermission
                                @endif
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Data Not Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer clearfix">
            @include('_partials.pagination', ['paginator' => $response])
        </div>
    </div>

@include('content.order.modal')

@endsection
