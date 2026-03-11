@extends('server.app')
@section('content')
 
    <input type="hidden" id="session-data" value="{{ session('step3') }}">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <div class="content-wrapper place_order">
        <div class="row">
            <div class="col-md-2 px-0">
                <!-- Tabs nav -->
                <div class="nav flex-column nav-pills nav-pills-custom p-2" id="v-pills-tab" role="tablist"
                    aria-orientation="vertical">
                    <a class="nav-link active" id="accountTab" data-toggle="tab" href="#account" role="tab"
                        aria-controls="v-pills-profile" aria-selected="false">
                        <span class="font-weight-bold small text-uppercase">Account Information</span>
                    </a>
                </div>
            </div>
            <div class="col-md-10 p-2">
                <!-- Tabs content -->
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade bg-white bg-sdw py-2 active show" id="account" role="tabpanel"
                        aria-labelledby="v-pills-profile-tab">
                        <form method="POST" action="{{ url('server/server-update') }}">
                            @csrf
                            <div class="bxptyrtmain">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="hdnngprt text-center">
                                            <h3>Account Information</h3>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="mobile_carrier_email" id="mobile_carrier_email">
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <h3>Register as:</h3>
                                    </div>
                                </div>                              
                                <div class="row partner-class">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <input required class="form-check-input" type="radio" name="role" id="individualPartner" value="vendor" 
                                            {{ old('role', $userInfo->role) == 'vendor' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="individualPartner">
                                                Individual Partner
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <input required class="form-check-input" type="radio" name="role" id="agencyPartner" value="affiliate" 
                                            {{ old('role', $userInfo->role) == 'affiliate' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="agencyPartner">
                                                Agency Partner
                                            </label>
                                        </div>
                                    </div>
                                </div>
                        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="first_name">First Name :</label>
                                            <input type="text" class="form-control" name="first_name" id="first_name"
                                                placeholder="First Name" value="{{ old('first_name', $userInfo->first_name) }}"
                                                required>
                                            @error('first_name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="last_name">Last Name :</label>
                                            <input type="text" class="form-control" name="last_name" id="last_name"
                                                placeholder="Last Name" value="{{ old('last_name', $userInfo->last_name) }}"
                                                required>
                                            @error('last_name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email">Email :</label>
                                            <input type="text" class="form-control" id="email" disabled
                                                placeholder="Email" value="{{ old('email', $userInfo->email) }}" required>
                                            @error('email')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="office_phone">Office Phone :</label>
                                            <input type="text" class="form-control" name="office_phone" id="office_phone"
                                                placeholder="Office Phone" value="{{ old('office_phone', $userInfo->office_phone) }}"
                                                required>
                                            @error('office_phone')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="street_address_1">Street Address:</label>
                                            <input type="text" class="form-control" name="street_address_1" id="street_address_1"
                                                placeholder="Street Address" value="{{ old('street_address_1', $userInfo->street_address_1) }}"
                                                required>
                                            @error('street_address_1')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="state">State :</label>
                                            <input type="text" class="form-control" name="state" id="state"
                                                placeholder="State" value="{{ old('state', $userInfo->state) }}"
                                                required>
                                            @error('state')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="city">City :</label>
                                            <input type="text" class="form-control" name="city" id="city"
                                                placeholder="City" value="{{ old('city', $userInfo->city) }}"
                                                required>
                                            @error('city')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="zip_code">Zip Code :</label>
                                            <input type="text" class="form-control" name="zip_code" id="zip_code"
                                                placeholder="Zip Code" value="{{ old('zip_code', $userInfo->zip_code) }}"
                                                required>
                                            @error('zip_code')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="company_name">Company Name :</label>
                                            <input type="text" class="form-control" name="company_name" id="company_name"
                                                placeholder="Company Name" value="{{ old('company_name', $userInfo->company_name) }}"
                                                required>
                                            @error('company_name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="registration_county">Registration County :</label>
                                            <input type="text" class="form-control" name="registration_county" id="registration_county"
                                                placeholder="Registration County" value="{{ old('registration_county', $userInfo->registration_county) }}"
                                                required>
                                            @error('registration_county')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="registration_no">Registration Number :</label>
                                            <input type="text" class="form-control" name="registration_no" id="registration_no"
                                                placeholder="Registration Number" value="{{ old('registration_no', $userInfo->registration_no) }}"
                                                required>
                                            @error('registration_no')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="registration_expiry_date">Registration Expiry Date :</label>
                                            <input type="date" class="form-control" name="registration_expiry_date" id="registration_expiry_date"
                                                placeholder="Registration Expiry Date" value="{{ old('registration_expiry_date', $userInfo->registration_expiry_date) }}"
                                                required>
                                            @error('registration_expiry_date')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="phone">Mobile :</label>
                                            <input type="text" class="form-control" name="phone" id="phone"
                                                placeholder="Mobile" value="{{ old('phone', $userInfo->phone) }}"
                                                required>
                                            @error('phone')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="mobile_carrier">Mobile Carrier :</label>
                                            <select name="mobile_carrier" class="form-control" id="mobile_carrier" disabled>
                                                <option value="">Select Mobile Carrier</option>
                                                @foreach ($mobileCarriers as $mobileCarrier)
                                                    <option {{ old('mobile_carrier', $userInfo->mobile_carrier) == $mobileCarrier->id ? 'selected' : '' }} value="{{ $mobileCarrier->id }}">{{ $mobileCarrier->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('mobile_carrier')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-4">
                                            <label for="notes">Notes :</label>
                                            <textarea id="notes" name="notes" style="height: 45px;width: 100%;border-radius: 5px;border: 1px solid #ced4da;padding: 10px;" placeholder="">{{ old('notes', $userInfo->notes) }}</textarea>
                                            @error('notes')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bxptyrtmain">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="formprt p-0 mb-3">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <button type="submit" class="ptrbtn">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        
                        <form method="POST" action="{{ url('server/update-server-password-info') }}">
                            @csrf
                            <div class="bxptyrtmain">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="hdnngprt text-center">
                                            <h3>Change Password</h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3  material-textfield position-relative">
                                            <label for="case-number">Password :</label>
                                            <input type="password" class="form-control" name="password" id="password"
                                                placeholder="Password" required>
                                                <a href="#!" class="hide_unhide" id="hide_unhide_password"><i class="fa fa-eye"
                                                        aria-hidden="true"></i></a>
                                                @error('password')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3  material-textfield position-relative">
                                            <label for="case-number">Confirm Password :</label>

                                            <input type="password" class="form-control" name="confirm_password"
                                                id="confirm_password" placeholder="Confirm Password" required>
                                                <a href="#!" class="hide_unhide" id="hide_unhide_confirm_password"><i class="fa fa-eye"
                                                        aria-hidden="true"></i></a>
                                                @error('confirm_password')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bxptyrtmain">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="formprt p-0 mb-3">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <button type="submit" class="ptrbtn">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom_js')
    <script src="https://staxjs.staxpayments.com/stax.js?nocache=2"></script>
    <script>
        $("input[name='payment_type']").on('change', function(e) {
            e.preventDefault();

            if ($(this).val() == 'ACH') {
                $("#ach-type").show();
                $("#card-type").hide();
            } else {
                $("#ach-type").hide();
                $("#card-type").show();
            }
        });

        var staxjs = new StaxJs("{{ env('STAX_FRONTEND_KEY') }}", {
            number: {
                id: 'card-number', // the html id of the div you want to contain the credit card number field
                placeholder: '0000 0000 0000 0000', // the placeholder the field should contain
                style: 'height: 30px;border: 1px solid #ced4da;font-size: 15 px;padding: 0.375rem 0.75rem;border-radius: 0.25rem;', // the style to apply to the field
                type: 'text', // the input type (optional)
                format: 'prettyFormat' // the formatting of the CC number (prettyFormat || plainFormat || maskedFormat)
            },
            cvv: {
                id: 'card-cvv', // the html id of the div you want to contain the cvv field
                placeholder: 'CVV', // the placeholder the field should contain
                style: 'height: 30px;border: 1px solid #ced4da;font-size: 15 px;padding: 0.375rem 0.75rem;border-radius: 0.25rem;', // the style to apply to the field
                type: 'text' // the input type (optional)
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            var input = $('#phone').val();

            if (isValidPhoneNumber(input)) {
                // updateMobileCarrier();
                $("#mobile_carrier").attr('disabled', false);
            } else {
                $("#mobile_carrier").attr('disabled', true);
                $("#mobile_carrier").val('');
            }
        });

        var passwordType = 'password';
        $("#hide_unhide_password").on('click', function(e) {
            if (passwordType === 'password') {
                $("#password").attr('type', 'text');
                passwordType = 'text';
            } else {
                $("#password").attr('type', 'password');
                passwordType = 'password';
            }
        })

        $('#phone').on('input', function() {
            var input = $(this).val();

            if (isValidPhoneNumber(input)) {
                // updateMobileCarrier();
                $("#mobile_carrier").attr('disabled', false);
            } else {
                $("#mobile_carrier").attr('disabled', true);
                $("#mobile_carrier").val('');
            }
        });

        function isValidPhoneNumber(number) {
            // Example validation: 10-15 digits, numeric characters only
            var phoneRegex = /^\+?1?[-. ]?\(?\d{3}\)?[-. ]?\d{3}[-. ]?\d{4}$/;
            return phoneRegex.test(number);
        }

        var passwordType = 'password';
        $("#hide_unhide_confirm_password").on('click', function(e) {
            if (passwordType === 'password') {
                $("#confirm_password").attr('type', 'text');
                passwordType = 'text';
            } else {
                $("#confirm_password").attr('type', 'password');
                passwordType = 'password';
            }
        })
    </script>
@endsection
