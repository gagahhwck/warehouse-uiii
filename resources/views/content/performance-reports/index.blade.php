@extends('layouts/layoutMaster')

@section('title', 'Daily Performance')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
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

@section('page-script')
    <script>
        $(document).ready(function() {
            $('#pdfModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget)
                var url = button.data('url')
                var modal = $(this)
                modal.find('#embed-pdf').attr('src', url)
            });
            $("#pdfModal").on('hidden.bs.modal', function() {
                $("#embed-pdf").attr('src', '');
            });
            $(".remove").click(function(event) {
                event.preventDefault();
                let text = $(this).html();
                let btn = $(this);
                Swal.fire({
                    title: "Are you sure delete?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((confirm) => {
                    if (confirm) {
                        $.ajax({
                            url: baseUrl + '/performance-reports/' + btn.data('id'),
                            type: 'DELETE',
                            data: {
                                _token: csrfToken
                            },
                            beforeSend: function() {
                                btn.html('<i class="fas fa-spinner fa-spin"></i>');
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    btn.closest('tr').remove();
                                } else {
                                    toastr.error(response.message);
                                }
                            },
                            error: function(xhr, status, error) {
                                toastr.error(xhr.message);
                            },
                            complete: function() {
                                btn.html(text);
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Daily Performance
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search"
                            value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @permission('performance-report-create')
                                <a class="btn btn-primary" href="{{ route('performance-reports.create') }}">
                                    <i class="fas fa-plus"></i>
                                </a>
                            @endpermission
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
                            @if (!hasRole('Staff'))
                                <th>Employee</th>
                            @endif
                            <th>Date</th>
                            <th>Activity</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Action</ths>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                                @if (!hasRole('Staff'))
                                    <td>{{ isset($item->created_by) ? $item->created_by->name : '' }}</td>
                                @endif
                                <td>{{ hari(date('N', strtotime($item->date))) }}, {{ tgl($item->date) }}</td>
                                <td>
                                    <ul class="pl-4">
                                        @foreach ($item->activities as $activity)
                                            <li>{{ $activity->activity }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>{!! $item->display_status !!}</td>
                                <td>{{ tgl(date('Y-m-d', strtotime($item->created_at))) . ' - ' . date('H:i', strtotime($item->created_at)) }}
                                </td>
                                <td>{{ tgl(date('Y-m-d', strtotime($item->updated_at))) . ' - ' . date('H:i', strtotime($item->updated_at)) }}
                                </td>
                                <td>
                                    <a class="mb-1 btn btn-icon" title="Detail"
                                        href="{{ route('performance-reports.show', $item->id) }}"><i
                                            class="text-primary fas fa-eye"></i></a>

                                    <a class="mb-1 btn btn-icon" title="Display PDF" data-fancybox="pdf"
                                        href="{{ url('storage/performance-reports/Laporan Kinerja - ' . $item->created_by->username . ' - ' . $item->created_by->name . ' - ' . $item->date . '.pdf') }}">
                                        <i class="text-info fas fa-file-pdf"></i>
                                    </a>

                                    @permission('performance-report-edit')
                                        @if ((hasRole('Staff') || $item->created_by->id == session('user')->id) && $item->status == 0)
                                            <a class="mb-1 btn btn-icon" title="Edit"
                                                href="{{ route('performance-reports.edit', $item->id) }}"><i
                                                    class="text-warning fas fa-pen"></i></a>
                                        @endif

                                        @role('Pimpinan')
                                            <a class="mb-1 btn btn-icon" title="Edit"
                                                href="{{ route('performance-reports.edit', $item->id) }}"><i
                                                    class="text-warning fas fa-pen"></i></a>
                                        @endrole
                                    @endpermission

                                    @permission('performance-report-delete')
                                        @if ($item->status == 0)
                                            <button type="button" class="mb-1 btn btn-icon remove" title="Delete"
                                                data-id="{{ $item->id }}">
                                                <i class="text-danger fas fa-trash"></i>
                                            </button>
                                        @endif
                                    @endpermission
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

    <div class="modal fade" id="pdfModal" aria-labelledby="pdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfModalLabel">Daily Performance Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="pdf-body">
                        <iframe id="embed-pdf" src="" frameborder="0" width="100%" height="450px"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
