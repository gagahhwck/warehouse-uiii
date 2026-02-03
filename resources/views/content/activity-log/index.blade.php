@extends('layouts/layoutMaster')

@section('title', 'Activity Logs')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-style')
<style>
    #jsonModalContent pre {
        background-color: #f5f5f5;
        padding: 15px;
        border-radius: 5px;
        border: 1px solid #ddd;
        font-size: 12px;
        line-height: 1.5;
        color: #333;
        white-space: pre-wrap;
        word-wrap: break-word;
    }
</style>
@endsection

@section('page-script')
<script>
    let logsTable;

    $(document).ready(function() {
        logsTable = $('#logsTable').DataTable({
            processing: false,
            serverSide: true,
            ajax: {
                url: "{{ config('api.lms') }}" + '/logistic-activity-log',
                type: 'GET',
                data: function(d) {
                    d.include = 'user.mapping_employee_user.employee.position_history.position,reference';
                },
                beforeSend: function() {
                    showLoading();
                },
                complete: function() {
                    hideLoading();
                },
                error: function(xhr, error, thrown) {
                    hideLoading();
                    console.error('Error loading data:', error);
                    toastr.error('{{ lang("Failed to load data") }}');
                }
            },
            columns: [
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { 
                    data: 'user.name',
                    name: 'username',
                    render: function(data, type, row) {
                        const name = row.user?.name || row.username || '-';
                        const username = row.username || '-';
                        const employeeName = row.user?.mapping_employee_user?.employee?.fullname;
                        const position = row.user?.mapping_employee_user?.employee?.position_history?.position?.detail_name || '';
                        
                        if (employeeName) {
                            return `<div><strong>${employeeName}</strong><br><small class="text-muted">${position}</small></div>`;
                        }
                        return `<div><strong>${name}</strong><br><small class="text-muted">${position}</small></div>`;
                    }
                },
                { 
                    data: 'action',
                    render: function(data) {
                        const badges = {
                            'create': 'bg-success',
                            'update': 'bg-warning',
                            'delete': 'bg-danger',
                            'approve': 'bg-info',
                            'reject': 'bg-danger'
                        };
                        const badgeClass = badges[data] || 'bg-secondary';
                        return `<span class="badge ${badgeClass}">${data.toUpperCase()}</span>`;
                    }
                },
                { 
                    data: 'module',
                    render: function(data) {
                        return `<span class="badge bg-label-primary">${data.replace(/_/g, ' ').toUpperCase()}</span>`;
                    }
                },
                { 
                    data: 'description',
                    render: function(data) {
                        if (!data) return '-';
                        if (data.length > 100) {
                            return data.substring(0, 100) + '...';
                        }
                        return data;
                    }
                },
                {
                    data: 'reference',
                    orderable: false,
                    render: function(data, type, row) {
                        if (!data) return '-';
                        
                        if (row.module === 'checkout' && data.invoice_number) {
                            return `<div>
                                <strong>${data.invoice_number}</strong><br>
                                <small>${data.status_display || ''}</small>
                            </div>`;
                        }
                        
                        if (row.module === 'warehouse_asset' && data.product_name) {
                            return `<div>
                                <strong>${data.product_name}</strong><br>
                                <small class="text-muted">${data.no_inventory || '-'}</small>
                            </div>`;
                        }
                        
                        return '-';
                    }
                },
                {
                    data: 'old_values',
                    orderable: false,
                    render: function(data) {
                        if (!data) return '-';
                        return `<button class="btn btn-sm btn-outline-info view-json" data-json='${JSON.stringify(data)}'>
                            <i class="bx bx-show"></i> View
                        </button>`;
                    }
                },
                {
                    data: 'new_values',
                    orderable: false,
                    render: function(data) {
                        if (!data) return '-';
                        return `<button class="btn btn-sm btn-outline-success view-json" data-json='${JSON.stringify(data)}'>
                            <i class="bx bx-show"></i> View
                        </button>`;
                    }
                },
                { 
                    data: 'ip_address',
                    render: function(data) {
                        return data || '-';
                    }
                },
                { 
                    data: 'created_at',
                    render: function(data) {
                        return data ? moment(data).format('DD MMM YYYY HH:mm') : '-';
                    }
                },
            ],
            order: [[9, 'desc']],
            searchDelay: 500,
            language: {
                processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
                emptyTable: "{{ lang('No data available') }}",
                zeroRecords: "{{ lang('No matching records found') }}"
            }
        });

        // View JSON modal
        $(document).on('click', '.view-json', function() {
            const jsonData = $(this).data('json');
            const jsonString = JSON.stringify(jsonData, null, 2);
            
            $('#jsonModalContent').html(`<pre>${jsonString}</pre>`);
            $('#jsonModal').modal('show');
        });
    });
</script>
@endsection 

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <h5>
                {{ lang('Activity Logs') }}
            </h5>
        </div>
        <div class="card-body">
            <div class="card-datatable table-responsive">
                <table class="table table-bordered" id="logsTable">
                    <thead class="table-maritime">
                        <tr>
                            <th>No</th>
                            <th>{{ lang('User') }}</th>
                            <th>{{ lang('Action') }}</th>
                            <th>{{ lang('Module') }}</th>
                            <th>{{ lang('Description') }}</th>
                            <th>{{ lang('Reference') }}</th>
                            <th>{{ lang('Old Values') }}</th>
                            <th>{{ lang('New Values') }}</th>
                            <th>{{ lang('IP Address') }}</th>
                            <th>{{ lang('Date') }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal untuk menampilkan JSON Detail -->
    <div class="modal fade" id="jsonModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ lang('Data Details') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="jsonModalContent" style="max-height: 500px; overflow-y: auto;">
                        <!-- JSON content will be inserted here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection
