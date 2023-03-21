@extends('layouts/layoutMaster')

@section('title', 'Warehouse Management')

@section('vendor-style')

@endsection

@section('vendor-script')

@endsection

@section('page-style')

@endsection

@section('page-script')
    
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
                            <th>Jumlah item</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                        <tr>
                            <td>{{ $item->invoice_number }}</td>
                            <td>{{ $item->user_id }}</td>
                            <td>{{ $item->position_id }}</td>
                            <td></td>
                            <td>{{ $item->quantity }}</td>
                            <td></td>
                            <td>
                                <a class="mb-1 btn btn-icon" title="QR Code" target="_blank"
                                    href="{{ route('order.print', $item->inventory_number) }}">
                                    <i class="text-primary fas fa-qrcode"></i>
                                </a>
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
