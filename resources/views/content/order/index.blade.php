@extends('layouts/layoutMaster')

@section('title', 'Warehouse Management')

@section('vendor-style')

@endsection

@section('vendor-script')

@endsection

@section('page-style')

@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            ajax_submit('#logistic', function(response) {
                if (response.success) {
                    location.reload();
                }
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
                            <td>{{ $item->user->employee->position->name }}</td>
                            <td>{!! $item->status_display !!}</td>
                            <td>{{ tgl(date('Y-m-d',strtotime($item->created_at))) }}</td>
                            <td>
                                <button
                                    type="button" class="btn edit"
                                    data-id="{{ $item->id }}"
                                    data-name="{{ $item->user->name }}"
                                    data-code="{{ $item->invoice_number }}" 
                                    data-bs-toggle="modal" data-bs-target="#locationModal" title="Show Invoice">
                                    <i class="text-info fas fa-eye"></i>
                                </button>
                                {{-- @permission('location-edit') --}}
                                <form action="{{ route('order.update', $item->id) }}" method="post" id="logistic">
                                    @csrf
                                    @method('put')
                                    <button class="btn" type="submit" title="confirm status">
                                        <i class="text-success far fa-check-circle"></i>
                                    </button>
                                </form>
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
@endsection
