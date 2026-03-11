<?php

use Carbon\Carbon;
use App\Models\OrderJobsStatus;
use App\Helpers\StringHelper;
?>
@extends('commons.main')
@section('content')
    <section class="orderMain">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-sm-12 mainTabs">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <button type="button" class="nav-link {{ $activeTab == 'details' ? 'active' : null }}" data-toggle="pill" href="#details">Details</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link {{ $activeTab == 'retainer_schedule' ? 'active' : null }}" data-toggle="pill" href="#retainer_schedule">Retainer
                                Schedule</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link {{ $activeTab == 'dispatch_hours' ? 'active' : null }}" data-toggle="pill" href="#dispatch_hours">Dispatch
                                Hours</button>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane {{ $activeTab == 'details' ? 'active' : 'fade' }}" id="details">
                            <div class="open-credit d-flex ">
                                <a href="#" onclick="updateOfficeStatus({{ $officeData->id }})" id="enable_status"
                                    style="{{ $officeData->status == 1 ? 'display: none' : '' }}">Enable Status</a>
                                <a href="#" onclick="updateOfficeStatus({{ $officeData->id }})" id="disable_status"
                                    style="{{ $officeData->status == 0 ? 'display: none' : '' }}">Disable Status</a>
                            </div>
                            <form class="row" action="{{ route('update_offices', ['id' => $officeData->id]) }}"
                                method="POST">
                                @csrf
                                <div class="col-md-6">
                                    <div class="boxBody">
                                        <div class="col-md-12 mb-4">
                                            <label for="full_name" class="form-label">Name:<span
                                                    style="color: red">*</span></label>
                                            <input type="text" class="form-control" name="full_name"
                                                value="{{ $officeData->name }}">
                                            @error('full_name')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="contact_name" class="form-label">Contact Name:<span
                                                    style="color: red">*</span></label>
                                            <input type="text" class="form-control" name="contact_name"
                                                value="{{ $officeData->contact_name }}">
                                            @error('contact_name')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="email" class="form-label">Email:<span
                                                    style="color: red">*</span></label>
                                            <input type="text" class="form-control" name="email"
                                                value="{{ $officeData->email }}">
                                            @error('email')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="phone" class="form-label">Phone:<span
                                                    style="color: red">*</span></label>
                                            <input type="text" class="form-control" name="phone" id="phone"
                                                value="{{ $officeData->phone }}">
                                            @error('phone')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="fax" class="form-label">Fax:</label>
                                            <input type="text" class="form-control" name="fax"
                                                value="{{ $officeData->fax }}">
                                            @error('fax')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="boxBody">

                                        <div class="col-md-12 mb-4">
                                            <label for="street_address_1" class="form-label">Street Address 1:<span
                                                    style="color: red">*</span></label>
                                            <input type="text" class="form-control" name="street_address_1"
                                                value="{{ $officeData->street_address_1 }}">
                                            @error('street_address_1')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="street_address_2" class="form-label">Street Address 2:</label>
                                            <input type="text" class="form-control" name="street_address_2"
                                                value="{{ $officeData->street_address_2 }}">
                                            @error('street_address_2')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="city" class="form-label">City:<span
                                                    style="color: red">*</span></label>
                                            <input type="text" class="form-control" name="city"
                                                value="{{ $officeData->city }}">
                                            @error('city')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="state" class="form-label">State:<span
                                                    style="color: red">*</span></label>
                                            <input type="text" class="form-control" name="state"
                                                value="{{ $officeData->state }}">
                                            @error('state')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="zipcode" class="form-label">Zip:<span
                                                    style="color: red">*</span></label>
                                            <input type="text" class="form-control" name="zipcode"
                                                value="{{ $officeData->zip }}">
                                            @error('zipcode')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane {{ $activeTab == 'retainer_schedule' ? 'active' : 'fade' }}" id="retainer_schedule">
                        </div>
                        <div class="tab-pane {{ $activeTab == 'dispatch_hours' ? 'active' : 'fade' }}" id="dispatch_hours">
                            <div class="table-responsive office-dispatch-hours">
                                <form action="{{ route('updateOfficeHours', ['id' => $officeData->id]) }}" method="POST">
                                    @csrf
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Day</th>
                                                <th scope="col">Time Open</th>
                                                <th scope="col">Time Closed</th>
                                                <th scope="col">Office Closed</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach (\App\Models\OfficeHour::DAYS_OF_WEEK as $index => $day)
                                                <tr>
                                                    <th scope="row">{{ $day }}</th>
                                                    <td>
                                                        <input type="time" class="form-control" name="time_open[]"
                                                            value="{{ isset($officeData->office_hours[$index]['time_open']) ? $officeData->office_hours[$index]['time_open'] : '' }}"
                                                            required />
                                                    </td>
                                                    <td>
                                                        <input type="time" class="form-control" name="time_closed[]"
                                                            value="{{ isset($officeData->office_hours[$index]['time_closed']) ? $officeData->office_hours[$index]['time_closed'] : '' }}"
                                                            required />
                                                    </td>
                                                    <td>
                                                        <input type="hidden" name="office_closed[{{ $index + 1 }}]" value="0">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="office_closed[{{ $index + 1 }}]"
                                                                value="1" id="defaultCheck{{ $index + 1 }}"
                                                                {{ isset($officeData->office_hours[$index]['office_closed']) && $officeData->office_hours[$index]['office_closed'] ? 'checked' : '' }}>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <button type="submit" class="btn btn-primary mt-4">Save</button>
                                </form>
                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom_js')
    <script>
        new Cleave('#phone', {
            phone: true,
            phoneRegionCode: 'US'
        });

        function updateOfficeStatus(office_id) {
            // Prompt the user for confirmation
            const userConfirmed = confirm("Are you sure you want to change this?");

            if (userConfirmed) {

                $.ajax({
                    type: "POST",
                    url: "/update-office-status/" + office_id,
                    data: {
                        office_id: office_id
                    },
                    success: (response) => {
                        if (response.office.status == 1) {
                            $('#enable_status').hide();
                            $('#disable_status').show();
                        } else {
                            $('#enable_status').show();
                            $('#disable_status').hide();
                        }
                        if (response) {
                            toastr.success(response.message);
                        }
                    },
                    error: () => {
                        return toastr.error("There was an error. Please try again");
                    },
                });

            }
        }
    </script>
@endsection
