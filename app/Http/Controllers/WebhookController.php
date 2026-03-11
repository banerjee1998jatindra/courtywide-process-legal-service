<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ERecord;
use App\Models\order;
use App\Models\OrderJobsStatus;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class WebhookController extends Controller
{
    public function updateRecordingOrder(Request $request)
    {
        $packageStatus = $request->input('packageStatus');
        $data = $request->all();

        if (!empty($packageStatus['id'])) {
            Log::info('Package Status ID: ' . $packageStatus['id']);

            $order = order::with('e_records')->where('simplifile_id', $packageStatus['id'])->first();

            if (!empty($order)) {
                Log::info('Order Found: ', $order->toArray());

                $uploadedFiles = [];

                if ($packageStatus['status'] == ERecord::STATUS_RECORDED) {
                    Log::info('Status is RECORDED');

                    $documents = $packageStatus['documents'];
                    $totalAmount = 0;

                    foreach ($documents as $key => $document) {
                        Log::info('Processing Document: ' . $document['submitterDocumentID']);

                        if (!empty($document['fileBytes'][0])) {
                            try {
                                // Decode Base64 fileBytes
                                $fileData = base64_decode($document['fileBytes'][0]);
                                $fileName = time() . '_' . $document['submitterDocumentID'] . '.pdf';

                                // Upload to S3
                                Storage::disk('s3')->put('apmaas/' . $fileName, $fileData);

                                list($uniqueOrderId, $recordId) = explode('-', $document['submitterDocumentID']);

                                ERecord::where('id', $recordId)->update([
                                    'recorded_document' => $fileName,
                                    'fees_charges' => $document['feeInfo']['recordingFeeTotal'],
                                    'submission_fee' => $document['feeInfo']['submissionFee'],
                                    'status' => ERecord::STATUS_RECORDED
                                ]);

                                $totalAmount += $document['feeInfo']['recordingFeeTotal'];

                                $uploadedFiles[] = $fileName;
                                Log::info('Uploaded and recorded file: ' . $fileName);
                            } catch (\Exception $e) {
                                Log::error('Error in uploading or updating document: ' . $e->getMessage());
                            }
                        }
                    }

                    // Creating Zip and uploading to S3
                    $zipFileName = $order->id . '_recorded_documents.zip';
                    $zipFilePath = storage_path('app/' . $zipFileName);

                    $zip = new ZipArchive();
                    if ($zip->open($zipFilePath, ZipArchive::CREATE) === TRUE) {
                        foreach ($uploadedFiles as $file) {
                            $fileContents = Storage::disk('s3')->get('apmaas/' . $file);
                            $fileNameInZip = basename($file);
                            $zip->addFromString($fileNameInZip, $fileContents);
                        }
                        $zip->close();
                        Storage::disk('s3')->put('apmaas/' . $zipFileName, file_get_contents($zipFilePath));
                        Log::info('Zip created and uploaded: ' . $zipFileName);
                    }

                    unlink($zipFilePath);

                    $order->status = Order::STATUS_COMPLETED;
                    $order->simplifile_status = ERecord::STATUS_RECORDED;
                    $order->save();

                    OrderJobsStatus::where('order_id', $order->id)->update([
                        'status' => OrderJobsStatus::STATUS_COMPLETED,
                        'amount' => $totalAmount
                    ]);

                    Log::info('Order updated to COMPLETED status');

                    // Send email
                    $subject = "Recorded Copy for " . $order->package_name;
                    Mail::send('client.mail.e_recording_completed', [
                        'order' => $order,
                        'packageStatus' => $packageStatus,
                    ], function ($message) use ($subject) {
                        $message->to(env('ADMIN_INFO_EMAIL'))->subject($subject);
                    });
                    Log::info('Recorded email sent for Order ID: ' . $order->id);
                } elseif ($packageStatus['status'] == ERecord::STATUS_REJECTED) {
                    Log::info('Status is REJECTED');

                    $documents = $packageStatus['documents'];
                    $allRejectionReasons = [];

                    foreach ($documents as $document) {
                        $documentId = $document['submitterDocumentID'];
                        Log::info('Processing Rejection for Document: ' . $documentId);

                        if (isset($document['rejectionInfo']) && !empty($document['rejectionInfo'])) {
                            $rejectionReasons = [];

                            foreach ($document['rejectionInfo'] as $rejection) {
                                $rejectionReasons = array_merge($rejectionReasons, $rejection['reasons']);
                            }

                            $reasonString = implode(', ', $rejectionReasons);
                            $allRejectionReasons[] = $document['name'] . ": " . $reasonString;

                            ERecord::where('id', $documentId)->update([
                                'status' => ERecord::STATUS_REJECTED,
                                'reason' => $reasonString
                            ]);
                            Log::info('Rejection reasons updated for Document ID: ' . $documentId);
                        } else {
                            ERecord::where('id', $documentId)->update([
                                'status' => ERecord::STATUS_REJECTED,
                                'reason' => null
                            ]);
                            Log::info('No rejection reasons, updated status for Document ID: ' . $documentId);
                        }
                    }

                    $allReasonsString = implode('; ', $allRejectionReasons);

                    order::where('simplifile_id', $packageStatus['id'])->update([
                        'simplifile_status' => ERecord::STATUS_REJECTED,
                        'record_rejection_reason' => $allReasonsString
                    ]);
                    Log::info('Order updated to REJECTED status');

                    // Send email
                    $subject = "Rejected Copy for " . $order->package_name;
                    Mail::send('client.mail.e_recording_rejected', [
                        'order' => $order,
                        'packageStatus' => $packageStatus,
                        'allReasonsString' => $allReasonsString,
                    ], function ($message) use ($subject) {
                        $message->to(env('ADMIN_INFO_EMAIL'))->subject($subject);
                    });
                    Log::info('Rejection email sent for Order ID: ' . $order->id);
                }
            } else {
                Log::warning('No Order Found for simplifile_id: ' . $packageStatus['id']);
            }
        } else {
            Log::warning('No packageStatus ID found in request.');
        }
    }
}
