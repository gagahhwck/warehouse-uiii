@extends('layouts/layoutMaster')

@section('title', 'Assets')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/dropzone/dropzone.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/dropzone/dropzone.js') }}"></script>
@endsection

@section('page-style')
    <style>
        .pdf-body {
            background-image: url('/assets/img/loading.gif');
            background-repeat: no-repeat;
            background-position: center;
        }
    </style>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row invoice-preview">
        <!-- Invoice -->
        <div class="col-xl-9 col-md-8 col-12 mb-md-0 mb-4">
            <div class="card invoice-preview-card">
            <div class="card-body">
                <div class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column p-sm-3 p-0">
                    <div class="mb-xl-0 mb-4">
                        <img class="img-fluid" style="max-width:250px" src="{{ asset('logo/logo-uiii.png') }}">
                    </div>
                    <div>
                        <div class="mb-2">
                            <span class="me-1">No Inventaris:</span>
                            <span class="fw-semibold">{{ $item->inventory_number }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-0" />
            <div class="card-body">
                <div class="row p-sm-3 p-0">
                <div class="col-xl-6 col-md-12 col-sm-5 col-12 mb-xl-0 mb-md-4 mb-sm-0 mb-4">
                    <h6 class="pb-2">Detail Barang:</h6>
                    <table>
                        <tbody>
                            <tr>
                                <td class="pe-3">Nama Barang</td>
                                <td>:</td>
                                <td>{{ $item->item_name ?? '-'}}</td>
                            </tr>
                            <tr>
                                <td class="pe-3">Nilai Perolehan</td>
                                <td>:</td>
                                <td>@IDR($item->acquisition_value ?? '-')</td>
                            </tr>
                            <tr>
                                <td class="pe-3">Tanggal Perolehan</td>
                                <td>:</td>
                                <td>{{ $item->acquisition_date ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-xl-6 col-md-12 col-sm-7 col-12">
                    <table>
                    <tbody>
                        <tr>
                            <td class="pe-3">Lokasi</td>
                            <td>:</td>
                            <td>{{ isset($item->location) ? $item->location->location_name : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="pe-3">Sub Lokasi</td>
                            <td>:</td>
                            <td>{{ isset($item->sub_location) ? $item->sub_location->name_sublocation : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="pe-3">Sumber Perolehan</td>
                            <td>:</td>
                            <td>{{ isset($item->source_income) ? $item->source_income->sources_name : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="pe-3">Tipe Barang</td>
                            <td>:</td>
                            <td>{{ isset($item->type_item) ? $item->type_item->type_name : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="pe-3">Detail Barang</td>
                            <td>:</td>
                            <td>{{ isset($item->item_detail) ? $item->item_detail->detail_name : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Gambar Barang</td>
                            <td>:</td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                @if ($item->image)
                                -
                                @endif
                                <img class="img-fluid" src="{{ $item->image }}">
                            </td>
                        </tr>
                        <tr>
                            <td>Dekrispi Tambahan</td>
                            <td>:</td>
                            <td>{!! $item->description ?? '-' !!}</td>
                        </tr>
                    </tbody>
                    </table>
                </div>
                </div>
            </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <span class="fw-semibold">Note:</span>
                            <span
                            >Apabila ada perubahan lokasi dll mohon untuk konfirmasi terlebih dahulu pengelolaan umum. Bisa kontak ke nomor berikut ke <a href="https://wa.me/6287773848998?text=Izin%20memindahkan%20barang%20{{ $item->item_name }}%20dengan%20nomor%20{{ $item->inventory_number }}">Fatimah</a></span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ganti no inventory -->
        {{-- <div class="col-xl-3 col-md-4 col-12 invoice-actions">
            <div class="card">
                <div class="card-body">
                    <a
                        class="btn btn-label-secondary d-grid w-100 mb-3"
                        target="_blank"
                        href="{{ route('inventory.edit', $item->inventory_number) }}">
                        Edit No Inventory
                    </a>
                </div>
            </div>
        </div> --}}
    </div>
</div>
@endsection