@php
    use App\Helpers\BusinessDayHelper;
@endphp
@extends('commons.main')
@section('content')

    <input type="hidden" id="session-data" value="{{ session('step3') }}">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <div class="content-wrapper subpoena_order">
        <div class="row">
            <div class="col-md-12 p-2">
                <!-- Tabs content -->
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade bg-white bg-sdw py-2 {{ $step == 1 ? 'active show' : '' }}" id="step1"
                        role="tabpanel" aria-labelledby="v-pills-profile-tab">
                        <form method="POST" id="case_form_subpoena">
                            <div class="bxptyrtmain">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="hdnngprt text-center">
                                            <h3>Case Info</h3>
                                            <a href="{{ route('reset_order', ['type' =>  \App\Models\order::TYPE_SUBPOENA_FORM ]) }}">Reset Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="case-number">Foreign State Case Number :</label>
                                            <input type="text" class="form-control" id="c_num_subpoena" name="c_num"
                                                placeholder="Case Number" value="<?php echo isset($ca) ? $ca->case_no : ''; ?>"
                                                {{ !empty($ca) && $ca->case_no == '' ? 'disabled' : 'required' }}>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="hidden" value="subpoena_form" id="form_name" name="form_name">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-4">
                                                    <label for="case-number">Short Case Title :</label>
                                                    <input type="text" class="form-control" name="c_ti" id="c_ti"
                                                        placeholder="Case Title" <?php echo isset($ca) ? 'disabled' : ''; ?>
                                                        value="<?php echo isset($ca) ? $ca->case_title : ''; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="case-number">Foreign/Non California State Court :</label>
                                                    <Select class="form-control" name="nonca_court" id="nonca_court">
                                                        <option value="" selected>Select client</option>
                                                        @foreach ($courts as $court)
                                                            <option value="{{ $court->court_name }}" data-id="{{$court->id}}" {{ $orderdata && $orderdata->non_ca_courts->court_name == $court->court_name ? 'selected' : ''}}>{{ $court->court_name }}</option>                        
                                                        @endforeach
                                                        @if($orderdata && $orderdata->non_ca_courts->custom == 1)
                                                            <option value="{{ $orderdata->non_ca_courts->court_name }}" data-id="{{$orderdata->non_ca_courts->id}}" selected>{{$orderdata->non_ca_courts->court_name}}</option>
                                                        @endif
                                                    </Select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="case-number">Foreign State Court Address :</label>
                                                    <input type="text" class="form-control" id="foreign_address"
                                                        name="foreign_address" value="<?php echo isset($orderdata) ? $orderdata->non_ca_court_address : ''; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="case-number">City :</label>
                                                    <input type="text" class="form-control" id="foreign_city"
                                                        name="foreign_city" value="<?php echo isset($orderdata) ? $orderdata->city : ''; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="case-number">State :</label>
                                                    <select class="form-control" name="foreign_state"  id="foreign_state" required>
                                                        <option value="">Select...</option>
                                                        @foreach($states as $state)
                                                            <option value="{{$state->code}}" {{$orderdata && $orderdata->state == $state->code ? 'selected' : ''}}>{{$state->code}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="case-number">Zipcode :</label>
                                                    <input type="text" class="form-control" id="foreign_zipcode"
                                                        name="foreign_zipcode" value="<?php echo isset($orderdata) ? $orderdata->zipcode : ''; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 d-none">
                                                <div class="mb-3">
                                                    <label for="case-number">Country :</label>
                                                    <select class="form-control select-search" id="foreign_country" 
                                                        name="foreign_country" value="<?php echo isset($orderdata) ? $orderdata->country : ''; ?>">
                                                        <option>Choose Country</option>
                                                        <option value="USA" selected>USA</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                

                                <hr style="border: 1px solid black; ">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label for="case-number">Zip Code where being served:</label>
                                            <input type="text" class="form-control" id="court_zipcode" name="court_zipcode" required value="{{ isset($orderdata) && $orderdata->court_zipcode ? $orderdata->court_zipcode : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-9 mb-3">
                                        <div class="cntnsecty county-court-info-list d-none">
                                            <ul id="county-court-info-list">
                                                <input type="hidden" id="ca_court" name="ca_court" value="{{ isset($orderdata) && $orderdata->ca_court ? $orderdata->ca_court : '' }}">
                                                <li class="listhdng">County Name:</li>
                                                @if (isset($ca_at->b_id))
                                                    <li id="county_name">{{ $ca_at->name }}&nbsp;{{ $ca_at->b_id }}</li>
                                                @else
                                                    <li id="county_name">-</li>
                                                @endif
                                                <li class="listhdng">Courthouse Name:</li>
                                                @if (isset($ca_at->firm_name))
                                                    <li id="courthouse_name">{{ $ca_at->firm_name }}</li>
                                                @else
                                                    {{-- Law Office of Joseph Trenk --}}
                                                    <li id="courthouse_name">-</li>
                                                @endif
                                                <li class="listhdng">Address:</li>
                                                @if (isset($ca_at->street_address))
                                                    <li id="court_address">{{ $ca_at->street_address }}</li>
                                                @else
                                                    {{-- Street Address1 --}}
                                                    <li id="court_address">-</li>
                                                @endif
                                                <li class="listhdng">City, State, Zip Code:</li>                                                
                                                @if (isset($ca_at->city) && isset($ca_at->state_details->code) && isset($ca_at->zip))
                                                    <li id="city_state_zip"> {{ $ca_at->city }}, {{ $ca_at->state_details->code }}, {{ $ca_at->zip }} </li>
                                                @else
                                                    <li id="city_state_zip">-</li>
                                                @endif
                                                <li class="listhdng">Phone Number:</li>
                                                @if (isset($ca_at->email))
                                                    <li id="phone_number">{{ $ca_at->email }}</li>
                                                @else
                                                    <li id="phone_number">-</li>
                                                @endif
                                                <li class="listhdng">Filing Method:</li>
                                                @if (isset($ca_at->phone))
                                                    <li id="filing_method">{{ $ca_at->phone }}</li>
                                                @else
                                                    <li id="filing_method">-</li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="case-number">PLAINTIFF/PETITIONER :</label>
                                            <input type="text" class="form-control" name="plaintiff_name"
                                                id="plaintiff_name" placeholder="PLAINTIFF/PETITIONER"
                                                value="<?php echo isset($orderdata) ? $orderdata->plaintiff_name : ''; ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="case-number">DEFENDANT/RESPONDENT :</label>
                                            <input type="text" class="form-control" name="defendant_name"
                                                id="defendant_name" placeholder="DEFENDANT/RESPONDENT"
                                                value="<?php echo isset($orderdata) ? $orderdata->defendant_name : ''; ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="case-number">Name of Party requesting the court to issue a subpoena:</label>
                                            <input type="text" class="form-control" id="applicant_name" name="applicant_name" required value="{{ isset($orderdata) && $orderdata->applicant_name ? $orderdata->applicant_name : '' }}">
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <label for="">Attorney For: </label>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="radio-inline mr-3">
                                            <input type="radio" class="mr-1 attorney_type" name="attorney_type" value="plaintiff"
                                                {{ @$orderdata->attorney_for == 'plaintiff' ? 'checked' : '' }}>PLAINTIFF
                                        </label>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="radio-inline mr-3">
                                            <input type="radio" class="mr-1 attorney_type" name="attorney_type" value="petitioner"
                                                {{ @$orderdata->attorney_for == 'petitioner' ? 'checked' : '' }}>PETITIONER
                                        </label>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="radio-inline mr-3">
                                            <input type="radio" class="mr-1 attorney_type" name="attorney_type" value="defendant"
                                                {{ @$orderdata->attorney_for == 'defendant' ? 'checked' : '' }}>DEFENDANT
                                        </label>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="radio-inline mr-3">
                                            <input type="radio" class="mr-1 attorney_type" name="attorney_type" value="respondent"
                                                {{ @$orderdata->attorney_for == 'respondent' ? 'checked' : '' }}>RESPONDENT
                                        </label>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="radio-inline mr-3">
                                            <input type="radio" class="mr-1 attorney_type" name="attorney_type" value="others"
                                                {{ @$orderdata->attorney_for == 'others' ? 'checked' : '' }}>OTHERS
                                        </label>
                                    </div>
                                    <input type="text" class="form-control d-none" id="other_applicant_type" name="other_applicant_type" required value="{{ isset($orderdata) && $orderdata->other_applicant_type ? $orderdata->other_applicant_type : '' }}" placeholder="Other Applicant Type">
                                </div>
                            </div>
                            <div class=" table-responsive">
                                <table class="table">
                                    <thead class="txtryt text-capitalize">
                                        <tr>
                                            <th>
                                                <h4>Add Attorney (Info Used for Proof of Service)</h4>
                                            </th>
                                            <th width="5%">
                                                <div class="btnsct">
                                                    <a href="javascript:void(0)" class="pencl" onclick="attorney()"><i
                                                            class="fa fa-plus m-0" aria-hidden="true"></i></a>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>

                            <div class="bxptyrtmain">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mt-2 mb-4">
                                            <select required class="form-control" name="c_at" id="att_select_subpoena">
                                                <option value="">Select...</option>
                                                @foreach ($att as $item)
                                                    @if (isset($ca))
                                                        @if ($ca->attorney == $item->name)
                                                            <option selected value="{{ $item->name }}" data-id="{{$item->id}}">
                                                                {{ $item->name }}
                                                            </option>
                                                        @else
                                                            <option value="{{ $item->name }}" data-id="{{$item->id}}">
                                                                {{ $item->name }}
                                                            </option>
                                                        @endif
                                                    @else
                                                        <option value="{{ $item->name }}" data-id="{{$item->id}}">
                                                            {{ $item->name }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="cntnsecty">
                                            <input type="hidden" id="selected-attorney"
                                                value="{{ isset($ca_at) ? $ca_at->attorney_id : '' }}">
                                            <ul id="attorney-info-list">
                                                <li class="listhdng">Attorney Name & Bar ID:</li>
                                                @if (isset($ca_at->b_id))
                                                    <li id="s_bid">{{ $ca_at->name }}, {{ $ca_at->b_id }}</li>
                                                @else
                                                    <li id="s_bid">-</li>
                                                @endif
                                                <li class="listhdng">Firm Name:</li>
                                                @if (isset($ca_at->firm_name))
                                                    <li id="s_afm">{{ $ca_at->firm_name }}</li>
                                                @else
                                                    {{-- Law Office of Joseph Trenk --}}
                                                    <li id="s_afm">-</li>
                                                @endif
                                                <li class="listhdng">Firm Address:</li>
                                                @if (isset($ca_at->address))
                                                    <li id="s_fa">{{ $ca_at->address }}</li>
                                                @else
                                                    {{-- Street Address1 --}}
                                                    <li id="s_fa">-</li>
                                                @endif
                                                <li class="listhdng">City, State, Zip Code:</li>
                                                @if (isset($ca_at->city) && isset($ca_at->state_details->code) && isset($ca_at->zip))
                                                    <li id="s_csz"> {{ implode(', ', array_filter([$ca_at->city, $ca_at->state_details->code, $ca_at->zip])) }}</li>
                                                @else
                                                    {{-- City, State, Zip --}}
                                                    <li id="s_csz">-</li>
                                                @endif
                                                <li class="listhdng">Email :</li>
                                                @if (isset($ca_at->email))
                                                    <li id="s_em">{{ $ca_at->email }}</li>
                                                @else
                                                    <li id="s_em">-</li>
                                                @endif
                                                <li class="listhdng">Phone :</li>
                                                @if (isset($ca_at->phone))
                                                    <li id="s_ph">{{ $ca_at->phone }}</li>
                                                @else
                                                    <li id="s_ph">-</li>
                                                @endif
                                            </ul>

                                            <div
                                                class="form-group modify-attorney-wrapper mt-3 justify-content-between {{ empty($ca_at) ? 'd-none' : 'd-flex' }}">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input ml-0"
                                                        id="modify-attorney-subpoena">
                                                    <label class="form-check-label ml-4 mb-0" for="modify-attorney-subpoena">Click
                                                        here to override Proof of Service Information</label>
                                                </div>
                                                <button type="button" class="btn btn-primary ml-2 d-none"
                                                    id="update-attorney_subpoena">Update</button>
                                            </div>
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
                                                    <button type="submit" class="ptrbtn" id="step-1-save-btn">Save &
                                                        Next</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade bg-white py-2 {{ $step == 2 ? 'active show' : '' }}" id="step2"
                        role="tabpanel" aria-labelledby="v-pills-messages-tab">
                        <div class="bxptyrtmain">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="hdnngprt text-center">
                                        <h3>Witness / Entity Being Served</h3>
                                        <a href="{{ route('reset_order', ['type' => \App\Models\order::TYPE_SUBPOENA_FORM ]) }}">Reset Order</a>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <hr>
                        <div class="bxptyrt d-none">
                            <div class="d-inline-block mr-2">
                                <h6>Select number of Party(s) to Serve:</h6>
                            </div>
                            <div class="d-inline-block mr-2">
                                <select class="form-control" id="no_of_party_subp">
                                    <option value="">Select</option>
                                    @for ($i = 1; $i <= 15; $i++)
                                        <option {{ count($serve) == $i ? 'selected' : '' }} value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="d-inline-block">
                                <p> (for more than 15 Party(s), please place multiple orders)</p>
                            </div>
                        </div>
                        <!-- edit Person party modal -->
                        <div class="modal modalprtcstm fade" id="add_free_serve" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <form id="add_free_serve_form" method="post">
                                @csrf
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title text-center" id="exampleModalLabel">Add Free Serve</h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="formprt mb-3">
                                                        <label>Party to Serve</label>
                                                        <input type="text" id="add-free-serve-form-input"
                                                            name="party" required placeholder="Enter Serve Name"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <input type="submit" value="Save" id="save_free" class="ptrbtn mr-3">
                                            <button type="button" class="ptrbtn" data-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- end modal -->
                        <form id="serve_form_subpoena" method="post">
                            @csrf
                            <input type="hidden" value="{{isset($orderInfo->order_type) ? $orderInfo->order_type : ''}}" name="order_type" id="order_type">
                            <div class="d-flex">
                                <div class="table-responsive ">
                                    <table class="table">
                                        <thead class="txtryt text-capitalize">
                                            <tr>
                                                <th class="col-4">Witness(s) / Entity(s) Being Served*</th>
                                                <th class="col-4">Servee Type</th>
                                                <th class="col-2 d-none">Capacity</th>
                                                <th class="col-4">Registered Agent</th>
                                                <th class="col-1 d-none" width="5%">
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody id="serve_table">
                                            @if (isset($serve[0]))
                                                @foreach ($serve as $key => $item)
                                                    @php
                                                        $str = 'Registered Agent';

                                                        switch ($item->role) {
                                                            case 'Authorized Person':
                                                            case 'Individual':
                                                                $str = 'Not Mandatory';
                                                                break;
                                                            case 'Association or Partnership':
                                                            case 'Joint Stock Company/Association':
                                                            case 'Corporation':
                                                                $str = 'Registered Agent';
                                                                break;
                                                            case 'Public Entity':
                                                            case 'Business Organization, Form Unknown':
                                                            case 'Fictitious':
                                                            case 'Sole Proprietorship':
                                                                $str = 'Person Autorized';
                                                                break;
                                                            case 'Estate':
                                                                $str = 'The executor or administrator of the Estate.';
                                                                break;
                                                            case 'Trust':
                                                                $str = 'Name of trustee.';
                                                                break;
                                                            case 'Defunct Corporation':
                                                                $str = 'State Official/Person Authorized';
                                                                break;
                                                            case 'Minor':
                                                                $str = 'Parent of legal guardian.';
                                                                break;
                                                            default:
                                                                break;
                                                        }

                                                    @endphp
                                                    <input type="hidden" name="serve_id[]" value="{{$item->id}}">
                                                    <tr id="serve_row_{{ $key }}">
                                                        <input type="hidden" name="order_id"
                                                            value="{{ session('order_id') }}">
                                                        <td class='col-4'>
                                                            <select
                                                                onChange='addNewPartyToServe(this ,{{ $key }})'
                                                                class="form-control serve-party-name" name="party[]">
                                                                <option value="-">Select...</option>
                                                                
                                                                @foreach ($par as $pars)
                                                                    
                                                                    <option
                                                                        {{ $pars->name == $item->p_t_serve ? 'selected' : '' }}
                                                                        value="{{ $pars->name }}">
                                                                        {{ $pars->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td class="col-4 servee-role-type">
                                                            <select
                                                                class='form-control {{ (isset($item->role_type) && ($item->role_type == 'plaintiff' || $item->role_type == 'defendant')) ? 'custom-readonly' : '' }}'
                                                                {{ (isset($item->role_type) && ($item->role_type == 'plaintiff' || $item->role_type == 'defendant')) ? 'readonly' : '' }}
                                                                name="servee_role_type[]">
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'plaintiff' ? 'selected' : '' }}
                                                                    value='plaintiff'>Plaintiff</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'defendant' ? 'selected' : '' }}
                                                                    value='defendant'>Defendant</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'witness' ? 'selected' : '' }}
                                                                    value='witness'>Witness</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'deponent' ? 'selected' : '' }}
                                                                    value='deponent'>Deponent</option>
                                                            </select>
                                                        </td>
                                                        <td class='col-3 d-none'>
                                                            <select class="form-control role-select"
                                                                onchange="roleChangeUpdate(this)" name="role[]">
                                                                <option value="-">Select...</option>
                                                                <option <?php if ($item->role == 'Association or Partnership') {
                                                                    echo 'selected';
                                                                } ?>
                                                                    value="Association or Partnership">
                                                                    Association or
                                                                    Partnership
                                                                </option>
                                                                <option <?php if ($item->role == 'Authorized Person') {
                                                                    echo 'selected';
                                                                } ?> value="Authorized Person">
                                                                    Authorized
                                                                    Person</option>
                                                                <option <?php if ($item->role == 'Business Organization, Form Unknown') {
                                                                    echo 'selected';
                                                                } ?>
                                                                    value="Business Organization, Form Unknown">
                                                                    Business
                                                                    Organization, Form Unknown</option>
                                                                <option <?php if ($item->role == 'Corporation') {
                                                                    echo 'selected';
                                                                } ?> value="Corporation">
                                                                    Corporation
                                                                </option>
                                                                <option <?php if ($item->role == 'Defunct Corporation') {
                                                                    echo 'selected';
                                                                } ?> value="Defunct Corporation">
                                                                    Defunct
                                                                    Corporation </option>
                                                                <option <?php if ($item->role == 'Estate') {
                                                                    echo 'selected';
                                                                } ?> value="Estate">Estate
                                                                </option>
                                                                <option <?php if ($item->role == 'Fictitious') {
                                                                    echo 'selected';
                                                                } ?> value="Fictitious">
                                                                    Fictitious
                                                                </option>
                                                                <option <?php if ($item->role == 'Individual') {
                                                                    echo 'selected';
                                                                } ?> value="Individual">
                                                                    Individual
                                                                </option>
                                                                <option <?php if ($item->role == 'Joint Stock Company/Association') {
                                                                    echo 'selected';
                                                                } ?>
                                                                    value="Joint Stock Company/Association">Joint Stock
                                                                    Company/Association</option>
                                                                <option <?php if ($item->role == 'Minor') {
                                                                    echo 'selected';
                                                                } ?> value="Minor">Minor
                                                                </option>
                                                                <option <?php if ($item->role == 'Occupant Prejudgment Claim') {
                                                                    echo 'selected';
                                                                } ?>
                                                                    value="Occupant Prejudgment Claim">Occupant
                                                                    Prejudgment
                                                                    Claim
                                                                </option>
                                                                <option <?php if ($item->role == 'Public Entity') {
                                                                    echo 'selected';
                                                                } ?> value="Public Entity">
                                                                    Public
                                                                    Entity</option>
                                                                <option <?php if ($item->role == 'Sole Proprietorship') {
                                                                    echo 'selected';
                                                                } ?> value="Sole Proprietorship">
                                                                    Sole
                                                                    Proprietorship
                                                                </option>
                                                                <option <?php if ($item->role == 'Trust') {
                                                                    echo 'selected';
                                                                } ?> value="Trust">Trust
                                                                </option>
                                                            </select>
                                                        </td>
                                                        <td class='col-4'>
                                                            <input type="text" class="form-control" name="agent[]"
                                                                placeholder="{{ $str }}"
                                                                value="{{ $item->agent }}">
                                                        </td>
                                                        <td class='col-1 d-none'>
                                                            <div class='btnsct'><a href='javascript:void(0)'
                                                                    class='pencl'
                                                                    style='background-color: red; color:white;'
                                                                    onclick='remove_more({{ $key }}, {{ $item->id }})'><i
                                                                        class='fa fa-times' aria-hidden='true'></i></a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr id="no_ser">
                                                    <td colspan="5" class="text-center">
                                                        There are no Case Serve entered
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="formprt mb-3">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <button type="button" class="ptrbtn prev-btn">
                                                    < Back </button>
                                                <button type="submit" id="serve" class="ptrbtn">
                                                    Save & Next >
                                                </button>
                                            </div>
                                            <div>
                                                <a href="javascript:void(0)" onclick="draft()"
                                                    class="ptrbtn save-as-draft">Save as Draft</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- Trigger button to open the modal -->
                    <!-- Modal -->
                    <div class="modal fade" id="myModal" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Select Court Defined Documents Title
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="selectform">
                                        <select id="firstSelect" class="form-control">
                                            <option value="-">Select</option>
                                            <option value="civil">Civil</option>
                                            <option value="family-law">Family Law</option>
                                            <option value="eviction">Eviction</option>
                                            <option value="small-claims">Small Claims</option>
                                        </select>
                                        <br>
                                        <!-- Second select field with dependent options -->
                                        <select id="secondSelect" class="form-control" style="display: none;">
                                            <option value="-">Select</option>
                                            <option value="suboption1" data-parent="option1">Suboption 1 (Option 1)
                                            </option>
                                            <option value="suboption2" data-parent="option1">Suboption 2 (Option 1)
                                            </option>
                                            <option value="suboption3" data-parent="option2">Suboption 3 (Option 2)
                                            </option>
                                            <option value="suboption4" data-parent="option3">Suboption 4 (Option 3)
                                            </option>
                                            <option value="suboption5" data-parent="option3">Suboption 5 (Option 3)
                                            </option>
                                            <option value="suboption6" data-parent="option4">Suboption 6 (Option 4)
                                            </option>
                                            <option value="suboption7" data-parent="option5">Suboption 7 (Option 5)
                                            </option>
                                        </select>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="selectButton">Select</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane document-tab fade bg-white px-3 py-2 {{ $step == 3 ? 'active show' : '' }}"
                        id="step3" role="tabpanel" aria-labelledby="v-pills-settings-tab">
                        <form id="document_form" method="post">
                            @csrf
                            <div class="documentsbdy">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="hdnngprt text-center">
                                            <h3>Documents Upload</h3>
                                            <a href="{{ route('reset_order', ['type' => \App\Models\order::TYPE_SUBPOENA_FORM ]) }}">Reset Order</a>
                                        </div>

                                        @if (isset($s_d[0]))
                                            @if (session('doc_check'))
                                                <div class="col-md-12">
                                                    <div id="accordion2" class=" acrdnsect">
                                                        <div class="card">
                                                            <div class="card-header" id="headingFour">
                                                                <h4 class=" p-2 pt-3" style="color: white">
                                                                    Document For: All Serve
                                                                </h4>
                                                            </div>
                                                            <div class="card-body p-3">
                                                                @php
                                                                    $d_s = DB::table('documents')
                                                                        ->where(['order_id' => session('order_id')])
                                                                        
                                                                        ->first();
                                                                @endphp
                                                                <input type="hidden" id="s_id_{{ $item->id }}"
                                                                    value="{{ $item->id }}">
                                                                <div class="row align-items-center justify-content-center">



                                                                    @php
                                                                        $d_dd = DB::table('documents')
                                                                            ->where(['order_id' => session('order_id')])
                                                                            
                                                                            ->where(['s_d' => 'yes'])
                                                                            ->get();
                                                                    @endphp

                                                                    <div class="{{ count($d_dd) > 0 ? 'col-md-4' : 'col-md-12' }}"
                                                                        id="cdfs{{ $item->id }}">
                                                                        <label>Choose Any Form ?</label>
                                                                        <ul class="rediolist">
                                                                            @foreach ($subpoenaform as $form)
                                                                                <li>
                                                                                    <label class="radio">
                                                                                        <input required data-type="routine"
                                                                                            type="radio"
                                                                                            class="mr-1 optradio"
                                                                                            name="all_form" id="all_form"
                                                                                            value="{{ $form->id }}"
                                                                                            @if (isset($allSubpoenaServee->subpoena_id) && $allSubpoenaServee->subpoena_id == $form->id) checked @endif>
                                                                                        <strong>{{ $form->form_name }}</strong>
                                                                                    </label>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>

                                                                    </div>


                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                @php
                                                    $documentExists = false;
                                                    $documentType = '';

                                                    foreach ($s_d as $check) {
                                                        $d_d = DB::table('documents')
                                                            ->where(['order_id' => session('order_id')])
                                                            ->where(['s_no' => $check->id])
                                                            ->get();

                                                        if (count($d_d) > 0) {
                                                            $documentExists = true;
                                                            $documentType = $d_d[0]->type;
                                                        }
                                                    }
                                                @endphp
                                                @foreach ($s_d as $item)
                                                    @php
                                                        $d_d = DB::table('documents')
                                                            ->where(['order_id' => session('order_id')])
                                                            ->where(['s_no' => $item->id])
                                                            ->get();
                                                    @endphp


                                                    <input type="hidden" name="serveeDocuments[]"
                                                        value="{{ $item->id }}">
                                                    <input type="hidden" id="s_id_{{ $item->id }}"
                                                        value="{{ $item->id }}">
                                                    <div class="col-md-12">
                                                        <div id="accordion2" class=" acrdnsect">
                                                            <div class="card">
                                                                <div class="card-header" id="headingFour">
                                                                    <h4 class=" p-2 pt-3" style="color: white">
                                                                        <span style="font-size: 16px;">Document For:&nbsp;
                                                                        </span><b>{{ $item->p_t_serve }}</b> &nbsp;
                                                                        <span class="d-none"
                                                                            style="font-size: 14px;">(<i>{{ $item->role }}</i>)
                                                                        </span>
                                                                    </h4>
                                                                </div>
                                                                <div class="card-body p-3">
                                                                    <div
                                                                        class="row align-items-center justify-content-center">



                                                                        <div class="court-defined-document {{ $documentExists ? 'col-md-12' : 'col-md-12' }}"
                                                                            id="cddfs{{ $item->id }}">
                                                                            <label>Choose Any Form ?</label>
                                                                            

                                                                            <ul class="rediolist">
                                                                                @foreach ($subpoenaform as $form)
                                                                                    <li>
                                                                                        <label class="radio">
                                                                                            <input required type="radio"
                                                                                                class="mr-1 optradio subpoena_pdf_form"
                                                                                                name="type_servee[{{ $item->id }}]"
                                                                                                data-id="{{ $item->id }}"
                                                                                                id="form-{{ $item->id }}-{{ $form->id }}"
                                                                                                value="{{ $form->id }}"
                                                                                                data-toggle="collapse"
                                                                                                data-target="#collapse-{{ $item->id }}-{{ $form->id }}"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="collapse-{{ $item->id }}-{{ $form->id }}"
                                                                                                @if (!empty($subpoena_forms[$item->id]))
                                                                                                    {{ ($form->id == $subpoena_forms[$item->id]) ? 'checked' : '' }}                                                                                                    
                                                                                                @endif>
                                                                                            <strong>{{ $form->form_name }}</strong>
                                                                                        </label>
                                                                                    </li>
                                                                                @endforeach
                                                                                @foreach ($subpoenaform as $form)
                                                                                    <div class="collapse"
                                                                                        id="collapse-{{ $item->id }}-{{ $form->id }}">
                                                                                        <!-- Collapse content here -->
                                                                                        <div class="card card-body">
                                                                                            @if ($form->id == 1)
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="give_testimony[{{ $item->id }}]"
                                                                                                        value="yes">
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        attend and give
                                                                                                        testimony at a
                                                                                                        deposition.
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="copy_material[{{ $item->id }}]"
                                                                                                        value="yes">
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        produce and
                                                                                                        permit
                                                                                                        inspection and
                                                                                                        copying of
                                                                                                        designated
                                                                                                        materials,
                                                                                                        information, or
                                                                                                        tangible things
                                                                                                        in the
                                                                                                        possession,custody,
                                                                                                        or control of
                                                                                                        the deponent.
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="inspect_premises[{{ $item->id }}]"
                                                                                                        value="yes">
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        permit the
                                                                                                        inspection of
                                                                                                        premises under
                                                                                                        the control of
                                                                                                        the deponent.
                                                                                                    </label>
                                                                                                </div>
                                                                                            @elseif($form->id == 2)
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"                                                                                           
                                                                                                        name="copy_address[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['copy_address']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        by delivering a
                                                                                                        true, legible,
                                                                                                        and durable copy
                                                                                                        of the business
                                                                                                        records
                                                                                                        described in
                                                                                                        item 3, enclosed
                                                                                                        in a sealed
                                                                                                        inner
                                                                                                        wrapper with the
                                                                                                        title and number
                                                                                                        of the action,
                                                                                                        name of witness,
                                                                                                        and date of
                                                                                                        subpoena clearly
                                                                                                        written on it.
                                                                                                        The inner
                                                                                                        wrapper shall
                                                                                                        then be enclosed
                                                                                                        in an outer
                                                                                                        envelope or
                                                                                                        wrapper, sealed,
                                                                                                        and mailed to
                                                                                                        the deposition
                                                                                                        officer at the
                                                                                                        address in item
                                                                                                        1.
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="copy_business[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['copy_business']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        by delivering a
                                                                                                        true, legible,
                                                                                                        and durable copy
                                                                                                        of the business
                                                                                                        records
                                                                                                        described in
                                                                                                        item 3 to the
                                                                                                        deposition
                                                                                                        officer at the
                                                                                                        witness's
                                                                                                        address, on
                                                                                                        receipt of
                                                                                                        payment in cash
                                                                                                        or by check of
                                                                                                        the reasonable
                                                                                                        costs of
                                                                                                        preparing the
                                                                                                        copy, as
                                                                                                        determined
                                                                                                        under Evidence
                                                                                                        Code section
                                                                                                        1563(b).
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="original_business[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['original_business']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        by making the
                                                                                                        original
                                                                                                        business records
                                                                                                        described in
                                                                                                        item 3 available
                                                                                                        for inspection
                                                                                                        at your business
                                                                                                        address by the
                                                                                                        attorney's
                                                                                                        representative
                                                                                                        and permitting
                                                                                                        copying at your
                                                                                                        business address
                                                                                                        under reasonable
                                                                                                        conditions
                                                                                                        during normal
                                                                                                        business hours.
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <label
                                                                                                        for="">The
                                                                                                        records to be
                                                                                                        produced are
                                                                                                        described as
                                                                                                        follows (if
                                                                                                        electronically
                                                                                                        stored
                                                                                                        information is
                                                                                                        demanded, the
                                                                                                        form or forms in
                                                                                                        which each type
                                                                                                        of information
                                                                                                        is to be
                                                                                                        produced may be
                                                                                                        specified):</label>
                                                                                                    <textarea name="records[{{ $item->id }}]" cols="150" rows="5">{{ !empty($order_settings[$item->id]['records']->value) ?  $order_settings[$item->id]['records']->value : ''}}</textarea>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <label
                                                                                                        for="">
                                                                                                        Attorneys of
                                                                                                        record in this
                                                                                                        action or
                                                                                                        parties without
                                                                                                        attorneys are
                                                                                                        (name, address,
                                                                                                        telephone
                                                                                                        number, and name
                                                                                                        of
                                                                                                        party represented)
                                                                                                        :</label>
                                                                                                    <textarea name="records_parties[{{ $item->id }}]" cols="150" rows="5">{{ !empty($order_settings[$item->id]['records_parties']->value) ?  $order_settings[$item->id]['records_parties']->value : ''}}</textarea>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <label
                                                                                                        for="">Other
                                                                                                        terms or
                                                                                                        provisions from
                                                                                                        out-of-state
                                                                                                        subpoena, if any
                                                                                                        (specify): Z</label>
                                                                                                    <textarea name="other_term_details[{{ $item->id }}]" cols="150" rows="5">{{ !empty($order_settings[$item->id]['other_term_details']->value) ?  $order_settings[$item->id]['other_term_details']->value : ''}}</textarea>
                                                                                                </div>
                                                                                                <div class="row mt-2">
                                                                                                    <label>Choose Document</label>
                                                                                                    <input type="file" class="form-control sd_d_file_"
                                                                                                        id="sd_d_file_"  onchange="document_upload(this, {{ $item->id }})" accept=".pdf,.doc,.docx">
                                                                                                </div>
                                                                                                <div class="table-responsive mb-3">
                                                                                                    <table class="table">
                                                                                                        <tbody id="sd_s_d_table_" class="sd_s_d_table_">
                                                                                                            @foreach ($item->order_files as $key => $itemd)
                                                                                                                <tr id="s_d_r_{{ $itemd->id }}">
                                                                                                                    <td>
                                                                                                                        <a class="document_item text-danger"
                                                                                                                            href="{{ route('getS3File', base64_encode($itemd->file_path)) }}"
                                                                                                                            target="_blank">{{ $itemd->file_path }}</a>
                                                                                                                    </td>
                                                                                                                    <td width='5%'>
                                                                                                                        <div class='btnsct'>
                                                                                                                            <a href='javascript:void(0)' class='pencl'
                                                                                                                                style='background-color: red; color:white;'
                                                                                                                                onclick='del_foreign_sub_document({!! json_encode($itemd->id) !!})'><i
                                                                                                                                    class='fa fa-times'
                                                                                                                                    aria-hidden='true'></i></a>
                                                                                                                        </div>
                                                                                                                    </td>
                                                                                                                </tr>
                                                                                                            @endforeach
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                </div>

                                                                                                <!-- Fields for form id 1 -->
                                                                                            @elseif($form->id == 3)
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="non_natural_person[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['non_natural_person']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        As a deponent
                                                                                                        who is not a
                                                                                                        natural person,
                                                                                                        you are ordered
                                                                                                        to designate one
                                                                                                        or more persons
                                                                                                        to testify on
                                                                                                        your behalf as
                                                                                                        to the matters
                                                                                                        described in
                                                                                                        item 2. (Code
                                                                                                        Civ. Proc., §
                                                                                                        2025.230.)
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="instant_display[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['instant_display']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        instant visual
                                                                                                        display of
                                                                                                        testimony
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="audio_tape[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['audio_tape']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        audiotape
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="video_tape[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['video_tape']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        videotape
                                                                                                    </label>
                                                                                                </div>
                                                                                                <!-- Fields for form id 2 -->

                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="witness[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['witness']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        for="">If
                                                                                                        the witness is a
                                                                                                        representative
                                                                                                        of a business or
                                                                                                        other entity,
                                                                                                        the matters upon
                                                                                                        which the
                                                                                                        witness is to be
                                                                                                        examined are as
                                                                                                        follows:</label>
                                                                                                    <textarea name="witness_records[{{ $item->id }}]" cols="150" rows="5">{{ !empty($order_settings[$item->id]['witness_records']->value) ?  $order_settings[$item->id]['witness_records']->value : ''}}</textarea>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <label
                                                                                                        for="">Attorneys
                                                                                                        of record in
                                                                                                        this action or
                                                                                                        parties without
                                                                                                        attorneys are
                                                                                                        (name, address,
                                                                                                        telephone
                                                                                                        number, and name
                                                                                                        of party
                                                                                                        represented):
                                                                                                    </label>
                                                                                                    <textarea name="records_attorneys_parties[{{ $item->id }}]" cols="150" rows="5">{{ !empty($order_settings[$item->id]['records_attorneys_parties']->value) ?  $order_settings[$item->id]['records_attorneys_parties']->value : ''}}</textarea>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="other_subpoena[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['other_subpoena']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        Other terms or
                                                                                                        provisions from
                                                                                                        out-of-state
                                                                                                        subpoena, if any
                                                                                                        (specify): A
                                                                                                    </label>
                                                                                                    <textarea name="other_term_provision_details[{{ $item->id }}]" cols="150" rows="5">{{ !empty($order_settings[$item->id]['other_term_provision_details']->value) ?  $order_settings[$item->id]['other_term_provision_details']->value : ''}}</textarea>
                                                                                                </div>
                                                                                                <div class="row mt-2">
                                                                                                    <label>Choose Document</label>
                                                                                                    <input type="file" class="form-control sd_d_file_"
                                                                                                        id="sd_d_file_"  onchange="document_upload(this, {{ $item->id }})" accept=".pdf,.doc,.docx">
                                                                                                </div>
                                                                                                <div class="table-responsive mb-3">
                                                                                                    <table class="table">
                                                                                                        <tbody id="sd_s_d_table_" class="sd_s_d_table_">
                                                                                                            @foreach ($item->order_files as $key => $itemd)
                                                                                                                <tr id="s_d_r_{{ $itemd->id }}">
                                                                                                                    <td>
                                                                                                                        <a class="document_item text-danger"
                                                                                                                            href="{{ route('getS3File', base64_encode($itemd->file_path)) }}"
                                                                                                                            target="_blank">{{ $itemd->file_path }}</a>
                                                                                                                    </td>
                                                                                                                    <td width='5%'>
                                                                                                                        <div class='btnsct'>
                                                                                                                            <a href='javascript:void(0)' class='pencl'
                                                                                                                                style='background-color: red; color:white;'
                                                                                                                                onclick='del_foreign_sub_document({!! json_encode($itemd->id) !!})'><i
                                                                                                                                    class='fa fa-times'
                                                                                                                                    aria-hidden='true'></i></a>
                                                                                                                        </div>
                                                                                                                    </td>
                                                                                                                </tr>
                                                                                                            @endforeach
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                </div>
                                                                                            @else
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="non_natural_persons[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['non_natural_persons']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        As a deponent
                                                                                                        who is not a
                                                                                                        natural person,
                                                                                                        you are ordered
                                                                                                        to designate one
                                                                                                        or more persons
                                                                                                        to testify on
                                                                                                        your behalf as
                                                                                                        to the matters
                                                                                                        described in
                                                                                                        item 2. (Code
                                                                                                        Civ. Proc., §
                                                                                                        2025.230.)
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="store_information[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['store_information']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        You are ordered
                                                                                                        to produce the
                                                                                                        documents,
                                                                                                        electronically
                                                                                                        stored
                                                                                                        information, and
                                                                                                        things described
                                                                                                        in item 3.
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="instant_visuals[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['instant_visuals']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        through the
                                                                                                        instant visual
                                                                                                        display of
                                                                                                        testimony.
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="audio_tapes[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['audio_tapes']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        Audiotape.
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        name="video_tapes[{{ $item->id }}]"
                                                                                                        value="yes" {{ !empty($order_settings[$item->id]['video_tapes']->value) ?  'checked' : ''}}>
                                                                                                    <label
                                                                                                        class="form-check-label">
                                                                                                        Videotape.
                                                                                                    </label>
                                                                                                </div>
                                                                                                <!-- Default fields -->
                                                                                                <div class="row">
                                                                                                    <label
                                                                                                        for="">The
                                                                                                        documents,
                                                                                                        electronically
                                                                                                        stored
                                                                                                        information, and
                                                                                                        things to be
                                                                                                        produced and any
                                                                                                        testing or
                                                                                                        sampling being
                                                                                                        sought are
                                                                                                        described as
                                                                                                        follows ((if
                                                                                                        electronically
                                                                                                        stored
                                                                                                        information is
                                                                                                        required, the
                                                                                                        form or forms in
                                                                                                        which each type
                                                                                                        of information
                                                                                                        is to be
                                                                                                        produced
                                                                                                        may be
                                                                                                        specified)
                                                                                                        :</label>
                                                                                                    <textarea name="electronically_stored[{{ $item->id }}]" cols="150" rows="5">{{ !empty($order_settings[$item->id]['electronically_stored']->value) ?  $order_settings[$item->id]['electronically_stored']->value : ''}}</textarea>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <label
                                                                                                        for="">If
                                                                                                        the witness is a
                                                                                                        representative
                                                                                                        of a business or
                                                                                                        other entity,
                                                                                                        the matters upon
                                                                                                        which the
                                                                                                        witness is to be
                                                                                                        examined are
                                                                                                        described
                                                                                                        as
                                                                                                        follows:</label>
                                                                                                    <textarea name="other_entity[{{ $item->id }}]" cols="150" rows="5">{{ !empty($order_settings[$item->id]['other_entity']->value) ?  $order_settings[$item->id]['other_entity']->value : ''}}</textarea>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <label
                                                                                                        for="">Attorneys
                                                                                                        for the parties
                                                                                                        to this action
                                                                                                        or parties
                                                                                                        without
                                                                                                        attorneys are
                                                                                                        (name, address,
                                                                                                        telephone
                                                                                                        number, and name
                                                                                                        of party
                                                                                                        represented):</label>
                                                                                                    <textarea name="other_party_attornies[{{ $item->id }}]" cols="150" rows="5">{{ !empty($order_settings[$item->id]['other_party_attornies']->value) ?  $order_settings[$item->id]['other_party_attornies']->value : ''}}</textarea>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <label
                                                                                                        for="">Other
                                                                                                        terms or
                                                                                                        provisions from
                                                                                                        out-of-state
                                                                                                        subpoena, if any
                                                                                                        (specify): B</label>
                                                                                                    <textarea name="other_terms_specify[{{ $item->id }}]" cols="150" rows="5">{{ !empty($order_settings[$item->id]['other_terms_specify']->value) ?  $order_settings[$item->id]['other_terms_specify']->value : ''}}</textarea>
                                                                                                </div>
                                                                                                <div class="row mt-2">
                                                                                                    <label>Choose Document</label>
                                                                                                    <input type="file" class="form-control sd_d_file_"
                                                                                                        id="sd_d_file_" onchange="document_upload(this, {{ $item->id }})" accept=".pdf,.doc,.docx">
                                                                                                </div>
                                                                                                <div class="table-responsive mb-3">
                                                                                                    <table class="table">
                                                                                                        <tbody id="sd_s_d_table_" class="sd_s_d_table_">
                                                                                                            @foreach ($item->order_files as $key => $itemd)
                                                                                                                <tr id="s_d_r_{{ $itemd->id }}">
                                                                                                                    <td>
                                                                                                                        <a class="document_item text-danger"
                                                                                                                        
                                                                                                                            href="{{ route('getS3File', base64_encode($itemd->file_path)) }}"
                                                                                                                            target="_blank">{{ $itemd->file_path }}</a>
                                                                                                                    </td>
                                                                                                                    <td width='5%'>
                                                                                                                        <div class='btnsct'>
                                                                                                                            <a href='javascript:void(0)' class='pencl'
                                                                                                                                style='background-color: red; color:white;'
                                                                                                                                onclick='del_foreign_sub_document({!! json_encode($itemd->id) !!})'><i
                                                                                                                                    class='fa fa-times'
                                                                                                                                    aria-hidden='true'></i></a>
                                                                                                                        </div>
                                                                                                                    </td>
                                                                                                                </tr>
                                                                                                            @endforeach
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                </div>
                                                                                                
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                @endforeach
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                            <div class="table-responsive mb-2">
                                                <table class="table">
                                                    <thead class="txtryt">
                                                        <tr class="text-center">
                                                            <th>Serve</th>
                                                            <th>Capacity</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($s_d as $item)
                                                            <tr class="text-center">
                                                                <td>
                                                                    {{ $item->p_t_serve }}
                                                                </td>
                                                                <td>
                                                                    {{ $item->role }}
                                                                </td>
                                                            </tr>
                                                        @endforeach

                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="table-responsive mb-2" style="height:0;">
                                                <table class="table">
                                                    <thead class="txtryt">
                                                        <tr class="text-center">
                                                            <th width="25%">Serve</th>
                                                            <th>Document</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="" id="dd">
                                                        @php
                                                            $d_d_d = DB::table('documents')
                                                                ->where('order_id', session('order_id'))
                                                                ->when(
                                                                    session('doc_check'),
                                                                    function ($query) {
                                                                        return $query
                                                                            ->where('s_d', 'yes')
                                                                            ->orderBy('id');
                                                                    },
                                                                    function ($query) {
                                                                        return $query
                                                                            ->where('s_d', null)
                                                                            ->orderBy('s_no');
                                                                    },
                                                                )
                                                                ->get();
                                                        @endphp
                                                        @foreach ($d_d_d as $item)
                                                            @php
                                                                $s_d = DB::table('serves')
                                                                    ->where([
                                                                        'order_id' => session('order_id'),
                                                                        'id' => $item->s_no,
                                                                    ])
                                                                    ->first();
                                                            @endphp
                                                            <tr id="ddd{{ $item->id }}">
                                                                @if (isset($s_d->p_t_serve))
                                                                    <td>{{ $s_d->p_t_serve }}</td>
                                                                @else
                                                                    <td>-</td>
                                                                @endif
                                                                <td>
                                                                    <a style="color: red; text-decoration:none;"
                                                                        href="uploads/{{ $item->document }}"
                                                                        target="_blank">{{ $item->document }}</a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <table class="table">
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">
                                                            <h5>There are no <b>Serve</b> entered</h5>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="bxptyrtmain border-top pt-2">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="formprt p-0 mb-3">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <button type="button" class="ptrbtn prev-btn">
                                                        < Back </button>
                                                    <button type="submit" id="step-3-save-btn" class="ptrbtn">
                                                        Save & Next
                                                    </button>
                                                </div>
                                                <div>
                                                    <a href="javascript:void(0)" onclick="draft()"
                                                        class="ptrbtn save-as-draft">Save as Draft</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade sinfoprt bg-white odrfoo py-2 {{ $step == 4 ? 'active show' : '' }}"
                        id="step4" role="tabpanel" aria-labelledby="v-serve-settings-tab">
                        <div class="bxptyrtmain">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="hdnngprt text-center">
                                        <h3>Serve Info</h3>
                                        <a href="{{ route('reset_order', ['type' =>  \App\Models\order::TYPE_SUBPOENA_FORM ]) }}">Reset Order</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bxptyrtmain">
                            <div class="mainbdy servsect">
                                @php
                                    $s_d = DB::table('serves')
                                        ->where(['order_id' => session('order_id')])
                                        ->get();
                                    $c_d = DB::table('serve_address')
                                        ->where(['order_id' => session('order_id')])
                                        ->first();
                                @endphp

                                @if (isset($s_d[0]))
                                    <form method="POST" id="add_address_subpoena" class="add_address">
                                        @csrf
                                        @if (session('add_check'))
                                            <div class="row">
                                                
                                                <div class="col-md-12">
                                                    <div class=" acrdnsect">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <div class="pl-4 pr-4">
                                                                    <h4 class=" p-2 pt-3" style="color: white">
                                                                        <span style="font-size: 16px;">Same Address
                                                                            For:&nbsp;
                                                                        </span><b>All Servees</b> &nbsp;
                                                                    </h4>
                                                                </div>
                                                            </div>
                                                            <div class="card-body p-3">
                                                                <div class="row w-100  align-items-center">
                                                                    <div class="col-md-12">
                                                                        <div class="formprt "
                                                                            id="address_wrapper_{{ session('order_id') }}">
                                                                            <label class="w-100">Address:
                                                                                <a data-id="{{ session('order_id') }}"
                                                                                    href="#!"
                                                                                    class="float-right add-more-address d-none"
                                                                                    style="color: black">
                                                                                    <i class="fa fa-plus"
                                                                                        aria-hidden="true"></i>
                                                                                </a>
                                                                            </label>
                                                                            @if (!empty($c_d->address))
                                                                                @foreach (json_decode($c_d->address) as $index => $address)
                                                                                    <div
                                                                                        class="d-flex align-items-center justify-content-start">

                                                                                        <select
                                                                                            onchange="addressTypeUpdate(this)"
                                                                                            class="form-control col-sm-2 "
                                                                                            name="business_type[{{ session('order_id') }}][]"
                                                                                            id="business_type_{{ session('order_id') }}__{{ $index }}">
                                                                                            <option
                                                                                                {{ json_decode($c_d->type)[$index] == 'Residence' ? 'selected' : '' }}
                                                                                                value="Residence">
                                                                                                Residence
                                                                                            </option>
                                                                                            <option
                                                                                                {{ json_decode($c_d->type)[$index] == 'Business' ? 'selected' : '' }}
                                                                                                value="Business">Business
                                                                                            </option>
                                                                                        </select>

                                                                                        <input type="text"
                                                                                            name="s_add_business_name[{{ session('order_id') }}][]"
                                                                                            class="form-control ml-2 my-2 col-sm-4 {{ json_decode($c_d->type)[$index] != 'Business' ? 'd-none' : '' }}"
                                                                                            id="address_business_name_{{ session('order_id') }}_{{ $index }}"
                                                                                            value="{{ json_decode($c_d->business_name)[$index] }}"
                                                                                            placeholder="Business Name">

                                                                                        <input type="text"
                                                                                            name="s_add[{{ session('order_id') }}][]"
                                                                                            class="form-control my-2 ml-2 col-sm-5 service_address"
                                                                                            id="address_{{ session('order_id') }}_{{ $index }}"
                                                                                            value="{{ $address }}"
                                                                                            oninput="addressVal('#address_{{ session('order_id') }}')"
                                                                                            placeholder="Address">
                                                                                        <input type="hidden"
                                                                                            name="">

                                                                                        <input type="hidden"
                                                                                            value="{{ json_decode($c_d->state)[$index] }}"
                                                                                            name="state[{{ session('order_id') }}][]">
                                                                                        <input type="hidden"
                                                                                            value="{{ json_decode($c_d->city)[$index] }}"
                                                                                            name="city[{{ session('order_id') }}][]">
                                                                                        <input type="hidden"
                                                                                            value="{{ json_decode($c_d->zip)[$index] }}"
                                                                                            name="zip[{{ session('order_id') }}][]">
                                                                                        <input type="hidden"
                                                                                            value="{{ json_decode($c_d->unit)[$index] }}"
                                                                                            name="unit[{{ session('order_id') }}][]">

                                                                                        @if ($index > 0)
                                                                                            <a href="#!"
                                                                                                class="col-sm-1 text-right ml-auto"
                                                                                                onclick="removeAddress(this, event)"
                                                                                                style="color: #000"><i
                                                                                                    class="fa fa-times"
                                                                                                    aria-hidden="true"></i></a>
                                                                                        @endif
                                                                                    </div>
                                                                                @endforeach
                                                                            @else
                                                                                <div
                                                                                    class="d-flex align-items-center justify-content-start">

                                                                                    <select class="form-control col-sm-2 "
                                                                                        onchange="addressTypeUpdate(this)"
                                                                                        name="business_type[{{ session('order_id') }}][]"
                                                                                        id="business_type_{{ session('order_id') }}">
                                                                                        <option value="Residence">
                                                                                            Residence</option>
                                                                                        <option value="Business">Business
                                                                                        </option>
                                                                                    </select>

                                                                                    <input type="text"
                                                                                        name="s_add_business_name[{{ session('order_id') }}][]"
                                                                                        class="form-control ml-2 my-2 col-sm-4 d-none"
                                                                                        id="address_business_name_{{ session('order_id') }}"
                                                                                        placeholder="Business Name">

                                                                                    <input type="text"
                                                                                        name="s_add[{{ session('order_id') }}][]"
                                                                                        oninput="addressVal('#address_{{ session('order_id') }}')"
                                                                                        class="form-control my-2 ml-2 col-sm-5 service_address"
                                                                                        id="address_{{ session('order_id') }}"
                                                                                        placeholder="Address">

                                                                                    <input type="hidden"
                                                                                        name="state[{{ session('order_id') }}][]">
                                                                                    <input type="hidden"
                                                                                        name="city[{{ session('order_id') }}][]">
                                                                                    <input type="hidden"
                                                                                        name="zip[{{ session('order_id') }}][]">
                                                                                    <input type="hidden"
                                                                                        name="unit[{{ session('order_id') }}][]">
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="formprt mb-3">
                                                                            <label for="timezone">Deposition Officer
                                                                                :</label>
                                                                            <input type="text" class="form-control"
                                                                                name="deposition_officer"
                                                                                <?php if (isset($c_d->deposition_officer)) {
                                                                                    echo $c_d->deposition_officer;
                                                                                } else {
                                                                                    echo '';
                                                                                } ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <div class="formprt mb-3">
                                                                            <label for="timezone">Time Zone :</label>
                                                                            <select class="form-control" required
                                                                                name="s_t_z">
                                                                                <option
                                                                                    <?php if (isset($c_d->timezone) == 'Eastern Standard Time') {
                                                                                        echo 'selected';
                                                                                    } ?>value="Eastern Standard Time">
                                                                                    Eastern
                                                                                    Standard Time</option>
                                                                                <option <?php if (isset($c_d->timezone) == 'Central Standard Time') {
                                                                                    echo 'selected';
                                                                                } ?>
                                                                                    value="Central Standard Time">
                                                                                    Central
                                                                                    Standard Time</option>
                                                                                <option <?php if (isset($c_d->timezone) == 'Mountain Standard Time') {
                                                                                    echo 'selected';
                                                                                } ?>
                                                                                    value="Mountain Standard Time">
                                                                                    Mountain
                                                                                    Standard Time</option>
                                                                                <option
                                                                                    {{ (isset($c_d->timezone) && $c_d->timezone == 'Pacific Standard Time') || !isset($c_d->timezone) ? 'selected' : '' }}
                                                                                    value="Pacific Standard Time">
                                                                                    Pacific
                                                                                    Standard Time</option>
                                                                                <option <?php if (isset($c_d->timezone) == 'Alaskan Standard Time') {
                                                                                    echo 'selected';
                                                                                } ?>
                                                                                    value="Alaskan Standard Time">
                                                                                    Alaskan
                                                                                    Standard Time</option>
                                                                                <option <?php if (isset($c_d->timezone) == 'Hawaiian Standard Time') {
                                                                                    echo 'selected';
                                                                                } ?>
                                                                                    value="Hawaiian Standard Time">
                                                                                    Hawaiian
                                                                                    Standard Time</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <div class="formprt mb-3">
                                                                            <label for="datetime">Hearing Date/Time
                                                                                :</label>
                                                                            <input type="datetime-local" name="h_time"
                                                                                value=" <?php if (isset($c_d->h_date)) {
                                                                                    echo $c_d->h_date;
                                                                                } else {
                                                                                    echo '';
                                                                                } ?>"
                                                                                class="form-control">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <div class="formprt mb-3">
                                                                            <label for="dept">Dept/Div :</label>
                                                                            <input type="text" class="form-control"
                                                                                name="dpt"
                                                                                value=" <?php if (isset($c_d->dept)) {
                                                                                    echo $c_d->dept;
                                                                                } else {
                                                                                    echo '';
                                                                                } ?>"
                                                                                placeholder="Dept/Div">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="formprt mb-3">
                                                                            <label class="form-label">Advance Witness
                                                                                Fees:</label>
                                                                            <div class="d-flex px-4 flex-column">
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input"
                                                                                        type="radio" name="w_fee"
                                                                                        value="Yes"
                                                                                        onchange="checkWitnessFee(this,{{ session('order_id') }})"
                                                                                        <?php if (isset($c_d->w_fee) && $c_d->w_fee == 'Yes') {
                                                                                            echo 'checked';
                                                                                        } ?>>
                                                                                    <label class="form-check-label">
                                                                                        Yes
                                                                                    </label>
                                                                                </div>
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input"
                                                                                        type="radio" name="w_fee"
                                                                                        value="No"
                                                                                        onchange="checkWitnessFee(this,{{ session('order_id') }})"
                                                                                        <?php if ((isset($c_d->w_fee) && $c_d->w_fee != 'Yes') || !isset($c_d->w_fee)) {
                                                                                            echo 'checked';
                                                                                        } ?>>
                                                                                    <label class="form-check-label"
                                                                                        for="w_fee_no">
                                                                                        No
                                                                                    </label>
                                                                                </div>
                                                                                <div class="form-check">
                                                                                    <div class="form-check-input">
                                                                                        <input type="text" class="form-control w_fee_amount_format"
                                                                                            name="w_fee_amount_{{ session('order_id') }}" 
                                                                                            id="w_fee_amount_{{ session('order_id') }}" 
                                                                                            value="{{$item->w_fee_amount}}"
                                                                                            placeholder="Enter Amount"
                                                                                            {{$item->w_fee == 'Yes' ? 'required' : ''}}>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="formprt mb-3">
                                                                            <label class="form-label">Proof of Service:</label>
                                                                            <div class="d-flex flex-column ">
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox"
                                                                                        name="filing_approve"
                                                                                        style="margin-left: 0;"
                                                                                        value="Yes"
                                                                                        <?php if (isset($c_d->proof) && $c_d->proof == 'File (Additional fee will apply)') {
                                                                                            echo 'checked';
                                                                                        } ?>>
                                                                                    <label class="form-check-label">
                                                                                        Click here to override attorney information
                                                                                    </label>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="formprt mb-3">
                                                                                <div class="form-check">
                                                                                    <input type="hidden" name="no_s_instructions[{{ $index }}]" value="">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox"
                                                                                        id="no_s_instructions_{{ $index }}"
                                                                                        name="no_s_instructions[{{ $index }}]"
                                                                                        value="on"
                                                                                        style="margin-left: 0;"
                                                                                        {{ $c_d->no_s_inst == 1 ? 'checked' : '' }}
                                                                                        onclick="checkInstruction(this, '{{ $index }}')">
                                                                                    <label class="form-check-label" for="no_s_instructions_{{$index}}">
                                                                                        No Special Instructions
                                                                                    </label>
                                                                                </div>
                                                                            <label>Special
                                                                                Instructions (This includes: Description of person being served, access codes, manager's phone numbers, suggested times for service, etc):</label>
                                                                            <textarea cols="30" rows="7" name="s_instruction" class="form-control" id="s_instruction_{{$index}}"
                                                                                placeholder="Special Instructions"
                                                                                {{ $c_d->no_s_inst == 1 ? 'readonly' : '' }}><?php if (isset($c_d->s_inst)) {
                                                                                    echo $c_d->s_inst;
                                                                                } else {
                                                                                    echo '';
                                                                                } ?></textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="row">
                                                @foreach ($s_d as $index => $item)
                                                    <input type="hidden" name="s_id_s[]" value="{{ $item->id }}">
                                                    <div class="col-md-12">
                                                        <div class=" acrdnsect">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <div class="pl-4 pr-4">
                                                                        <h4 class=" p-2 pt-3" style="color: white">
                                                                            <span style="font-size: 16px;">Address
                                                                                For:&nbsp;
                                                                            </span><b>{{ $item->p_t_serve }}</b> &nbsp;
                                                                            <span class="d-none"
                                                                                style="font-size: 14px;">(<i>{{ $item->role }}</i>)
                                                                            </span>
                                                                        </h4>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="formprt mb-3">
                                                                        <label for="timezone">Deposition Officer :</label>
                                                                        <input type="text" class="form-control"
                                                                            name="deposition_officer[]"
                                                                            value="{{ !empty($order_settings[$item->id]['inspect_premises']->deposition_officer) ?  $order_settings[$item->id]['inspect_premises']->deposition_officer : ''}}">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <label for="">Deposition Date</label>
                                                                        <input type="date" class="form-control"
                                                                            name="deposition_date[]"
                                                                            placeholder="Deposition Date"
                                                                            value="{{ !empty($order_settings[$item->id]['inspect_premises']->deposition_date) ?  $order_settings[$item->id]['inspect_premises']->deposition_date : ''}}">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label for="">Deposition Time</label>
                                                                        <input type="time" class="form-control"
                                                                            name="deposition_time[]"
                                                                            placeholder="Deposition Time"
                                                                            value="{{ !empty($order_settings[$item->id]['inspect_premises']->deposition_time) ?  $order_settings[$item->id]['inspect_premises']->deposition_time : ''}}">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label for="">Deposition Address</label>
                                                                        <textarea class="form-control deposition_address" name="deposition_address[]" placeholder="Deposition Address" autocomplete="deposition-address">{{ !empty($order_settings[$item->id]['inspect_premises']->deposition_address) ?  $order_settings[$item->id]['inspect_premises']->deposition_address : ''}}</textarea>
                                                                        
                                                                    </div>
                                                                </div>
                                                                <div class="card-body p-3">
                                                                    <div class="row w-100  align-items-center">
                                                                        <div class="col-md-12">
                                                                            <div class="formprt "
                                                                                id="address_wrapper_{{ $item->id }}">
                                                                                <label class="w-100">Service Address:
                                                                                    <a data-id="{{ $item->id }}"
                                                                                        href="#!"
                                                                                        class="float-right add-more-address d-none"
                                                                                        style="color: black">
                                                                                        <i class="fa fa-plus"
                                                                                            aria-hidden="true"></i>
                                                                                    </a>
                                                                                </label>
                                                                                @if (!empty($item->address) && is_array(json_decode($item->address)))
                                                                                    @foreach (json_decode($item->address) as $index => $address)
                                                                                        <div
                                                                                            class="d-flex align-items-center justify-content-start">
                                                                                            <select
                                                                                                onchange="addressTypeUpdate(this)"
                                                                                                class="form-control col-sm-2 "
                                                                                                name="business_type[{{ $item->id }}][]"
                                                                                                id="business_type_{{ session('order_id') }}_{{ $index }}">
                                                                                                <option
                                                                                                    {{ json_decode($item->type)[$index] == 'Residence' ? 'selected' : '' }}
                                                                                                    value="Residence">
                                                                                                    Residence</option>
                                                                                                <option
                                                                                                    {{ json_decode($item->type)[$index] == 'Business' ? 'selected' : '' }}
                                                                                                    value="Business">
                                                                                                    Business</option>
                                                                                            </select>

                                                                                            <input type="text"
                                                                                                name="s_add_business_name[{{ $item->id }}][]"
                                                                                                class="form-control my-2 ml-2 col-sm-4 {{ json_decode($item->type)[$index] != 'Business' ? 'd-none' : '' }}"
                                                                                                id="address_business_name_{{ $item->id }}_{{ $index }}"
                                                                                                value="{{ json_decode($item->business_name)[$index] }}"
                                                                                                placeholder="Business Name">

                                                                                            <input type="text"
                                                                                                name="s_add[{{ $item->id }}][]"
                                                                                                oninput="addressVal('#address_{{ $item->id }}_{{ $index }}')"
                                                                                                class="form-control my-2 ml-2 col-sm-5 service_address "
                                                                                                id="address_{{ $item->id }}_{{ $index }}"
                                                                                                value="{{ $address }}"
                                                                                                placeholder="Address" autocomplete="new-address-{{ $item->id }}">

                                                                                            <input type="hidden"
                                                                                                value="{{ json_decode($item->state)[$index] }}"
                                                                                                name="state[{{ $item->id }}][]">
                                                                                            <input type="hidden"
                                                                                                value="{{ json_decode($item->city)[$index] }}"
                                                                                                name="city[{{ $item->id }}][]">
                                                                                            <input type="hidden"
                                                                                                value="{{ json_decode($item->zip)[$index] }}"
                                                                                                name="zip[{{ $item->id }}][]">
                                                                                            <input type="hidden"
                                                                                                value="{{ json_decode($item->unit)[$index] }}"
                                                                                                name="unit[{{ $item->id }}][]">
                                                                                            @if ($index > 0)
                                                                                                <a href="#!"
                                                                                                    class="col-sm-1 text-right ml-auto"
                                                                                                    onclick="removeAddress(this, event)"
                                                                                                    style="color: #000"><i
                                                                                                        class="fa fa-times"
                                                                                                        aria-hidden="true"></i></a>
                                                                                            @endif
                                                                                        </div>
                                                                                    @endforeach
                                                                                @else
                                                                                    <div
                                                                                        class="d-flex align-items-center justify-content-start">
                                                                                        <select
                                                                                            onchange="addressTypeUpdate(this)"
                                                                                            class="form-control col-sm-2 "
                                                                                            name="business_type[{{ $item->id }}][]"
                                                                                            id="business_type_{{ session('order_id') }}">
                                                                                            <option value="Residence">
                                                                                                Residence</option>
                                                                                            <option value="Business">
                                                                                                Business</option>
                                                                                        </select>

                                                                                        <input type="text"
                                                                                            name="s_add_business_name[{{ $item->id }}][]"
                                                                                            class="form-control my-2 ml-2 col-sm-4 d-none"
                                                                                            id="address_business_name_{{ $item->id }}"
                                                                                            placeholder="Business Name">

                                                                                        <input type="text"
                                                                                            name="s_add[{{ $item->id }}][]"
                                                                                            oninput="addressVal('#address_{{ $item->id }}')"
                                                                                            class="form-control my-2 ml-2 col-sm-5 service_address"
                                                                                            id="address_{{ $item->id }}"
                                                                                            placeholder="Address" autocomplete="new-address-{{ $item->id }}">

                                                                                        <input type="hidden"
                                                                                            name="state[{{ $item->id }}][]">
                                                                                        <input type="hidden"
                                                                                            name="city[{{ $item->id }}][]">
                                                                                        <input type="hidden"
                                                                                            name="zip[{{ $item->id }}][]">
                                                                                        <input type="hidden"
                                                                                            name="unit[{{ $item->id }}][]">
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="formprt mb-3">
                                                                                <label for="timezone">Time Zone :</label>
                                                                                <select required class="form-control"
                                                                                    name="s_t_z[]">
                                                                                    <option
                                                                                        <?php if ($item->timezone == 'Eastern Standard Time') {
                                                                                            echo 'selected';
                                                                                        } ?>value="Eastern Standard Time">
                                                                                        Eastern
                                                                                        Standard Time</option>
                                                                                    <option <?php if ($item->timezone == 'Central Standard Time') {
                                                                                        echo 'selected';
                                                                                    } ?>
                                                                                        value="Central Standard Time">
                                                                                        Central
                                                                                        Standard Time</option>
                                                                                    <option <?php if ($item->timezone == 'Mountain Standard Time') {
                                                                                        echo 'selected';
                                                                                    } ?>
                                                                                        value="Mountain Standard Time">
                                                                                        Mountain
                                                                                        Standard Time</option>
                                                                                    <option
                                                                                        {{ (isset($item->timezone) && $item->timezone == 'Pacific Standard Time') || !isset($item->timezone) ? 'selected' : '' }}
                                                                                        value="Pacific Standard Time">
                                                                                        Pacific
                                                                                        Standard Time</option>
                                                                                    <option <?php if ($item->timezone == 'Alaskan Standard Time') {
                                                                                        echo 'selected';
                                                                                    } ?>
                                                                                        value="Alaskan Standard Time">
                                                                                        Alaskan
                                                                                        Standard Time</option>
                                                                                    <option <?php if ($item->timezone == 'Hawaiian Standard Time') {
                                                                                        echo 'selected';
                                                                                    } ?>
                                                                                        value="Hawaiian Standard Time">
                                                                                        Hawaiian
                                                                                        Standard Time</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="formprt mb-3">
                                                                                <label for="timezone">Phone Number :</label>
                                                                                <input type="text" class="form-control serve_phone"
                                                                                    name="serve_phone[]" maxlength="20"
                                                                                    value="{{ $item->phone_number ?? '' }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="formprt mb-3">
                                                                                <label class="form-label">Advance Witness
                                                                                    Fees:</label>
                                                                                <div class="d-flex px-4 flex-column">
                                                                                    <div class="form-check">
                                                                                        <input class="form-check-input"
                                                                                            type="radio"
                                                                                            name="w_fee_<?php echo $loop->iteration; ?>"
                                                                                            id="w_fee_yes_<?php echo $loop->iteration; ?>"
                                                                                            value="Yes"
                                                                                            onchange="checkWitnessFee(this,{{$loop->iteration}})"
                                                                                            <?php if ($item->w_fee == 'Yes') {
                                                                                                echo 'checked';
                                                                                            } ?>>
                                                                                        <label for="w_fee_yes_<?php echo $loop->iteration; ?>" 
                                                                                            class="form-check-label">
                                                                                            Yes
                                                                                        </label>
                                                                                            <input type="text" class="form-control w_fee_amount_format col-md-4"
                                                                                                name="w_fee_amount_{{$loop->iteration}}" 
                                                                                                id="w_fee_amount_{{$loop->iteration}}" 
                                                                                                value="{{$item->w_fee_amount}}"
                                                                                                placeholder="Enter Amount"
                                                                                                {{$item->w_fee == 'Yes' ? 'required' : ''}}>
                                                                                    </div>
                                                                                    <div class="form-check">
                                                                                        <input class="form-check-input"
                                                                                            type="radio"
                                                                                            name="w_fee_<?php echo $loop->iteration; ?>"
                                                                                            id="w_fee_no_<?php echo $loop->iteration; ?>"
                                                                                            value="No"
                                                                                            onchange="checkWitnessFee(this,{{$loop->iteration}})"
                                                                                            <?php if ($item->w_fee != 'Yes') {
                                                                                                echo 'checked';
                                                                                            } ?>>
                                                                                        <label for="w_fee_no_<?php echo $loop->iteration; ?>"
                                                                                            class="form-check-label">
                                                                                            No
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <div class="formprt mb-3">
                                                                                <label class="form-label">Proof of Service:</label>
                                                                                <div class="d-flex flex-column ">
                                                                                    <div class="form-check">
                                                                                        <input class="form-check-input"
                                                                                            type="checkbox"
                                                                                            name="proof[]"
                                                                                            style="margin-left: 0;"
                                                                                            value="Yes"
                                                                                            {{ ($item->proof == 'Yes') ?  'checked' : ''}}>
                                                                                        <label class="form-check-label">
                                                                                            Click here to have your Proof of Service filed
                                                                                        </label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <div class="formprt mb-3">
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox" id="no_s_instructions[{{ session('order_id') }}]"
                                                                                        name="no_s_instructions[]" style="margin-left: 0;"
                                                                                        {{ $item->no_s_inst == 1 ? 'checked' : '' }}
                                                                                        onclick="checkInstruction(this,  '{{ session('order_id') }}')">
                                                                                    <label class="form-check-label" for="no_s_instructions[{{ session('order_id') }}]">
                                                                                        No Special Instructions
                                                                                    </label>
                                                                                </div>
                                                                                <label>Special
                                                                                    Instructions (This includes: Description of person being served, access codes, manager's phone numbers, suggested times for service, etc):</label>
                                                                                <textarea cols="30" rows="7" name="s_instruction[]" class="form-control" 
                                                                                    id="s_instruction_{{session('order_id')}}" placeholder="Special Instructions"
                                                                                    {{ $item->no_s_inst == 1 ? 'readonly' : '' }}>{{ $item->s_inst }}</textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <input class="form-check-input"
                                                                                type="checkbox"
                                                                                name="give_testimony[{{ $item->id }}]"
                                                                                value="yes" {{ !empty($order_settings[$item->id]['give_testimony']->value) ?  'checked' : ''}}>
                                                                            <label class="form-check-label">
                                                                                attend and give testimony at a deposition.
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <input class="form-check-input"
                                                                                type="checkbox"
                                                                                name="copy_material[{{ $item->id }}]"
                                                                                value="yes" {{ !empty($order_settings[$item->id]['copy_material']->value) ?  'checked' : ''}}>
                                                                            <label class="form-check-label">
                                                                                produce and permit inspection and copying of
                                                                                designated materials, information, or
                                                                                tangible things in the possession,custody,
                                                                                or control of the deponent.
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <input class="form-check-input"
                                                                                type="checkbox"
                                                                                name="inspect_premises[{{ $item->id }}]"
                                                                                value="yes" {{ !empty($order_settings[$item->id]['inspect_premises']->value) ?  'checked' : ''}}>
                                                                            <label class="form-check-label">
                                                                                permit the inspection of premises under the
                                                                                control of the deponent.
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-md-12 mt-1 court-document-sub-container">
                                                                           <span class="court-document-text">I will be providing</span>  &nbsp;
                                                                                &nbsp; &nbsp;<input class="form-check-input" type="radio" name="check_document_original_or_copy" id="check_document_original"
                                                                                    value="{{app\Models\serve::ORIGINAL}}" {{$item->court_document_status == app\Models\serve::ORIGINAL ? 'checked' : '' }}>
                                                                                <label for="check_document_original">The Original</label>  &nbsp;
                                                                                &nbsp; &nbsp; <input class="form-check-input" type="radio" name="check_document_original_or_copy" id="check_document_copy"
                                                                                    value="{{app\Models\serve::COPY}}" {{$item->court_document_status == app\Models\serve::COPY ? 'checked' : ($item->court_document_status ? '' : 'checked') }} > <label for="check_document_copy">a true and correct copy</label>
                                                                            of the document from the court in which the actionis pending that requires the person in 2 to (check all that apply):
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                        <div class="table-responsive mb-2">
                                            <table class="table">
                                                <thead class="txtryt">
                                                    <tr class="text-center">
                                                        <th>Serve</th>
                                                        <th>Capacity</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($s_d as $item)
                                                        <tr class="text-center">
                                                            <td>
                                                                {{ $item->p_t_serve }}
                                                            </td>
                                                            <td>
                                                                {{ $item->role }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="table-responsive">
                                            <table class="table">
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">
                                                            <h5>There are no <b>Serve</b> entered</h5>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                @endif
                            </div>
                            <div class="formprt mb-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <button type="button" class="ptrbtn prev-btn">
                                            < Back </button>
                                        <button type="submit" id="address-save-btn" class="ptrbtn mr-3">
                                            Save & Next >
                                        </button>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0)" onclick="draft()"
                                            class="ptrbtn save-as-draft">Save as Draft</a>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane servsect fade bg-white px-3 py-4 {{ $step == 5 ? 'active show' : '' }}"
                        id="step5" role="tabpanel" aria-labelledby="v-details-settings-tab">
                        <div class="bxptyrtmain">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="hdnngprt text-center">
                                        <h3>File & Serve</h3>
                                        <a href="{{ route('reset_order', ['type' => \App\Models\order::TYPE_SUBPOENA_FORM ]) }}">Reset Order</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php
                            $o_d = DB::table('order_details')
                                ->where(['order_id' => session('order_id')])
                                ->first();
                        @endphp
                        <form method="POST" id="subpoena_order_details">
                            @csrf
                            <div class="bxptyrtmain">
                                <div class="mainbdy servbdy">
                                    <div class="row">
                                        <div class="col-md-12">
                                            @php
                                                use App\Models\order;
                                            
                                                // Accessing prices for a specific order type
                                                $orderType = order::TYPE_SUBPOENA_FORM;
    
                                                $routine_price = config("prices.{$orderType}.routine");
                                                $urgent_price = config("prices.{$orderType}.urgent");
                                                $priority_price = config("prices.{$orderType}.priority");
                                                $on_demand_price = config("prices.{$orderType}.on_demand");
                                            @endphp
                                            @if (session('service_check'))
                                                @php
                                                    $index = 1;
                                                @endphp
                                                <h4 class="d-block pb-3">When would you like this attempted for all
                                                    Servee?</h4>
                                                <ul class="rediolist">
                                                    <input type="hidden" name="attempt_type[]"
                                                        id="attempt_type_{{ $index }}">

                                                    <li>
                                                        <label class="radio">
                                                            <input required data-type="routine"
                                                                data-index="{{ $index }}" type="radio"
                                                                class="mr-1 optradio" name="optradio[]"
                                                                value="{{ BusinessDayHelper::getNextBusinessDayAndTime(72) }}">
                                                            <strong>Routine Service</strong> Attempt by
                                                            <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(72) }}</strong>
                                                            @if (!empty($pricezone))
                                                                for ${{$pricezone->routine }}
                                                            @else
                                                                for ${{$routine_price }}                                                                            
                                                            @endif
                                                        </label>
                                                    </li>

                                                    <li>
                                                        <label class="radio">
                                                            <input required data-type="priority"
                                                                data-index="{{ $index }}" type="radio"
                                                                class="mr-1 optradio" name="optradio[]"
                                                                value="{{ BusinessDayHelper::getNextBusinessDayAndTime(48) }}">
                                                            <strong>Priority Service</strong> Attempt by
                                                            <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(48) }}</strong>
                                                            @if (!empty($pricezone))
                                                                for ${{$pricezone->priority }}
                                                            @else
                                                                for ${{$priority_price }}                                                                            
                                                            @endif
                                                        </label>
                                                    </li>

                                                    <li>
                                                        <label class="radio">
                                                            <input required data-type="urgent"
                                                                data-index="{{ $index }}" type="radio"
                                                                class="mr-1 optradio" name="optradio[]"
                                                                value="{{ BusinessDayHelper::getNextBusinessDayAndTime(24) }}">
                                                            <strong>Urgent Service</strong> Attempt by
                                                            <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(24) }}</strong>
                                                            @if (!empty($pricezone))
                                                                for ${{$pricezone->urgent }}
                                                            @else
                                                                for ${{$urgent_price }}                                                                            
                                                            @endif
                                                        </label>
                                                    </li>

                                                    <li>
                                                        <label class="radio">
                                                            <input required data-type="on demand"
                                                                data-index="{{ $index }}" type="radio"
                                                                class="mr-1 optradio" name="optradio[]"
                                                                value="{{ BusinessDayHelper::getNextBusinessDayAndTime(4) }}">
                                                            <strong>On Demand Service</strong> Attempt by
                                                            <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(4) }}</strong>
                                                            @if (!empty($pricezone))
                                                                for ${{$pricezone->on_demand }}
                                                            @else
                                                                for ${{$on_demand_price }}                                                                            
                                                            @endif
                                                        </label>
                                                    </li>
                                                </ul>
                                            @else
                                               <h3><b><u> Court Filing Service Level</u></b></h3>
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="case-number">California State Court :</label>
                                                        @if (!empty($orderInfo->subpoena_court->id))
                                                            <select name="ca_courts" id="ca_courts"
                                                                class="form-control select-search" disabled>
                                                                <option>Choose Court</option>
                                                                @foreach ($cacourt as $cacourtdata)
                                                                    <option value="{{ $cacourtdata->id }}" {{ ($orderInfo->subpoena_court->id == $cacourtdata->id) ? 'selected' : '' }}>
                                                                        {{ $cacourtdata->courthouse_name }}</option>
                                                                @endforeach
                                                            </select>                                                            
                                                        @endif
                                                    </div>
                                                </div>
                                                @foreach ($s_d as $index => $servee)
                                                    @php
                                                        $addresses = json_decode($servee->address, true);
                                                        $zip = json_decode($servee->zip, true);
                                                    @endphp
                                                    
                                                    @if (!empty($addresses))
                                                        @foreach ($addresses as $key => $address)
                                                        @php
                                                        $pricezone =  DB::table('price_zones')->where('zip_code', $zip[$key])->first();
                                                        @endphp
                                                            <h4 class="d-block pb-3">Please Choose Filing Service Level for
                                                                <strong>{{ $servee->p_t_serve }}</strong> and
                                                                <small>{{ $address }}</small>
                                                            </h4>
                                                            <ul class="rediolist">
                                                                <input type="hidden"
                                                                    name="attempt_types[{{ $index }}][]"
                                                                    id="attempt_types_{{ $index }}_{{ $key }}">
                                                                <input type="hidden" class="servee_id" value="{{ $servee->id }}">
                                                                <input type="hidden" class="zipcode" value="{{ $zip[$key] }}">    
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="routine"
                                                                            data-index="{{ $index }}"
                                                                            data-key="{{ $key }}"
                                                                            type="radio" class="mr-1 optradios"
                                                                            name="optradios[{{ $index }}][{{ $key }}]"
                                                                            value="{{ BusinessDayHelper::getNextBusinessDayAndTime(72) }}">
                                                                        <strong>Routine Filing</strong> Attempt by
                                                                        <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(72) }}</strong>
                                                                        @if (!empty($pricezone))
                                                                            for ${{$pricezone->routine }}
                                                                        @else
                                                                            for ${{$routine_price }}                                                                            
                                                                        @endif
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="priority"
                                                                            data-index="{{ $index }}"
                                                                            data-key="{{ $key }}"
                                                                            type="radio" class="mr-1 optradios"
                                                                            name="optradios[{{ $index }}][{{ $key }}]"
                                                                            value="{{ BusinessDayHelper::getNextBusinessDayAndTime(48) }}">
                                                                        <strong>Priority Filing</strong> Attempt by
                                                                        <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(48) }}</strong>
                                                                        @if (!empty($pricezone))
                                                                            for ${{$pricezone->priority }}
                                                                        @else
                                                                            for ${{$priority_price }}                                                                            
                                                                        @endif
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="urgent"
                                                                            data-index="{{ $index }}"
                                                                            data-key="{{ $key }}"
                                                                            type="radio" class="mr-1 optradios"
                                                                            name="optradios[{{ $index }}][{{ $key }}]"
                                                                            value="{{ BusinessDayHelper::getNextBusinessDayAndTime(24) }}">
                                                                        <strong>Urgent Filing</strong> Attempt by
                                                                        <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(24) }}</strong>
                                                                        @if (!empty($pricezone))
                                                                            for ${{$pricezone->urgent }}
                                                                        @else
                                                                            for ${{$urgent_price }}                                                                               
                                                                        @endif
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="on demand"
                                                                            data-index="{{ $index }}"
                                                                            data-key="{{ $key }}"
                                                                            type="radio" class="mr-1 optradios"
                                                                            name="optradios[{{ $index }}][{{ $key }}]"
                                                                            value="{{ BusinessDayHelper::getNextBusinessDayAndTime(4) }}">
                                                                        <strong>On Demand Filing</strong> Attempt by
                                                                        <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(4) }}</strong> 
                                                                        @if (!empty($pricezone))
                                                                            for ${{$pricezone->on_demand }}
                                                                        @else
                                                                            for ${{$on_demand_price }}                                                                            
                                                                        @endif
                                                                    </label>
                                                                </li>
                                                            </ul>
                                                        @endforeach
                                                    @endif
                                                @endforeach




                                               <h3 class="mt-5"><b><u>Process Service Level</u></b></h3>
                                                @foreach ($s_d as $index => $servee)
                                                    @php
                                                        $addresses = json_decode($servee->address, true);
                                                        $zip = json_decode($servee->zip, true);
                                                    @endphp
                                                    
                                                    @if (!empty($addresses))
                                                        @foreach ($addresses as $key => $address)
                                                        @php
                                                        $pricezone =  DB::table('price_zones')->where('zip_code', $zip[$key])->first();
                                                        @endphp
                                                            <h4 class="d-block pb-3">Please choose the Level of Service for
                                                                <strong>{{ $servee->p_t_serve }}</strong> at
                                                                <small>{{ $address }}</small>
                                                            </h4>
                                                            <ul class="rediolist service_information_{{ $servee->id }} d-none">
                                                                <input type="hidden"
                                                                    name="attempt_type[{{ $index }}][]"
                                                                    id="attempt_type_{{ $index }}_{{ $key }}">
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="routine"
                                                                            data-index="{{ $index }}"
                                                                            data-key="{{ $key }}"
                                                                            type="radio" class="mr-1 optradio" id="routine_{{ $servee->id }}"
                                                                            name="optradio[{{ $index }}][{{ $key }}]"
                                                                            value="">
                                                                        <span id="routine_text_{{ $servee->id }}">
                                                                        </span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="priority"
                                                                            data-index="{{ $index }}"
                                                                            data-key="{{ $key }}"
                                                                            type="radio" class="mr-1 optradio" id="priority_{{ $servee->id }}"
                                                                            name="optradio[{{ $index }}][{{ $key }}]"
                                                                            value="">
                                                                            <span id="priority_text_{{ $servee->id }}">
                                                                            </span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="urgent"
                                                                            data-index="{{ $index }}"
                                                                            data-key="{{ $key }}"
                                                                            type="radio" class="mr-1 optradio" id="urgent_{{ $servee->id }}"
                                                                            name="optradio[{{ $index }}][{{ $key }}]"
                                                                            value="">
                                                                            <span id="urgent_text_{{ $servee->id }}">
                                                                            </span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="on demand"
                                                                            data-index="{{ $index }}"
                                                                            data-key="{{ $key }}"
                                                                            type="radio" class="mr-1 optradio" id="on_demand_{{ $servee->id }}"
                                                                            name="optradio[{{ $index }}][{{ $key }}]"
                                                                            value="">
                                                                            <span id="on_demand_text_{{ $servee->id }}">
                                                                            </span>
                                                                    </label>
                                                                </li>
                                                            </ul>
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                            @endif
                                            <p class="nots">
                                                * Prices listed and service times displayed are per address attempted and
                                                only
                                                an estimate based on the information provided. If you need your order
                                                processed
                                                sooner than the times listed above, please call us at (888) 962-9696.
                                            </p>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="formprt mb-3">
                                                <label for="bssnm">Internal Reference/Matter Number (Optional)
                                                    :</label>
                                                <input type="text" class="form-control" name="irn"
                                                    value=" <?php if (isset($o_d->irn)) {
                                                        echo $o_d->irn;
                                                    } else {
                                                        echo '';
                                                    } ?>"
                                                    placeholder="Internal Reference/Matter Number (Optional)">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="input_subpoena_signature_Field" class="form-label">Signature</label>
                                            <label class="radio">
                                                <input type="radio" class="mr-1 optradio" name="sign"
                                                    value="manual" checked>
                                                <strong>Manual</strong>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" class="mr-1 optradio" name="sign"
                                                    value="auto">
                                                <strong>Choose Digital Signature Style</strong>
                                            </label>
                                            <div id="manual">
                                                <input type="button" class="btn btn-primary" value="Manual"
                                                    id="input_subpoena_signature_Field">
                                                <img id="base64Image" src="">
                                                <input type="hidden" id="imagepath">
                                            </div>
                                            <div id="auto">
                                                <input type="button" class="btn btn-primary" value="Choose Digital Signature Style"
                                                    id="input_subpoena_auto_signature_Field">
                                                <img id="autobase64Image" src="">
                                                <input type="hidden" id="autoimagepath">

                                            </div>

                                        </div>

                                        <div class="col-md-6">
                                            <div class="formprt mb-3">
                                                <label for="bssnm">Choose User
                                                    :</label>
                                                <select name="users[]" id="users"
                                                    class="form-control user_select" multiple>
                                                    @foreach ($subuserdata as $users)
                                                        <option value="{{ $users->id }}">
                                                            {{ $users->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="formprt mb-3">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <button type="button" class="ptrbtn prev-btn">
                                                            < Back </button>                                                        
                                                        <input type="submit" value="Submit" class="ptrbtn mr-3">
                                                    </div>
                                                    <div>
                                                        <a href="javascript:void(0)" onclick="draft()"
                                                            class="ptrbtn save-as-draft">Save as Draft</a>
                                                    </div>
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

    <!-- Auto Signature Modal -->
    <div class="modal fade signatureModal" id="autosignatureModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Type & Select Your Signature</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="wrapper">
                        <div class="row justify-content-center">
                            <div class="col-md-10">
                                <div class="wrap">
                                    <div class="box-wrp">
                                        <h6>Signature Styles</h6>
                                        <p>Select the signature styles available in the Adopt Your Signature dialog. If no
                                            styles
                                            are
                                            selected,
                                            then Arial Unicode is used. For language specific styles, select the language
                                            tab and
                                            then
                                            select
                                            the signature styles. </p>
                                    </div>
                                    <div class="box-wrp-form">
                                        <form action="{{ url('generate_sig') }}" method="POST" id="autosign">
                                            @csrf
                                            <input required type="text" id="signatureInput" name="name">
                                            <div class="d-flex flex-wrap check-form">
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault1">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault1" value="Allura">
                                                            Allura
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature1"
                                                                style="font-family: 'Allura', cursive; padding:0px 30px;"></h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault2">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault2"
                                                                value="GreatVibes"> Great Vibes
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature2"
                                                                style="font-family: 'Great Vibes', cursive; padding:0px 30px;">
                                                            </h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault3">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault3"
                                                                value="Parisienne"> Parisienne
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature3"
                                                                style="font-family: 'Parisienne', cursive; padding:0px 30px;">
                                                            </h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault4">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault4" value="Satisfy">
                                                            Satisfy
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature4"
                                                                style="font-family: 'Satisfy', cursive; padding:0px 30px;"></h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault5">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault5" value="Cookie">
                                                            Cookie
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature5"
                                                                style="font-family: 'Cookie', cursive; padding:0px 30px;"></h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault6">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault6"
                                                                value="DancingScript"> Dancing Script
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature6"
                                                                style="font-family: 'Dancing Script', cursive; padding:0px 30px;">
                                                            </h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault7">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault7"
                                                                value="Sacramento"> Sacramento
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature7"
                                                                style="font-family: 'Sacramento', cursive; padding:0px 30px;">
                                                            </h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault8">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault8" value="Kalam">
                                                            Kalam
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature8"
                                                                style="font-family: 'Kalam', cursive; padding:0px 30px;"></h4>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary" id="submitsign">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- new server info modal -->
    <div class="modal modalprtcstm fade" id="attorney_modal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="add_attorney_subpoena" method="post">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-center" id="exampleModalLabel">Add Attorney</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="formprt mb-3">
                                    <label for="fmname">First Name *</label>
                                    <input type="text" class="form-control" name="fname"
                                        placeholder="First Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="formprt mb-3">
                                    <label for="lastname">Last Name</label>
                                    <input type="text" class="form-control" name="lname"
                                        placeholder="Last Name">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="formprt mb-3">
                                    <label for="bar_id">Bar Id</label>
                                    <input type="text" class="form-control" name="b_id" placeholder="Bar Id">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="formprt mb-3">
                                    <label for="email">Email *</label>
                                    <input type="email" class="form-control" name="email" placeholder="Email"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="formprt mb-3">
                                    <label for="phone">Phone *</label>
                                    <input type="number" class="form-control" name="phone" placeholder="phone"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="formprt mb-3">
                                    <label for="bar_id">Firm Name</label>
                                    <input type="text" class="form-control" name="firm_name" placeholder="Firm Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="formprt mb-3">
                                    <label for="password">Password *</label>
                                    <input type="password" class="form-control" name="pass"
                                        placeholder="Password" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="formprt mb-3">
                                    <label for="conf_password">Confirm Password *</label>
                                    <input type="password" class="form-control" name="cpass"
                                        placeholder="Confirm Password" required>
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div class="formprt mb-3">
                                    <label for="phone">Street Address *</label>
                                    <input type="text" class="form-control" name="street_address"
                                        placeholder="Street Address" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="formprt mb-3">
                                            <label for="phone">City *</label>
                                            <input type="text" class="form-control" name="city"
                                                placeholder="City" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="formprt mb-3">
                                            <label for="phone">State *</label>
                                            <select class="form-control" name="state" required>
                                                <option value="">Select...</option>
                                                @foreach($states as $state)
                                                    <option value="{{$state->name}}">{{$state->code}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="formprt mb-3">
                                            <label for="phone">Zip *</label>
                                            <input type="text" class="form-control" name="zip"
                                                placeholder="Zip" required>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="ptrbtn mr-3">Save</button>
                        <button type="button" class="ptrbtn" data-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal modalprtcstm fade" id="edit_address_modal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <form id="edit_address_form" method="post">
            @csrf
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-center" id="exampleModalLabel">Edit Address</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="formprt mb-1">
                            <label for="addressType">Address Type:</label>
                            <select class="form-control" id="addressType">
                                <option value="Business">Business</option>
                                <option value="Residence">Residence</option>
                                <!-- Add more options as needed -->
                            </select>
                        </div>
                        <!-- Business Name (Text Field) -->
                        <div class="formprt mb-1 " id="business-name-wrapper">
                            <label for="businessName">Business Name:</label>
                            <input type="text" class="form-control" id="businessName">
                        </div>

                        <!-- Address (Auto-filled) -->
                        <div class="formprt mb-1">
                            <label for="address">Address:</label>
                            <input type="text" class="form-control" required id="addressFull">
                        </div>

                        <!-- Unit or Suite (Text Field) -->
                        <div class="formprt mb-1">
                            <label for="unitSuite">Unit or Suite:</label>
                            <input type="text" class="form-control" id="unitSuite">
                        </div>

                        <!-- City (Text Field) -->
                        <div class="formprt mb-1">
                            <label for="city">City:</label>
                            <input type="text" class="form-control" required id="cityAddress">
                        </div>

                        <!-- State (Select Box with US States) -->
                        <div class="formprt mb-1">
                            <label for="state">State:</label>
                            <select class="form-control" id="stateAddress">
                                @foreach($states as $state)
                                    <option value="{{$state->name}}">{{$state->code}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Zip (Text Field) -->
                        <div class="formprt mb-1">
                            <label for="zip">Zip:</label>
                            <input type="text" class="form-control" required id="zipAddress">
                        </div>


                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- add party modal -->
    <div class="modal modalprtcstm fade" id="change_party" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <form id="change_party_form" method="post">
            @csrf
            <input type="hidden" name="party_form_id" id="party_form_id">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-center" id="exampleModalLabel">Add
                            Party</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="formprt">
                                    <div class="d-inline-block mr-1">
                                        <p>
                                            Change Lead Client ?
                                        </p>
                                    </div>
                                    <div class="d-inline-block">

                                        <label class="radio-inline mr-3">
                                            <input checked type="radio" class="mr-1" name="change_lead"
                                                id="p_lclient_change_no" value="no">For this order only
                                        </label>
                                        <label class="radio-inline mr-3">
                                            <input type="radio" class="mr-1" value="yes" name="change_lead"
                                                id="p_lclient_change">For this and All Orders Following
                                        </label>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="formprt">
                                    <div class="d-inline-block mr-1">
                                        <p>
                                            Change the Billing Code ?
                                        </p>
                                    </div>
                                    <div class="d-inline-block">

                                        <label class="radio-inline mr-3">
                                            <input checked type="radio" class="mr-1" name="change_billing"
                                                id="p_lclient_no_change" value="no"> For this order only
                                        </label>
                                        <label class="radio-inline mr-3">
                                            <input type="radio" class="mr-1" value="yes"
                                                name="change_billing">For this and All Orders
                                            Following
                                        </label>

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12" id="party_modal_billing_code_change" style="display: none;">
                                <div class="formprt mb-3">
                                    <label for="billing_code">Billing Code</label>
                                    <input type="text" class="form-control" id="p_bcode_change" name="p_bcode"
                                        placeholder="Billing Code">
                                </div>
                            </div>

                        </div>

                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Save" class="ptrbtn mr-3">
                        <button type="button" class="ptrbtn" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal modalprtcstm fade" id="find_court_modal" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center" id="exampleModalLabel">Find Your Court</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="formprt">
                                <h3>Step 1:</h3>
                                <p>Enter your zipcode into the provided field and click find.</p>
                                <div>
                                    <img class="w-100" src="{{ asset('images/court/find-court-step1.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="formprt">
                                <h3>Step 2:</h3>
                                <p>Locate the main Court house at the top of the page & copy the Court Name as displayed below.</p>
                                <div>
                                    <img class="w-100" src="{{ asset('images/court/find-court-step2.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="formprt">
                                <h3>Step 3:</h3>
                                <p>Paste the copied Court Name into the California Court field. There should only be one court displayed but if multiples are present, make sure to choose the correct County Court.</p>
                                <div>
                                    <img class="w-100" src="{{ asset('images/court/find-court-step3.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <a class="ptrbtn" target="_blank" href="https://countrywideprocess.com/court-locator">Find Your Court</a>
                </div>
            </div>
        </div>
    </div>



    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_API_KEY') }}&libraries=places">
    </script>

    <script id="config-data" type="application/json">
        {
            "mcSubFormWordCount": "{{ env('MC_SUBP_FORM_WORD_COUNT') }}",
            "mcSubFormWordCount045_info_docs": "{{ env('MC_SUBP_FORM_WORD_COUNT045_INFO_DOCS') }}",
            "mcSubFormWordCount045_business_details": "{{ env('MC_SUBP_FORM_WORD_COUNT045_BUSINESS_DETAILS') }}",
            "mcSubFormWordCount045_attorney_details": "{{ env('MC_SUBP_FORM_WORD_COUNT045_ATTORNEY_DETAILS') }}",
            "mcSubFormWordCount045_other_terms": "{{ env('MC_SUBP_FORM_WORD_COUNT045_OTHER_TERMS') }}",
            "mcSubFormWordCount040_matters": "{{ env('MC_SUBP_FORM_WORD_COUNT040_MATTERS') }}",
            "mcSubFormWordCount040_attorney_details": "{{ env('MC_SUBP_FORM_WORD_COUNT040_ATTORNEY_DETAILS') }}",
            "mcSubFormWordCount040_other_terms": "{{ env('MC_SUBP_FORM_WORD_COUNT040_OTHER_TERMS') }}",
            "mcSubFormWordCount035_other_records": "{{ env('MC_SUBP_FORM_WORD_COUNT035_RECORDS') }}",
            "mcSubFormWordCount035_other_attorney_details": "{{ env('MC_SUBP_FORM_WORD_COUNT035_ATTORNEY_DETAILS') }}",
            "mcSubFormWordCount035_other_terms": "{{ env('MC_SUBP_FORM_WORD_COUNT035_OTHER_TERMS') }}"
        }
    </script>

    <script>
        function checkWitnessFee(element, id){
            var value = $(element).val();
            if(value == 'Yes'){
                $('#w_fee_amount_'+id).attr('required', true);
                $('#w_fee_amount_'+id).val('');
            }else{
                $('#w_fee_amount_'+id).attr('required', false);
                $('#w_fee_amount_'+id).val('');
            }
        }

        $('.w_fee_amount_format').on('input',function() {
            let val = this.value.replace(/[^0-9.]/g, '');
            let parts = val.split('.');
            if (parts.length > 2) {
                val = parts[0] + '.' + parts.slice(1).join('');
            }
            this.value = val;
            
        });
        var currentElm = '';
        var zip = "";
        var states = {!! json_encode($states) !!};

        $(".find-court").on('click', function(e) {
            e.preventDefault();

            $("#find_court_modal").modal('show');
        })

        $("#no-attorney").on("change", function(e) {
            var checkbox = this;

            if (checkbox.checked) {
                $("#c_num").val('').prop('disabled', true);
                $(".jur_select").val('default').trigger('change').prop('disabled', true);
            } else {
                $("#c_num").prop('disabled', false);
                $(".jur_select").prop('disabled', false);
            }
        });

        function addressVal(elm) {
            var service_address = document.querySelector('.service_address');
            currentElm = elm;
            let autocomplete;
            address1Field = document.querySelector(elm);

            autocomplete = new google.maps.places.Autocomplete(address1Field, {
                componentRestrictions: {
                    country: ["us"]
                },
                fields: ["address_components", "geometry", "formatted_address"],
                types: ["address"],
            });

            autocomplete.addListener("place_changed", function() {
                var place = autocomplete.getPlace();

                let unitSuite = "";
                let city = "";
                let state = "";
                let zip = "";
                let street_number = "" ;
                let route = "" ;

                for (var i = 0; i < place.address_components.length; i++) {
                    var component = place.address_components[i];
                    if (component.types.includes('street_number')) {
                        street_number = component.long_name;
                    }
                    if (component.types.includes('route')) {
                        route = component.long_name;
                    }
                    if (component.types.includes('postal_code')) {
                        zip = component.long_name;
                        break;
                    }
                    if (component.types.includes('subpremise')) {
                        unitSuite = component.long_name;
                    }
                    if (component.types.includes('locality')) {
                        city = component.long_name;
                    }
                    if (component.types.includes('administrative_area_level_1')) {
                        state = component.long_name;
                    }
                }
                var fullAddress = place.formatted_address;

                openModalWithPlaceDetails(address1Field, unitSuite, city, state, zip, fullAddress,street_number, route);
            });
            // Manually set the autocomplete attribute
            setTimeout(function() {
                service_address.setAttribute('autocomplete', 'service-address-' + Math.random().toString(36).substring(2, 15));
            }, 500);

            address1Field.focus();
        }

        function openModalWithPlaceDetails(address1Field = '', unitSuite = '', city = '', state = '', zip = '', fullAddress, street_number, route) {
            var str_route = street_number ? street_number + ' ' + route : route;
            $("#addressFull").val(str_route);
            $("#zipAddress").val(zip);
            $("#unitSuite").val(unitSuite);
            $("#cityAddress").val(city);
            $("#stateAddress").val(state);

            if ($(address1Field).prev().prev().val() == 'Residence') {
                $("#addressType").val('Residence');
                $("#business-name-wrapper").hide();
            } else {
                $("#addressType").val('Business');
                $("#business-name-wrapper").show();
            }
            $("#edit_address_modal").modal('show');

        }

        function toggleHearingDateTime(checkbox) {
            var hearingDateDiv = checkbox.closest('.formprt').querySelector('.hearing-date');
            if (checkbox.checked) {
                hearingDateDiv.classList.add('d-none');
            } else {
                hearingDateDiv.classList.remove('d-none');
            }
        }

        $(document).ready(function() {
            // Show manual div by default
            $("#manual").show();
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

        var input = document.getElementById("signatureInput");

        // Add event listener to input element
        input.addEventListener("input", function() {
            var signatures = document.querySelectorAll(".arial-text h4");
            for (var i = 0; i < signatures.length; i++) {
                signatures[i].textContent = input.value;
            }
        });

        $(document).ready(function() {
            $('#users').select2();
            @if(!isset($serve[0]))
                setTimeout(function () {
                    $("#no_of_party_subp").trigger("change");
                }, 100);
            @endif
           
            
        });
    </script>
@endsection
@section('custom_js')

<script>
$(document).ready(function() {
    $("html, body").animate({ scrollTop: 0 }, "slow");

    $('.serve_phone').each(function() {
        if (!$(this).data('cleave-initialized')) {
            // Mark as initialized to avoid reinitializing Cleave on the same element
            $(this).data('cleave-initialized', true);
            
            // Initialize Cleave.js
            new Cleave(this, {
                phone: true,
                phoneRegionCode: 'US'
            });
        }
    });

    var textarea = document.querySelector('.deposition_address');

    if(textarea){
        var autocomplete = new google.maps.places.Autocomplete(
            textarea,
            {
                componentRestrictions: {
                    country: ["us"]
                },
                types: ["address"],
            }
        );
        // Manually set the autocomplete attribute
        setTimeout(function() {
            textarea.setAttribute('autocomplete', 'new-address-' + Math.random().toString(36).substring(2, 15));
        }, 500);
    }

    // Define a function to fetch counties
    function fetchCourtNameByZip(zipCode) {
        
        if (zipCode.length > 4) { // Assuming US ZIP codes
            $.ajax({
                url: "/county-by-zip/"+ zipCode,
                method: 'GET',
                success: function(data) {
                    $('.county-court-info-list').removeClass('d-none');
                    $('#ca_court').val(data.zipCodes.subpoena_courts.id);
                    $('#county_name').html(data.zipCodes.subpoena_courts.county_name);
                    $('#courthouse_name').html(data.zipCodes.subpoena_courts.courthouse_name);
                    $('#court_address').html(data.zipCodes.subpoena_courts.address);
                    $('#city_state_zip').html(data.zipCodes.subpoena_courts.city +', '+ data.zipCodes.subpoena_courts.state +', '+ data.zipCodes.subpoena_courts.zip_code);
                    $('#phone_number').html(data.zipCodes.subpoena_courts.phone_number);
                    $('#filing_method').html(data.zipCodes.subpoena_courts.filing_method);
                },
                error: function() {
                    $('.county-court-info-list').addClass('d-none');
                    $('#ca_court').val(0);
                }
            });
        }
    }

    var zipCode = $('#court_zipcode').val();
    fetchCourtNameByZip(zipCode);

    // Event listener for blur
    $('#court_zipcode').on('blur', function() {
        var zipCode = $(this).val();
        fetchCourtNameByZip(zipCode);
    });

    // jQuery to close modal when close button is clicked
    $(document).on('click', '.btn-close', function() {
        $('.signatureModal').modal('hide');
    });

    $(document).on('click', '.optradios', function() {
        // Find the nearest servee_id
        var serveeId = $(this).closest('ul').find('.servee_id').val();
        var zipcode = $(this).closest('ul').find('.zipcode').val();    
        // Get the value of the selected radio button (which contains the date and time)
        var dateTime = $(this).val();  
        var service_information_servee = $('.service_information_'+serveeId);        

        $.ajax({
            type: "POST",
            url: "/get-selected-business-day-time",
            data: {
                zipcode: zipcode,
                dateTime: dateTime
            },
            success: (response) => {                
                service_information_servee.removeClass('d-none');
                service_information_servee.find('#routine_'+serveeId).val(response.data.routine_date_time);
                service_information_servee.find('#priority_'+serveeId).val(response.data.priority_date_time);
                service_information_servee.find('#urgent_'+serveeId).val(response.data.urgent_date_time);
                service_information_servee.find('#on_demand_'+serveeId).val(response.data.on_demand_date_time);
                service_information_servee.find('#routine_text_'+serveeId).html('');
                service_information_servee.find('#routine_text_'+serveeId).html(response.data.routine_text);
                service_information_servee.find('#priority_text_'+serveeId).html('');
                service_information_servee.find('#priority_text_'+serveeId).html(response.data.priority_text);
                service_information_servee.find('#urgent_text_'+serveeId).html('');
                service_information_servee.find('#urgent_text_'+serveeId).html(response.data.urgent_text);
                service_information_servee.find('#on_demand_text_'+serveeId).html('');
                service_information_servee.find('#on_demand_text_'+serveeId).html(response.data.on_demand_text);
            },
            error: () => {
                toastr.error("There was an error please try again");
            },
        });
    });

    $(document).on('click', '.attorney_type', function() {
        var attorney_type = $(this).val();
        attorney_for(attorney_type);
    });

    function attorney_for(attorney_type) {       
        if (attorney_type == 'others') {
            $('#other_applicant_type').removeClass('d-none');
            $('#other_applicant_type').attr('required', true);
        }
        else{
            $('#other_applicant_type').addClass('d-none');
            $('#other_applicant_type').attr('required', false);
            $('#other_applicant_type').val('');
        }        
    }

    var attorney_type = $('input[name="attorney_type"]:checked').val();
    attorney_for(attorney_type);

    $('#nonca_court').select2({
        tags: true, // Enables adding custom input
        placeholder: 'Select or enter Court Name',
        allowClear: true,
        width: '100%',
    });

    $('#nonca_court').on('change', function(){
        var selectedOption = $(this).find('option:selected');
        var id = selectedOption.data('id');
        $('#foreign_address, #foreign_city, #foreign_state, #foreign_zipcode').val('');
        $.ajax({
            type: "POST",
            url: "/fetch-court-details",
            data: {
                id: id,
            },
            beforeSend: function () {
                openLoader();
            },
            success: (response) => {
                if(response.status){
                    $('#foreign_address').val(response.data.address);
                    $('#foreign_city').val(response.data.city_name);
                    $('#foreign_state').val(response.data.state);
                    $('#foreign_zipcode').val(response.data.zip_code);
                }
            },
            error: () => {
                toastr.error("There was an error please try again");
            },
            complete: function () {
                closeLoader();
            }
        });
    });
});
</script>

<script>

    function checkInstruction(checkbox, suffix){
        const isChecked = checkbox.checked;
        const value = isChecked ? "on" : "off"; 
        if(value == "on"){
            $('#s_instruction_'+suffix).prop('readonly',true);
            $('#s_instruction_'+suffix).val('');
        }else{
            $('#s_instruction_'+suffix).prop('readonly',false);
        }
    }

    function document_upload(elm, servee_id) {
        var fileInput = elm;
        var file = fileInput.files[0];
        if (!file) {
            toastr.error("Please select a file.");
            $(".sd_d_file_").value = "";
            return;
        }
        var formData = new FormData();
        formData.append("file", file);
        formData.append("servee_id", servee_id);
        $.ajax({
            type: "POST",
            url: "add_subpoena_document",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function () {
                openLoader();
            },
            success: function (response) {
                var id = response.document.id;
                var base64_encode = btoa(response.document.file_path);
                $(".sd_d_file_").val("");
                $(".sd_s_d_table_").append(
                    "<tr id='s_d_r_" + id +
                    "'><td><a class='serving_document text-danger' href='get-s3-files/" +
                    base64_encode +
                    "' target='_blank'>" +
                    response.document.file_path +
                    "</a></td><td width='5%'><div class='btnsct'><a href='javascript:void(0)' class='pencl' style='background-color: red; color:white;' onclick='del_foreign_sub_document(" +
                    id +
                    ")'><i class='fa fa-times' aria-hidden='true'></i></a> </div> </td></tr>"
                );
                toastr.success("Document inserted successfully.");
            },
            error: function (xhr) {
                closeLoader();
            },
            complete: function () {
                closeLoader();
            },
        });
    }

    function del_foreign_sub_document(id){
        $.ajax({
            type: "POST",
            url: "delete_subpoena_document",
            data: {id:id,  _token: '{{ csrf_token() }}'},
            beforeSend: function () {
                openLoader();
            },
            success: function (response) {
                if(response.success && response.success == true){
                    toastr.success(response.message);
                    $('#s_d_r_' + response.orderFileId).remove();
                }
            },
            error: function (xhr) {
                closeLoader();
            },
            complete: function () {
                closeLoader();
            },
        });
    }
</script>
    
@endsection