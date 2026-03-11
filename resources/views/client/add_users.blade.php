@extends('commons.main')
@section('content')
    <div class="model-wrapper">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Account Information</h5>
        </div>
        <div class="modal-body">
            <form class="row" method="POST" enctype="multipart/form-data" id="userForm">
                @csrf
            
                <div class="col-md-6 mb-4">
                    <label for="fname" class="form-label">First Name:*</label>
                    <input type="text" class="form-control" name="fname" value="{{ old('fname') }}">
                    @error('fname')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            
                <div class="col-md-6 mb-4">
                    <label for="lname" class="form-label">Last Name:*</label>
                    <input type="text" class="form-control" name="lname" value="{{ old('lname') }}">
                    @error('lname')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label for="email" class="form-label">Email:*</label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" name="email" value="{{ old('email') }}">
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="phone" class="form-label">Phone:*</label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" id="phone" name="phone" value="{{ old('phone') }}">
                            </div>
                        </div>            
                        <div class="col-md-4 mb-4">
                            <label for="password" class="form-label">Password:*</label>
                            <input type="password" class="form-control" name="password" value="{{ old('password') }}">
                        </div>
                    </div>
                </div>
            
                <div class="col-md-12">
                    <div class="row">            
                        <div class="col-md-4 mb-4">
                            <label for="office" class="form-label">Office:*</label>
                            <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="office_id">
                                <option value="" disabled selected>Open this select menu</option>
                                @foreach ($offices as $code => $office)
                                    <option value="{{ $office->id }}" {{ old('office') == $code ? 'selected' : '' }}>{{ $office->name }}</option>
                                @endforeach
                            </select>
                        </div>            
                        <div class="col-md-4 mb-4">
                            <label for="job_title" class="form-label">Job Title:</label>
                            <input type="text" class="form-control" name="job_title" value="{{ old('job_title') }}">
                            @error('job_title')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="mobile_number" class="form-label">Mobile Number:</label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}">
                            </div>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-6 mb-4">
                    <label for="address1" class="form-label">Address 1:*</label>
                    <textarea class="form-control" id="address1" name="address1">{{ old('address1') }}</textarea>
                </div>
            
                <div class="col-md-6 mb-4">
                    <label for="address2" class="form-label">Address 2</label>
                    <textarea class="form-control" id="address2" name="address2">{{ old('address2') }}</textarea>
                </div>
            
                <div class="col-md-12">
                    <div class="row">
            
                        <div class="col-md-4 mb-4">
                            <label for="city" class="form-label">City:*</label>
                            <input type="text" class="form-control" name="city" value="{{ old('city') }}">
                        </div>
                    
                        <div class="col-md-4 mb-4">
                            <label for="state" class="form-label">State:*</label>
                            <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="state" id="state">
                                <option value="" selected disabled>Open this select menu</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->name }}" data-id="{{$state->id}}">{{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    
                        <div class="col-md-4 mb-4">
                            <label for="zip" class="form-label">Zip:*</label>
                            <input type="text" class="form-control" name="zip" value="{{ old('zip') }}">
                        </div>
                    </div>
                </div>
            
                <div class="col-md-12">
                    <div class="row">
        
                        <div class="col-md-4 mb-4 d-none">
                            <label class="form-label">Reg County:</label>
                            <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" disabled>
                                <option value="" selected>Select State First</option>
                                
                            </select>
                        </div>
        
                        <div class="col-md-4 mb-4 d-none">
                            <label class="form-label">Expiration Date:</label>
                            <input type="date" class="form-control" value="{{ old('expiration_date') }}">
                        </div>
        
                        <div class="col-md-4 mb-4 d-none">
                            <label class="form-label">Skype ID:</label>
                            <input type="text" class="form-control" value="{{ old('skype_id') }}">
                        </div>
                    </div>
                </div>
            
                <div class="col-md-12">
                    <div class="row">
            
                        <div class="col-md-6 mb-4 d-none">
                            <label class="form-label">Registration Number#:</label>
                            <input type="text" class="form-control">
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="skype_id" class="form-label">Skype ID:</label>
                            <input type="text" class="form-control" name="skype_id" value="{{ old('skype_id') }}">
                            @error('skype_id')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="role" class="form-label">Role:*</label>
                            <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="role">
                                <option value="" selected disabled>Open this select menu</option>
                                @if ($userInfo->role == (\App\Models\admin::ROLE_SUPER_ADMIN || \App\Models\admin::ROLE_ATTORNEY_ADMIN || \App\Models\admin::ROLE_STAFF_ADMIN))
                                    <optgroup label="Admin">
                                        <option value="{{ \App\Models\admin::ROLE_ATTORNEY_ADMIN }}" {{ old('role') == \App\Models\admin::ROLE_ATTORNEY_ADMIN ? 'selected' : '' }}>Attorney Admin</option>
                                        <option value="{{ \App\Models\admin::ROLE_STAFF_ADMIN }}" {{ old('role') == \App\Models\admin::ROLE_STAFF_ADMIN ? 'selected' : '' }}>Staff Admin</option>
                                    </optgroup>
                                    
                                    <optgroup label="Staff">
                                        <option value="{{ \App\Models\admin::ROLE_ATTORNEY_STAFF_MEMBER }}" {{ old('role') == \App\Models\admin::ROLE_ATTORNEY_STAFF_MEMBER ? 'selected' : '' }}>Attorney Staff Member</option>
                                        <option value="{{ \App\Models\admin::ROLE_STAFF_MEMBER }}" {{ old('role') == \App\Models\admin::ROLE_STAFF_MEMBER ? 'selected' : '' }}>Staff Member</option>
                                    </optgroup>
                                @elseif ($userInfo->role == \App\Models\admin::ROLE_OWNER_ADMIN)
                                    <option value="{{ \App\Models\admin::ROLE_STAFF }}" {{ old('role') == \App\Models\admin::ROLE_STAFF ? 'selected' : '' }}>Staff</option>
                                @endif
                            </select>
                            @error('role')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="auto_assign_orders" class="sect">Auto Assign Orders: 
                            <input type="checkbox" id="auto_assign_orders" name="auto_assign_orders" {{ old('auto_assign_orders') ? 'checked' : '' }}>
                        </label>
                    </div>
                </div>
            
                <div class="col-md-6 mb-4">
                    <label for="notes" class="form-label">Notes:</label>
                    <textarea class="form-control" id="notes" name="notes">{{ old('notes') }}</textarea>
                </div>

                <div class="col-md-6 mb-4">
                    <label for="user_signature_image" class="form-label">Signature Image:</label>
                    <input type="file" class="form-control" id="user_signature_image"
                    name="signature_image">
                    <div id="signature_preview" class="mt-3">
                        <!-- Preview will appear here -->
                    </div>

                </div>

                <div class="col-md-6 mb-4">
                    <div class="row">
                        <div class="col-md-12 mb-4 d-none" id="california_service_types">
                            <label for="company_name" class="form-label">I am:<span class="required-field">*</span></label>
                            <div class="cont_wrapper service_register">
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="service_type_1" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}" 
                                        onclick="serviceTypes()">
                                    <label class="form-label" for="service_type_1">{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="service_type_2" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B }}"
                                        onclick="serviceTypes()">
                                    <label class="form-label" for="service_type_2">{{ \App\Models\ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="service_type_3" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::NOT_A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}"
                                        onclick="serviceTypes()">
                                    <label class="form-label" for="service_type_3">{{ \App\Models\ProcessServer::NOT_A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-4 d-none" id="non_california_service_types">
                            <label for="company_name" class="form-label">I am:<span class="required-field">*</span></label>
                            <div class="cont_wrapper service_register">
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="service_type_4" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}"
                                            onclick="serviceTypes()">
                                    <label class="form-label" for="service_type_4">{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="service_type_5" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER }}"
                                            onclick="serviceTypes()">
                                    <label class="form-label" for="service_type_5">{{ \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-4 d-none" id="non_california_service_types">
                            <label for="company_name" class="form-label">I am:<span class="required-field">*</span></label>
                            <div class="cont_wrapper service_register">
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="service_type_4" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}"
                                            onclick="serviceTypes()">
                                    <label class="form-label" for="service_type_4">{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="service_type_5" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER }}"
                                            onclick="serviceTypes()">
                                    <label class="form-label" for="service_type_5">{{ \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3 d-none" id="california_server">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="company_name" class="form-label">Registered As:<span class="required-field">*</span></label>
                                    <div class="cont_wrapper service_register">
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="owner" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_OWNER }}" >
                                            <label class="form-label" for="owner">{{ \App\Models\ProcessServer::REGISTERED_AS_OWNER }}</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="employee" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_EMPLOYEE }}" >
                                            <label class="form-label" for="employee">{{ \App\Models\ProcessServer::REGISTERED_AS_EMPLOYEE }}</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="independent_contractor" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR }}" >
                                            <label class="form-label" for="independent_contractor">{{ \App\Models\ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR }}</label>
                                        </div>
                                    </div>
                                </div>
        
                                <div class="col-md-12 mb-3">
                                    <label for="reg_state" class="form-label">Registration County:</label>
                                    <div class="cont_wrapper">
                                        <select class="form-control"  name="reg_state" id="reg_state">
                                            <option value="" disabled>Select..</option>
                                        </select>
                                    </div>
                                    @error('reg_state')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
        
                                <div class="col-md-12 mb-3">
                                    <label for="process_reg" class="form-label">Registration No:</label>
                                    <div class="cont_wrapper">
                                        <input type="text" id="process_reg" class="form-control mb-2 mr-1 ml-1" name="process_reg" 
                                            value="">
                                    </div>
                                    @error('process_reg')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
        
                                <div class="col-md-12 mb-3">
                                    <div class="mb-3">
                                        <label for="reg_expiry_date">Registration Expiry Date</label>
                                        <input type="date" class="form-control" id="reg_expiry_date" placeholder="Registration Expiry Date"
                                            name="expiration_date" value="">
                                        @error('expiration_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">            
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
            
        </div>
    </div>


    <!-- Manual Signature Modal -->
    <div class="modal fade signatureModal" id="signatureModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="wrapper">
                        <canvas id="signature-pad" class="signature-pad" width=400 height=200></canvas>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="clear">Clear</button>
                    <button type="button" class="btn btn-primary" id="save">Save changes</button>
                </div>
            </div>
        </div>
    </div>

@endsection
    
@section('custom_js')
<script>
    $('#state').on('change', function(e) {
        e.preventDefault();
        var selectedId = $(this).find(':selected').data('id');
        const california_state_id = '{{ \App\Helpers\UsaStateNameHelper::getStateId("CA") }}';

        state_ids = [];
        if (selectedId !== undefined) {
            state_ids.push(selectedId);
        }
        $.ajax({
            url: "{{url('get-counties-by-multiple-states')}}",
            type: 'GET',
            data: {
                state_ids: state_ids
            },
            beforeSend: function () {
                openLoader();
            },
            complete: function () {
                closeLoader();
            },
            success: function(response) {
                if (response.status === true) {
                    $("#reg_state").removeAttr('disabled');
                    $("#reg_state").empty();
                    $("#reg_state").append('<option value="">--- Select County ---</option>');
                    $.each(response.counties, function(index, value) {
                        $("#reg_state").append('<option value="' + value.name + '" data-id="' + value.id + '">' + value.name + '</option>');
                    });
                    $("#reg_state").select2();
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
            }
        });
       
        $('#california_server').addClass('d-none');

        $('#california_service_types, #non_california_service_types').find('input, select').each(function() {
            if ($(this).is(':radio') || $(this).is(':checkbox')) {
                $(this).prop('checked', false); // Uncheck radio buttons and checkboxes
            }
        });
        
        if (selectedId == california_state_id) {
            $('#non_california_service_types').addClass('d-none');
            $('#california_service_types').removeClass('d-none');
        } else if(selectedId == undefined) {
            $('#non_california_service_types').addClass('d-none');
            $('#california_service_types').addClass('d-none');
        } else {
            $('#non_california_service_types').removeClass('d-none');
            $('#california_service_types').addClass('d-none');
        }
    });

    function serviceTypes() {
        const california_server_enabled_array = ['{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}', '{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}']; // Inject Laravel constant
        var selectedValue = $('input[name="service_types"]:checked').val();

        if (california_server_enabled_array.includes(selectedValue)) {
            resetInput();        
            $('#california_server').removeClass('d-none');
        } else {
            $('#california_server').addClass('d-none');
        }
    }

    function resetInput() {
        $('#california_server').find('input, select').each(function() {
            if ($(this).is(':radio') || $(this).is(':checkbox')) {
                $(this).prop('checked', false); // Uncheck radio buttons and checkboxes
            } else if ($(this).is('input[type="date"]')) {
                $(this).val(''); // Clear date fields
            } else if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).val(null).trigger('change'); // Reset Select2 dropdown
            } else {
                $(this).val(''); // Clear other input fields
            }
        });
    }

    $("#userForm").on('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        
        var state_id = $('#state').find(':selected').data('id');
        var county_id = $('#reg_state').find(':selected').data('id');
        var county = $('#reg_state').val();

        formData.append('state_id', state_id);
        formData.append('county_id', county_id);
        formData.append('county', county);

        $.ajax({
            url: "{{ route('store_users') }}",
            data: formData,
            type: "POST",
            contentType: false, // Required for file uploads
            processData: false,
            beforeSend: function () {
                openLoader();
            },
            complete: function () {
                closeLoader();
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('users') }}";
                } else {
                    return toastr.error(response.message);
                }
            },
            error: function(xhr) {
                // Handle errors
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    // Display error messages for each form field
                    for (const [key, messages] of Object.entries(errors)) {
                        const errorMessage = messages.join(', ');
                        toastr.error(errorMessage);
                    }
                }
            }
        });
    });
    $("#attorney").on('click', function(e) {
        if ($(this).prop('checked')) {
            $("#bar_id").prop('readonly', false);
            $("#bar_id").prop('required', true);
        } else {
            $("#bar_id").val('');
            $("#bar_id").prop('readonly', true);
            $("#bar_id").prop('required', false);
        }
    });

    $('#user_signature_image').on('change', function () {
        const previewDiv = $('#signature_preview');
        const file = this.files[0];
        

        // Clear any existing preview
        previewDiv.html('');

        if (file) {
            const reader = new FileReader();
            
            reader.onload = function (e) {
                // Create an img element and set its src to the image data
                const img = $('<img>', {
                    src: e.target.result,
                    css: {
                        'max-width': '100%',
                        'height': 'auto'
                    },
                    alt: 'Signature Preview'
                });
                previewDiv.append(img);
            };

            // Read the image file as a data URL
            reader.readAsDataURL(file);
        }
    });

    $('#state').on('change', function(e) {
        e.preventDefault();
        $("#reg_state").val($(this).val());
    })
    
    
    new Cleave('#phone', {
        phone: true,
        phoneRegionCode: 'US'
    });
    new Cleave('#mobile_number', {
        phone: true,
        phoneRegionCode: 'US'
    });

    $('#signatureInput').on('input', function () {
        let inputValue = $(this).val();
        $('.arial-text h4').text(inputValue);
    })

    // jQuery to close modal when close button is clicked
    $(document).on('click', '.btn-close', function() {
        $('.signatureModal').modal('hide');
    });

    $(document).ready(function() {
        $('#state').select2();
        $("#reg_state").val($("#state").val());
        // Show manual div by default
        $("#manual").hide();
        $("#auto").hide();
        // Hide/show div based on radio button selection
        $("input[name='sign']").change(function() {
            if ($(this).val() == "manual") {
                $("#manual").show();
                $("#auto").hide();
            } else {
                $("#manual").hide();
                $("#auto").show();
            }
        });
    });
</script>
@endsection
