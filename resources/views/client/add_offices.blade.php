@extends('commons.main')
@section('content')
    <div class="model-wrapper">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Office Information</h5>
        </div>
        <div class="modal-body">
            <form class="row" action="{{ route('officeinformation_form_store') }}" method="POST">
                @csrf
            
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label for="full_name" class="form-label">Name:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" id="full_name" name="full_name" value="{{ old('full_name') }}" placeholder="Enter Name" required="">
                                @error('full_name')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="phone" class="form-label">Phone:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Enter Phone Number" required="">
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="email" class="form-label">Email:<span class="required-field">*</span></label>
                            <div class="cont_wrapper">
                                <input type="text" class="form-control mb-2 mr-1 ml-1" name="email" value="{{ old('email') }}" placeholder="Enter Email" required="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="">Street Address 1:<span class="required-field"> * </span></label>
                                <input type="text" class="form-control" id="street_address_1"
                                    placeholder="Enter Address" name="street_address_1" value="{{ old('street_address_1') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="">Street Address 2:</label>
                                <input type="text" class="form-control" id="street_address_2"
                                    placeholder="Enter Address" name="street_address_2" value="{{ old('street_address_2') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="">Enter Contact Name<span class="required-field"> *
                        </span></label>
                    <input type="text" class="form-control" id="contact_name"
                        placeholder="Enter Contact Name" name="contact_name" value="{{ old('contact_name') }}" required="">
                </div>
                <div class="col-md-6 mb-4">
                    <label for="fax" class="form-label">Fax:</label>
                    <div class="cont_wrapper">
                        <input type="text" class="form-control mb-2 mr-1 ml-1" id="fax"
                        placeholder="Enter Fax" name="fax" value="{{ old('fax') }}">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="">Enter State<span class="required-field"> *
                                    </span></label>
                                <input type="text" class="form-control" id="state"
                                    placeholder="Enter State" name="state" value="{{ old('state') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="">Enter City<span class="required-field"> *
                                    </span></label>
                                <input type="text" class="form-control" id="city"
                                    placeholder="Enter City" name="city" value="{{ old('city') }}" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="">Enter Zipcode<span class="required-field"> *
                                    </span></label>
                                <input type="text" class="form-control" id="zipcode"
                                    placeholder="Enter Zipcode" name="zipcode" value="{{ old('zipcode') }}" required="">
                            </div>
                        </div>
                    </div>
                </div>
            
                <button id="submitButton" type="submit" class="btn btn-primary">Submit</button>
            </form>
            
        </div>
    </div>
@endsection
    
@section('custom_js')
<script>
    new Cleave('#phone', {
        phone: true,
        phoneRegionCode: 'US'
    });
</script>
@endsection
