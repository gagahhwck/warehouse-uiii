<!-- BEGIN: Theme CSS-->
<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset(mix('assets/vendor/fonts/boxicons.css')) }}" />
<link rel="stylesheet" href="{{ asset(mix('assets/vendor/fonts/fontawesome.css')) }}" />
<link rel="stylesheet" href="{{ asset(mix('assets/vendor/fonts/flag-icons.css')) }}" />

<!-- Core CSS -->
<link rel="stylesheet" href="{{ asset(mix('assets/vendor/css' .$configData['rtlSupport'] .'/core' .($configData['style'] !== 'light' ? '-' . $configData['style'] : '') .'.css')) }}" class="{{ $configData['hasCustomizer'] ? 'template-customizer-core-css' : '' }}" />
<link rel="stylesheet" href="{{ asset(mix('assets/vendor/css' .$configData['rtlSupport'] .'/' .$configData['theme'] .($configData['style'] !== 'light' ? '-' . $configData['style'] : '') .'.css')) }}" class="{{ $configData['hasCustomizer'] ? 'template-customizer-theme-css' : '' }}" />
<link rel="stylesheet" href="{{ asset(mix('assets/css/demo.css')) }}" />


<link rel="stylesheet" href="{{ asset(mix('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')) }}" />
<link rel="stylesheet" href="{{ asset(mix('assets/vendor/libs/typeahead-js/typeahead.css')) }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/toastr/toastr.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/spinkit/spinkit.css') }}" />

<!-- flag-icon-css -->
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/flag-icon-css/css/flag-icon.min.css') }}">

<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/jquery-timepicker/jquery-timepicker.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/pickr/pickr-themes.css')}}" />
<style>
  /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }

  @font-face {
        font-family: "Halyard Text";
        src: url("/assets/vendor/fonts/halyard/HalyardText-It 2.otf") format("opentype");
        font-style: italic, oblique;
  }

  @font-face {
      font-family: "Halyard Text";
      src: url("/assets/vendor/fonts/halyard/HalyardText-It 2.otf") format("opentype");
      font-weight: bold;
      font-style: italic, oblique;
  }

  @font-face {
      font-family: "Halyard Text";
      src: url("/assets/vendor/fonts/halyard/HalyardText-Bd 2.otf") format("opentype");
      font-weight: bold;
  }

  @font-face {
      font-family: "Halyard Text";
      src: url("/assets/vendor/fonts/halyard/HalyardText-Reg 2.otf") format("opentype");
  }

  body {
      font-family: "Halyard Text";
      padding-right: 0 !important;
  }

  .table-maritime {
    width: 100%;
    border-collapse: collapse;
    background-color: #003B5C;
    color: #ffffff;
    font-size: 0.95rem;
  }

  .table-maritime,
  .table-maritime th,
  .table-maritime td {
    color: #ffffff !important;
  }

  .table-maritime thead th {
    background-color: #003B5C !important; /* atau #004a74 kalau mau lebih gelap */
    color: #ffffff !important;
  }

  .table-maritime.table-hover tbody tr:hover {
    background-color: #E3A130 !important;
    color: #003B5C !important;
  }

  .table-maritime.table-hover tbody tr:hover td {
    color: #003B5C !important; /* pastikan isi cell ikut berubah */
  }

  /* Maritime Button */
  .btn-maritime {
    display: inline-block;
    font-weight: 500;
    color: #fff;
    background-color: #003B5C;
    border: 1px solid #003B5C;
    padding: 0.475rem 0.95rem;
    font-size: 0.9rem;
    line-height: 1.5;
    border-radius: 0.375rem;
    transition: all 0.2s ease-in-out;
    text-align: center;
    cursor: pointer;
  }

  .btn-maritime:hover {
    background-color: #E3A130;
    border-color: #E3A130;
    color: #003B5C;
  }

  .btn-maritime:focus,
  .btn-maritime:active {
    outline: none;
    box-shadow: 0 0 0 0.25rem rgba(227, 161, 48, 0.4);
    background-color: #cf8f28;
    border-color: #cf8f28;
    color: #fff;
  }

  .btn-maritime:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    background-color: #0a4c72;
    border-color: #0a4c72;
    color: #d6d6d6;
  }


</style>
<!-- Vendor Styles -->
@yield('vendor-style')


<!-- Page Styles -->
@yield('page-style')
