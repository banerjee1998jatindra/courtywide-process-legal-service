@extends('server.app')
@section('content')
    <div class="model-wrapper">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Acount Information</h5>
        </div>
        <div class="modal-body">
            <form class="row" action="{{ route('store_affiliates') }}" method="POST">
                @csrf
                <div class="col-md-6">
                    <div class="mb-3 material-textfield">
                        <label for="">Email*</label>
                        <input class="form-control" value="{{ old('email') }}" type="email" id="email" name="email"
                            placeholder="">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3 material-textfield position-relative">
                        <label for="">Password*</label>
                        <input class="form-control" value="{{ old('password') }}" type="password" id="password"
                            name="password" placeholder="">
                    </div>
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <div class="mb-3 material-textfield">
                        <label for="">Affiliate Name*</label>
                        <input class="form-control" value="{{ old('name') }}" type="text" id="name" name="name"
                            placeholder="">
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3 material-textfield position-relative">
                        <label for="">Attention*</label>
                        <input class="form-control" value="{{ old('attention') }}" type="text" id="attention"
                            name="attention" placeholder="">
                        @error('attention')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3 material-textfield">
                        <label for="">Street Address 1*</label>
                        <input class="form-control" value="{{ old('street_address_1') }}" type="text"
                            id="street_address_1" name="street_address_1" placeholder="">
                        @error('street_address_1')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 material-textfield position-relative">
                        <label for="">City*</label>
                        <input class="form-control" value="{{ old('city') }}" type="text" id="city"
                            name="city" placeholder="">
                        @error('city')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 material-textfield">
                        <label for="">State*</label>
                        <input class="form-control" value="{{ old('state') }}" type="text" id="state" name="state" placeholder="">
                        @error('state')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 material-textfield position-relative">
                        <label for="">Zip Code*</label>
                        <input class="form-control" value="{{ old('zip_code') }}" type="text" id="zip_code" name="zip_code"
                            placeholder="">
                        @error('zip_code')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 material-textfield">
                        <label for="">Phone*</label>
                        <input class="form-control" value="{{ old('phone') }}" type="number" id="phone" name="phone" placeholder="">
                        @error('phone')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 material-textfield position-relative">
                        <label for="">Notes</label>
                        <textarea class="form-control" id="notes" name="notes"
                            style="height: 45px;width: 100%;border-radius: 5px;border: 1px solid #ced4da;padding: 10px;" placeholder="">{{ old('phone') }}</textarea>
                        @error('notes')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="actnbtns mt-5">
                    <ul>
                        <li><button type="submit" href="javascript:void(0)" class="penqbtn">Add Affiliate</button></li>
                    </ul>
                </div>
            </form>
        </div>
    </div>
@endsection
