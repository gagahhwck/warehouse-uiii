@extends('layouts/layoutMaster')

@section('title', 'Document History')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    sort_table();
  })
</script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
              <h5>
                  Document History
              </h5>
            </div>
            <div>
              <label class="form-label">Export</label>
              <div class="input-group">
                <a class="btn btn-secondary" href="{{ route('document-history.export') }}" target="_blank">Excel</a>
                <a class="btn btn-secondary" href="{{ route('document-history.print') }}" target="_blank">PDF</a>
                <a class="btn btn-secondary" href="{{ route('document-history.word') }}" target="_blank">Word</a>
              </div>
            </div>
        </div>
        <div class="card-body table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th><a class="th-link" href="#" data-sort="created_at">Checkout Date</a></th>
                <th><a class="th-link" href="#" data-sort="">No. Invoice</a></th>
                <th><a class="th-link" href="#" data-sort="">Name</a></th>
                <th><a class="th-link" href="#" data-sort="">Unit</a></th>
                <th><a class="th-link" href="#" data-sort="">Item Name</a></th>
                <th><a class="th-link" href="#" data-sort="">Total Item</a></th>
                <th><a class="th-link" href="#" data-sort="">Description</a></th>
                <th><a class="th-link" href="#" data-sort="">Note</a></th>
              </tr>
            </thead>
            <tbody>
              @foreach ($response->data as $item)
              <tr>
                <td>{{ date('d M Y', strtotime($item->created_at)) }}</td>
                <td>{{ $item->invoice->invoice_number ?? '' }}</td>
                <td>{{ $item->invoice->user->name ?? '' }}</td>
                <td>{{ $item->invoice->user->mapping_employee_user->employee->position_history->position->detail_name ?? '-' }}</td>
                <td>{{ $item->warehouse->product_name ?? '' }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->invoice->reason ?? '' }}</td>
                <td></td>
              </tr>
              @endforeach
            </tbody>
          </table>
          <div class="card-footer">
            @include('_partials.pagination', ['paginator' => $response])
          </div>
        </div>
    </div>

@endsection
