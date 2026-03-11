<?php

namespace App\Http\Controllers;

use App\Models\CourtCase;
use Illuminate\Http\Request;
use App\Models\document;
use App\Models\order;
use App\Models\OrderJobsStatus;
use App\Models\OrderSettings;
use App\Models\serve;
use App\Models\SubpoenaServee;
use Aws\S3\S3Client;
use Exception;
use Illuminate\Support\Facades\DB;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use App\Models\OrderFile;

use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function toggleAddCheck(Request $request)
    {
        // Validate the request input
        $request->validate([
            'order_id' => 'required|exists:orders,id'
        ]);

        // Find the order by its ID
        $order = Order::find($request->input('order_id'));

        if ($order) {
            // Toggle the doc_check column
            $order->add_check = !$order->add_check;

            // Save the updated model
            $order->save();

            // Return a success response
            return response()->json([
                'success' => true,
                'message' => 'Toggled successfully.',
                'add_check' => $order->add_check
            ]);
        }

        // Return an error response if the order is not found
        return response()->json([
            'success' => false,
            'message' => 'Order not found.'
        ], 404);
    }

    public function toggleDocCheck(Request $request)
    {
        // Validate the request input
        $request->validate([
            'order_id' => 'required|exists:orders,id'
        ]);

        // Find the order by its ID
        $order = Order::find($request->input('order_id'));

        if ($order) {
            // Toggle the doc_check column
            $order->doc_check = !$order->doc_check;

            // Save the updated model
            $order->save();

            // Return a success response
            return response()->json([
                'success' => true,
                'message' => 'Toggled successfully.',
                'doc_check' => $order->doc_check
            ]);
        }

        // Return an error response if the order is not found
        return response()->json([
            'success' => false,
            'message' => 'Order not found.'
        ], 404);
    }


    public function updateDocumentOrder( Request $request )
    {
        $request->validate([
            'orderIds' => 'required'
        ]);

        $orderIds = $request->input('orderIds');

        foreach ($orderIds as $i => $id) {
            Document::where('id', $id)->update(['order' => $i + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function deleteDocument(Request $request)
    {
        $request->validate([
            'document_id' => 'required',
        ]);
        if($request->via == 'subpoena'){
            $document = OrderFile::find($request->document_id);
        }else{
            $document = Document::find($request->document_id);
        }

        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => 'Document not found.'
            ], 404);
        }

        // Get the current document file name
        if($request->via == 'subpoena'){
            $fileName = $document->file_path;
        }else{
            $fileName = $document->document;
        }

        // Delete the file from S3 if it exists
        if ($fileName) {
            Storage::disk('s3')->delete('apmaas/' . $fileName);
        }

        // Delete the document record from the database
        $document->delete();

        return response()->json([
            'success' => true,
            'message' => 'Document deleted successfully.'
        ], 200);
    }

    public function updateDocument( Request $request )
    {
        $request->validate([
            'document_id' => 'required',
            'document_title' => 'required',
            'document_file' => 'nullable',
        ]);

        $document = Document::find($request->document_id);

        $oldFileName = $document->document;

        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $extension = $file->getClientOriginalExtension();
            $fileName = time(). '- '. $this->generateUniqueSlug($document->d_title) .' -' . '.'. $extension;

            Storage::disk('s3')->put( 'apmaas/' . $fileName, file_get_contents($file), 'public');

            $document->document = $fileName;

            if ($oldFileName) {
                Storage::disk('s3')->delete('apmaas/' . $oldFileName);
            }
        }
        
        $document->d_title = $request->document_title;
        $document->save();

        return response()->json([
            'success' => true,
            'message' => 'Document updated successfully.'
        ], 200);

    }

    public function generateUniqueSlug($title) {
        $slug = Str::slug($title);

        return $slug;
    }

    public function uploadToS3(Request $request)
    {
        // Validate the request
        $request->validate([
            'file' => 'required|file|mimes:pdf|max:20480', // Adjust validation rules as needed
            'fileName' => 'required|string' // Validate that the file name is provided
        ]);

        // Retrieve the file and file name from the request
        $file = $request->file('file');
        $fileName = $request->input('fileName'); // Get the file name from the request

        // Define the S3 file path
        $s3FilePath = 'apmaas/' . $fileName; // Adjust the path as needed

        // Upload the file to S3
        $result = Storage::disk('s3')->put($s3FilePath, file_get_contents($file), 'public');

        if ($result) {
            return response()->json(['success' => true, 'message' => 'File uploaded successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to upload file.'], 500);
        }
    }

    public function getS3DocumentByType($filename, $type)
    {
        $filename = base64_decode($filename);
        switch ($type) {
            case 'pdf':
                $fileType = 'application/pdf';
                break;
            case 'png':
                $fileType = 'image/png';
                break;
        }

        if( !empty($fileType) )
        {
            $filePath = 'apmaas/' . $filename;
            if (Storage::disk('s3')->exists($filePath)) {
                return response()->stream(
                    function () use ($filePath) {
                        $stream = Storage::disk('s3')->readStream($filePath);
                        fpassthru($stream);
                    },
                    200,
                    ['Content-Type' => $fileType]
                );
            }
        }

        return response()->json(['error' => 'File not found'], 404);
    }

    public function downloadDocument( $documentId )
    {
        // Fetch the document record using the documentId
        $document = document::findOrFail($documentId);

        // Get the file name from the document record
        $fileName = $document->document;

        // Fetch the file from S3 and generate a temporary URL
        $temporaryUrl = Storage::disk('s3')->temporaryUrl('apmaas/'.$fileName, now()->addMinutes(15));

        // Redirect to the temporary URL
        return Redirect::away($temporaryUrl);
    }

    public function save_document( Request $req )
    {

        $document = Document::where('order_id', session('order_id'))->count();

        if($document == 0){
            return response()->json([
                'success' => false,
                'message' => 'You must have at least one document',
            ]);
        }

        $req->session()->put('step', 4);
        $order = order::find(session('order_id'));
        $order->step = 3;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Document uploaded successfully.' 
        ]);
    }
    
     public function save_document_form( Request $req )
    {
        $req->session()->put('step', 4);
        $allFormValue = $req->input('all_form');
        $formValues = $req->except('all_form');
        $order = order::find(session('order_id'));
        if($order->doc_check == 0){
              $delsubpoena = SubpoenaServee::where('order_id',$order->id)->delete();
              foreach ($formValues as $key => $value) {
                    // Extract the item ID from the key (e.g., "form-9" => 9)
                    $serveeId = str_replace('form-', '', $key);
            
                    $savesubpoena = new SubpoenaServee();
                    $savesubpoena->servee_id = $serveeId;
                    $savesubpoena->subpoena_id = $value;
                    $savesubpoena->order_id = $order->id;
                    $savesubpoena->save();
                }
        }else{
             $delsubpoena = SubpoenaServee::where('order_id',$order->id)->delete();
             $savesubpoena = new SubpoenaServee();
             $savesubpoena->subpoena_id = $allFormValue;
             $savesubpoena->order_id = $order->id;
             $savesubpoena->save();
        }
        $order->step = 3;
        $order->save();
    }
    
     public function save_document_forms( Request $req )
    {
        $exists = OrderFile::where('order_id',session('order_id'))->where('file_type', OrderFile::FOREIGN_SUBPOENA)->exists();
        if(!$exists){
            return response()->json([
                'error' => 'error',
                'success' => false,
                'message' => 'Please choose foreign subpoena file'
            ], 422);
        }
        $req->session()->put('step', 4);
        $allFormValue = $req->input('all_form');
        $formValues = $req->except('all_form');
       
        $order = order::find(session('order_id'));
        if($order->doc_check == 1){  

            
            OrderSettings::where('order_id', session('order_id'))
            ->whereNotIn('keys', ['inspect_premises', 'copy_material', 'give_testimony'])
            ->delete();
            
            // Delete from SubpoenaServee model
            SubpoenaServee::where('order_id', session('order_id'))->delete();
                     
            foreach ($req->input('serveeDocuments') as $key => $serveeId) {
                
                $formId= $req->input('type_servee')[$serveeId];
                $savesubpoena = new SubpoenaServee();
                $savesubpoena->servee_id = $serveeId;
                $savesubpoena->subpoena_id = $formId;
                $savesubpoena->order_id = $order->id;
                $savesubpoena->save();  

                $savesubpoena = new SubpoenaServee();
                $savesubpoena->servee_id = $serveeId;
                $savesubpoena->subpoena_id = 1;
                $savesubpoena->order_id = $order->id;
                $savesubpoena->save();  
                $key = '';
                $values = []; // Initialize $values array for each serveeId
                switch ($formId) {
                    case '1':
                            $values['give_testimony'] = $req->input('give_testimony')[$serveeId] ?? '';
                            $values['copy_material'] = $req->input('copy_material')[$serveeId] ?? '';
                            $values['inspect_premises'] = $req->input('inspect_premises')[$serveeId] ?? '';
                            break;
                    case '2':
                            $values['copy_address'] = $req->input('copy_address')[$serveeId] ?? '';
                            $values['copy_business'] = $req->input('copy_business')[$serveeId] ?? '';
                            $values['original_business'] = $req->input('original_business')[$serveeId] ?? '';
                            $values['records'] = $req->input('records')[$serveeId] ?? '';
                            $values['records_parties'] = $req->input('records_parties')[$serveeId] ?? '';
                            $values['other_term_details'] = $req->input('other_term_details')[$serveeId] ?? '';
                        break;
                    case '3':
                            $values['non_natural_person'] = $req->input('non_natural_person')[$serveeId] ?? '';
                            $values['instant_display'] = $req->input('instant_display')[$serveeId] ?? '';
                            $values['audio_tape'] = $req->input('audio_tape')[$serveeId] ?? '';
                            $values['video_tape'] = $req->input('video_tape')[$serveeId] ?? '';
                            $values['witness'] = $req->input('witness')[$serveeId] ?? '';
                            $values['other_subpoena'] = $req->input('other_subpoena')[$serveeId] ?? '';
                            $values['witness_records'] = $req->input('witness_records')[$serveeId] ?? '';
                            $values['records_attorneys_parties'] = $req->input('records_attorneys_parties')[$serveeId] ?? '';
                            $values['other_term_provision_details'] = $req->input('other_term_provision_details')[$serveeId] ?? '';
                        break;  
                    case '4':
                        $values['non_natural_persons'] = $req->input('non_natural_persons')[$serveeId] ?? '';
                        $values['store_information'] = $req->input('store_information')[$serveeId] ?? '';
                        $values['instant_visuals'] = $req->input('instant_visuals')[$serveeId] ?? '';
                        $values['audio_tapes'] = $req->input('audio_tapes')[$serveeId] ?? '';
                        $values['video_tapes'] = $req->input('video_tapes')[$serveeId] ?? '';
                        $values['attachments_3'] = $req->input('attachments_3')[$serveeId] ?? '';
                        $values['attachments_4'] = $req->input('attachments_4')[$serveeId] ?? '';
                        $values['attachments_5'] = $req->input('attachments_5')[$serveeId] ?? '';
                        $values['other_subpoenas'] = $req->input('other_subpoenas')[$serveeId] ?? '';
                        $values['attachments_6'] = $req->input('attachments_6')[$serveeId] ?? '';
                        $values['electronically_stored'] = $req->input('electronically_stored')[$serveeId] ?? '';
                        $values['other_entity'] = $req->input('other_entity')[$serveeId] ?? '';
                        $values['other_party_attornies'] = $req->input('other_party_attornies')[$serveeId] ?? '';
                        $values['other_terms_specify'] = $req->input('other_terms_specify')[$serveeId] ?? '';

                        break;
                } 
                    
                $keysToCheck = ["records", "records_parties", "other_term_details","witness_records","records_attorneys_parties","other_term_provision_details","electronically_stored","other_entity","other_party_attornies","other_terms_specify"];
                foreach ($values as $key => $value) {
                    $ordersave = new OrderSettings();
                    $ordersave->order_id = $order->id;
                    $ordersave->servee_id = $serveeId;
                    $ordersave->keys = $key;
                    $ordersave->value = $value;
                    if (in_array($key, $keysToCheck)) {
                        $wordCount = str_word_count($value);
                        $ordersave->words_size = $wordCount;

                        $charCount = strlen($value);
                        $ordersave->characters_size = $charCount;
                    }
                    $ordersave->save();
                }
            }
        }else{
             $savesubpoena = new SubpoenaServee();
             $savesubpoena->subpoena_id = $allFormValue;
             $savesubpoena->order_id = $order->id;
             $savesubpoena->save();
        }
        $order->step = 3;
        $order->save();
    }

    public function add_document(Request $req)
    {
        $caseInfo = CourtCase::find(session('case_id'));
        
        foreach ($req->input('u_title') as $index => $value) {
            $existingData = document::where('order_id', session('order_id'))
                ->where('case_no', $caseInfo->case_no)
                ->where('d_title', $req->input('d_title')[$index])
                ->first();

            if (!$existingData) {
                if ($req->ajax()) {
                    $model = new document();
                    $model->order_id = session('order_id');
                    $model->case_no = $caseInfo->case_no;
                    $model->servee_id = $req->post('s_id')[$index];
                    if (isset($req->post('s_id')[$index])) {
                        $model->s_no = $req->post('s_id')[$index];
                    }
                    $model->d_t_u = $req->post('u_title')[$index];
                    $model->d_title = $req->post('d_title')[$index];
                    if ($req->hasFile('d_file')) {
                        $image = $req->file('d_file')[$index];
                        $ext = $image->extension();
                        $image_name = $req->post('u_title')[$index] . ' ' . $req->post('d_title')[$index] . '.' . $ext;
                        $image->move(public_path('/uploads'), $image_name);
                        $model->document = $image_name;
                    }
                    if (isset($req->post('s_d')[$index])) {
                        $model->s_d = $req->post('s_d')[$index];
                    }
                    $model->save();
                    return response()->json($model);
                }
                return abort(404);
            }
        }

        return true;
    }

    public function add(Request $req)
    {
        $caseInfo = CourtCase::find(session('case_id'));
        
        $s_no = $req->input('s_no');
        $title = $req->input('title');
        $file = $req->file('file');
        $type = $req->input('type');
        $model = new document();
        $model->order_id = session('order_id');
        $model->case_no = $caseInfo->case_no;
        $model->s_no = $s_no;
        $model->d_t_u = '';
        $model->d_title = $title;
        $model->type = $type;
        if ($req->hasFile('file')) {
            $image = $file;
            $explode = explode('.', $file->getClientOriginalName());
            $ext = $explode[count($explode) - 1];
            $image_name = $req->post('title');
            $image_name = time() . '_' . str_replace(' ', '-', $image_name) . '.' . $ext ;
            
            $credentials = [
                'key'    => env('AWS_KEY'),
                'secret' => env('AWS_SECRET'),
            ];

            $region = env('AWS_REGION');

            // Create an S3 client
            $s3 = new S3Client([
                'region'      => $region,
                'credentials' => $credentials,
                'endpoint'    => env('AWS_ENDPOINT'),
            ]);

            // Specify the bucket name and the object key (filename)
            $bucket = env('AWS_BUCKET');
            $filename = 'apmaas/' . $image_name;

            $mime_type = mime_content_type($image->path());

            // Make an HTTP GET request to retrieve the document
            try {
                $result = $s3->putObject([
                    'Bucket'      => $bucket,
                    'Key'         => $filename,
                    'Body'        => fopen($image->path(), 'r'),
                    'ContentType' => $mime_type, // Set the Content-Type header
                ]);
            } catch (Exception $e) {
                return response()->json(['status' => false]);
            }

            $model->document = $image_name;
        }
        $model->save();
        $model['s_name'] = DB::table('serves')
            ->where(['order_id' => session('order_id'), 'id' => $s_no])
            ->first();
        return response()->json($model);
    }
    public function addd(Request $req)
    {
        $caseInfo = CourtCase::find(session('case_id'));
        $title = $req->input('title');
        $file = $req->file('file');
        $type = $req->input('type');
        $s_d = $req->file('s_d');

        $servees = serve::where('order_id', session('order_id'))->get();
        foreach( $servees as $servee )
        {
            $model = new document();
            $model->order_id = session('order_id');
            $model->case_no = $caseInfo->case_no;
            $model->d_t_u = '';
            $model->d_title = $title;
            $model->s_d = 'yes';
            $model->type = $type;
            if ($req->hasFile('file')) {
                $image = $file;                        
                $ext = $image->extension();
                $image_name = $req->post('title');
                $image_name = time() . '_' . str_replace(' ', '-', $image_name) . '.' . $ext;

                $credentials = [
                    'key'    => env('AWS_KEY'),
                    'secret' => env('AWS_SECRET'),
                ];

                $region = env('AWS_REGION');

                // Create an S3 client
                $s3 = new S3Client([
                    'region'      => $region,
                    'credentials' => $credentials,
                    'endpoint'    => env('AWS_ENDPOINT'),
                ]);

                // Specify the bucket name and the object key (filename)
                $bucket = env('AWS_BUCKET');
                $filename = 'apmaas/' . $image_name;

                $mime_type = mime_content_type($image->path());

                // Make an HTTP GET request to retrieve the document
                try {
                    $result = $s3->putObject([
                        'Bucket'      => $bucket,
                        'Key'         => $filename,
                        'Body'        => fopen($image->path(), 'r'),
                        'ContentType' => $mime_type, // Set the Content-Type header
                    ]);
                } catch (Exception $e) {
                    return response()->json(['status' => false]);
                }

                $model->document = $image_name;
            }
            
            $model->s_no = $servee->id;
            $model->save();
        }

        $orderJobStatus = OrderJobsStatus::where('order_id', session('order_id'))->first();

        return response()->json($model);
    }
    public function addAnotherDocument(Request $req)
    {
        $order_id = $req->order_id;
        $servee_id = $req->servee_id;
        $orderDetails = order::find($order_id);
        $caseInfo = CourtCase::find($orderDetails->case_id);
        $title = $req->input('title');
        $file = $req->file('file');
        $model = new document();
        $model->order_id = $order_id;
        $model->servee_id = $servee_id;
        $model->case_no = $caseInfo->case_no;
        $model->s_no = $servee_id;
        $model->d_t_u = '';
        $model->d_title = $title;
        $model->s_d = 'yes';
        if ($req->hasFile('file')) {
            $image = $file;                        
            $ext = $image->extension();
            $image_name = $req->post('title');
            $image_name = time() . '_' . str_replace(' ', '-', $image_name) . '.' . $ext;

            $credentials = [
                'key'    => env('AWS_KEY'),
                'secret' => env('AWS_SECRET'),
            ];

            $region = env('AWS_REGION');

            // Create an S3 client
            $s3 = new S3Client([
                'region'      => $region,
                'credentials' => $credentials,
                'endpoint'    => env('AWS_ENDPOINT'),
            ]);

            // Specify the bucket name and the object key (filename)
            $bucket = env('AWS_BUCKET');
            $filename = 'apmaas/' . $image_name;

            $mime_type = mime_content_type($image->path());

            // Make an HTTP GET request to retrieve the document
            try {
                $result = $s3->putObject([
                    'Bucket'      => $bucket,
                    'Key'         => $filename,
                    'Body'        => fopen($image->path(), 'r'),
                    'ContentType' => $mime_type, // Set the Content-Type header
                ]);
            } catch (Exception $e) {
                return response()->json(['status' => false]);
            }

            $model->document = $image_name;
        }
        $model->save();
        return response()->json(['success' => true, 'message' => 'Document saved successfully!']);
    }

    public function subpoenaAddAnotherDocument(Request $req){
        $order_id = $req->order_id;
        $servee_id = $req->servee_id;
        $orderDetails = order::find($order_id);
        $caseInfo = CourtCase::find($orderDetails->case_id);
        $title = $req->input('title');
        $file = $req->file('file');
        $model = new document();
        $model->order_id = $order_id;
        $model->servee_id = $servee_id;
        $model->case_no = $caseInfo->case_no;
        $model->s_no = $servee_id;
        $model->d_t_u = '';
        $model->d_title = $title;
        $model->s_d = 'yes';
        $model->dispatch_type = $req->dispatch_type;
        if ($req->hasFile('file')) {
            $image = $file;                        
            $ext = $image->extension();
            $image_name = $req->post('title');
            $image_name = time() . '_' . str_replace(' ', '-', $image_name) . '.' . $ext;

            $credentials = [
                'key'    => env('AWS_KEY'),
                'secret' => env('AWS_SECRET'),
            ];

            $region = env('AWS_REGION');

            // Create an S3 client
            $s3 = new S3Client([
                'region'      => $region,
                'credentials' => $credentials,
                'endpoint'    => env('AWS_ENDPOINT'),
            ]);

            // Specify the bucket name and the object key (filename)
            $bucket = env('AWS_BUCKET');
            $filename = 'apmaas/' . $image_name;

            $mime_type = mime_content_type($image->path());

            // Make an HTTP GET request to retrieve the document
            try {
                $result = $s3->putObject([
                    'Bucket'      => $bucket,
                    'Key'         => $filename,
                    'Body'        => fopen($image->path(), 'r'),
                    'ContentType' => $mime_type, // Set the Content-Type header
                ]);
            } catch (Exception $e) {
                return response()->json(['status' => false]);
            }

            $model->document = $image_name;
        }
        $model->save();
        return response()->json(['success' => true, 'message' => 'Document saved successfully!']);
    }

    public function del_document(Request $req, $id)
    {
        if ($req->ajax()) {
            $model = document::find($id);
            $model->delete();
            return true;
        }
        return abort(404);
    }

    public function getOptions(Request $request)
    {
        $category = $request->input('category');
        $options = DB::table('court_defined_documents')
            ->where('category', $category)
            ->pluck('document')
            ->toArray();

        return response()->json($options);
    }

    public function add_subpoena_document(Request $request){
        $file = $request->file('file');
        $ext = $file->extension();
        $image_name = md5(mt_rand()) . '_' . '.' . $ext;

        $order = new OrderFile();
        $order->order_id = session('order_id');
        $order->servee_id  = $request->servee_id;
        $order->order_type  = OrderFile::SUBPOENA;
        $order->file_type  = OrderFile::FOREIGN_SUBPOENA; 
        $order->file_path  = $image_name;
        $order->save();
        if ($order->save()) {
            $credentials = [
                'key'    => env('AWS_KEY'),
                'secret' => env('AWS_SECRET'),
            ];

            $region = env('AWS_REGION');

            // Create an S3 client
            $s3 = new S3Client([
                'region'      => $region,
                'credentials' => $credentials,
                'endpoint'    => env('AWS_ENDPOINT'),
            ]);

            $bucket = env('AWS_BUCKET');
            $filesname = 'apmaas/' . $image_name;

            $mime_type = mime_content_type($file->path());
            try {
                $result = $s3->putObject([
                    'Bucket'      => $bucket,
                    'Key'         => $filesname,
                    'Body'        => fopen($file->path(), 'r'),
                    'ContentType' => $mime_type, // Set the Content-Type header
                ]);
            } catch (Exception $e) {
            }

            try {
                $results = $s3->getObject([
                    'Bucket' => $bucket,
                    'Key'    => $filesname,
                ]);
            } catch (Exception $e) {
            }

            $getcnt = base64_encode($results['Body']->getContents());
        }
        return response()->json(['message' => 'PDF saved successfully', 'path' => $filesname, 'document'=>$order]);
    }

    public function delete_subpoena_document(Request $request){
        $id = $request->id;
        $orderFile = OrderFile::find($id);
        if($orderFile){
            Storage::disk('s3')->delete('apmaas/' . $orderFile->file_path);
            OrderFile::find($id)->delete();
            return response()->json(['success' => true, 'message' => 'PDF deleted successfully', 'orderFileId'=>$id]);
        }

    }
}