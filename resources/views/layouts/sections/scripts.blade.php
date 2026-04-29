<!-- BEGIN: Vendor JS-->
<script src="{{ asset(mix('assets/vendor/libs/jquery/jquery.js')) }}"></script>
<script src="{{ asset(mix('assets/vendor/libs/popper/popper.js')) }}"></script>
<script src="{{ asset(mix('assets/vendor/js/bootstrap.js')) }}"></script>
<script src="{{ asset(mix('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')) }}"></script>
<script src="{{ asset(mix('assets/vendor/libs/hammer/hammer.js')) }}"></script>
<script src="{{ asset(mix('assets/vendor/libs/i18n/i18n.js')) }}"></script>
<script src="{{ asset(mix('assets/vendor/libs/typeahead-js/typeahead.js')) }}"></script>
<script src="{{ asset(mix('assets/vendor/js/menu.js')) }}"></script>
<script src="{{ asset('assets/vendor/libs/toastr/toastr.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
<!-- Flat Picker -->
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<!-- Row Group JS -->
<script src="{{asset('assets/vendor/libs/datatables-rowgroup/datatables.rowgroup.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.js')}}"></script>
<!-- Form Validation -->
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jquery-timepicker/jquery-timepicker.js')}}"></script>
<script src="{{asset('assets/vendor/libs/pickr/pickr.js')}}"></script>
@yield('vendor-script')
<!-- END: Page Vendor JS-->
<!-- BEGIN: Theme JS-->
<script src="{{ asset(mix('assets/js/main.js')) }}"></script>
@include('_partials.alerts')
<script>
    const apiUrl = "{{ config('setting.api_url_js') }}";
    const apiKey = "{{ config('setting.api_key') }}";
    const minioUrl = "{{ config('filesystems.disks.s3.endpoint') . '/' . config('filesystems.disks.s3.bucket') }}"
    const authorization = "{{ session('token') }}";
    const csrfToken = "{{ csrf_token() }}";
    $.ajaxSetup({
        headers: {
            'key': apiKey,
            'Authorization': 'Bearer ' + authorization
        }
    });
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js');
        });
    }
    const COLUMNRESPONSIVE = {
        className: 'control',
        searchable: false,
        orderable: false,
        responsivePriority: 2,
        targets: 0,
        render: function(data, type, full, meta) {
            return '';
        }
    };
    const LANGUAGE = {
        "sLengthMenu": '_MENU_',
        "search": '',
        "searchPlaceholder": 'Search..',
        "paginate": {
            "previous": "<",
            "next": ">"
        },
        "decimal": ",",
        "thousands": "."
    };

    function formatRupiah(amount) {
        if (!amount || amount === 0) return 'Rp 0';
        
        const numberString = amount.toString().replace(/[^,\d]/g, '');
        const split = numberString.split(',');
        const remainder = split[0].length % 3;
        let rupiah = split[0].substr(0, remainder);
        const thousands = split[0].substr(remainder).match(/\d{3}/gi);
        
        if (thousands) {
        const separator = remainder ? '.' : '';
        rupiah += separator + thousands.join('.');
        }
        
        rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
        return 'Rp ' + rupiah;
    }

    function data_select2(object) {
        object = object || {
            placeholder: 'Select',
            dropdownParent: null,
            url: null,
            callback: null
        };
        return {
            placeholder: object.placeholder,
            dropdownParent: object.dropdownParent,
            allowClear: true,
            tags: object.tags,
            createTag: object.createTag,
            insertTag: object.insertTag,
            language: object.language,
            minimumInputLength: object.minimumInputLength,
            selectOnClose: object.selectOnClose,
            ajax: {
                url: object.url,
                headers: {
                  key: apiKey
                },
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term,
                        page: params.page || 1
                    }
                },
                processResults: function(response, params) {
                    params.page = params.page || 1;
                    return {
                        results:  object.callback ? object.callback(response) : response.data.map(function(item) {
                            return {
                                id: item.id,
                                text: item.name
                            }
                        }),
                        pagination: {
                            more: (params.page * 10) < response.total
                        }
                    };
                },
                cache: true
            },
            escapeMarkup: function(markup) {
                return markup;
            },
            templateResult: function(data) {
                if (data.loading) return data.text;
                return data.text;
            },
            templateSelection: function(data) {
                return data.text;
            }
        };
    }

    function buttons(title, columns = [], className) {
        return {
            extend: 'collection',
            className: 'btn btn-outline-secondary dropdown-toggle mx-3',
            text: '<i class="bx bx-export me-2"></i>Export',
            buttons: [{
                extend: 'print',
                title: title,
                text: '<i class="fas fa-print fa-fw" ></i> Print',
                className: 'dropdown-item',
                exportOptions: {
                    columns: columns,
                    // prevent avatar to be print
                    format: {
                        body: function body(inner, coldex, rowdex) {
                            if (inner.length <= 0) return inner;
                            var el = $.parseHTML(inner);
                            var result = '';
                            $.each(el, function(index, item) {
                                if (item.classList !== undefined && item.classList.contains(
                                        className)) {
                                    result = result + item.lastChild.textContent;
                                } else result = result + item.innerText;
                            });
                            return result;
                        }
                    }
                },
                customize: function customize(win) {
                    //customize print view for dark
                    $(win.document.body).css('color', config.colors.headingColor).css('border-color', config
                        .colors.borderColor).css('background-color', config.colors.body);
                    $(win.document.body).find('table').addClass('compact').css('color', 'inherit').css(
                        'border-color', 'inherit').css('background-color', 'inherit');
                }
            }, {
                extend: 'csv',
                title: title,
                text: '<i class="fas fa-file-csv fa-fw" ></i> Csv',
                className: 'dropdown-item',
                exportOptions: {
                    columns: columns,
                    // prevent avatar to be print
                    format: {
                        body: function body(inner, coldex, rowdex) {
                            if (inner.length <= 0) return inner;
                            var el = $.parseHTML(inner);
                            var result = '';
                            $.each(el, function(index, item) {
                                if (item.classList.contains(className)) {
                                    result = result + item.lastChild.textContent;
                                } else result = result + item.innerText;
                            });
                            return result;
                        }
                    }
                }
            }, {
                extend: 'excel',
                title: title,
                text: '<i class="fas fa-file-excel fa-fw" ></i> Excel',
                className: 'dropdown-item',
                exportOptions: {
                    columns: columns,
                    // prevent avatar to be display
                    format: {
                        body: function body(inner, coldex, rowdex) {
                            if (inner.length <= 0) return inner;
                            var el = $.parseHTML(inner);
                            var result = '';
                            $.each(el, function(index, item) {
                                if (item.classList.contains(className)) {
                                    result = result + item.lastChild.textContent;
                                } else result = result + item.innerText;
                            });
                            return result;
                        }
                    }
                }
            }, {
                extend: 'pdf',
                title: title,
                text: '<i class="fas fa-file-pdf fa-fw"></i> Pdf',
                className: 'dropdown-item',
                exportOptions: {
                    columns: columns,
                    // prevent avatar to be display
                    format: {
                        body: function body(inner, coldex, rowdex) {
                            if (inner.length <= 0) return inner;
                            var el = $.parseHTML(inner);
                            var result = '';
                            $.each(el, function(index, item) {
                                if (item.classList.contains(className)) {
                                    result = result + item.lastChild.textContent;
                                } else result = result + item.innerText;
                            });
                            return result;
                        }
                    }
                }
            }, {
                extend: 'copy',
                title: title,
                text: '<i class="fas fa-copy fa-fw" ></i> Copy',
                className: 'dropdown-item',
                exportOptions: {
                    columns: columns,
                    // prevent avatar to be copy
                    format: {
                        body: function body(inner, coldex, rowdex) {
                            if (inner.length <= 0) return inner;
                            var el = $.parseHTML(inner);
                            var result = '';
                            $.each(el, function(index, item) {
                                if (item.classList.contains(className)) {
                                    result = result + item.lastChild.textContent;
                                } else result = result + item.innerText;
                            });
                            return result;
                        }
                    }
                }
            }]
        };
    }

    function ajax_remove(element, callback) {
        $(element).click(function(event) {
            event.preventDefault();
            let text = $(this).html();
            let btn = $(this);
            let url = $(this).data('url');
            Swal.fire({
                title: "Are you sure delete?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#163a59',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((confirm) => {
                if (confirm.value) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: csrfToken,
                        },
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Please Wait !',
                                html: 'Deleting...',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                },
                            });
                        },
                        success: function(response) {
                            if (response.success || response.status == 'Success') {
                                toastr.success(response.message);
                                callback(response, btn);
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                          console.log(xhr);
                            toastr.error(JSON.parse(xhr.responseText).message);
                        },
                        complete: function() {
                            Swal.close();
                            btn.html(text);
                        }
                    });
                }
            });
        });
    }

    function ajax_submit(form, callback) {
        $(document).on('submit', form, function(event) {
            event.preventDefault();
            const form = $(this);
            const url = $(this).attr('action');
            $.ajax({
                url: url,
                type: 'POST',
                data: new FormData(this),
                dataType: 'json',
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function() {
                    Swal.fire({
                        title: 'Please Wait !',
                        html: 'Processing ...',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        },
                    });
                },
                success: function(response) {
                    Swal.close();
                    if (response.success || response.status == 'Success') {
                        toastr.success(response.message);
                        callback(response);
                    } else {
                        toastr.error(response.message);
                        let focus = true;
                        $.each(response.errors, function(key, value) {
                            $.each(value, function(i, e) {
                                toastr.error(e);
                                if (!$(form).find("[name='" + i + "']").hasClass(
                                        'is-invalid')) {
                                    $(form).find("[name='" + i + "']").addClass(
                                        'is-invalid');
                                    $(form).find("[name='" + i + "']").siblings(
                                        '.invalid-feedback').html(e);
                                    if ($(form).find("[name='" + i + "']").is(
                                            ':radio')) {
                                        $(form).find("[name='" + i + "']").parent()
                                            .parent()
                                            .siblings(
                                                '.invalid-feedback').html(e);
                                    }
                                    if ($(form).find("[name='" + i + "']").is(
                                            ':checkbox')) {
                                        $(form).find("[name='" + i + "']").parent()
                                            .parent()
                                            .siblings(
                                                '.invalid-feedback').html(e);
                                    }
                                    if ($(form).find("[name='" + i + "']").is(
                                            'select')) {
                                        $(form).find("[name='" + i + "']").siblings(
                                                '.select2')
                                            .children(
                                                '.selection').children(
                                                '.select2-selection').css(
                                                'border-color', '#FF5370');
                                    }
                                    if (focus) {
                                        $(form).find("[name='" + i + "']").focus();
                                        focus = false;
                                    }
                                }
                            });
                        });
                    }
                },
                error: function(response) {
                    console.clear();
                    Swal.close();
                    let focus = true;
                    toastr.error(response.responseJSON.message + ('data' in response.responseJSON ? ('error_desc' in response.responseJSON.data  ? '<br> ' + response.responseJSON.data.error_desc : '') : ''));
                    $.each(response.responseJSON.errors, function(i, e) {
                        toastr.error(e);
                        if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
                            $(form).find("[name='" + i + "']").addClass('is-invalid');
                            $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
                            if ($(form).find("[name='" + i + "']").is(':radio')) {
                                $(form).find("[name='" + i + "']").parent().parent()
                                    .siblings(
                                        '.invalid-feedback').html(e);
                            }
                            if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                                $(form).find("[name='" + i + "']").parent().parent()
                                    .siblings(
                                        '.invalid-feedback').html(e);
                            }
                            if (focus) {
                                $(form).find("[name='" + i + "']").focus();
                                focus = false;
                            }
                        }
                    });
                }
            });
        });
    }

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    function submit_passphrase(form, formData, redirect) {
        Swal.fire({
            icon: 'warning',
            title: 'Are you sure you want to submit this?',
            html: `
                <div class="mb-3">
                    <label for="passphrase">Passphrase <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                        <a href="#" class="input-group-text" id="btn-passphrase-eye"><i class="fas fa-eye"></i></a>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="notes">Notes</label>
                    <textarea class="form-control" id="notes" placeholder="Enter Notes"></textarea>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Submit',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                formData.append('passphrase', $("#passphrase").val() ?? '');
                formData.append('notes', $("#notes").val() ?? '');
                return fetch($(form).attr('action'), {
                    method: 'POST',
                    headers: {
                        Authorization: 'Bearer ' + authorization
                    },
                    body: formData
                }).then(response => response.json()).then(response => {
                    if (!response.success) {
                        toastr.error(response.message);
                        let focus = true;
                        $.each(response.errors, function(key, value) {
                            $.each(value, function(i, e) {
                                toastr.error(e);
                                if (!$(form).find("[name='" + i + "']").hasClass(
                                        'is-invalid')) {
                                    $(form).find("[name='" + i + "']").addClass(
                                        'is-invalid');
                                    $(form).find("[name='" + i + "']").siblings(
                                        '.invalid-feedback').html(e);
                                    if ($(form).find("[name='" + i + "']").is(
                                            ':radio')) {
                                        $(form).find("[name='" + i + "']").parent()
                                            .parent()
                                            .siblings(
                                                '.invalid-feedback').html(e);
                                    }
                                    if ($(form).find("[name='" + i + "']").is(
                                            ':checkbox')) {
                                        $(form).find("[name='" + i + "']").parent()
                                            .parent()
                                            .siblings(
                                                '.invalid-feedback').html(e);
                                    }
                                    if ($(form).find("[name='" + i + "']").is(
                                            'select')) {
                                        $(form).find("[name='" + i + "']").siblings(
                                                '.select2')
                                            .children(
                                                '.selection').children(
                                                '.select2-selection').css(
                                                'border-color', '#FF5370');
                                    }
                                    if (focus) {
                                        $(form).find("[name='" + i + "']").focus();
                                        focus = false;
                                    }
                                }
                            });
                        });
                        throw new Error(response.message);
                    }
                    return response;
                })
                .catch(error => {
                    Swal.showValidationMessage(
                        `${error.message}`
                    );
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: result.value.success ? 'success' : 'error',
                    title: result.value.success ? 'Success' : 'Failed',
                    text: result.value.message
                });
                location.href = redirect;
            }
        });
    }

    function passphrase_hide_unhide(btn) {
        let passphrase = true;
        $(document).on("click",btn,function (event) {
            event.preventDefault();
            passphrase = !passphrase;
            if (passphrase) {
                $("#passphrase").attr('type', 'password');
                $(btn).html('<i class="fas fa-eye"></i>');
            } else {
                $("#passphrase").attr('type', 'text');
                $(btn).html('<i class="fas fa-eye-slash"></i>');
            }
        });
    }

    function table_datatable(element_table, order_by, sort_by, pageLength) {
      $(element_table).DataTable({
        lengthMenu: [
            [pageLength ?? 10, 25, 50, 100, -1],
            [pageLength ?? 10, 25, 50, 100, "All"]
        ],
        pageLength: pageLength ?? 10,
        order: [[order_by ?? 0, sort_by ?? 'asc']],
        dom: 'Bfrtip',
        responsive: true,
        language: {
            search: "",
            lengthMenu: "MENU",
            paginate: {
                previous: "<i class='fa-solid fa-less-than'></i>",
                next: "<i class='fa-solid fa-greater-than'></i>"
            }
        },
      });

      setTimeout(() => {
        $(".dt-button").removeClass('dt-button');
        $(".buttons-html5").addClass('btn');
        $(".buttons-html5").addClass('btn-secondary');
        $(".buttons-print").addClass('btn');
        $(".buttons-print").addClass('btn-secondary');
      }, 100);
    }

    document.addEventListener("keydown", function(event) {
        if (event.keyCode == 27) {
            $('.alert-dismissible').remove();
            $(".modal").modal('hide');
        }
    });

    $(document).on("change", "input", function(event) {
        $(this).attr('value', this.value);
        $(this).removeClass('is-invalid');
        $(this).siblings('.invalid-feedback').html('');
        if ($(this).is(':radio')) {
            $(this).parent().parent().siblings('.invalid-feedback').html('');
        }
        $('.alert-dismissible').remove();
    });

    $(document).on("change", "select", function(event) {
        const select = $(this).attr('value', this.value);
        $.each(this, function(key, item) {
            if ($(item).val() == $(select).attr('value')) {
                $(this).attr('selected', $(this).prop('selected'));
            } else {
                $(this).attr('selected', $(this).prop('selected'));
            };
        });
        $(this).removeClass('is-invalid');
        $(this).siblings('.invalid-feedback').html('');
        $(this).siblings('.select2').children('.selection').children('.select2-selection').css('border-color',
            '#e2e5e8');
        $('.alert-dismissible').remove();
    });

    $(document).on("change", "textarea", function(event) {
        $(this).html(event.target.value);
        $(this).removeClass('is-invalid');
        $(this).siblings('.invalid-feedback').html('');
        $('.alert-dismissible').remove();
    });

    $(document).on("click", "input[type='checkbox']", function() {
        $(this).tooltip('hide');
        $(this).attr('checked', $(this).prop('checked'));
    });

    $(document).on('change', '.custom-file-input', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });

    $(document).on('change', '.per-page', function () {
        let url = new URL(window.location.href);
        if ($(this).val() == 'all') {
            url.searchParams.delete('per_page');
            url.searchParams.set('get_all', 'true');
            window.location.href = url.href;
        } else {
            url.searchParams.delete('get_all');
            url.searchParams.set('per_page', $(this).val());
            window.location.href = url.href;
        }
    });

    $(document).on('change', '.page-pagination', function () {
        let url = new URL(window.location.href);
        url.searchParams.set('page', $(this).val());
        window.location.href = url.href;
    });

    $(document).on('click', '.th-link', function (event) {
        event.preventDefault();
        let url = new URL(window.location.href);
        url.searchParams.set('sort', $(this).data('sort'));
        url.searchParams.set('order', url.searchParams.get('order') == 'asc' ? 'desc' : 'asc');
        window.location.href = url.href;
    });

    function sort_table() {
        let url = new URL(window.location.href);
        let sort = url.searchParams.get("sort");
        let order = url.searchParams.get("order");
        if (sort && order) {
            let th = $("a[data-sort='" + sort + "']");
            th.addClass("text-warning");
            if (order == "asc") {
                th.append('<i class="ms-1 fa-solid fa-arrow-up-wide-short"></i>');
            } else {
                th.append('<i class="ms-1 fa-solid fa-arrow-down-wide-short"></i>');
            }
        }
    }
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>

@if (session('token'))
    <script>
        const notification = [
          'App\\Notifications\\LogisticNotification',
            'App\\Notifications\\ExpiredStockNotification',
        ];

        $.ajax({
            url: "{{ config('api.gw') }}" + '/notification',
            type: 'GET',
            headers: {
                'Authorization': 'Bearer ' + authorization,
                'key' : apiKey
            },
            success: function(response) {
                if (response.success) {
                    if (response.data.length > 0) {
                        let count_notification = 0;
                        $.each(response.data, function(key, item) {
                          if (notification.includes(item.type)) {
                              var $name = item.data.name || 'User';
                              if (typeof item.data.avatar === 'undefined' || !item.data.avatar) {
                                var states = ['success','danger','warning','info','dark','primary','secondary'];
                                var $state = states[Math.floor(Math.random() * states.length)];
                                var initials = ($name.match(/\b\w/g) || []).join('').toUpperCase().slice(0,2);
                                item.data.avatar = '<span class="avatar-initial rounded-circle bg-label-' + $state + '">' + initials + '</span>';
                              }
                              count_notification++;
                              $('#list-notification').append(`
                                  <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar">
                                                ${item.data.avatar}
                                            </div>
                                        </div>
                                        <a href="${item.data.url}" class="flex-grow-1 text-dark mark-as-read" data-id="${item.id}">
                                            <h6 class="mb-1">${item.data.title}</h6>
                                            <p class="mb-0">${item.data.message}</p>
                                            <small class="text-muted">${item.created_at}</small>
                                        </a>
                                    </div>
                                  </li>
                              `);
                            }
                        });
                        $('.notification-count').html(count_notification);
                        $('.notification-count').show();
                    }
                }
            }
        });

        $(document).on('click','.mark-as-read', function (event) {
            event.preventDefault();
            let btn = $(this);
            $.ajax({
                url: "{{ config('api.gw') }}" + '/mark-notification',
                type: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + authorization,
                    'key' : apiKey
                },
                data: {
                    id: $(btn).data('id')
                },
                success: function(response) {
                    if (response.success) {
                        location.href = $(btn).attr('href');
                    }
                }
            })
        });

        $('#customer-support').on('click', function() {
          window.open('https://wa.me/6287771257208?text=mohon%20dibantu', '_blank');
            // $('#live-chat').removeClass('d-none');
            // $('#customer-support').addClass('d-none');
        });
    </script>
@endif
<!-- END: Theme JS-->
<!-- Pricing Modal JS-->
@stack('pricing-script')
<!-- END: Pricing Modal JS-->
<!-- BEGIN: Page JS-->
@yield('page-script')
<!-- END: Page JS-->
