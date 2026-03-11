@php
    use App\Helpers\BusinessDayHelper;
@endphp
@extends('commons.main')
@section('content')
    <input type="hidden" id="session-data" value="{{ session('step3') }}">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="  crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <div class="content-wrapper place_order">
        <div class="row">
            <div class="col-md-12 p-2">
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade bg-white bg-sdw py-2 {{ $step == 1 ? 'active show' : '' }}" id="step1"
                        role="tabpanel" aria-labelledby="v-pills-profile-tab">
                        <form method="POST" id="record_form">
                            <input type="hidden" value="{{ \App\Models\order::TYPE_ERECORDING_FORM }}" id="form_name" name="form_name">
                            <div class="bxptyrtmain">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="hdnngprt text-center">
                                            <h3>Case Info</h3>
                                            <a href="{{ route('reset_order', ['type' => \App\Models\order::TYPE_ERECORDING_FORM]) }}">Reset Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-4">
                                                    <label for="county-name">County Name :<span style="color:red;">*</span></label>

                                                    


                                                    <select name="county_name" id="county_name" class="form-control">
                                                        <option >Choose County</option>
                                                        @foreach ($counties as $countiesdata)
                                                            <option value="{{ $countiesdata->recipientID }}" {{ optional($order)->county_id == $countiesdata->recipientID ? 'selected' : '' }}>
                                                                {{ $countiesdata->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="error-message text-danger" id="error-county_name"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-4">
                                                    <label for="document-type">Document Type To Record:<span style="color:red;">*</span> </label>
                                                    <select id="document_type" name="document_type" class="form-control select-search">
                                                        <option value="">Select Document</option>
                                                    </select>
                                                    <span class="error-message text-danger" id="error-document_type"></span>
                                                </div>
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
                                        <h3>Upload Documents</h3>
                                        <a href="{{ route('reset_order', ['type' => \App\Models\order::TYPE_ERECORDING_FORM]) }}">Reset Order</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <form id="upload_document" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="bxptyrtmain">

                                <div class="row">
                                    <div class="col-md-12">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="document-name">Main Document Name:<span style="color:red;">*</span></label>
                                            <input type="text" class="form-control" id="document_name"
                                                name="document_name" placeholder="Document Name">
                                                <span class="text-danger" id="document_name_error"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-4">
                                                    <label for="county-name">Upload document:<span style="color:red;">*</span></label>
                                                    <input type="file" class="form-control" name="document_file"
                                                        id="document_file" accept="application/pdf" name="document_file"
                                                        onchange="handleFileSelect()">
                                                <span class="text-danger" id="document_file_error"></span>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <iframe id="pdf-viewer" width="100%" height="0" frameborder="0"></iframe>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                @if ($formData != null)
                                    <div class="col-md-12">
                                        <div class="formprt mb-3">
                                            <h1 class="d-inline-block display-5 fw-bold mt-3 py-2 mb-3 "><u><b>Supporting
                                                        Information/Documents</b></u></h1>
                                            <div class="row">
                                                {!! $formData !!}
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-md-12">
                                    <div class="formprt mb-3">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                @if(!$recorddata)
                                                <button type="button" class="ptrbtn prev-btn">
                                                    < Back </button>
                                                 @endif
                                                <button type="submit" id="document" class="ptrbtn">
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

                        <form id="final_step_record" method="post">
                            @csrf
                            <div class="documentsbdy">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="hdnngprt text-center">
                                            <h3>Final Step</h3>
                                            <a href="{{ route('reset_order', ['type' => \App\Models\order::TYPE_ERECORDING_FORM]) }}">Reset Order</a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="bxptyrtmain">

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


                                        <p class="nots">
                                            * Prices listed and service times displayed are per address attempted and
                                            only
                                            an estimate based on the information provided. If you need your order
                                            processed
                                            sooner than the times listed above, please call us at (888) 962-9696.
                                        </p>
                                        <h3><b><u> Filing Details</u></b></h3>
                                        
                                        <ul class="rediolist">
                                            <li>
                                                <label class="radio">
                                                    <input required data-type="routine"
                                                        type="radio" class="mr-1 optradio"
                                                        name="optradios"
                                                        value="{{ BusinessDayHelper::getNextBusinessDayAndTime(72) }}">
                                                    <strong>Routine Service</strong> 
                                                        for ${{$routine_price }}
                                                </label>
                                            </li>
                                            <li>
                                                <label class="radio">
                                                    <input required data-type="urgent"
                                                        type="radio" class="mr-1 optradio"
                                                        name="optradios"
                                                        value="{{ BusinessDayHelper::getNextBusinessDayAndTime(24) }}">
                                                    <strong>Urgent Service</strong> 
                                                        for ${{$urgent_price }}
                                                </label>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="alert alert-success" role="alert">
                                            Congratulations! Your document has been successfully added to the package. To add another document, click the "Add Document" button. When you’re ready, click the "Submit Your Package" button to submit your documents for eRecording.
                                        </div>
                                        <div class="mb-3">
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                                                Add New Document
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <h3><b><u> Authorization</u></b></h3>
                                        <div class="d-flex flex-column ">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    name="authorization"
                                                    style="margin-left: 0;"
                                                    value="Yes" required>
                                                <label class="form-check-label">
                                                    I authorize Countryside Process to advance the required fees for recording.
                                                </label>
                                            </div>
    
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="bxptyrtmain border-top pt-2">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="formprt p-0 mb-3">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <input type="submit" value="Submit Your Package" class="ptrbtn mr-3">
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
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="another_record_form" method="post">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add New Document</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-4">
                            <label class="d-block" for="county-name">Document Type To Record:</label>
                            <select name="doc_id" id="doc_id" class="d-block form-control select-search">
                                <option>Choose Document</option>
                                @foreach ($docs as $docsdata)
                                    <option value="{{ $docsdata->document_type }}">
                                        {{ $docsdata->document_type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .select2.select2-container{
            width: 100% !important;
        }
    </style>
@endsection

@section('custom_js')
    <script>
        function handleFileSelect() {
            const fileInput = document.getElementById('document_file');
            const file = fileInput.files[0];

            // Check if the file is a PDF
            if (!file || !file.name.toLowerCase().endsWith('.pdf')) {
                alert('Please select a PDF file.');
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                const pdfUrl = e.target.result;

                // Set the iframe src to the PDF URL
                const iframe = document.getElementById('pdf-viewer');
                $(iframe).attr('height', "600px");
                iframe.src = pdfUrl;
            };

            reader.readAsDataURL(file);
        }

        $(document).ready(function() {
            $('#county_name').select2();
            $('#document_type').select2();
        });
    </script>
@endsection
