@extends('commons.main')
@section('content')
    <div class="model-wrapper">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">User Information</h5>
        </div>
        <div class="modal-body">
            <form class="row" action="{{ route('userinformation_form_store_by_admin') }}" method="POST">
                <input type="hidden" name="owner_id" value="{{ $ownerId }}">
                <input type="hidden" name="role" value="{{ $role }}">
                <input type="hidden" name="payment_token" id="payment_token">
                <input type="hidden" name="stax_customer_id" id="stax_customer_id">
                @csrf
                <input type="hidden" name="referral" value="">
                <input type="hidden" name="referral_other" value="">
            
                <div class="col-md-6 mb-4">
                    <label for="name" class="form-label">First Name:<span class="required-field">*</span></label>
                    <input type="text" class="form-control" name="fname" value="{{ old('fname') }}">
                    @error('fname')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            
                <div class="col-md-6 mb-4">
                    <label for="name" class="form-label">Last Name:<span class="required-field">*</span></label>
                    <input type="text" class="form-control" name="lname" value="{{ old('lname') }}">
                    @error('lname')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="phone" class="form-label">Phone:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" id="phone" name="phone" value="{{ old('phone') }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="email" class="form-label">Email:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="email" class="form-control mb-2 mr-1 ml-1" name="email" value="{{ old('email') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <label for="password" class="form-label">Password:<span class="required-field">*</span></label>
                    <div class="cont_wrapper">
                        <input type="password" class="form-control mb-2 mr-1 ml-1" id="password" name="password" value="{{ old('password') }}" required>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <label for="confirm_password" class="form-label">Confirm Password:<span class="required-field">*</span></label>
                    <div class="cont_wrapper">
                        <input type="password" class="form-control mb-2 mr-1 ml-1" id="confirmed_password" name="confirmed_password" value="{{ old('confirmed_password') }}" required>
                    </div>
                </div>
                <div class="col-md-12">
                    <small class="password-text">Password must be at least 8 upper and lower case characters with a number.</small>
                </div>
            
                <div class="col-md-12">
                    <label for="Primary Contact" class="form-label">Primary Contact</label>
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label for="phone" class="form-label">Name:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" id="primary_contact_name" name="primary_contact_name" value="{{ old('primary_contact_name') }}">
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="email" class="form-label">Email:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="email" class="form-control mb-2 mr-1 ml-1" name="primary_contact_email" id="primary_contact_email" value="{{ old('primary_contact_email') }}">
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="phone_number" class="form-label">Phone Number:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" name="primary_contact_phone_number" id="primary_contact_phone_number" value="{{ old('primary_contact_phone_number') }}">
                            </div>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-12">
                    <label for="Secondary Contact" class="form-label">Secondary Contact</label>
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label for="phone" class="form-label">Name:</label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" id="secondary_contact_name" name="secondary_contact_name" value="{{ old('secondary_contact_name') }}">
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="email" class="form-label">Email:</label>
                            <div class="cont_wrapper">
                                <input type="email" class="form-control mb-2 mr-1 ml-1" name="secondary_contact_email" id="secondary_contact_email" value="{{ old('secondary_contact_email') }}">
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="phone_number" class="form-label">Phone Number:</label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" name="secondary_contact_phone_number" id="secondary_contact_phone_number" value="{{ old('secondary_contact_phone_number') }}">
                            </div>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-12 mb-4">
                    <label for="phone" class="form-label">Notes:</label>
                    <div class="cont_wrapper">
                        <textarea class="form-control" name="notes" id="notes">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="Select Option" class="sect">Select Payment Status<span
                                class="required-field"> * </span></label>
                        <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="payment_status" required="">
                            <option value="" selected="">Choose Payment Status
                            </option>
                            <option value="Secured - Payment Guarantee on file" {{ old('payment_status') == 'Secured - Payment Guarantee on file' ? 'selected' : '' }}>Secured - Payment Guarantee on file
                            </option>
                            <option value="Unsecured - No Guarantee on file" {{ old('payment_status') == 'Unsecured - No Guarantee on file' ? 'selected' : '' }}>Unsecured - No Guarantee on file
                            </option>
                            <option value="Payment Guarantee Required" {{ old('payment_status') == 'Payment Guarantee Required' ? 'selected' : '' }}>Payment Guarantee Required
                            </option>
                            <option value="Payment Warning" {{ old('payment_status') == 'Payment Warning' ? 'selected' : '' }}>Payment Warning
                            </option>
                            <option value="Collections" {{ old('payment_status') == 'Collections' ? 'selected' : '' }}>Collections
                            </option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="Select Option" class="sect">Select Payment Frequency<span class="required-field"> * </span></label>
                        <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="payment_frequency" required="">
                            <option value="" selected="">Choose Payment Frequncy
                            </option>
                            @foreach ($payment_frequency as $item)
                                <option value="{{ $item->id }}" {{ old('payment_frequency') == $item->id ? 'selected' : '' }}>{{ $item->name }}
                                </option>                                
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-12 mb-4">
                    <label for="pre_auth" class="form-label">Pre-auth required? :<span class="required-field"> * </span></label>
                    <div class="form-check-inline">
                        <label class="form-check-label" for="">
                        <input type="radio" name="pre_auth" value="Yes" {{ old('pre_auth') == 'Yes' ? 'checked' : '' }}> Yes </label>
                    </div>
                    <div class="form-check-inline">
                        <label class="form-check-label" for="">
                        <input checked="" type="radio" name="pre_auth" value="No" {{ old('pre_auth') == 'No' ? 'checked' : '' }}> No </label>
                    </div>
                </div>
            
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="attorney" class="form-label">Attorney
                            <input type="checkbox" id="attorney" name="attorney" {{ old('attorney') ? 'checked' : '' }}>
                        </label>
                        <input type="text" class="form-control" id="bar_id" name="bar_id" readonly value="{{ old('bar_id') }}">
                    </div>
                </div>
            
                <div class="col-md-6 mb-4">
                    <label for="deperment" class="form-label">Type of Account<span class="required-field"> *</span></label>
                    <select class="form-select form-select-sm form-control" aria-invalid="false" id="deperment" name="deperment">
                        <option value="" selected>Choose Type of Account</option>
                        <option value="Law Firm/Legal Department" {{ old('deperment') == 'Law Firm/Legal Department' ? 'selected' : '' }}>Law Firm/Legal Department</option>
                        <option value="Party Without Attorney" {{ old('deperment') == 'Party Without Attorney' ? 'selected' : '' }}>Party Without Attorney</option>
                        <option value="Insurance Company" {{ old('deperment') == 'Insurance Company' ? 'selected' : '' }}>Insurance Company</option>
                        <option value="Government Agency" {{ old('deperment') == 'Government Agency' ? 'selected' : '' }}>Government Agency</option>
                        <option value="eFiling Fee Waiver (Pro Per)" {{ old('deperment') == 'eFiling Fee Waiver (Pro Per)' ? 'selected' : '' }}>eFiling Fee Waiver (Pro Per)</option>
                        <option value="Affiliate Partner" {{ old('deperment') == 'Affiliate Partner' ? 'selected' : '' }}>Affiliate Partner</option>
                        <option value="Paralegal" {{ old('deperment') == 'Paralegal' ? 'selected' : '' }}>Paralegal</option>
                    </select>
                </div>

                <div class="col-md-6 account-info">
                    <div class="mb-3">
                        <label for="Account Name" class="form-label">Account Name <span
                                class="required-field"> * </span></label>
                        <input type="text" autocomplete="new-acc_name"
                            placeholder="Enter Account Name" class="form-control" id="acc_name"
                            name="acc_name" value="{{ old('acc_name') }}" required="">
                    </div>
                </div>
                <div class="col-md-6 account-info">
                    <div class="mb-3">
                        <label for="Enter Business Name or Address" class="form-label">Enter Business Name or Address</label>
                        <input type="text" oninput="addressVal('#address')"
                            placeholder="Enter Business Name or Address" class="form-control"
                            id="address" name="address" value="{{ old('address') }}" required="">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="Primary Billing Name" class="form-label">Primary
                            Billing Name <span class="required-field"> * </span></label>
                        <input type="text" placeholder="Enter Primary Billing Name"
                            class="form-control" id="primary_billing_name"
                            name="primary_billing_name" value="{{ old('primary_billing_name') }}" required="">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="Primary Billing Email" class="form-label">Primary
                            Billing Email <span class="required-field"> * </span></label>
                        <input type="email" placeholder="Enter Primary Billing Email"
                            class="form-control" id="primary_billing_email"
                            name="primary_billing_email" value="{{ old('primary_billing_email') }}" required="">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="Primary Billing Phone" class="form-label">Primary
                            Billing Phone <span class="required-field"> * </span></label>
                        <input type="tel"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                            placeholder="Enter Primary Billing Phone" class="form-control"
                            id="primary_billing_phone" name="primary_billing_phone"
                            value="{{ old('primary_billing_phone') }}" required="">
                    </div>
                </div>                                    
                <div class="col-md-6 mb-4">
                    <label for="service_office" class="form-label">Service Office<span class="required-field"> * </span></label>
                    <select class="form-select form-select-sm form-control" aria-invalid="false" id="office_id" name="office_id" required>
                        <option value="" selected>Select</option>
                        @foreach ($offices as $office)
                            <option value="{{ $office->id }}" {{ old('office_id') == $office->id ? 'selected' : '' }}>{{ $office->name }}</option>                                                    
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 business-type" style="display: none">
                    <div class="form-check mb-4">
                        <input type="radio" class="form-check-input" name="status"
                            value="Individual" {{ old('status') == 'Individual' ? 'checked' : '' }} style="margin-left:0;">
                        <label class="form-check-label"> Individual </label>
                    </div>
                    <div class="form-check mb-4">
                        <input type="radio" class="form-check-input" name="status"
                            value="Company" {{ old('status') == 'Company' ? 'checked' : '' }} style="margin-left:0;">
                        <label class="form-check-label"> Company </label>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <label for="billing_code" class="form-label">Billing Code on Invoice? :</label>
                    <div class="form-check-inline">
                        <label class="form-check-label" for="">
                        <input type="radio" name="invoice_code" value="Yes" {{ old('invoice_code') == 'Yes' ? 'checked' : '' }}> Yes </label>
                    </div>
                    <div class="form-check-inline">
                        <label class="form-check-label" for="">
                        <input checked="" type="radio" name="invoice_code" value="No" {{ old('invoice_code') == 'No' ? 'checked' : '' }}> No </label>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <label for="attorney" class="form-label">
                        <input type="checkbox" id="open_credit"
                        name="open_credit" value="yes" {{ old('invoice_code') == 'yes' ? 'checked' : '' }}>
                        Open Credit
                    </label>
                </div>
                <div class="col-md-4 mb-4">
                    <span>Payment Type :</span><span class="required-field"> * </span>
                    <div class="form-check-inline">
                        <label class="form-check-label">
                            <input type="radio" name="payment_type" value="ACH"
                            {{ old('payment_type', 'ACH') == 'ACH' ? 'checked' : '' }}> ACH
                        </label>
                    </div>
                    <div class="form-check-inline">
                        <label class="form-check-label">
                            <input type="radio" name="payment_type" value="Credit Card" {{ old('payment_type') == 'Credit Card' ? 'checked' : '' }}>
                            Credit
                            Card
                        </label>
                    </div>
                </div>
                <div class="col-md-12 {{ old('payment_type') == 'ACH' || !old('payment_type') ? '' : 'd-none' }}" id="ach-payment">
                    <div class="row">
                        <div class="col-md-4 language-select">
                            <div class="mb-3">
                                <label for="Select Option" class="sect">Select Option<span
                                        class="required-field"> * </span></label>
                                <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="checking" required="">
                                    <option value="" selected="">Choose Account Type
                                    </option>
                                    <option value="Business Checking" {{ old('checking') == 'Business Checking' ? 'selected' : '' }}>Business Checking
                                    </option>
                                    <option value="Personal Checking" {{ old('checking') == 'Personal Checking' ? 'selected' : '' }}>Personal Checking
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Tax ID <span class="required-field">
                                        *
                                    </span></label>
                                <input type="text" class="form-control" id="tax_id"
                                    placeholder="Enter Tax ID" name="tax_id" value="{{ old('tax_id') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Account Holder Name <span
                                        class="required-field"> *
                                    </span></label>
                                <input type="text" class="form-control" id="acc_holder_name"
                                    placeholder="Enter Account Holder Name" name="acc_holder_name"
                                    value="{{ old('acc_holder_name') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Bank Name <span
                                        class="required-field">
                                        *
                                    </span></label>
                                <input type="text" class="form-control" id="bank_name"
                                    placeholder="Enter Bank Name" name="bank_name" value="{{ old('bank_name') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Bank Account Number <span
                                        class="required-field"> *
                                    </span></label>
                                <input type="text" class="form-control" id="bank_acc_number"
                                    placeholder="Enter Bank Account Number" name="bank_acc_number"
                                    value="{{ old('bank_acc_number') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Bank Routing Number <span
                                        class="required-field"> *
                                    </span></label>
                                <input type="text" class="form-control" id="bank_routing_number"
                                    placeholder="Enter Bank Routing Number" name="bank_routing_number"
                                    value="{{ old('bank_routing_number') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Billing State <span
                                        class="required-field">
                                        *
                                    </span></label>
                                <input type="text" class="form-control" id="billing_state"
                                    placeholder="Enter Billing State" name="billing_state" value="{{ old('billing_state') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Billing City <span
                                        class="required-field"> *
                                    </span></label>
                                <input type="text" class="form-control" id="billing_city"
                                    placeholder="Enter Billing City" name="billing_city"
                                    value="{{ old('billing_city') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Billing Zip <span
                                        class="required-field"> *
                                    </span></label>
                                <input type="text" class="form-control" id="billing_zip"
                                    placeholder="Enter Billing Zip" name="billing_zip"
                                    value="{{ old('billing_zip') }}" required="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 {{ old('payment_type') == 'Credit Card' ? '' : 'd-none' }}" id="card-payment">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">First Name <span
                                        class="required-field">
                                        *
                                    </span></label>
                                <input type="text" autocomplete="new-first_name"
                                    class="form-control" id="card_first_name"
                                    placeholder="Enter First Name" name="card_first_name"
                                    value="{{ old('card_first_name') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Last Name <span
                                        class="required-field">
                                        *
                                    </span></label>
                                <input type="text" autocomplete="new-last_name"
                                    class="form-control" id="card_last_name"
                                    placeholder="Enter Last Name" name="card_last_name"
                                    value="{{ old('card_last_name') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Card Number <span
                                        class="required-field"> *
                                    </span></label>
                                <div style="height:45px;" id="card-number"></div>
                            </div>
                        </div>
                        <div class="col-md-4 ">
                            <div class="mb-3 language-select">
                                <label for="Select Option" class="sect">Expiration
                                    Month<span class="required-field"> * </span></label>
                                <select class="valid form-select form-select-sm form-control" aria-invalid="false"
                                    name="expiry_month" id="expiry_month" value="{{ old('expiry_month') }}" required="">
                                    <option selected="">Select Expiry Month</option>
                                    <option value="01">Jan</option>
                                    <option value="02">Feb</option>
                                    <option value="03">Mar</option>
                                    <option value="04">Apr</option>
                                    <option value="05">May</option>
                                    <option value="06">Jun</option>
                                    <option value="07">Jul</option>
                                    <option value="08">Aug</option>
                                    <option value="09">Sep</option>
                                    <option value="10">Oct</option>
                                    <option value="11">Nov</option>
                                    <option value="12">Dec</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 ">
                            <div class="mb-3 language-select">
                                <label for="Select Option" class="sect">Expiration Year<span
                                        class="required-field"> * </span></label>
                                <select class="valid form-select form-select-sm form-control" aria-invalid="false"
                                    name="expiry_year" id="expiry_year" required="">
                                    <option selected="">Select Expiry Year</option>
                                    @for($i=date('Y'); $i<=date('Y')+10 ;$i++)
                                    <option value="{{$i}}" {{ old('expiry_year') == $i ? 'selected' : '' }}>{{$i}}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="" class="sect">Cvv <span class="required-field"> *
                                    </span></label>
                                <div style="height:45px;" id="card-cvv"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                            <label class="form-label" for="same_address">
                            <input type="checkbox" id="same_address"
                                name="same_address" value="yes" {{ old('same_address') == 'yes' ? 'checked' : '' }}>
                                Uncheck this box if the address below is not the address
                                that appears on your bank statement.</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="">Enter Business Name or Address</label>
                        <input type="text" readonly="" class="form-control"
                            id="business_name" placeholder="Enter Business Name or Address"
                            name="business_name" value=" {{ old('business_name') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="">Enter State<span class="required-field"> *
                            </span></label>
                        <input type="text" class="form-control" id="business_state"
                            placeholder="Enter State" name="business_state" value="{{ old('business_state') }}" required="">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="">Enter City<span class="required-field"> *
                            </span></label>
                        <input type="text" class="form-control" id="business_city"
                            placeholder="Enter City" name="business_city" value="{{ old('business_city') }}" required="">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="">Enter Zipcode<span class="required-field"> *
                            </span></label>
                        <input type="text" class="form-control" id="business_zipcode"
                            placeholder="Enter Zipcode" name="business_zipcode" value="{{ old('business_zipcode') }}" required="">
                    </div>
                </div>
            
                <button id="submitButton" type="submit" class="btn btn-primary">Submit</button>
            </form>
            
        </div>
    </div>
@endsection
    
@section('custom_js')
<script>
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
    
    
    new Cleave('#phone', {
        phone: true,
        phoneRegionCode: 'US'
    });
    
    new Cleave('#primary_billing_phone', {
        phone: true,
        phoneRegionCode: 'US'
    }); 
    
    
    new Cleave('#primary_contact_phone_number', {
        phone: true,
        phoneRegionCode: 'US'
    });
    
    new Cleave('#secondary_contact_phone_number', {
        phone: true,
        phoneRegionCode: 'US'
    }); 

    var cleave = new Cleave('#card-number', {
        creditCard: true,
        onCreditCardTypeChanged: function(type) {}
    });

    var handlerUpdate;
    var zip = '';

    var submitButton = document.querySelector('#submitButton');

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


    staxjs.showCardForm();

    staxjs.on('card_form_complete', (message) => {
        // activate pay button
        submitButton.disabled = false;
    });
                    


    document.querySelector('#submitButton').onclick = (e) => {
        e.preventDefault();
        if ($("#business_city").val() == "") {
            return toastr.error("Please enter city");
        } else if ($("#business_state").val() == "") {
        return     toastr.error("Please enter state");
        } else if ($("#business_zipcode").val() == "") {
        return     toastr.error("Please enter zipcode");
        } 
                    
        var form = document.querySelector('form');
        if ($("input[name='payment_type']:checked").val() !== 'ACH') {
            var extraDetails = {
                total: 1, // 1$
                email: $("#primary_billing_email").val(),
                address_zip: zip,
                company: $("#acc_name").val(),
                firstname: $("#card_first_name").val(),
                lastname: $("#card_last_name").val(),
                month: $('#expiry_month').val(),
                year: $('#expiry_year').val(),
                phone: form.querySelector('input[name=phone]').value,
                address_1: $("#business_name").val(),
                address_city: $("#business_city").val(),
                state: $("#business_state").val(),
                address_zip: $("#business_zipcode").val(),
                reference: "23452",
                method: 'card',
                validate: false,
            };

        } else {
            var extraDetails = {
                email: $("#primary_billing_email").val(),
                company: $("#acc_name").val(),
                firstname: $("#fname").val(),
                lastname: $("#lname").val(),
                person_name: $("#acc_holder_name").val(),
                method: "bank",
                address_zip: zip,
                bank_type: "savings",
                bank_name: $('#bank_name').val(),
                bank_account: $('#bank_acc_number').val(),
                bank_routing: $('#bank_routing_number').val(),
                bank_holder_type: "personal",
                phone: form.querySelector('input[name=phone]').value,
                address_1: $("#business_name").val(),
                address_city: $("#business_city").val(),
                state: $("#business_state").val(),
                address_zip: $("#business_zipcode").val(),
                reference: "23452",
                validate: false,
                match_customer: false
            };
        }

        staxjs.tokenize(extraDetails).then((result) => {
            $("#submitButton").prop('disabled', false);
                if (result) {
                    $("#payment_token").val(result.id);
                    $("#stax_customer_id").val(result.customer_id);
                    form.submit();
                }
            })
            .catch((err) => {
                if ($("input[name='payment_type']:checked").val() === 'ACH') {
                    if (err.errors) {
                        var errorString = err.errors.join('<br>');
                    } else {

                        var errorString = "";
                        for (var key in err) {
                            if (err.hasOwnProperty(key)) {
                                var errors = err[key];
                                errorString += errors.join('<br>') + '<br>';
                            }
                        }
                    }
                    toastr.error(errorString);
                } else {
                    if ($("#card-cvv").val() == '') {
                        toastr.error("Card CVV is required");
                    } else {
                        if (err.address_state) {
                            toastr.error(err.address_state[0]);
                        } else {
                            toastr.error(err.message);
                        }
                    }
                }
        });
    }

    $("input[name='payment_type']").on('change', function(e) {
        e.preventDefault();

        if ($(this).val() == 'ACH') {
            $("#ach-payment").removeClass('d-none');
            $("#card-payment").addClass('d-none');

            $("#card-payment input").prop('required', false);
            $("#card-payment select").prop('required', false);

            $("#ach-payment input").prop('required', true);
            $("#ach-payment select").prop('required', true);
        } else {
            $("#ach-payment").addClass('d-none');
            $("#card-payment").removeClass('d-none');

            $("#ach-payment input").prop('required', false);
            $("#ach-payment select").prop('required', false);

            $("#card-payment input").prop('required', true);
            $("#card-payment select").prop('required', true);
        }
    });

    $("#same_address").on('click', function(e) {
        if ($(this).prop('checked')) {
            $("#business_name").prop("readonly", false);
        } else {
            $("#business_name").val($("#address").val());
            $("#business_name").prop("readonly", true);
        }
    })
</script>
@endsection
