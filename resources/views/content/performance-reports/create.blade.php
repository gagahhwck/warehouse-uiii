@extends('layouts/layoutMaster')

@section('title', 'Daily Performance - Create')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('content')
<form action="{{ route('performance-reports.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Daily Performance - Create
                </h5>
            </div>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="date">Date</label>
                <input type="date" class="form-control " id="date" name="date">
                <div class="invalid-feedback"></div>
            </div>
        </div>
        <div class="card-footer text-end">
            <a class="btn btn-outline-dark" href="{{ route('performance-reports.index') }}">Back</a>
            <button type="submit" class="btn btn-primary">Next</button>
        </div>
    </form>
</div>
@endsection

@section('page-script')
<script>
    $(document).ready(function() {
        ajax_submit('form', function (response) {
            if (response.success) {
                location.href = baseUrl + '/performance-reports/' + response.data.id + '/edit';
            }
        });
    });
</script>
@endsection
