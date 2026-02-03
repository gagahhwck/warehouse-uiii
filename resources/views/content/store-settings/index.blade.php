@extends('layouts/layoutMaster')
@section('title', 'Store Settings')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    $('#personInCharge').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.gw') }}" + '/users?work_location=KANTOR LAYANAN UMUM',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.username,
              text: item.name,
          }
        })
    }));

    $('#modeStore').change(function(){
      if($(this).val() === 'manual'){
        $('#modeSettings').addClass('col-md-6').removeClass('col-md-12');
        $('#manualSettings').removeClass('d-none');
      } else {
        $('#modeSettings').addClass('col-md-12').removeClass('col-md-6');
        $('#manualSettings').addClass('d-none');
      }
    });

    $('#formSettings').submit(function(e){
      e.preventDefault();
      showLoading();
      let formData = new FormData(this);
      $.ajax({
        url: "{{ config('api.lms') }}"  + '/warehouse-setting',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          hideLoading();
          toastr.success(response.message, '{{ lang("Success") }}');
          location.reload();
        },
        error: function(xhr) {
          hideLoading();
          handleErrorResponse(xhr);
          toastr.error('{{ lang("There was an error processing your request") }}', '{{ lang("Error") }}');
        }
      });
    });
  });
</script>
@endsection

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">{{ lang('Store Settings') }}</h5>
    <form id="formSettings" method="POST">
      @csrf
      <div class="row">
        <div class="col-md-12 mb-3" id="modeSettings">
          <label class="form-label">{{ lang('Mode') }}</label>
          <select name="mode" id="modeStore" class="form-control">
            <option value="auto" {{ $data->mode === 'auto' ? 'selected' : '' }}>{{ lang('Auto') }}</option>
            <option value="manual" {{ $data->mode === 'manual' ? 'selected' : '' }}>{{ lang('Manual') }}</option>
          </select>
          <span class="invalid-feedback"></span>
        </div>
        <div class="col-md-6 mb-3 {{ $data->mode === 'manual' ? '' : 'd-none' }}" id="manualSettings">
          <label class="form-label">{{ lang('Manual Status') }}</label>
          <select name="manual_status" id="manualStatus" class="form-control">
            <option value="open" {{ $data->manual_status === 'open' ? 'selected' : '' }}>{{ lang('Open') }}</option>
            <option value="closed" {{ $data->manual_status === 'closed' ? 'selected' : '' }}>{{ lang('Closed') }}</option>
          </select>
          <span class="invalid-feedback"></span>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">{{ lang('Open Time') }}</label>
          <input type="time" class="form-control" id="openTime" name="open_time" value="{{ $data->open_time }}"`>
          <span class="invalid-feedback"></span>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">{{ lang('Close Time') }}</label>
          <input type="time" class="form-control" id="closeTime" name="close_time" value="{{ $data->close_time }}">
          <span class="invalid-feedback"></span>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">{{ lang('Person In Charge') }}</label>
          <select class="form-control" name="person_in_charge" id="personInCharge">
            @if ($data->person_in_charge)
              <option value="{{ $data->person_in_charge->username }}" selected>{{ $data->person_in_charge->name }}</option>
            @endif
          </select>
          <span class="invalid-feedback"></span>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">{{ lang('Contact') }}</label>
          <input type="number" class="form-control" id="phone" name="phone" placeholder="{{ lang('Enter Contact') }}" value="{{ $data->phone }}">
          <span class="invalid-feedback"></span>
        </div>
        <div class="col-md-12 mb-3">
          <label class="form-label">{{ lang('Description') }}</label>
          <textarea class="form-control" name="description" id="description" rows="10" placeholder="{{ lang('Enter Description') }}">{{ $data->description }}</textarea>
          <span class="invalid-feedback"></span>
        </div>
      </div>
      <div class="mt-3 text-end">
        <button type="submit" class="btn btn-primary">{{ lang('Save Changes') }}</button>
      </div>
    </form>
  </div>
</div>
@endsection
