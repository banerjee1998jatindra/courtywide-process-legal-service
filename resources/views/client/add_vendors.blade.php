@extends('commons.main')
@section('content')
    <div class="model-wrapper">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">User Information</h5>
        </div>
        <div class="modal-body">
            <form class="row" action="{{ route('store_vendors') }}" method="POST" enctype="multipart/form-data">
                @csrf
            
                <div class="col-md-4 mb-4">
                    <label for="name" class="form-label">First Name:<span class="required-field">*</span></label>
                    <input type="text" class="form-control mb-2 mr-1 ml-1" name="fname" value="{{ old('fname') }}">
                    @error('fname')
                        <div class="alert alert-danger ml-1">{{ $message }}</div>
                    @enderror
                </div>
            
                <div class="col-md-4 mb-4">
                    <label for="name" class="form-label">Last Name:<span class="required-field">*</span></label>
                    <input type="text" class="form-control mb-2 mr-1 ml-1" name="lname" value="{{ old('lname') }}">
                    @error('lname')
                        <div class="alert alert-danger ml-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-4">
                    <label for="role" class="form-label">Role:<span class="required-field">*</span></label>
                    <select class="form-control custom-readonly" name="role" readonly>
                        <option value="">Select..</option>
                        <option value="{{ \App\Models\ProcessServer::ROLE_SERVER_VENDOR }}" selected>{{ ucfirst(\App\Models\ProcessServer::ROLE_SERVER_VENDOR) }}
                        </option>
                        <option value="{{ \App\Models\ProcessServer::ROLE_SERVER_AFFILIATE }}" {{ old('role') == \App\Models\ProcessServer::ROLE_SERVER_AFFILIATE ? 'selected' : '' }}>
                            {{ ucfirst(\App\Models\ProcessServer::ROLE_SERVER_VENDOR_AFFILIATE) }}</option>
                    </select>
                </div>
            
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label for="company_name" class="form-label">Company:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" id="company_name" name="company_name" value="{{ old('company_name') }}">
                                @error('company_name')
                                    <div class="alert alert-danger ml-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="email" class="form-label">Email:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" name="email" value="{{ old('email') }}">
                                @error('email')
                                <div class="alert alert-danger ml-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="">Enter Office Phone Number<span class="required-field"> *
                                    </span></label>
                                <input type="text" class="form-control mb-2 mr-1 ml-1" id="phone"
                                    placeholder="Enter Office Phone Number" name="phone" value="{{ old('phone') }}" required="">
                                    @error('phone')
                                    <div class="alert alert-danger ml-1">{{ $message }}</div>
                                    @enderror
                                </div>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="street_address_1" class="form-label">Street Address 1:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <textarea class="form-control mb-2 mr-1 ml-1" name="street_address_1" id="street_address_1">{{ old('street_address_1') }}</textarea>
                                @error('street_address_1')
                                <div class="alert alert-danger ml-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="street_address_2" class="form-label">Street Address 2:</label>
                            <div class="cont_wrapper">
                                <textarea class="form-control mb-2 mr-1 ml-1" name="street_address_2" id="street_address_2">{{ old('street_address_2') }}</textarea>
                                @error('street_address_2')
                                <div class="alert alert-danger ml-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-12">
                    <div class="row">            
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="">Enter State<span class="required-field"> *
                                            </span></label>
                                        <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="state" required="">
                                            <option value="" selected="">Choose State
                                            </option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->id }}" {{ old('state') == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="">Enter City<span class="required-field"> *
                                            </span></label>
                                        <input type="text" class="form-control" id="city"
                                            placeholder="Enter City" name="city" value="{{ old('city') }}" required="">
                                            @error('city')
                                            <div class="alert alert-danger ml-1">{{ $message }}</div>
                                            @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="">Enter Zipcode<span class="required-field"> *
                                            </span></label>
                                        <input type="text" class="form-control mb-2 mr-1 ml-1" id="zipcode"
                                            placeholder="Enter Zipcode" name="zipcode" value="{{ old('zipcode') }}" required="">
                                            @error('zipcode')
                                            <div class="alert alert-danger ml-1">{{ $message }}</div>
                                            @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-12">
                    <div class="row">            
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Notes:</label>
                                <div class="cont_wrapper">
                                    <textarea class="form-control" name="notes" id="notes">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="password" class="form-label">Password:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="password" class="form-control mb-2 mr-1 ml-1" id="password" name="password" value="{{ old('password') }}" required>
                                @error('password')
                                <div class="alert alert-danger ml-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="confirm_password" class="form-label">Confirm Password:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="password" class="form-control mb-2 mr-1 ml-1" id="password_confirmation" name="password_confirmation" value="{{ old('password_confirmation') }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <small class="password-text ml-4">Password must be at least 8 upper and lower case characters with a number.</small>
                </div>
                
                <div class="col-md-12">
                    <button id="submitButton" type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
            
        </div>
    </div>
@endsection
    
@section('disable_toastr', true)

@section('custom_js')
<script>
    new Cleave('#phone', {
        phone: true,
        phoneRegionCode: 'US'
    });

    function serviceTypes() {
        var selectedValue = $('input[name="service_types"]:checked').val();
        
        
        const registeredAsOwner = '{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}'; // Inject the Laravel constant

        if (selectedValue == registeredAsOwner) {
            $('#california_server').removeClass('d-none');
        } else {
            $('#california_server').addClass('d-none');
        }        
    }
</script>
@endsection
