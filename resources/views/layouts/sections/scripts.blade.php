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

@yield('vendor-script')
<!-- END: Page Vendor JS-->
<!-- BEGIN: Theme JS-->
<script src="{{ asset(mix('assets/js/main.js')) }}"></script>
@include('_partials.alerts')
<script>
    const apiUrl = "{{ config('setting.api_url_js') }}";
    const apiKey = "{{ config('setting.api_key') }}";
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
            let btn = $(this).closest('.btn-group').find('.button-dropdown');
            let text = $(btn).html();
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
                            if (response.success) {
                                toastr.success(response.message);
                                callback(response, btn);
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            toastr.error(xhr.message);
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
            const btn_text = $(form).find('button[type="submit"]').html();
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
                        html: 'Processing Data',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                },
                success: function(response) {
                    Swal.close();
                    if (response.success) {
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
                    Swal.close();
                    console.clear();
                    $(form).find('button[type="submit"]').html(btn_text);
                    $(form).find('button[type="submit"]').removeAttr('disabled');
                    let focus = true;
                    toastr.error(response.responseJSON.message);
                    $.each(response.responseJSON.errors, function(i, e) {
                        toastr.error(e);
                        if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
                            $(form).find("[name='" + i + "']").addClass('is-invalid');
                            $(form).find("[name='" + i + "']").siblings('.invalid-feedback')
                                .html(e);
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
                            if ($(form).find("[name='" + i + "']").is('select')) {
                                $(form).find("[name='" + i + "']").siblings('.select2')
                                    .children(
                                        '.selection').children('.select2-selection').css(
                                        'border-color', '#FF5370');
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

    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
<!-- END: Theme JS-->
<!-- Pricing Modal JS-->
@stack('pricing-script')
<!-- END: Pricing Modal JS-->
<!-- BEGIN: Page JS-->
@yield('page-script')
<!-- END: Page JS-->
