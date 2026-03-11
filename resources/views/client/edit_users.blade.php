@extends('commons.main')
@section('content')
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="row">
                    <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                        <h3 class="font-weight-bold"><b><u>Account Information</u></b> </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card cardxyt mt-2">
                    <div class="card-body">
                        <form class="row" action="{{ route('update_users', ['id' => $adminData->id]) }}"
                            method="POST">
                            @csrf
                            @method('PUT')
                            <div class="col-md-6 mb-4">
                                <label for="exampleInputName" class="form-label">Role:<span
                                    class="required-field">*</span></label>
                                <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example"
                                    name="role">
                                    <option value="" selected disabled>Open this select menu</option>
                                    @if ($adminData->role == \App\Models\admin::ROLE_SUPER_ADMIN)
                                        <option value="{{ \App\Models\admin::ROLE_STAFF_ADMIN }}"
                                            {{ $adminData->role == \App\Models\admin::ROLE_STAFF_ADMIN ? 'selected' : '' }}>Staff
                                            Administrator</option>
                                    @else
                                        <option value="{{ \App\Models\admin::ROLE_STAFF }}" {{ $adminData->role == \App\Models\admin::ROLE_STAFF ? 'selected' : '' }}>Staff
                                        </option>
                                    @endif
                                    @if ($adminData->role == (\App\Models\admin::ROLE_SUPER_ADMIN || \App\Models\admin::ROLE_ATTORNEY_ADMIN || \App\Models\admin::ROLE_STAFF_ADMIN))
                                        <optgroup label="Admin">
                                            <option value="{{ \App\Models\admin::ROLE_ATTORNEY_ADMIN }}"
                                            {{ $adminData->role == \App\Models\admin::ROLE_ATTORNEY_ADMIN ? 'selected' : '' }}>Attorney Admin</option>
                                            <option value="{{ \App\Models\admin::ROLE_STAFF_ADMIN }}"
                                            {{ $adminData->role == \App\Models\admin::ROLE_STAFF_ADMIN ? 'selected' : '' }}>Staff Admin</option>
                                        </optgroup>
                                        
                                        <optgroup label="Staff">
                                            <option value="{{ \App\Models\admin::ROLE_ATTORNEY_STAFF_MEMBER }}"
                                            {{ $adminData->role == \App\Models\admin::ROLE_ATTORNEY_STAFF_MEMBER ? 'selected' : '' }}>Attorney Staff Member</option>
                                            <option value="{{ \App\Models\admin::ROLE_STAFF_MEMBER }}"
                                            {{ $adminData->role == \App\Models\admin::ROLE_STAFF_MEMBER ? 'selected' : '' }}>Staff Member</option>
                                        </optgroup>
                                    @elseif ($adminData->role == \App\Models\admin::ROLE_OWNER_ADMIN)
                                        <option value="{{ \App\Models\admin::ROLE_STAFF }}">Staff</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="exampleInputName" class="form-label">Name:<span
                                    class="required-field">*</span></label>
                                <input type="text" class="form-control" name="name" value="{{ $adminData->name }}">
                            </div>

                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="exampleInputContact" class="form-label">Email:<span
                                            class="required-field">*</span></label>
                                        <div class="cont_wrapper">
                                            <input type="text" class="form-control mb-2 mr-1 ml-1"
                                                aria-describedby="contact" name="email"
                                                value="{{ $adminData->email }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="exampleInputContact" class="form-label">Phone:<span
                                            class="required-field">*</span></label>
                                        <div class="cont_wrapper">
                                            <input type="text" id="phone" class="form-control mb-2 mr-1 ml-1"
                                                aria-describedby="contact" name="phone"
                                                value="{{ $adminData->phone }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="exampleInputAddress" class="form-label">Address 1:<span
                                    class="required-field">*</span></label>
                                <input type="text" class="form-control" id="exampleInputAddress"
                                    aria-describedby="address" name="address1"
                                    value="{{ isset($adminData->admin_info_single) ? $adminData->admin_info_single->address : '' }}">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="exampleInputCity" class="form-label">City:<span
                                    class="required-field">*</span></label>
                                <input type="text" class="form-control" id="exampleInputCity" aria-describedby="city"
                                    name="city"
                                    value="{{ isset($adminData->admin_info_single) ? $adminData->admin_info_single->billing_city : '' }}">
                            </div>
                            @php
                            $selectedState = $adminData->admin_info_single->billing_state;
                            @endphp
                            <div class="col-md-6 mb-4">
                                <label for="exampleInputAddress" class="form-label">State:<span
                                    class="required-field">*</span></label>
                                <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="state">
                                    <option value="AL" {{ $selectedState == 'AL' ? 'selected' : '' }}>ALABAMA</option>
                                    <option value="AK" {{ $selectedState == 'AK' ? 'selected' : '' }}>ALASKA</option>
                                    <option value="AS" {{ $selectedState == 'AS' ? 'selected' : '' }}>AMERICAN SAMOA</option>
                                    <option value="AZ" {{ $selectedState == 'AZ' ? 'selected' : '' }}>ARIZONA</option>
                                    <option value="AR" {{ $selectedState == 'AR' ? 'selected' : '' }}>ARKANSAS</option>
                                    <option value="CA" {{ $selectedState == 'CA' ? 'selected' : '' }}>CALIFORNIA</option>
                                    <option value="CO" {{ $selectedState == 'CO' ? 'selected' : '' }}>COLORADO</option>
                                    <option value="CT" {{ $selectedState == 'CT' ? 'selected' : '' }}>CONNECTICUT</option>
                                    <option value="DE" {{ $selectedState == 'DE' ? 'selected' : '' }}>DELAWARE</option>
                                    <option value="DC" {{ $selectedState == 'DC' ? 'selected' : '' }}>DISTRICT OF COLUMBIA</option>
                                    <option value="FM" {{ $selectedState == 'FM' ? 'selected' : '' }}>FEDERATED STATES OF MICRONESIA</option>
                                    <option value="FL" {{ $selectedState == 'FL' ? 'selected' : '' }}>FLORIDA</option>
                                    <option value="GA" {{ $selectedState == 'GA' ? 'selected' : '' }}>GEORGIA</option>
                                    <option value="GU" {{ $selectedState == 'GU' ? 'selected' : '' }}>GUAM GU</option>
                                    <option value="HI" {{ $selectedState == 'HI' ? 'selected' : '' }}>HAWAII</option>
                                    <option value="ID" {{ $selectedState == 'ID' ? 'selected' : '' }}>IDAHO</option>
                                    <option value="IL" {{ $selectedState == 'IL' ? 'selected' : '' }}>ILLINOIS</option>
                                    <option value="IN" {{ $selectedState == 'IN' ? 'selected' : '' }}>INDIANA</option>
                                    <option value="IA" {{ $selectedState == 'IA' ? 'selected' : '' }}>IOWA</option>
                                    <option value="KS" {{ $selectedState == 'KS' ? 'selected' : '' }}>KANSAS</option>
                                    <option value="KY" {{ $selectedState == 'KY' ? 'selected' : '' }}>KENTUCKY</option>
                                    <option value="LA" {{ $selectedState == 'LA' ? 'selected' : '' }}>LOUISIANA</option>
                                    <option value="ME" {{ $selectedState == 'ME' ? 'selected' : '' }}>MAINE</option>
                                    <option value="MH" {{ $selectedState == 'MH' ? 'selected' : '' }}>MARSHALL ISLANDS</option>
                                    <option value="MD" {{ $selectedState == 'MD' ? 'selected' : '' }}>MARYLAND</option>
                                    <option value="MA" {{ $selectedState == 'MA' ? 'selected' : '' }}>MASSACHUSETTS</option>
                                    <option value="MI" {{ $selectedState == 'MI' ? 'selected' : '' }}>MICHIGAN</option>
                                    <option value="MN" {{ $selectedState == 'MN' ? 'selected' : '' }}>MINNESOTA</option>
                                    <option value="MS" {{ $selectedState == 'MS' ? 'selected' : '' }}>MISSISSIPPI</option>
                                    <option value="MO" {{ $selectedState == 'MO' ? 'selected' : '' }}>MISSOURI</option>
                                    <option value="MT" {{ $selectedState == 'MT' ? 'selected' : '' }}>MONTANA</option>
                                    <option value="NE" {{ $selectedState == 'NE' ? 'selected' : '' }}>NEBRASKA</option>
                                    <option value="NV" {{ $selectedState == 'NV' ? 'selected' : '' }}>NEVADA</option>
                                    <option value="NH" {{ $selectedState == 'NH' ? 'selected' : '' }}>NEW HAMPSHIRE</option>
                                    <option value="NJ" {{ $selectedState == 'NJ' ? 'selected' : '' }}>NEW JERSEY</option>
                                    <option value="NM" {{ $selectedState == 'NM' ? 'selected' : '' }}>NEW MEXICO</option>
                                    <option value="NY" {{ $selectedState == 'NY' ? 'selected' : '' }}>NEW YORK</option>
                                    <option value="NC" {{ $selectedState == 'NC' ? 'selected' : '' }}>NORTH CAROLINA</option>
                                    <option value="ND" {{ $selectedState == 'ND' ? 'selected' : '' }}>NORTH DAKOTA</option>
                                    <option value="MP" {{ $selectedState == 'MP' ? 'selected' : '' }}>NORTHERN MARIANA ISLANDS</option>
                                    <option value="OH" {{ $selectedState == 'OH' ? 'selected' : '' }}>OHIO</option>
                                    <option value="OK" {{ $selectedState == 'OK' ? 'selected' : '' }}>OKLAHOMA</option>
                                    <option value="OR" {{ $selectedState == 'OR' ? 'selected' : '' }}>OREGON</option>
                                    <option value="PW" {{ $selectedState == 'PW' ? 'selected' : '' }}>PALAU</option>
                                    <option value="PA" {{ $selectedState == 'PA' ? 'selected' : '' }}>PENNSYLVANIA</option>
                                    <option value="PR" {{ $selectedState == 'PR' ? 'selected' : '' }}>PUERTO RICO</option>
                                    <option value="RI" {{ $selectedState == 'RI' ? 'selected' : '' }}>RHODE ISLAND</option>
                                    <option value="SC" {{ $selectedState == 'SC' ? 'selected' : '' }}>SOUTH CAROLINA</option>
                                    <option value="SD" {{ $selectedState == 'SD' ? 'selected' : '' }}>SOUTH DAKOTA</option>
                                    <option value="TN" {{ $selectedState == 'TN' ? 'selected' : '' }}>TENNESSEE</option>
                                    <option value="TX" {{ $selectedState == 'TX' ? 'selected' : '' }}>TEXAS</option>
                                    <option value="UT" {{ $selectedState == 'UT' ? 'selected' : '' }}>UTAH</option>
                                    <option value="VT" {{ $selectedState == 'VT' ? 'selected' : '' }}>VERMONT</option>
                                    <option value="VI" {{ $selectedState == 'VI' ? 'selected' : '' }}>VIRGIN ISLANDS</option>
                                    <option value="VA" {{ $selectedState == 'VA' ? 'selected' : '' }}>VIRGINIA</option>
                                    <option value="WA" {{ $selectedState == 'WA' ? 'selected' : '' }}>WASHINGTON</option>
                                    <option value="WV" {{ $selectedState == 'WV' ? 'selected' : '' }}>WEST VIRGINIA</option>
                                    <option value="WI" {{ $selectedState == 'WI' ? 'selected' : '' }}>WISCONSIN</option>
                                    <option value="WY" {{ $selectedState == 'WY' ? 'selected' : '' }}>WYOMING</option>
                                    <option value="AP" {{ $selectedState == 'AP' ? 'selected' : '' }}>ARMED FORCES PACIFIC</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="exampleInputCode" class="form-label">Zip Code:<span
                                    class="required-field">*</span></label>
                                <input type="text" class="form-control" id="exampleInputCode" aria-describedby="code"
                                    name="zip"
                                    value="{{ isset($adminData->admin_info_single) ? $adminData->admin_info_single->zip : '' }}">
                            </div>

                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="exampleInputContact" class="form-label">Billing Email:<span
                                            class="required-field">*</span></label>
                                        <div class="cont_wrapper">
                                            <input type="text" class="form-control mb-2 mr-1 ml-1"
                                                name="billing_email"
                                                value="{{ isset($adminData->admin_info_single) ? $adminData->admin_info_single->billing_email : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="exampleInputContact" class="form-label">Billing Phone:<span
                                            class="required-field">*</span></label>
                                        <div class="cont_wrapper">
                                            <input type="text" class="form-control mb-2 mr-1 ml-1 input-phone"
                                                name="billing_phone" id="billing_phone"
                                                value="{{ isset($adminData->admin_info_single) ? $adminData->admin_info_single->billing_phone : '' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 language-select">
                                <div class="mb-3">
                                    <label for="Type of Account" class="sect">Type of Account<span class="required-field">
                                            * </span></label>
                                    <select class="valid form-control" aria-invalid="false"
                                        title="How Did You Hear of Us?" id="department" name="deperment" required="">
                                        <option value="" selected="">Choose Type of Account </option>
                                        <option value="Law Firm/Legal Department"
                                            {{ $adminData->admin_info_single->type_of_account == 'Law Firm/Legal Department' ? 'selected' : '' }}>
                                            Law Firm/Legal Department </option>
                                        <option value="Party Without Attorney"
                                            {{ $adminData->admin_info_single->type_of_account == 'Party Without Attorney' ? 'selected' : '' }}>
                                            Party Without Attorney </option>
                                        <option value="Insurance Company"
                                            {{ $adminData->admin_info_single->type_of_account == 'Insurance Company' ? 'selected' : '' }}>
                                            Insurance Company </option>
                                        <option value="Government Agency"
                                            {{ $adminData->admin_info_single->type_of_account == 'Government Agency' ? 'selected' : '' }}>
                                            Government Agency </option>
                                        <option value="eFiling Fee Waiver (Pro Per)"
                                            {{ $adminData->admin_info_single->type_of_account == 'eFiling Fee Waiver (Pro Per)' ? 'selected' : '' }}>
                                            eFiling Fee Waiver (Pro Per) </option>
                                        <option value="Affiliate Partner"
                                            {{ $adminData->admin_info_single->type_of_account == 'Affiliate Partner' ? 'selected' : '' }}>
                                            Affiliate Partner </option>
                                        <option value="Paralegal"
                                            {{ $adminData->admin_info_single->type_of_account == 'Paralegal' ? 'selected' : '' }}>
                                            Paralegal</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="exampleInputContact" class="form-label">Billing Code Required?</label>
                                <div class="form-check mb-4">
                                    <input class="form-check-input" name="billing_code" type="radio" value="Yes"
                                        {{ ($adminData->admin_info_single->billing_code_on_invoice) == 'Yes' ? 'checked' : '' }} id="flexCheckDefault"
                                        style="margin-left:0;">
                                    <label class="form-check-label" for="flexCheckDefault"> Yes </label>
                                </div>
                                <div class="form-check mb-4">
                                    <input class="form-check-input" {{ ($adminData->admin_info_single->billing_code_on_invoice) == 'No' ? 'checked' : '' }} name="billing_code" type="radio"
                                        value="No" id="flexCheckChecked2" style="margin-left:0;">
                                    <label class="form-check-label" for="flexCheckChecked2"> No </label>
                                </div>
                                <label for="exampleInputContact" class="form-label">This is your internal billing
                                    reference, file or client matter number.</label>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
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
    
    new Cleave('#billing_phone', {
        phone: true,
        phoneRegionCode: 'US'
    });
</script>
@endsection
