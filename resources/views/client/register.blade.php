@extends('commons.auth')

@section('title', 'Register | Countrywide Process')
@section('content')
    <section class="registrsecty py-5">
        <div class="container">
            <div class="row g-0">
                <div class="col-md-4">
                    <div class="lftprt">
                        <div>
                            <h2>Already a member?</h2>
                            <p>To keep track on your dashboard please login with your personal info.</p>
                            <div class="btnprt mt-4">
                                <a href="{{ url('/') }}" class="lgmnbtn">Login</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 text-center">
                    <div class="rghtprt">
                        <form method="post" action="{{ route('userinformation_form_store') }}">
                            <input type="hidden" name="owner_id" value="{{ $ownerId }}">
                            <input type="hidden" name="role" value="{{ $role }}">
                            <input type="hidden" name="payment_token" id="payment_token">
                            <input type="hidden" name="stax_customer_id" id="stax_customer_id">
                            @csrf
                            <h2>Create Account</h2>
                            <div class="mdlicns mt-4 d-none">
                                <ul>
                                    <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                    <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                    <li><a href="#"><i class="fa fa-github" aria-hidden="true"></i></a></li>
                                </ul>
                            </div>
                            <div class="infost mt-4">
                                <ul>
                                    <li>User Information <a href="#!" id="step-1-progress" class="active">1</a>
                                    </li>
                                    <li>Account Information <a href="#!" id="step-2-progress">2</a></li>
                                    <li>Payment Information <a href="#!" id="step-3-progress">3</a></li>
                                </ul>
                            </div>
                            <div class="cform mt-4" id="step-1">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-4 material-textfield">
                                            <input type="text" id="first_name" name="fname" value="{{ old('fname') }}" required>
                                            <label>First Name</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-4 material-textfield">
                                            <input type="text" type="text" id="last_name" name="lname" value="{{ old('lname') }}" required>
                                            <label for="">Last Name</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-4 material-textfield">
                                            <input type="tel" id="phone"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '');" id="phone" name="phone"
                                                value="{{ old('phone') }}" required>
                                            <label for="">Phone</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-4 material-textfield">
                                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                                            <label for="">Email</label>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="row position-relative">
                                            <div class="col-md-6">
                                                <div class="mb-4 material-textfield position-relative">
                                                    <input type="password" id="password" name="password" value="{{ old('password') }}" required>
                                                    <label for="">Password</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-4 material-textfield">
                                                    <input type="password" id="confirmed_password"
                                                        name="confirmed_password" value="{{ old('confirmed_password') }}" required>
                                                    <label for="">Confirm Password</label>
                                                </div>
                                            </div>
                                            <small class="password-text">Password must be at least 8 upper and lower
                                                case
                                                characters with a
                                                number.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-4">
                                            <label for="Last Name" class="sect">Attorney<span class="required-field">
                                                    *
                                                </span> <input type="checkbox" id="attorney"
                                                    name="attorney"></label>
                                            <input placeholder="Enter Bar Id" type="text" class="form-control"
                                                id="bar_id" name="bar_id" value="{{ old('bar_id') }}" readonly="">
                                        </div>
                                    </div>
                                    <div class="col-md-4 language-select">
                                        <div class="mb-3">
                                            <label for="Type of Account">How did you hear
                                                of us?<span class="required-field"> * </span></label>
                                            <select class="valid form-select" id="referral" name="referral">
                                                <option value="" selected="">How did you hear of us?</option>
                                                <option value="Google" {{ old('referral') == 'Google' ? 'selected' : '' }}>Google</option>
                                                <option value="Yahoo" {{ old('referral') == 'Yahoo' ? 'selected' : '' }}>Yahoo</option>
                                                <option value="MSN" {{ old('referral') == 'MSN' ? 'selected' : '' }}>MSN
                                                </option>
                                                <option value="LSI or ALA" {{ old('referral') == 'LSI or ALA' ? 'selected' : '' }}>LSI or ALA
                                                </option>
                                                <option value="Referral/Friend" {{ old('referral') == 'Referral/Friend' ? 'selected' : '' }}>Referral/Friend</option>
                                                <option value="Seminar/Conference" {{ old('referral') == 'Seminar/Conference' ? 'selected' : '' }}>Seminar/Conference
                                                </option>
                                                <option value="Mail or Email Promotion" {{ old('referral') == 'Mail or Email Promotion' ? 'selected' : '' }}>Mail or Email
                                                    Promotion
                                                </option>
                                                <option value="Legal Publication" {{ old('referral') == 'Legal Publication' ? 'selected' : '' }}>Legal Publication
                                                </option>
                                                <option value="Other" {{ old('referral') == 'Other' ? 'selected' : '' }}>Other
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Display All Validation Errors -->
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <div class="col-md-4 language-select" id="other-wrapper" style="display: none">
                                        <div class="mb-3">
                                            <label for="">Other Info</label>
                                            <input placeholder="Please Specify" type="text" class="form-control"
                                                id="referral_other" name="referral_other" value="{{ old('referral_other') }}" required>
                                        </div>
                                    </div>
                                    <div class="actnbtns mt-5 text-center">
                                        <ul>
                                            <li><a href="javascript:void(0)" class="penqbtn next-step">Next</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="cform mt-4 d-none" id="step-2">
                                <div class="row">
                                    <div class="col-md-6 language-select">
                                        <div class="mb-3">
                                            <label for="Type of Account" class="sect">Type of
                                                Account<span class="required-field"> * </span></label>
                                            <select class="valid form-select" aria-invalid="false"
                                                title="How Did You Hear of Us?" id="department" name="deperment" required="">
                                                <option value="" selected="">Choose Type of Account
                                                </option>
                                                <option value="Law Firm/Legal Department" {{ old('referral') == 'Law Firm/Legal Department' ? 'selected' : '' }}>Law Firm/Legal
                                                    Department
                                                </option>
                                                <option value="Party Without Attorney" {{ old('referral') == 'Party Without Attorney' ? 'selected' : '' }}>Party Without
                                                    Attorney
                                                </option>
                                                <option value="Insurance Company" {{ old('referral') == 'Insurance Company' ? 'selected' : '' }}>Insurance Company
                                                </option>
                                                <option value="Government Agency" {{ old('referral') == 'Government Agency' ? 'selected' : '' }}>Government Agency
                                                </option>
                                                <option value="eFiling Fee Waiver (Pro Per)" {{ old('referral') == 'eFiling Fee Waiver (Pro Per)' ? 'selected' : '' }}>eFiling Fee
                                                    Waiver (Pro Per)
                                                </option>
                                                <option value="Affiliate Partner" {{ old('referral') == 'Affiliate Partner' ? 'selected' : '' }}>Affiliate Partner
                                                </option>
                                                <option value="Paralegal" {{ old('referral') == 'Paralegal' ? 'selected' : '' }}>Paralegal
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 account-info">
                                        <div class="mb-3">
                                            <label for="Account Name" class="sect">Account (Firm) Name <span
                                                    class="required-field"> * </span></label>
                                            <input type="text" autocomplete="new-acc_name"
                                                placeholder="Enter Account Name" class="form-control" id="acc_name"
                                                name="acc_name" value="{{ old('acc_name') }}" required="">
                                        </div>
                                    </div>
                                    <div class="col-md-6 account-info">
                                        <div class="mb-3">
                                            <label for="Enter Business Name or Firm Address" class="sect">Enter
                                                Business
                                                Name
                                                or Address <span class="required-field"> * </span></label>
                                            <input type="text" oninput="addressVal('#address')"
                                                placeholder="Enter Business Name or Address" class="form-control"
                                                id="address" name="address" value="{{ old('address') }}" required="">
                                        </div>
                                    </div>
                                    <label for="Last Name" class="sect mb-3">The same as the person registering  <input type="checkbox" id="same_pr"
                                            name="same_pr"></label>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Primary Billing Name" class="sect">Primary
                                                Billing Name <span class="required-field"> * </span></label>
                                            <input type="text" placeholder="Enter Primary Billing Name"
                                                class="form-control" id="primary_billing_name"
                                                name="primary_billing_name" value="{{ old('primary_billing_name') }}" required="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Primary Billing Email" class="sect">Primary
                                                Billing Email <span class="required-field"> * </span></label>
                                            <input type="email" placeholder="Enter Primary Billing Email"
                                                class="form-control" id="primary_billing_email"
                                                name="primary_billing_email" value="{{ old('primary_billing_email') }}" required="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Primary Billing Phone" class="sect">Primary
                                                Billing Phone <span class="required-field"> * </span></label>
                                            <input type="tel"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                                placeholder="Enter Primary Billing Phone" class="form-control"
                                                id="primary_billing_phone" name="primary_billing_phone"
                                                value="{{ old('primary_billing_phone') }}" required="">
                                        </div>
                                    </div>
                                    <div class="col-md-12 business-type" style="display: none">
                                        <div class="hdprt2 mb-3">
                                            <div>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input type="radio" class="form-check-input" name="status"
                                                            value="Individual" {{ old('status') == 'Individual' ? 'checked' : '' }}> Individual
                                                    </label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input type="radio" class="form-check-input" name="status"
                                                            value="Company" {{ old('status') == 'Company' ? 'checked' : '' }}> Company
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="hdprt2">
                                            <div>
                                                <span>Billing Code on Invoice? :</span>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input type="radio" name="invoice_code" value="Yes" {{ old('invoice_code') == 'Yes' ? 'checked' : '' }}>
                                                        Yes
                                                    </label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input checked="" type="radio" name="invoice_code" value="No" {{ old('invoice_code') == 'No' ? 'checked' : '' }}>
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="actnbtns mt-5 text-center">
                                        <ul>
                                            <li><a href="javascript:void(0)" class="penqbtn prev-step">Previous</a>
                                            </li>
                                            <li><a href="javascript:void(0)" class="penqbtn next-step">Next</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="cform mt-4 d-none" id="step-3">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <div class="form-group form-check">
                                                <input type="checkbox" class="form-check-input" id="open_credit"
                                                    name="open_credit" value="yes" {{ old('invoice_code') == 'yes' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="open_credit">
                                                    Do you want open Credit?</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="hdprt2 mb-3">
                                        <div>
                                            <span>Payment Type :</span><span class="required-field"> * </span>
                                            <div class="form-check-inline">
                                                <label class="form-check-label">
                                                    <input type="radio" name="payment_type" value="ACH"
                                                        checked=""> ACH
                                                </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="form-check-label">
                                                    <input type="radio" name="payment_type" value="Credit Card">
                                                    Credit
                                                    Card
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" id="ach-payment">
                                        <div class="col-md-4 language-select">
                                            <div class="mb-3">
                                                <label for="Select Option" class="sect">Select Option<span
                                                        class="required-field"> * </span></label>
                                                <select class="valid form-select" aria-invalid="false"
                                                    name="checking" required="">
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
                                    </div>
                                    <div class="row" id="card-payment" style="display: none">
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
                                                <select class="valid form-select" aria-invalid="false"
                                                    name="expiry_month" id="expiry_month" value="{{ old('fname') }}" required="">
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
                                                <select class="valid form-select" aria-invalid="false"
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
                                <div class="cform cmnpart ">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <div class="form-group form-check">
                                                    <input type="checkbox" class="form-check-input" id="same_address"
                                                        name="same_address" value="yes" {{ old('same_address') == 'yes' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="same_address">
                                                        Uncheck this box if the address below is not the address
                                                        that appears on your bank statement.</label>
                                                </div>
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
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="">Enter State<span class="required-field"> *
                                                    </span></label>
                                                <input type="text" class="form-control" id="business_state"
                                                    placeholder="Enter State" name="business_state" value="{{ old('business_state') }}" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="">Enter City<span class="required-field"> *
                                                    </span></label>
                                                <input type="text" class="form-control" id="business_city"
                                                    placeholder="Enter City" name="business_city" value="{{ old('business_city') }}" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="">Enter Zipcode<span class="required-field"> *
                                                    </span></label>
                                                <input type="text" class="form-control" id="business_zipcode"
                                                    placeholder="Enter Zipcode" name="business_zipcode" value="{{ old('business_zipcode') }}" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group form-check">
                                                <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                                    name="terms_condition" value="yes" {{ old('terms_condition') == 'yes' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="exampleCheck1"> I Agree
                                                    to Countrywide Process's Terms of Service .</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="actnbtns mt-5 text-center">
                                    <ul>
                                        <li><a href="javascript:void(0)" class="penqbtn prev-step">Previous</a>
                                        </li>
                                        <li><a id="submitButton" href="javascript:void(0)"
                                                class="penqbtn ">Submit</a></li>
                                    </ul>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>    
@endsection

@section('script')
    
@if (session('success'))
    <script>
        toastr.success('{{ session('success') }}');
    </script>
@elseif (session('error'))
    <script>
        toastr.error('{{ session('error') }}');
    </script>
@endif

<script>
    $(document).ready(function() {
        $('#bank_acc_number, #bank_routing_number').on('input', function() {
            // Remove any non-numeric characters
            $(this).val($(this).val().replace(/[^0-9]/g, ''));
        });

        $('#bank_acc_number, #bank_routing_number').on('keypress', function(e) {
            // If the key pressed is not a number, prevent the default action
            if (e.which < 48 || e.which > 57) {
                e.preventDefault();
            }
        });

        var phoneNumberCleave = new Cleave('#phone', {
            phone: true,
            phoneRegionCode: 'US' // Specify the region code for US phone numbers
        });

        var primaryBillingPhoneNumberCleave = new Cleave('#primary_billing_phone', {
            phone: true,
            phoneRegionCode: 'US' // Specify the region code for US phone numbers
        });
    });
    $("#department").on('change', function(e) {
        e.preventDefault();

        var val = $(this).val();
        switch (val) {
            case 'Party Without Attorney':
                $('input[name="status"]').prop('checked', false);
                $(".account-info").hide();
                $(".account-info input").val('');
                $(".account-info input").prop('required', false);
                $(".business-type").val('');
                $(".business-type").show('');
                $("input[name='invoice_code'][value='No']").prop('checked', true);
                $("input[name='invoice_code']").prop('disabled', false);
                break;
            case 'Law Firm/Legal Department':
                $(".account-info input").prop('required', true);
                $(".account-info").show();
                $(".business-type").hide('');
                $(".business-type").val('');
                $("input[name='invoice_code'][value='Yes']").prop('checked', true);
                $("input[name='invoice_code']").prop('disabled', false);
                break;
            case 'Insurance Company':
                $(".account-info input").prop('required', true);
                $(".account-info").show();
                $(".business-type").hide('');
                $(".business-type").val('');
                $("input[name='invoice_code'][value='No']").prop('checked', true);
                $("input[name='invoice_code']").prop('disabled', false);
                break;
            case 'Government Agency':
                $(".account-info input").prop('required', true);
                $(".account-info").show();
                $(".business-type").hide('');
                $(".business-type").val('');
                $("input[name='invoice_code'][value='No']").prop('checked', true);
                $("input[name='invoice_code']").prop('disabled', false);
                break;
            case 'eFiling Fee Waiver (Pro Per)':
                $(".account-info input").prop('required', true);
                $(".account-info").show();
                $(".business-type").hide('');
                $(".business-type").val('');
                $("input[name='invoice_code']").prop('disabled', true);
                break;
            case 'Paralegal':
                $(".account-info input").prop('required', true);
                $(".account-info").show();
                $(".business-type").hide('');
                $(".business-type").val('');
                $("input[name='invoice_code'][value='No']").prop('checked', true);
                $("input[name='invoice_code']").prop('disabled', false);
                break;
            case 'Affiliate Partner':
                $(".account-info input").prop('required', true);
                $(".account-info").show();
                $(".business-type").hide('');
                $(".business-type").val('');
                $("input[name='invoice_code'][value='No']").prop('checked', true);
                $("input[name='invoice_code']").prop('disabled', false);
                break;
        }
    })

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
                    
        $("#submitButton").prop('disabled', true);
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
                address_state: $("#business_state").val(),
                address_zip: $("#business_zipcode").val(),
                reference: "23452",
                method: 'card',
                validate: false,
            };

        } else {
            var extraDetails = {
                email: $("#primary_billing_email").val(),
                company: $("#acc_name").val(),
                firstname: $("#first_name").val(),
                lastname: $("#last_name").val(),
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
                address_state: $("#business_state").val(),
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

    var step = 1;
    var errorStr = 'Please fill in all the fields carefully';

    $("input[name='payment_type']").on('change', function(e) {
        e.preventDefault();

        if ($(this).val() == 'ACH') {
            $("#ach-payment").show();
            $("#card-payment").hide();

            $("#card-payment input").prop('required', false);
            $("#card-payment select").prop('required', false);

            $("#ach-payment input").prop('required', true);
            $("#ach-payment select").prop('required', true);
        } else {
            $("#ach-payment").hide();
            $("#card-payment").show();

            $("#ach-payment input").prop('required', false);
            $("#ach-payment select").prop('required', false);

            $("#card-payment input").prop('required', true);
            $("#card-payment select").prop('required', true);
        }
    });
    
     function isExistEmail(email) {
        const checkemail = email;
    
        $.ajax({
            url: '/check-email',
            type: 'POST',
            data: { email: checkemail },
             headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                return response.exists;
            }
        });
    }

    function isValidEmail(email) {
        // Regular expression for validating an Email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidPassword(password) {
        var regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
        return regex.test(password);
    }

    $(".prev-step").on('click', function(e) {
        e.preventDefault();

        $("#step-" + step).addClass('d-none');
        $("#step-" + step + "-progress").removeClass('active');

        step--;
        $("#step-" + step).removeClass('d-none');
        $("#step-" + step + "-progress").addClass('active');
    })

    $(".next-step").on('click', function(e) {
        e.preventDefault();
        
        var isValid = true;
        errorStr = '';

        $('#step-' + step + ' [required]').each(function() {
            var name = $(this).attr("name");
            var placeholder = $(this).next('label').html() || $(this).prev('label').html() || $(this)
                .prev().html();
            var val = $(this).val().trim();

            if (val !== '') {

                switch (name) {
                    case "email":
                        if (!isValidEmail(val)) {
                            errorStr += placeholder + ' is not a valid email.<br> ';
                            isValid = false;
                        }
                        break;
                    case "password":
                        if (!isValidPassword(val)) {
                            errorStr += placeholder + ' is not a valid password.<br> ';
                            isValid = false;
                        }

                    case "confirmed_password":
                        if ($("#confirmed_password").val() != $("#password").val()) {
                            errorStr += placeholder + ' does not match with password.<br>';
                            isValid = false;
                        }
                }

            } else {
                errorStr += placeholder + ' is value="{{ old('fname') }}" required.<br>';
                isValid = false;
            }
        });


        if (!isValid) {
            return toastr.error(errorStr);
        } else {
            if( step === 1 ) {
                 $.ajax({
                url: '/check-email',
                type: 'POST',
                data: { email: $("#email").val() },
                 headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    if( res.exists ) {
                        errorStr += 'Email already exists ';
                        isValid = false;
                        
                        return toastr.error(errorStr);
                    } else {
                        $("#step-" + step).addClass('d-none');
                        $("#step-" + step + "-progress").removeClass('active');
        
                        step++;
                        $("#step-" + step).removeClass('d-none');
                        $("#step-" + step + "-progress").addClass('active');
                    }
                }
            });
            }else if(step === 2){
                 $.ajax({
                url: '/check-billingemail',
                type: 'POST',
                data: { email: $("#primary_billing_email").val() },
                 headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    
                    if( res.exists ) {
                        errorStr += 'Billing Email already exists ';
                        isValid = false;
                        
                        return toastr.error(errorStr);
                    } else {
                        $("#step-" + step).addClass('d-none');
                        $("#step-" + step + "-progress").removeClass('active');
        
                        step++;
                        $("#step-" + step).removeClass('d-none');
                        $("#step-" + step + "-progress").addClass('active');
                    }
                }
            });
            }
           
        }


    })


    $("#referral").on('change', function(e) {
        e.preventDefault();

        switch ($(this).val()) {
            case 'LSI or ALA':
            case 'Other':
                $('#referral_other').prop('placeholder', 'Please specify');
                $('#referral_other').prop('required', true);
                $("#other-wrapper").show();
                break;
            case 'Referral/Friend':
                $('#referral_other').prop('placeholder', 'Name of person');
                $('#referral_other').prop('required', true);
                $("#other-wrapper").show();
                break;
            case 'Seminar/Conference':
                $('#referral_other').prop('placeholder', 'Name of conference');
                $('#referral_other').prop('required', true);
                $("#other-wrapper").show();
                break;
            case 'Mail or Email Promotion':
                $('#referral_other').prop('placeholder', 'Promotion code');
                $('#referral_other').prop('required', true);
                $("#other-wrapper").show();
                break;

            case 'Legal Publication':
                $('#referral_other').prop('placeholder', 'Name of publication');
                $('#referral_other').prop('required', true);
                $("#other-wrapper").show();
                break;

            default:
                $('#referral_other').prop('required', false);
                $("#other-wrapper").hide();
                break;
        }
    })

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

    $("#same_pr").on('click', function(e) {
        samePR();
    });

    $("#fname").on('input', function(e) {
        samePR();
    });

    $("#lname").on('input', function(e) {
        samePR();
    });

    $("#email").on('input', function(e) {
        samePR();
    });

    $("#phone").on('input', function(e) {
        samePR();
    });

    $("#same_address").on('click', function(e) {
        if ($(this).prop('checked')) {
            $("#business_name").prop("readonly", false);
        } else {
            $("#business_name").val($("#address").val());
            $("#business_name").prop("readonly", true);
        }
    });

    function samePR() {
        if ($("#same_pr").prop('checked') == true) {
            $('#primary_billing_name').val($('#first_name').val() + ' ' + $('#last_name').val());
            $('#primary_billing_email').val($('#email').val());
            $('#primary_billing_phone').val($('#phone').val());
        } else {
            $('#primary_billing_name').val('');
            $('#primary_billing_email').val('');
            $('#primary_billing_phone').val('');
        }
    }

    function addressVal(elm) {
        let autocomplete;
        var addressField = document.querySelector(elm);

        autocomplete = new google.maps.places.Autocomplete(addressField, {
            componentRestrictions: {
                country: ["us"]
            },
            fields: ["address_components", "geometry", "formatted_address", "name"],
            types: ["geocode", "establishment"],
        });

        autocomplete.addListener("place_changed", function() {
            var place = autocomplete.getPlace();

            for (var i = 0; i < place.address_components.length; i++) {
                var component = place.address_components[i];
                if (component.types.includes('postal_code')) {
                    zip = component.long_name;
                    break;
                }
            }

            if (zip != '') {
                $(addressField).val(addressField.value + ', ' + zip);
            }

            $("#business_name").val(addressField.value);
        });

        addressField.focus();
    }

    $('input[name="status"]').on('change', function() {
        if ($('input[name="status"]:checked').length > 0) {
            $(".account-info").show();
        }
    });
</script>
    
@endsection