@php
use App\Helpers\BusinessDayHelper;
use App\Models\order;
@endphp
@extends('commons.main')
@section('content')
    <input type="hidden" id="session-data" value="{{ session('step3') }}">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <div class="content-wrapper place_order">
        <div class="row">
            <div class="col-md-12 p-2">
                <div class="tab-content" id="v-pills-tabContent">

                    <div class="tab-pane fade bg-white bg-sdw py-2 {{ $step == 1 ? 'active show' : '' }}" id="step1"
                        role="tabpanel" aria-labelledby="v-pills-profile-tab">
                        <form method="POST" id="case_form">
                            <div class="bxptyrtmain">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="hdnngprt text-center">
                                            <h3>Case Info</h3>
                                            <a href="{{ route('reset_order') }}">Reset Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        @csrf
                                        <input type="hidden" value="{{ \App\Models\order::TYPE_PROCESS_SERVING }}" id="form_name" name="form_name">
                                        
                                        <div class="row">
                                            @if (!in_array($userInfo->role, [\App\Models\admin::ROLE_OWNER_ADMIN, \App\Models\admin::ROLE_STAFF]))
                                            <div class="col-md-6">
                                            @else
                                            <div class="col-md-12">
                                            @endif
                                                <div class="mb-3">
                                                    <label for="case-number">Case Number :</label>
                                                    <input type="text" class="form-control" id="c_num" name="c_num"
                                                        placeholder="Case Number" value="<?php echo isset($ca) ? $ca->case_no : ''; ?>"
                                                        {{ !empty($ca) && $ca->case_no == '' ? 'disabled' : 'required' }}>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input ml-0"
                                                            {{ !empty($ca) && $ca->case_no == '' ? 'checked' : '' }}
                                                            id="no-attorney">
                                                        <label class="form-check-label ml-4 mb-0" for="no-attorney">Click here if
                                                            you dont have a case number</label>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                @if (!in_array($userInfo->role, [\App\Models\admin::ROLE_OWNER_ADMIN, \App\Models\admin::ROLE_STAFF]))
                                                <div class="mb-3">
                                                    <label for="user_id">Clients :</label>
                                                        <Select class="form-control" name="user_id" id="user_id">
                                                               <option value="" selected>Select client</option>
                                                               @foreach ($clientInfos as $frequency)
                                                               <option value="{{ $frequency->id }}" {{$orderInfo && $orderInfo->user_id == $frequency->id ? 'selected' : ''}}>{{ $frequency->name }}</option>                        
                                                               @endforeach
                                                        </Select>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-4">
                                                    <label for="case-number">Case Title :</label>
                                                    <input type="text" class="form-control" name="c_ti" id="c_ti" maxlength="50"
                                                        placeholder="Case Title" <?php echo isset($ca) ? 'disabled' : ''; ?>
                                                        value="<?php echo isset($ca) ? $ca->case_title : ''; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="case-number">Jurisdiction :</label>
                                                    <div id="c_ju">
                                                        <select required class=" form-control jur_select"
                                                            <?php echo null !== session('case_id') ? 'disabled' : ''; ?> name="c_ju">
                                                            <option value="">Select...</option>
                                                            @foreach ($courts as $court)
                                                                <option value="{{ $court->id }}"
                                                                    {{ !empty($ca) && $ca->jurisdiction == $court->id ? 'selected' : '' }}>
                                                                    {{ $court->court_name . ' (' . $court->jurisdiction .')' }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div id="c_juii" style="display: none">
                                                        <input type="text" class="form-control" id="c_jui"
                                                            placeholder="Jurisdicton" readonly>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                    </div>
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
                                            <select required class="form-control" name="c_at" id="att_select">
                                                <option value="">Select...</option>
                                                @foreach ($att as $item)
                                                    @if (isset($ca))
                                                        @if ($ca->attorney == $item->name)
                                                            <option data-id="{{$item->id}}" selected value="{{ $item->name }}">
                                                                {{ $item->name }}
                                                            </option>
                                                        @else
                                                            <option data-id="{{$item->id}}" value="{{ $item->name }}">
                                                                {{ $item->name }}
                                                            </option>
                                                        @endif
                                                    @else
                                                        <option data-id="{{$item->id}}" value="{{ $item->name }}">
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
                                                    <li id="s_afm">-</li>
                                                @endif
                                                <li class="listhdng">Firm Address:</li>
                                                @if (isset($ca_at->address))
                                                    <li id="s_fa">{{ $ca_at->address }}</li>
                                                @else
                                                    <li id="s_fa">-</li>
                                                @endif
                                                <li class="listhdng">City, State, Zip Code:</li>
                                                @if (isset($ca_at->city) && isset($ca_at->state) && isset($ca_at->zip))
                                                    <li id="s_csz"> {{ implode(', ', array_filter([$ca_at->city, $ca_at->state, $ca_at->zip])) }}</li>
                                                @else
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
                                                        id="modify-attorney">
                                                    <label class="form-check-label ml-4 mb-0" for="modify-attorney">Click here to override attorney information</label>
                                                </div>
                                                <button type="button" class="btn btn-primary ml-2 d-none"
                                                    id="update-attorney">Update</button>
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
                                        <h3>Case Participants</h3>
                                        <a href="{{ route('reset_order') }}">Reset Order</a>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h5 class="m-0 py-3">Click here to add Case Participants if not already listed below:</h5>
                                <div class="btnprt">
                                    <button type="button" class="ptrbtn" data-toggle="modal" data-target="#addparty">
                                        Add Party(s)
                                    </button>
                                    <!-- add party modal -->
                                    <div class="modal modalprtcstm fade" id="addparty" data-bs-keyboard="false"
                                        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <form id="add_party_form" method="post">
                                            @csrf

                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title text-center" id="exampleModalLabel">Add
                                                            Party</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="formprt brdrrbtm text-center mb-3">

                                                                    <label class="radio-inline mr-3">
                                                                        <input type="radio" class="mr-1"
                                                                            name="p_type"
                                                                            onclick="addPartyModalChange('org')"
                                                                            value="organization"
                                                                            id="p_type">Organization
                                                                    </label>
                                                                    <label class="radio-inline mr-3">
                                                                        <input type="radio" class="mr-1"
                                                                            name="p_type"
                                                                            onclick="addPartyModalChange('person')"
                                                                            value="person" checked id="p_type_p">Person
                                                                    </label>

                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="formprt mb-3">
                                                                    <label for="timezone">Role :</label>
                                                                    <select class="form-control" name="p_role"
                                                                        id="p_role">
                                                                        <option value="">Select...</option>
                                                                        <option value="Appellant">Appellant</option>
                                                                        <option value="Claimant">Claimant</option>
                                                                        <option value="Cross-Complainant">Cross-Complainant
                                                                        </option>
                                                                        <option value="Cross-Defendant">Cross-Defendant
                                                                        </option>
                                                                        <option value="Defendant">Defendant</option>
                                                                        <option value="Guardian Ad Litem">Guardian Ad Litem
                                                                        </option>
                                                                        <option value="Intervenor">Intervenor</option>
                                                                        <option value="Judgment Creditor">Judgment Creditor
                                                                        </option>
                                                                        <option value="Judgment Debtor">Judgment Debtor
                                                                        </option>
                                                                        <option value="Non-Party">Non-Party</option>
                                                                        <option value="Petitioner">Petitioner</option>
                                                                        <option value="Plaintiff">Plaintiff</option>
                                                                        <option value="Real Parties in Interest">Real
                                                                            Parties in Interest</option>
                                                                        <option value="Requester">Requester</option>
                                                                        <option value="Respondent">Respondent</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6" id="party_modal_org_fname"
                                                                style="display: block;">
                                                                <div class="formprt mb-3">
                                                                    <label for="fmname">First Name</label>
                                                                    <input type="text" class="form-control"
                                                                        id="p_fname" name="p_fname"
                                                                        placeholder="First Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6" id="party_modal_org_mid_name"
                                                                style="display: block;">
                                                                <div class="formprt mb-3">
                                                                    <label for="midname">Middle Name</label>
                                                                    <input type="text" class="form-control"
                                                                        id="p_mname" name="p_mname"
                                                                        placeholder="Middle Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6" id="party_modal_org_last_name"
                                                                style="display: block;">
                                                                <div class="formprt mb-3">
                                                                    <label for="lastname">Last Name</label>
                                                                    <input type="text" class="form-control"
                                                                        id="p_lname" name="p_lname"
                                                                        placeholder="Last Name">
                                                                </div>
                                                            </div>

                                                            <!-- name for org -->
                                                            <div class="col-md-12" id="party_modal_org_name"
                                                                style="display: none;">
                                                                <div class="formprt mb-3">
                                                                    <label for="org_name">Name</label>
                                                                    <input type="text" class="form-control"
                                                                        id="org_name" name="org_name"
                                                                        placeholder="Name">
                                                                </div>
                                                            </div>


                                                            <div class="col-md-6" id="party_modal_org_suffix"
                                                                style="display: block;">
                                                                <div class="formprt mb-3">
                                                                    <label for="Suffix">Suffix</label>
                                                                    <select class="form-control" name="p_sfx"
                                                                        id="p_sfx">
                                                                        <option value="">Default</option>
                                                                        <option value="Jr.">Jr.</option>
                                                                        <option value="Sr.">Sr.</option>
                                                                        <option value="II">II</option>
                                                                        <option value="III">III</option>
                                                                        <option value="IV">IV</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <div class="formprt">
                                                                    <div class="d-inline-block">
                                                                        <p>
                                                                            Party Type
                                                                        </p>
                                                                    </div>
                                                                    <div class="d-inline-block">

                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                name="role_type" maxlength="40"
                                                                                value="plaintiff">Plaintiff
                                                                        </label>
                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                value="defendant" name="role_type" maxlength="40"
                                                                                checked>Defendant
                                                                        </label>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <div class="formprt">
                                                                    <div class="d-inline-block mr-1">
                                                                        <p>
                                                                            Is this your Lead Client ?
                                                                        </p>
                                                                    </div>
                                                                    <div class="d-inline-block">

                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                name="p_lclient" id="p_lclient"
                                                                                value="yes"
                                                                                onclick="addPartyLeadClient('yes')">Yes
                                                                        </label>
                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                value="no" name="p_lclient"
                                                                                id="p_lclient_no"
                                                                                onclick="addPartyLeadClient('no')"
                                                                                checked>No
                                                                        </label>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12" id="party_modal_billing_code"
                                                                style="display: none;">
                                                                <div class="formprt mb-3">
                                                                    <label for="billing_code">Billing Code</label>
                                                                    <input type="text" class="form-control"
                                                                        id="p_bcode" name="p_bcode"
                                                                        placeholder="Billing Code">
                                                                </div>
                                                            </div>

                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <input type="submit" value="Save" class="ptrbtn mr-3">
                                                        <button type="button" class="ptrbtn"
                                                            onclick="resetModalFields();">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- end modal -->
                                    <!-- edit Person party modal -->
                                    <div class="modal modalprtcstm fade" id="editpartyp" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <form id="edit_party_formp" method="post">
                                            @csrf
                                            <input type="hidden" id="pe_id" name="pe_id" value="">
                                            <input type="hidden" name="pe_type" value="person">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title text-center" id="exampleModalLabel">Edit
                                                            Party</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="formprt mb-3">
                                                                    <label for="timezone">Role :</label>
                                                                    <select class="form-control" name="pe_role"
                                                                        id="pe_role">
                                                                        <option value="default">Select...</option>
                                                                        <option value="Appellant">Appellant</option>
                                                                        <option value="Claimant">Claimant</option>
                                                                        <option value="Cross-Complainant">Cross-Complainant
                                                                        </option>
                                                                        <option value="Cross-Defendant">Cross-Defendant
                                                                        </option>
                                                                        <option value="Defendant">Defendant</option>
                                                                        <option value="Guardian Ad Litem">Guardian Ad Litem
                                                                        </option>
                                                                        <option value="Intervenor">Intervenor</option>
                                                                        <option value="Judgment Creditor">Judgment Creditor
                                                                        </option>
                                                                        <option value="Judgment Debtor">Judgment Debtor
                                                                        </option>
                                                                        <option value="Non-Party">Non-Party</option>
                                                                        <option value="Petitioner">Petitioner</option>
                                                                        <option value="Plaintiff">Plaintiff</option>
                                                                        <option value="Real Parties in Interest">Real
                                                                            Parties in Interest</option>
                                                                        <option value="Requester">Requester</option>
                                                                        <option value="Respondent">Respondent</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12" id="pparty_modal_name"
                                                                style="display: block;">
                                                                <div class="formprt mb-3">
                                                                    <label for="fmname">Name</label>
                                                                    <input type="text" class="form-control"
                                                                        id="pe_name" name="pe_name" placeholder="Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12" id="pparty_modal_org_suffix"
                                                                style="display: block;">
                                                                <div class="formprt mb-3">
                                                                    <label for="Suffix">Suffix</label>
                                                                    <select class="form-control" name="pe_sfx"
                                                                        id="pe_sfx">
                                                                        <option value="">Default</option>
                                                                        <option value="Jr.">Jr.</option>
                                                                        <option value="Sr.">Sr.</option>
                                                                        <option value="II">II</option>
                                                                        <option value="III">III</option>
                                                                        <option value="IV">IV</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <div class="formprt">
                                                                    <div class="d-inline-block">
                                                                        <p>
                                                                            Party Type
                                                                        </p>
                                                                    </div>
                                                                    <div class="d-inline-block">

                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                name="role_type"
                                                                                value="plaintiff">Plaintiff
                                                                        </label>
                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                value="defendant" name="role_type"
                                                                                >Defendant
                                                                        </label>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <div class="formprt">
                                                                    <div class="d-inline-block mr-1">
                                                                        <p>
                                                                            Is this your Lead Client ?
                                                                        </p>
                                                                    </div>
                                                                    <div class="d-inline-block">

                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                name="pe_lclient" id="pe_lclient"
                                                                                value="yes"
                                                                                onclick="editPartyLeadClient('yes')">Yes
                                                                        </label>
                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                value="no" name="pe_lclient"
                                                                                id="pe_lclient"
                                                                                onclick="editPartyLeadClient('no')"
                                                                                checked>No
                                                                        </label>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12" id="pparty_modal_billing_code"
                                                                style="display: none;">
                                                                <div class="formprt mb-3">
                                                                    <label for="billing_code">Billing Code</label>
                                                                    <input type="text" class="form-control"
                                                                        id="pep_bcode" name="pe_bcode"
                                                                        placeholder="Billing Code">
                                                                </div>
                                                            </div>

                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <input type="submit" value="Save" class="ptrbtn mr-3">
                                                        <button type="button" class="ptrbtn"
                                                            data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- end modal -->
                                    <!-- edit Person party modal -->
                                    <div class="modal modalprtcstm fade" id="editpartyo" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <form id="edit_party_formo" method="post">
                                            @csrf
                                            <input type="hidden" id="po_id" name="pe_id" value="">
                                            <input type="hidden" name="pe_type" value="organization">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title text-center" id="exampleModalLabel">Edit
                                                            Party</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="formprt mb-3">
                                                                    <label for="timezone">Role :</label>
                                                                    <select class="form-control" name="pe_role"
                                                                        id="pe_role">
                                                                        <option value="default">Select...</option>
                                                                        <option value="Appellant">Appellant</option>
                                                                        <option value="Claimant">Claimant</option>
                                                                        <option value="Cross-Complainant">Cross-Complainant
                                                                        </option>
                                                                        <option value="Cross-Defendant">Cross-Defendant
                                                                        </option>
                                                                        <option value="Defendant">Defendant</option>
                                                                        <option value="Guardian Ad Litem">Guardian Ad Litem
                                                                        </option>
                                                                        <option value="Intervenor">Intervenor</option>
                                                                        <option value="Judgment Creditor">Judgment Creditor
                                                                        </option>
                                                                        <option value="Judgment Debtor">Judgment Debtor
                                                                        </option>
                                                                        <option value="Non-Party">Non-Party</option>
                                                                        <option value="Petitioner">Petitioner</option>
                                                                        <option value="Plaintiff">Plaintiff</option>
                                                                        <option value="Real Parties in Interest">Real
                                                                            Parties in Interest</option>
                                                                        <option value="Requester">Requester</option>
                                                                        <option value="Respondent">Respondent</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <!-- name for org -->
                                                            <div class="col-md-12" id="party_modal_org_name">
                                                                <div class="formprt mb-3">
                                                                    <label for="org_name">Name</label>
                                                                    <input type="text" class="form-control"
                                                                        id="pe_nam" name="pe_name" placeholder="Name">
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <div class="formprt">
                                                                    <div class="d-inline-block">
                                                                        <p>
                                                                            Party Type
                                                                        </p>
                                                                    </div>
                                                                    <div class="d-inline-block">

                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                name="role_type"
                                                                                value="plaintiff">Plaintiff
                                                                        </label>
                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                value="defendant" name="role_type"
                                                                                checked>Defendant
                                                                        </label>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <div class="formprt">
                                                                    <div class="d-inline-block mr-1">
                                                                        <p>
                                                                            Is this your Lead Client ?
                                                                        </p>
                                                                    </div>
                                                                    <div class="d-inline-block">

                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                name="pe_lclient" id="pe_lclient"
                                                                                value="yes"
                                                                                onclick="editPartyLeadCliento('yes')">Yes
                                                                        </label>
                                                                        <label class="radio-inline mr-3">
                                                                            <input type="radio" class="mr-1"
                                                                                value="no" name="pe_lclient"
                                                                                id="pe_lclient"
                                                                                onclick="editPartyLeadCliento('no')"
                                                                                checked>No
                                                                        </label>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12" id="ppparty_modal_billing_code"
                                                                style="display: none;">
                                                                <div class="formprt mb-3">
                                                                    <label for="billing_code">Billing Code</label>
                                                                    <input type="text" class="form-control"
                                                                        id="pe_bcode" name="pe_bcode"
                                                                        placeholder="Billing Code">
                                                                </div>
                                                            </div>

                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <input type="submit" value="Save" class="ptrbtn mr-3">
                                                        <button type="button" class="ptrbtn"
                                                            data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- end modal -->
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead class="txtryt">
                                    <tr class="text-center">
                                        <th class="col-1">Lead Client</th>
                                        <th class="col-5">Name</th>
                                        <th class="col-4">Case Role</th>
                                        <th class="col-4">Service Role</th>
                                        <th class="col-2">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="party_tbody">
                                    @if (count($parties) > 0)
                                        @foreach ($parties as $item)
                                        @if($item->serve_party == 1)
                                            <tr class="brdrrbtm text-center" id="pa_{{ $item->id }}">
                                                <td>
                                                    @if (isset($orderInfo) && ($orderInfo->l_client == $item->id || $oldLeadClientPartyId == $item->id))
                                                        <input type="checkbox"
                                                            onclick="leadClientChange(this, event, {{ $item->id }})"
                                                            disabled checked>
                                                    @else
                                                        <input type="checkbox"
                                                            onclick="leadClientChange(this, event, {{ $item->id }})"
                                                            {{$item->order_id != session('order_id') ? 'disabled' : ''}}>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $item->name }}{{ $item->sfx ? ', '.$item->sfx : '' }}
                                                </td>
                                                <td style="text-transform:capitalize">
                                                    {{ $item->role_type }}
                                                </td>
                                                <td>
                                                    {{ $item->role }}
                                                </td>
                                                <td>
                                                    @if ($item->order_id == session('order_id'))
                                                        <div class="btnsct">
                                                            <a href="javascript:void(0)"
                                                                onclick="edit_party({{ $item->id }})"
                                                                class="pencl"><i class="fa fa-pencil"
                                                                    aria-hidden="true"></i></a>
                                                            <a href="javascript:void(0)" class="crss"
                                                                onclick="del_party({{ $item->id }})"><i
                                                                    class="fa fa-times" aria-hidden="true"></i></a>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                        @endforeach
                                    @else
                                        <tr id="no_pa">
                                            <td colspan="4" class="text-center">
                                                There are no Case Participants entered
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <div class="bxptyrt ">
                            <div class="d-inline-block mr-2">
                                <h6>Select number of Party(s) to Serve:</h6>
                            </div>
                            <div class="d-inline-block mr-2">
                                <select class="form-control" id="no_of_party">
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
                        <form id="serve_form" method="post">
                            @csrf
                            <input type="hidden" value="{{isset($orderInfo->order_type) ? $orderInfo->order_type : ''}}" name="order_type" id="order_type">
                            <div class="d-flex">
                                <div class="table-responsive ">
                                    <table class="table">
                                        <thead class="txtryt text-capitalize">
                                            <tr>
                                                <th class="col-4">Entity Being Served*</th>
                                                <th class="col-2">Servee Type</th>
                                                <th class="col-2">Capacity</th>
                                                <th class="col-3">Registered Agent</th>
                                                <th class="col-1" width="5%">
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
                                                                    @if(($pars->serve_party == 0 && $pars->existing_party_id == null && $pars->order_id == session('order_id')) || $pars->serve_party == 1)
                                                                    <option
                                                                        {{ $pars->id == $item->party_id ? 'selected' : '' }}
                                                                        value="{{ $pars->name }}" data-party-id="{{ $pars->id }}">
                                                                        {{ $pars->name }}
                                                                    </option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td class="col-2 servee-role-type">
                                                            <select
                                                                class='form-control {{ (isset($item->role_type) && ($item->role_type == 'plaintiff' || $item->role_type == 'defendant')) ? 'custom-readonly' : '' }}'
                                                                {{ (isset($item->role_type) && ($item->role_type == 'plaintiff' || $item->role_type == 'defendant')) ? 'readonly' : '' }}
                                                                name="servee_role_type[]">
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'defendant' ? 'selected' : '' }}
                                                                    value='defendant'>Defendant</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'plaintiff' ? 'selected' : '' }}
                                                                    value='plaintiff'>Plaintiff</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'witness' ? 'selected' : '' }}
                                                                    value='witness'>Witness</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'deponent' ? 'selected' : '' }}
                                                                    value='deponent'>Deponent</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Appellant' ? 'selected' : '' }}
                                                                    value='Appellant'>Appellant</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Claimant' ? 'selected' : '' }}
                                                                    value='Claimant'>Claimant</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Cross-Complainant' ? 'selected' : '' }}
                                                                    value='Cross-Complainant'>Cross-Complainant</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Cross-Defendant' ? 'selected' : '' }}
                                                                    value='Cross-Defendant'>Cross-Defendant</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Defendant' ? 'selected' : '' }}
                                                                    value='Defendant'>Defendant</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Guardian Ad Litem' ? 'selected' : '' }}
                                                                    value='Guardian Ad Litem'>Guardian Ad Litem</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Intervenor' ? 'selected' : '' }}
                                                                    value='Intervenor'>Intervenor</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Judgment Creditor' ? 'selected' : '' }}
                                                                    value='Judgment Creditor'>Judgment Creditor</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Judgment Debtor' ? 'selected' : '' }}
                                                                    value='Judgment Debtor'>Judgment Debtor</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Non-Party' ? 'selected' : '' }}
                                                                    value='Non-Party'>Non-Party</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Petitioner' ? 'selected' : '' }}
                                                                    value='Petitioner'>Petitioner</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Plaintiff' ? 'selected' : '' }}
                                                                    value='Plaintiff'>Plaintiff</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Real Parties in Interest' ? 'selected' : '' }}
                                                                    value='Real Parties in Interest'>Real Parties in Interest</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Requester' ? 'selected' : '' }}
                                                                    value='Requester'>Requester</option>
                                                                <option
                                                                    {{ isset($item->role_type) && $item->role_type == 'Respondent' ? 'selected' : '' }}
                                                                    value='Respondent'>Respondent</option>
                                                            </select>
                                                        </td>
                                                        <td class='col-3'>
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
                                                        <td class='col-3'>
                                                            <input type="text" class="form-control" name="agent[]"
                                                                placeholder="{{ $str }}"
                                                                value="{{ $item->agent }}">
                                                        </td>
                                                        <td class='col-1'>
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

                    <div class="tab-pane document-tab fade bg-white px-3 py-2 {{ $step == 3 ? 'active show' : '' }}"
                        id="step3" role="tabpanel" aria-labelledby="v-pills-settings-tab">
                       
                        <div class="documentsbdy">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="hdnngprt text-center">
                                        <h3>Documents Upload</h3>
                                        <a href="{{ route('reset_order') }}">Reset Order</a>
                                    </div>

                                    @if (isset($s_d[0]))
                                    @if (isset($orderInfo) && $orderInfo->doc_check)
                                            <div class="col-md-12">
                                                <div id="accordion2" class=" acrdnsect">
                                                    <div class="card">
                                                        <div class="card-header d-flex justify-content-between align-items-center" id="headingFour">
                                                            <h4 class=" p-2 pt-3 text-white">
                                                                Document For: All Serve
                                                            </h4>
                                                            <h4 class="p-2 pt-3 d-flex gap-1 text-white">
                                                                Serve All Parties With The Same Documents
                                                                <input type="checkbox" {{ !empty($orderInfo) && $orderInfo->doc_check ? 'checked' : '' }} name="serve_same_documents" class="serve_same_documents">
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
                                                                    if( !empty($d_s) )
                                                                    {
                                                                        $d_dd = DB::table('documents')
                                                                            ->where(['order_id' => session('order_id')])
                                                                            ->where(['s_no' => $d_s->s_no])
                                                                            ->get();
                                                                    } else {
                                                                        $d_dd = DB::table('documents')
                                                                            ->where(['order_id' => session('order_id')])
                                                                            ->get();
                                                                    }

                                                                    $randId = rand(11111, 99999);
                                                                @endphp

                                                                <div class="{{ count($d_dd) > 0 ? 'col-md-4' : 'col-md-12' }}"
                                                                    id="cdfs{{ $randId }}">
                                                                    <label>Court Defined Documents</label>
                                                                    <select {{ count($d_dd) > 0 ? 'disabled' : '' }}
                                                                        id="first{{ $randId }}"
                                                                        class="form-control dynamic_sd document_type_se document-type-select">
                                                                        <option value="-">Select</option>
                                                                        <option
                                                                            {{ count($d_dd) > 0 && $d_dd[0]->type == 'eviction' ? 'selected' : '' }}
                                                                            value="eviction">Eviction</option>
                                                                        <option
                                                                            {{ count($d_dd) > 0 && $d_dd[0]->type == 'civil' ? 'selected' : '' }}
                                                                            value="civil">Civil</option>
                                                                        <option
                                                                            {{ count($d_dd) > 0 && $d_dd[0]->type == 'family_law' ? 'selected' : '' }}
                                                                            value="family_law">Family Law</option>
                                                                        <option
                                                                            {{ count($d_dd) > 0 && $d_dd[0]->type == 'small_claims' ? 'selected' : '' }}
                                                                            value="small_claims">Small Claims</option>
                                                                        <option {{ count($d_dd) > 0 && $d_dd[0]->type == 'other' ? 'selected' : '' }} value="other">Other</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-8" id="cdss{{ $randId }}"
                                                                    style="{{ count($d_dd) == 0 ? 'display:none' : '' }}">
                                                                    <label>Document Name</label>
                                                                    <select id="second{{ $randId }}"
                                                                        class="form-control dynamic_se"
                                                                        style="display: none;">
                                                                        <option value="-">Select Document</option>

                                                                        @if (count($d_dd) > 0)
                                                                            @php
                                                                                $options = DB::table(
                                                                                    'court_defined_documents',
                                                                                )
                                                                                    ->where('category', $d_dd[0]->type)
                                                                                    ->get();
                                                                            @endphp

                                                                            @foreach ($options as $option)
                                                                                <option value="{{ $option->document }}">
                                                                                    {{ $option->document }}</option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-11">
                                                                    <div class="my-1">
                                                                        <label>Choose Document</label>
                                                                        <input type="file" class="form-control"
                                                                            id="sd_d_file_{{ $randId }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-1 text-center">
                                                                    <a href="javascript:void(0)"
                                                                        class="ptrbtn w-100 mt-4 p-0"
                                                                        id="sd_d_upload_{{ $randId }}"
                                                                        onclick="sd_d_upload({{ $randId }})">
                                                                        <i class="fa fa-cloud-upload"
                                                                            aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive mb-3">
                                                <table class="table">
                                                    <tbody id="sd_s_d_table_{{ $randId }}">
                                                        @foreach ($d_dd as $itemd)
                                                            <tr id="s_d_r_{{ $itemd->id }}">
                                                                <td>
                                                                    <a class="document_item"
                                                                        href="get-order-files/{{ $itemd->id }}"
                                                                        target="_blank">{{ $itemd->document }}</a>
                                                                </td>
                                                                <td width='5%'>
                                                                    <div class='btnsct'>
                                                                        <a href='javascript:void(0)' class='pencl'
                                                                            style='background-color: red; color:white;'
                                                                            onclick='del_document({{ $itemd->id }})'><i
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
                                            @foreach ($s_d as $key => $item)
                                                @php
                                                    $d_d = DB::table('documents')
                                                        ->where(['order_id' => session('order_id')])
                                                        ->where(['s_no' => $item->id])
                                                        ->get();
                                                @endphp
                                                <input type="hidden" id="s_id_{{ $item->id }}"
                                                    value="{{ $item->id }}">
                                                <div class="col-md-12">
                                                    <div id="accordion2" class=" acrdnsect">
                                                        <div class="card">
                                                            <div class="card-header" id="headingFour">
                                                                <h4 class=" p-2 pt-3" style="color: white">
                                                                    <span style="font-size: 16px;">Document For:&nbsp;
                                                                    </span><b>{{ $item->p_t_serve }}</b> &nbsp;
                                                                    <span
                                                                        style="font-size: 14px;">(<i>{{ $item->role }}</i>)
                                                                    </span>
                                                                </h4>
                                                                @if ( $key == 0 )
                                                                    <h4 class="p-2 pt-3 d-flex gap-1 text-white">
                                                                        Serve All Parties With The Same Documents
                                                                        <input type="checkbox" {{ !empty($orderInfo) && $orderInfo->doc_check ? 'checked' : '' }} name="serve_same_documents" class="serve_same_documents">
                                                                    </h4>
                                                                @endif
                                                            </div>
                                                            <div class="card-body p-3">
                                                                <div class="row align-items-center justify-content-center">
                                                                    <div class="court-defined-document {{ $documentExists ? 'col-md-4' : 'col-md-12' }}"
                                                                        id="cddfs{{ $item->id }}">
                                                                        <label>Court Defined Documents</label>
                                                                        <select {{ $documentExists ? 'disabled' : '' }}
                                                                                id="firstSelec{{ $item->id }}"
                                                                                class="form-control dynamic document_type_se document-type-select">
                                                                            <option value="-">Select</option>
                                                                            <option {{ $documentType == 'eviction' ? 'selected' : '' }} value="eviction">Eviction</option>
                                                                            <option {{ $documentType == 'civil' ? 'selected' : '' }} value="civil">Civil</option>
                                                                            <option {{ $documentType == 'family_law' ? 'selected' : '' }} value="family_law">Family Law</option>
                                                                            <option {{ $documentType == 'small_claims' ? 'selected' : '' }} value="small_claims">Small Claims</option>
                                                                            <option {{ $documentType == 'other' ? 'selected' : '' }} value="other">Other</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-8 document-name-wrapper"
                                                                        id="cddss{{ $item->id }}"
                                                                        style="{{ !$documentExists ? 'display:none' : '' }}">
                                                                        <label>Document Name</label>
                                                                        <select id="secondSelec{{ $item->id }}"
                                                                            class="form-control dynamic_se"
                                                                            style="display: none;">
                                                                            <option value="-">Select Document</option>
                                                                            @if ($documentExists)
                                                                                @php
                                                                                    $options = DB::table(
                                                                                        'court_defined_documents',
                                                                                    )
                                                                                        ->where(
                                                                                            'category',
                                                                                            $documentType,
                                                                                        )
                                                                                        ->get();
                                                                                @endphp

                                                                                @foreach ($options as $option)
                                                                                    <option
                                                                                        value="{{ $option->document }}">
                                                                                        {{ $option->document }}</option>
                                                                                @endforeach
                                                                            @endif
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-md-11">
                                                                        <div class="my-1">
                                                                            <label>Choose Document</label>
                                                                            <input type="file" class="form-control"
                                                                                id="d_file_{{ $item->id }}" onchange="validateFileType(this)" accept=".pdf,.doc,.docx">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-1 text-center">
                                                                        <a href="javascript:void(0)"
                                                                            class="ptrbtn w-100 mt-4 p-0"
                                                                            id="d_upload_{{ $item->id }}"
                                                                            onclick="d_upload({{ $item->id }})"><i
                                                                                class="fa fa-cloud-upload"
                                                                                aria-hidden="true"></i>
                                                                        </a>
                                                                    </div>
                                                                    @if (isset($d_d->document))
                                                                        <div class="d_fn col-md-12" id="d_fn"
                                                                            style="color: red;">
                                                                            {{ $d_d->document }}
                                                                        </div>
                                                                    @endif

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="table-responsive mb-3">
                                                    <table class="table">
                                                        <tbody id="s_d_table_{{ $item->id }}">
                                                            @foreach ($d_d as $itemd)
                                                                <tr id="s_d_r_{{ $itemd->id }}">
                                                                    <td>
                                                                        <a style="color: red; text-decoration:none;"
                                                                            href="get-order-files/{{ $itemd->id }}"
                                                                            target="_blank">{{ $itemd->document }}</a>
                                                                    </td>
                                                                    <td width='5%'>
                                                                        <div class='btnsct'>
                                                                            <a href='javascript:void(0)' class='pencl'
                                                                                style='background-color: red; color:white;'
                                                                                onclick='del_document({{ $itemd->id }})'><i
                                                                                    class='fa fa-times'
                                                                                    aria-hidden='true'></i></a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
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
                                                                $orderInfo->doc_check,
                                                                function ($query) {
                                                                    return $query->where('s_d', 'yes')->orderBy('id');
                                                                },
                                                                function ($query) {
                                                                    return $query->where('s_d', null)->orderBy('s_no');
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
                                                <a id="step-3-save-btn" href="javascript:void(0)" id=""
                                                    onclick="stepaddress()" class="ptrbtn mr-3">Save & Next ></a>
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
                    <div class="tab-pane fade sinfoprt bg-white odrfoo py-2 {{ $step == 4 ? 'active show' : '' }}"
                        id="step4" role="tabpanel" aria-labelledby="v-serve-settings-tab">
                        <div class="bxptyrtmain">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="hdnngprt text-center">
                                        <h3>Serve Info</h3>
                                        <a href="{{ route('reset_order') }}">Reset Order</a>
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

                                    $item = $s_d[0] ?? [];
                                @endphp

                                @if (!empty($s_d[0]))
                                    <form method="POST" id="add_address" class="add_address">
                                        @csrf
                                        @if ($orderInfo->add_check)
                                            <div class="row">
                                               
                                                <div class="col-md-12">
                                                    <div class=" acrdnsect">
                                                        <div class="card">
                                                            <div class="card-header d-flex justify-content-between align-items-center" id="headingFive">
                                                                <h4 class=" p-2 pt-3 text-white">
                                                                    <span style="font-size: 16px;">Same Address
                                                                        For:&nbsp;
                                                                    </span><b>All Servee</b> &nbsp;
                                                                </h4>
                                                                <h4 class="p-2 pt-3 d-flex gap-1 text-white">
                                                                    Serve All Parties at the same address
                                                                    <input type="checkbox" {{ !empty($orderInfo) && $orderInfo->add_check ? 'checked' : '' }} name="serve_same_address" class="serve_same_address">
                                                                </h4>
                                                            </div>
                                                            <div class="card-body p-3">
                                                                <div class="row w-100  align-items-center">
                                                                    <div class="col-md-12">
                                                                        <div class="formprt "
                                                                            id="address_wrapper_{{ session('order_id') }}">
                                                                            <label class="w-100 d-none">Address:
                                                                                <a data-id="{{ session('order_id') }}"
                                                                                    href="#!"
                                                                                    class="float-right add-more-address"
                                                                                    style="color: black">
                                                                                    <i class="fa fa-plus"
                                                                                        aria-hidden="true"></i>
                                                                                </a>
                                                                            </label>
                                                                            @if (!empty($c_d->address))
                                                                                @foreach (json_decode($c_d->address) as $index => $address)
                                                                                <div class="error_{{ $item->id }}"></div>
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
                                                                                            class="form-control my-2 ml-2 col-sm-5"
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
                                                                            <div class="error_{{ $item->id }}"></div>
                                                                            <div
                                                                                class="d-flex align-items-center justify-content-start">
                                                                                <select
                                                                                    onchange="addressTypeUpdate(this)"
                                                                                    class="form-control col-sm-2 "
                                                                                    name="business_type[{{ session('order_id') }}][]"
                                                                                    id="business_type_{{ session('order_id') }}">
                                                                                    <option
                                                                                        {{ !empty(json_decode($item->type)) && json_decode($item->type)[0] == 'Residence' ? 'selected' : '' }} 
                                                                                        value="Residence">
                                                                                        Residence</option>
                                                                                    <option
                                                                                        {{ !empty(json_decode($item->type)) && json_decode($item->type)[0] == 'Business' ? 'selected' : '' }} 
                                                                                        value="Business">
                                                                                        Business</option>
                                                                                </select>

                                                                                <input type="text"
                                                                                    name="s_add_business_name[{{ session('order_id') }}][]"
                                                                                    class="form-control my-2 ml-2 col-sm-4 {{ empty(json_decode($item->business_name)[0]) ? 'd-none' : '' }}"
                                                                                    id="address_business_name_{{ session('order_id') }}"
                                                                                    value="{{ !empty(json_decode($item->business_name)[0]) ? json_decode($item->business_name)[0] : '' }}"
                                                                                    placeholder="Business Name">

                                                                                <input type="text"
                                                                                    name="s_add[{{ session('order_id') }}][]"
                                                                                    oninput="addressVal('#address_{{ session('order_id') }}')" autocomplete="new-address-{{ session('order_id') }}"
                                                                                    class="form-control my-2 ml-2 col-sm-5 service_address"
                                                                                    id="address_{{ session('order_id') }}"
                                                                                    value="{{ !empty(json_decode($item->address)[0]) ? json_decode($item->address)[0] : '' }}"
                                                                                    placeholder="Address">

                                                                                <input type="hidden"
                                                                                    value="{{ !empty(json_decode($item->state)[0]) ? json_decode($item->state)[0] : '' }}"
                                                                                    name="state[{{ session('order_id') }}][]">
                                                                                <input type="hidden"
                                                                                    value="{{ !empty(json_decode($item->city)[0]) ? json_decode($item->city)[0] : '' }}"
                                                                                    name="city[{{ session('order_id') }}][]">
                                                                                <input type="hidden"
                                                                                    value="{{ !empty(json_decode($item->zip)[0]) ? json_decode($item->zip)[0] : '' }}"
                                                                                    name="zip[{{ session('order_id') }}][]">
                                                                                <input type="hidden"
                                                                                    value="{{ !empty(json_decode($item->unit)[0]) ? json_decode($item->unit)[0] : '' }}"
                                                                                    name="unit[{{ session('order_id') }}][]">
                                                                            </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-md-5">
                                                                        <div class="formprt mb-3">
                                                                            <label for="timezone">Time Zone :</label>
                                                                            <select required class="form-control"
                                                                                name="s_t_z[{{ session('order_id') }}]">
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
                                                                    <div class="col-md-5">
                                                                        <div class="formprt mb-3">
                                                                            <label for="datetime">Hearing Date/Time
                                                                                :</label>
                                                                            <input type="datetime-local"
                                                                                name="h_time[{{ session('order_id') }}]"
                                                                                value="{{ $item->hearing_datetime }}"
                                                                                class="form-control">
                                                                            {{-- previously was value={{ $item->h_date }} --}}
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <div class="formprt mb-3">
                                                                            <label for="dept">Dept/Div :</label>
                                                                            <input type="text"
                                                                                class="form-control" name="dpt[{{ session('order_id') }}]"
                                                                                value="{{ $item->dept }}"
                                                                                placeholder="Dept/Div">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="formprt mb-3">
                                                                            <label for="timezone">Phone Number :</label>
                                                                            <input type="text" class="form-control serve_phone"
                                                                                name="serve_phone[{{ session('order_id') }}]" maxlength="20"
                                                                                value="{{ $item->phone_number ?? '' }}" >
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="formprt mb-3">
                                                                            <label class="form-label">Advance Witness
                                                                                Fees:</label>
                                                                            <div class="d-flex px-4 flex-column">
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input"
                                                                                        type="radio"
                                                                                        name="w_fee_{{ session('order_id') }}"
                                                                                        id="w_fee_yes_{{ session('order_id') }}"
                                                                                        value="Yes"
                                                                                        onchange="checkWitnessFee(this,{{ session('order_id') }})"
                                                                                        <?php if ($item->w_fee == 'Yes') {
                                                                                            echo 'checked';
                                                                                        } ?>>
                                                                                    <label class="form-check-label" for="w_fee_yes_{{ session('order_id') }}">
                                                                                        Yes
                                                                                    </label>
                                                                                </div>
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input"
                                                                                        type="radio"
                                                                                        name="w_fee_{{ session('order_id') }}"
                                                                                        id="w_fee_no_{{ session('order_id') }}"
                                                                                        value="No"
                                                                                        onchange="checkWitnessFee(this,{{ session('order_id') }})"
                                                                                        <?php if ($item->w_fee != 'Yes') {
                                                                                            echo 'checked';
                                                                                        } ?>>
                                                                                    <label class="form-check-label" for="w_fee_no_{{ session('order_id') }}">
                                                                                        No
                                                                                    </label>
                                                                                </div>
                                                                                <div class="form-check">
                                                                                    <div class="form-check-input">
                                                                                        <input type="text" class="form-control w_fee_amount_format
                                                                                            {{$item->w_fee == 'Yes' ? 'd-block' : 'd-none'}}"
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
                                                                    <div class="col-md-5">
                                                                        <div class="formprt mb-3">
                                                                            <label class="form-label">Must Mail:</label>
                                                                            <div class="d-flex px-4 flex-column">
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input mail-receipt-checkbox"
                                                                                        type="checkbox"
                                                                                        name="mail_receipt[{{ session('order_id') }}]"
                                                                                        id="mail_receipt_yes_{{ session('order_id') }}"
                                                                                        value="Yes"
                                                                                        {{ !empty($item->mail_receipt)  && $item->mail_receipt == 'Yes' ? 'checked' : '' }}>
                                                                                    <label class="form-check-label" for="mail_receipt_yes_{{ session('order_id') }}">
                                                                                        Certified With Receipt Requested
                                                                                    </label>
                                                                                </div>
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input mail-receipt-checkbox"
                                                                                        type="checkbox"
                                                                                        name="mail_receipt[{{ session('order_id') }}]"
                                                                                        id="mail_receipt_no_{{ session('order_id') }}"
                                                                                        value="No"
                                                                                        {{ !empty($item->mail_receipt)  && $item->mail_receipt == 'No' ? 'checked' : '' }}>
                                                                                    <label class="form-check-label" for="mail_receipt_no_{{ session('order_id') }}">
                                                                                        Certified, No receipt requested
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-md-6">
                                                                        <div class="formprt mb-3">
                                                                            <label class="form-label">Proof:</label>
                                                                            <div class="d-flex px-4 flex-column">
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox"
                                                                                        name="proof[{{ session('order_id') }}]"
                                                                                        style="margin-left: 0;"
                                                                                        <?php if ($item->file_proof == 'yes') {
                                                                                            echo 'checked';
                                                                                        } ?>>
                                                                                    <label class="form-check-label">
                                                                                        File (Additional fee will apply)
                                                                                    </label>
                                                                                </div>
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox"
                                                                                        name="notarize[{{ session('order_id') }}]"
                                                                                        style="margin-left: 0;"
                                                                                        <?php if ($item->notarize == 'yes') {
                                                                                            echo 'checked';
                                                                                        } ?>>
                                                                                    <label class="form-check-label">
                                                                                        Notarize
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="formprt mb-3">
                                                                            <label>Special
                                                                                Instructions:</label>
                                                                            <textarea cols="30" rows="7" name="s_instruction[{{ session('order_id') }}]" class="form-control"
                                                                                placeholder="Special Instructions">{{ $item->s_inst }}</textarea>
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
                                                @foreach ($s_d as $key => $item)
                                                    <input type="hidden" name="s_id_s[]"
                                                        value="{{ $item->id }}">
                                                    <div class="col-md-12">
                                                        <div class=" acrdnsect">
                                                            <div class="card">
                                                                <div class="card-header" id="headingFive">
                                                                    <h4 class=" p-2 pt-3" style="color: white">
                                                                        <span style="font-size: 16px;">Address
                                                                            For:&nbsp;
                                                                        </span><b>{{ $item->p_t_serve }}</b> &nbsp;
                                                                        <span
                                                                            style="font-size: 14px;">(<i>{{ $item->role }}</i>)
                                                                        </span>
                                                                    </h4>
                                                                    @if ( $key == 0 )
                                                                        <h4 class="p-2 pt-3 d-flex gap-1 text-white">
                                                                            Serve All Parties at the same address
                                                                            <input type="checkbox" {{ !empty($orderInfo) && $orderInfo->add_check ? 'checked' : '' }} name="serve_same_address" class="serve_same_address">
                                                                        </h4>
                                                                    @endif
                                                                </div>
                                                                <div class="card-body p-3">
                                                                    <div class="row w-100  align-items-center">
                                                                        <div class="col-md-12">
                                                                            <div class="formprt "
                                                                                id="address_wrapper_{{ $item->id }}">
                                                                                <label class="w-100 d-none">Address:
                                                                                    <a data-id="{{ $item->id }}"
                                                                                        href="#!"
                                                                                        class="float-right add-more-address"
                                                                                        style="color: black">
                                                                                        <i class="fa fa-plus"
                                                                                            aria-hidden="true"></i>
                                                                                    </a>
                                                                                </label>
                                                                                @if (!empty($item->address) && is_array(json_decode($item->address)))
                                                                                    @foreach (json_decode($item->address) as $index => $address)
                                                                                        <div class="error_{{ $item->id }}"></div>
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
                                                                                                class="form-control my-2 ml-2 col-sm-5 service_address"
                                                                                                id="address_{{ $item->id }}_{{ $index }}"
                                                                                                value="{{ $address }}" autocomplete="new-address-{{ $item->id }}"
                                                                                                placeholder="Address">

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
                                                                                <div class="error_{{ $item->id }}"></div>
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
                                                                                            oninput="addressVal('#address_{{ $item->id }}')" autocomplete="new-address-{{ $item->id }}"
                                                                                            class="form-control my-2 ml-2 col-sm-5 service_address"
                                                                                            id="address_{{ $item->id }}"
                                                                                            placeholder="Address">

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
                                                                        <div class="col-md-5">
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
                                                                        <div class="col-md-5">
                                                                            <div class="formprt mb-3">
                                                                                <label for="datetime">Hearing Date/Time
                                                                                    :</label>
                                                                                <input type="datetime-local"
                                                                                    name="h_time[]"
                                                                                    value="{{ $item->hearing_datetime }}"
                                                                                    class="form-control">
                                                                                {{-- previously was value={{ $item->h_date }} --}}
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-2">
                                                                            <div class="formprt mb-3">
                                                                                <label for="dept">Dept/Div :</label>
                                                                                <input type="text"
                                                                                    class="form-control" name="dpt[{{ $key }}]"
                                                                                    value="{{ $item->dept }}"
                                                                                    placeholder="Dept/Div">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="formprt mb-3">
                                                                                <label for="timezone">Phone Number :</label>
                                                                                <input type="text" class="form-control serve_phone"
                                                                                    name="serve_phone[]" maxlength="20"
                                                                                    value="{{ $item->phone_number ?? '' }}" >
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3">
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
                                                                                        <label class="form-check-label" for="w_fee_yes_<?php echo $loop->iteration; ?>">
                                                                                            Yes
                                                                                        </label>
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
                                                                                        <label class="form-check-label" for="w_fee_no_<?php echo $loop->iteration; ?>">
                                                                                            No
                                                                                        </label>
                                                                                    </div>
                                                                                    <div class="form-check">
                                                                                        <div class="form-check-input">
                                                                                            <input type="text" class="form-control w_fee_amount_format
                                                                                                {{$item->w_fee == 'Yes' ? 'd-block' : 'd-none'}}"
                                                                                                name="w_fee_amount_{{$loop->iteration}}" 
                                                                                                id="w_fee_amount_{{$loop->iteration}}" 
                                                                                                value="{{$item->w_fee_amount}}"
                                                                                                placeholder="Enter Amount"
                                                                                                {{$item->w_fee == 'Yes' ? 'required' : ''}}>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-5">
                                                                            <div class="formprt mb-3">
                                                                                <label class="form-label">Must Mail:</label>
                                                                                <div class="d-flex px-4 flex-column">
                                                                                    <div class="form-check">
                                                                                        <input class="form-check-input mail-receipt-checkbox"
                                                                                            type="checkbox"
                                                                                            name="mail_receipt[{{ $loop->iteration }}]"
                                                                                            id="mail_receipt_yes_{{ $loop->iteration }}"
                                                                                            value="Yes"
                                                                                            {{ !empty($item->mail_receipt)  && $item->mail_receipt == 'Yes' ? 'checked' : '' }}>
                                                                                        <label class="form-check-label" for="mail_receipt_yes_{{ $loop->iteration }}">
                                                                                            Certified With Receipt Requested
                                                                                        </label>
                                                                                    </div>
                                                                                    <div class="form-check">
                                                                                        <input class="form-check-input mail-receipt-checkbox"
                                                                                            type="checkbox"
                                                                                            name="mail_receipt[{{ $loop->iteration }}]"
                                                                                            id="mail_receipt_no_{{ $loop->iteration }}"
                                                                                            value="No"
                                                                                            {{ !empty($item->mail_receipt)  && $item->mail_receipt == 'No' ? 'checked' : '' }}>
                                                                                        <label class="form-check-label" for="mail_receipt_no_{{ $loop->iteration }}">
                                                                                            Certified, No receipt requested
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="formprt mb-3">
                                                                                <label class="form-label">Proof:</label>
                                                                                <div class="d-flex px-4 flex-column">
                                                                                    <div class="form-check">
                                                                                        <input class="form-check-input"
                                                                                            type="checkbox"
                                                                                            name="proof[{{$key}}]"
                                                                                            style="margin-left: 0;"
                                                                                            <?php if ($item->file_proof == 'yes') {
                                                                                                echo 'checked';
                                                                                            } ?>>
                                                                                        <label class="form-check-label">
                                                                                            File (Additional fee will apply)
                                                                                        </label>
                                                                                    </div>
                                                                                    <div class="form-check">
                                                                                        <input class="form-check-input"
                                                                                            type="checkbox"
                                                                                            name="notarize[{{$key}}]"
                                                                                            style="margin-left: 0;"
                                                                                            <?php if ($item->notarize == 'yes') {
                                                                                                echo 'checked';
                                                                                            } ?>>
                                                                                        <label class="form-check-label">
                                                                                            Notarize
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <div class="formprt mb-3">
                                                                                <label>Special
                                                                                    Instructions:</label>
                                                                                <textarea cols="30" rows="7" name="s_instruction[]" class="form-control"
                                                                                    placeholder="Special Instructions">{{ $item->s_inst }}</textarea>
                                                                            </div>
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
                                        <h3>Order Details</h3>
                                        <a href="{{ route('reset_order') }}">Reset Order</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php
                            $o_d = DB::table('order_details')
                                ->where(['order_id' => session('order_id')])
                                ->first();
                        @endphp
                        <form method="POST" id="order_details">
                            @csrf
                            <div class="bxptyrtmain">
                                <div class="mainbdy servbdy">
                                    <div class="row">
                                        <div class="col-md-12">
                                            @php
                                            
                                                // Accessing prices for a specific order type
                                                $orderType = order::TYPE_PROCESS_SERVING;
    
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
                                                                value="{{ date('d-m-Y g:i a', strtotime('+ 72 hours')) }}">
                                                            <strong>Routine Service</strong> Attempt by
                                                            <strong>{{ date('l g:i a', strtotime('+ 72 hours')) }}</strong>
                                                            for ${{$routine_price }}
                                                        </label>
                                                    </li>

                                                    <li>
                                                        <label class="radio">
                                                            <input required data-type="priority"
                                                                data-index="{{ $index }}" type="radio"
                                                                class="mr-1 optradio" name="optradio[]"
                                                                value="{{ date('d-m-Y g:i a', strtotime('+ 48 hours')) }}">
                                                            <strong>Priority Service</strong> Attempt by
                                                            <strong>{{ date('l g:i a', strtotime('+ 48 hours')) }}</strong>
                                                            for ${{$priority_price }}
                                                        </label>
                                                    </li>

                                                    <li>
                                                        <label class="radio">
                                                            <input required data-type="urgent"
                                                                data-index="{{ $index }}" type="radio"
                                                                class="mr-1 optradio" name="optradio[]"
                                                                value="{{ date('d-m-Y g:i a', strtotime('+ 24 hours')) }}">
                                                            <strong>Urgent Service</strong> Attempt by
                                                            <strong>{{ date('l g:i a', strtotime('+ 24 hours')) }}</strong>
                                                            for ${{$urgent_price }}
                                                        </label>
                                                    </li>

                                                    <li>
                                                        <label class="radio">
                                                            <input required data-type="on demand"
                                                                data-index="{{ $index }}" type="radio"
                                                                class="mr-1 optradio" name="optradio[]"
                                                                value="{{ date('d-m-Y g:i a', strtotime('+ 4 hours')) }}">
                                                            <strong>On Demand Service</strong> Attempt by
                                                            <strong>{{ date('l g:i a', strtotime('+ 4 hours')) }}</strong>
                                                            for ${{$on_demand_price }}
                                                        </label>
                                                    </li>
                                                </ul>
                                            @else
                                                @foreach ($s_d as $index => $servee)
                                                    @php
                                                        $addresses = json_decode($servee->address, true);
                                                        $zips = json_decode($servee->zip, true);
                                                    @endphp

                                                    @if (!empty($addresses))
                                                        @foreach ( $addresses as $key => $address )
                                                        @php

                                                            $nextFourHours = BusinessDayHelper::getFutureTime('+4 hours');
                                                          
                                                            $nextTime = date('Y-m-d H:i:s');
                                                           
                                                            // Check if the next time falls on a weekend
                                                            $nextDayOfWeek = date('N', $nextFourHours); // Get the day of the week (1 = Monday, 7 = Sunday)
                                                            if ($nextDayOfWeek >= 6) {
                                                                // If it falls on Saturday or Sunday, find the next Monday at 8 AM
                                                                $daysToAdd = 8 - $nextDayOfWeek; // Days to add to reach Monday
                                                                $nextTime = date('Y-m-d 08:00:00', strtotime("+$daysToAdd days", $nextFourHours));
                                                            }

                                                            // Format the final date and time
                                                            $formattedTime = date('l, d F Y g:i a', strtotime($nextTime));
                                                         
                                                           $zipInfo = $zips[$key] ?? '';
                                                        @endphp
                                                        <h4 class="d-block pb-3">When would you like this attempted for
                                                            <strong>{{ $servee->p_t_serve }}</strong>-
                                                            ( <small>{{$address}}</small> )
                                                            ?
                                                        </h4>
                                                            <ul class="rediolist">
                                                                <input type="hidden"
                                                                    name="attempt_type[{{ $index }}][]"
                                                                    id="attempt_type_{{ $index }}_{{ $key }}">
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="routine"
                                                                            data-index="{{ $index }}" data-key="{{ $key }}" type="radio"
                                                                            class="mr-1 optradio"
                                                                            name="optradio[{{$index}}][{{ $key }}]"
                                                                            value="{{ BusinessDayHelper::getNextBusinessDayAndTime(72) }}">
                                                                        <strong>Routine Service</strong> Attempt by
                                                                        <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(72) }}</strong>
                                                                        @if (!empty($priceZones[$zipInfo]->routine))
                                                                            for ${{$priceZones[$zipInfo]->routine }} 
                                                                        @else
                                                                            for ${{$routine_price }}                                                                              
                                                                        @endif
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="priority"
                                                                            data-index="{{ $index }}" data-key="{{ $key }}" type="radio"
                                                                            class="mr-1 optradio"
                                                                            name="optradio[{{$index}}][{{ $key }}]"
                                                                            value="{{ BusinessDayHelper::getNextBusinessDayAndTime(48) }}">
                                                                        <strong>Priority Service</strong> Attempt by
                                                                        <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(48) }}</strong>
                                                                        @if (!empty($priceZones[$zipInfo]->priority))
                                                                            for ${{$priceZones[$zipInfo]->priority }} 
                                                                        @else
                                                                            for ${{$priority_price }}                                                                            
                                                                        @endif
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="urgent"
                                                                            data-index="{{ $index }}" data-key="{{ $key }}" type="radio"
                                                                            class="mr-1 optradio"
                                                                            name="optradio[{{$index}}][{{ $key }}]"
                                                                            value="{{ BusinessDayHelper::getNextBusinessDayAndTime(24) }}">
                                                                        <strong>Urgent Service</strong> Attempt by
                                                                        <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(24) }}</strong>
                                                                        @if (!empty($priceZones[$zipInfo]->urgent))
                                                                            for ${{$priceZones[$zipInfo]->urgent }} 
                                                                        @else
                                                                            for ${{$urgent_price }}                                                                            
                                                                        @endif
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio">
                                                                        <input required data-type="on demand"
                                                                            data-index="{{ $index }}" data-key="{{ $key }}" type="radio"
                                                                            class="mr-1 optradio"
                                                                            name="optradio[{{$index}}][{{ $key }}]"
                                                                            value="{{ BusinessDayHelper::getNextBusinessDayAndTime(4) }}">
                                                                        <strong>On Demand Service</strong> Attempt by
                                                                        <strong>{{ BusinessDayHelper::getNextBusinessDayAndTime(4) }}</strong>
                                                                        @if (!empty($priceZones[$zipInfo]->on_demand))
                                                                            for ${{$priceZones[$zipInfo]->on_demand }} 
                                                                        @else
                                                                            for ${{$on_demand_price }}                                                                            
                                                                        @endif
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
                                                value="<?= $ca->b_code ?? '' ?>" readonly
                                                placeholder="Internal Reference/Matter Number (Optional)">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="formprt mb-3">
                                                <label for="bssnm">Choose User to notify
                                                    :</label>
                                                <select name="users[]" id="users"
                                                    class="form-control user_select" multiple>
                                                    @foreach ($userdata as $users)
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

    <!-- new server info modal -->
    <div class="modal modalprtcstm fade" id="attorney_modal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="add_attorney" method="post">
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
                                    <label for="lastname">Last Name *</label>
                                    <input type="text" class="form-control" name="lname"
                                        placeholder="Last Name" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="formprt mb-3">
                                    <label for="bar_id">Bar Id *</label>
                                    <input type="text" class="form-control" name="b_id" placeholder="Bar Id" required>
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
                                    <label for="phone">Firm Name *</label>
                                    <input type="text" class="form-control" name="firm_name"
                                        placeholder="Firm Name" required>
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
                                            <input type="text" class="form-control" name="state"
                                                placeholder="State" required>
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

  <!-- Modal -->
  <div class="modal fade warning-modal" id="warningSameDocumentModal" tabindex="-1" role="dialog" aria-labelledby="warningSameDocumentModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
         
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="text-center">
            <h4>
                Warning
            </h4>
            <p>If you upload documents for a different "Case Number" Your Proof of Service Will Be faulty and Rejected by the court.
                make sure all your documents pertain to the same case
            </p>
           <div class="w-100"><button type="button" class="btn btn-success w-100" id="acceptDocumentConfirm">I Understand, Processed With Upload</button></div> 
          </div>
        </div>
        
      </div>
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
                                <option value="Alabama">Alabama</option>
                                <option value="Alaska">Alaska</option>
                                <option value="Arizona">Arizona</option>
                                <option value="Arkansas">Arkansas</option>
                                <option value="California">California</option>
                                <option value="Colorado">Colorado</option>
                                <option value="Connecticut">Connecticut</option>
                                <option value="Delaware">Delaware</option>
                                <option value="Florida">Florida</option>
                                <option value="Georgia">Georgia</option>
                                <option value="Hawaii">Hawaii</option>
                                <option value="Idaho">Idaho</option>
                                <option value="Illinois">Illinois</option>
                                <option value="Indiana">Indiana</option>
                                <option value="Iowa">Iowa</option>
                                <option value="Kansas">Kansas</option>
                                <option value="Kentucky">Kentucky</option>
                                <option value="Louisiana">Louisiana</option>
                                <option value="Maine">Maine</option>
                                <option value="Maryland">Maryland</option>
                                <option value="Massachusetts">Massachusetts</option>
                                <option value="Michigan">Michigan</option>
                                <option value="Minnesota">Minnesota</option>
                                <option value="Mississippi">Mississippi</option>
                                <option value="Missouri">Missouri</option>
                                <option value="Montana">Montana</option>
                                <option value="Nebraska">Nebraska</option>
                                <option value="Nevada">Nevada</option>
                                <option value="New Hampshire">New Hampshire</option>
                                <option value="New Jersey">New Jersey</option>
                                <option value="New Mexico">New Mexico</option>
                                <option value="New York">New York</option>
                                <option value="North Carolina">North Carolina</option>
                                <option value="North Dakota">North Dakota</option>
                                <option value="Ohio">Ohio</option>
                                <option value="Oklahoma">Oklahoma</option>
                                <option value="Oregon">Oregon</option>
                                <option value="Pennsylvania">Pennsylvania</option>
                                <option value="Rhode Island">Rhode Island</option>
                                <option value="South Carolina">South Carolina</option>
                                <option value="South Dakota">South Dakota</option>
                                <option value="Tennessee">Tennessee</option>
                                <option value="Texas">Texas</option>
                                <option value="Utah">Utah</option>
                                <option value="Vermont">Vermont</option>
                                <option value="Virginia">Virginia</option>
                                <option value="Washington">Washington</option>
                                <option value="West Virginia">West Virginia</option>
                                <option value="Wisconsin">Wisconsin</option>
                                <option value="Wyoming">Wyoming</option>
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
                                                name="change_billing" id="p_lclient_change">For this and All Orders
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

    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_API_KEY') }}&libraries=places">
    </script>

    <script>
        
        var currentElm = '';
        var zip = "";

        $(".serve_same_documents").on('click', function(e) {
            e.preventDefault();
            $("#warningSameDocumentModal").modal('show');
        });

        $("#acceptDocumentConfirm").on('click', function(e) {
            $.ajax({
                url: '/toggle_doc_check',
                method: 'POST',
                data: {
                    order_id: '{{ !empty($orderInfo->id) ? $orderInfo->id : '' }}'
                },
                beforeSend: function () {
                    openLoader();
                },
                success: function(response) {
                    if (response.success) {
                        $(".serve_same_documents").each(function() {
                            $(this).prop('checked', $(this).prop('checked'));
                        });
                        return location.reload();
                    } else {
                        return toastr.error(response.message);
                    }
                },
                complete: function () {
                    closeLoader();
                }
            });
        })

        $(".serve_same_address").on('click', function(e) {
            openLoader();
            $.ajax({
                url: '/toggle_add_check',
                method: 'POST',
                data: {
                    order_id: '{{ !empty($orderInfo->id) ? $orderInfo->id : '' }}'
                },
                success: function(response) {
                    if (response.success) {
                        $(".serve_same_address").each(function() {
                            $(this).prop('checked', $(this).prop('checked'));
                        });
                        return location.reload();
                    } else {
                        return toastr.error(response.message);
                    }
                }
            });
        })

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.mail-receipt-checkbox').forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    const group = this.closest('.d-flex').querySelectorAll('.mail-receipt-checkbox');
                    if (this.checked) {
                        group.forEach(cb => {
                            if (cb !== this) cb.checked = false;
                        });
                    }
                });
            });
        });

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

            // Get the name attribute of the input field
            const fieldName = $(address1Field).attr('name');

            // Extract the array index from the name attribute (e.g., s_add[56][] becomes 56)
            const arrayIndex = fieldName.match(/\[(\d+)\]/)[1];

            // Check if the field is empty
            if ($(address1Field).val().trim() === "") {
                $(`input[name="state[${arrayIndex}][]"]`).val('');
                $(`input[name="city[${arrayIndex}][]"]`).val('');
                $(`input[name="zip[${arrayIndex}][]"]`).val('');
                $(`input[name="unit[${arrayIndex}][]"]`).val('');
            }
            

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

        $(document).ready(function() {
            $('#users').select2();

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
            var attorney_id = {!! json_encode($attorney_id) !!};
            get_attorney(attorney_id);
        });
        function get_attorney(attorney_id = null){
            $('#att_select').empty();
            attorney_id == null ? $('#s_bid, #s_afm, #s_fa, #s_csz, #s_em, #s_ph').text('-') : '';
            var id = $('#user_id').val();
            let _token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                type: "POST",
                url: "/get-attorney-list",
                data: {
                    _token: _token,
                    id: id,
                },
                success: function(response) {
                    if(response.status == true){
                        $('#att_select').append('<option value="">Select...</option>');
                        var selectedAttorney = attorney_id ?  attorney_id : @json(optional($ca)->attorney);
                        $.each(response.data,function(index, value){
                            let selected = (selectedAttorney == value.id) ? 'selected' : '';
                            $('#att_select').append('<option value="'+value.name+'" data-id="'+value.id+'" ' + selected + '>'+value.name+'</option>');
                        });
                    }
                }
            }); 
        }

        function checkWitnessFee(element, id){
            var value = $(element).val();
            if(value == 'Yes'){
                $('#w_fee_amount_'+id).removeClass('d-none');
                $('#w_fee_amount_'+id).addClass('d-block');
                $('#w_fee_amount_'+id).attr('required', true);
                $('#w_fee_amount_'+id).val('');
            }else{
                $('#w_fee_amount_'+id).removeClass('d-block');
                $('#w_fee_amount_'+id).addClass('d-none');
                $('#w_fee_amount_'+id).attr('required', false);
                $('#w_fee_amount_'+id).val('');
            }
        }

        $('.w_fee_amount_format').on('input',function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            
        });
        // **********Initialize Select2 for clients start**********
        $(document).ready(function() {
            $('#user_id').select2({
                placeholder: "Select....",
                allowClear: true
            });

            $("#user_id").on('change', function(e) {
                e.preventDefault();
                get_attorney();
            })
        });
        // **********Initialize Select2 for clients end**********
    </script>
@endsection
