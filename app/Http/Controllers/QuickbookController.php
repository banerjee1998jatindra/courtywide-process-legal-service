<?php

namespace App\Http\Controllers;

use App\Models\admin;
use App\Models\order;
use App\Models\OrderFee;
use Illuminate\Support\Facades\Http;

use App\Models\QuickbookInfo;
use SoapClient;
use SoapFault;
use QuickBooksOnline\API\DataService\DataService;
use QuickBooksOnline\API\Core\Http\Serialization\XmlObjectSerializer;
use QuickBooksOnline\API\Facades\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use QuickBooksOnline\API\Core\OAuth\OAuth2\OAuth2LoginHelper;
use QuickBooksOnline\API\Facades\Invoice;
use QuickBooksOnline\API\Facades\Account;
use QuickBooksOnline\API\Facades\Item;
use QuickBooksOnline\API\Facades\Payment;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
class QuickbookController extends Controller
{

    public function prepareRecordingInvoiceData($customerId, $amount, $userInfo, $orderDetails, $processingAmount)
    {
        $dataService = $this->getDataService();

        $customer = $dataService->FindById('customer', $customerId);

        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }

        $accounts = $dataService->Query("SELECT * FROM Account WHERE AccountType = 'Income'");

        $serviceName = 'E-Recording, ' . str_replace(' Service', '', $orderDetails->attempt_type);

        $description = "Order Submission Fee";

        $erecords_fees_charges = $orderDetails->order->e_records[0]->fees_charges;

        $existingService = $dataService->Query("SELECT * FROM Item WHERE Type = 'Service' AND Name = '$serviceName'");

        if (!$existingService) {
            $serviceData = [
                "Name" => $serviceName,
                "IncomeAccountRef" => [
                    "value" => $accounts[0]->Id,
                ],
                "UnitPrice" => $erecords_fees_charges,
                "Type" => "Service",
            ];

            $service = Item::create($serviceData);
            $createdService = $dataService->Add($service);

            if (!$createdService) {
                $error = $dataService->getLastError();
            }

            $serviceId = $createdService->Id;
        } else {
            $serviceId = $existingService[0]->Id;
        }

        $serviceChargeName = 'Advanced Fees';

        $existingService = $dataService->Query("SELECT * FROM Item WHERE Type = 'Service' AND Name = '$serviceChargeName'");

        if (!$existingService) {
            $serviceData = [
                "Name" => $serviceChargeName,
                "IncomeAccountRef" => [
                    "value" => $accounts[0]->Id,
                ],
                "UnitPrice" => number_format($amount, 2, "."),
                "Type" => "Service",
            ];

            $service = Item::create($serviceData);
            $createdService = $dataService->Add($service);


            if (!$createdService) {
                $error = $dataService->getLastError();
            }

            $serviceChargeId = $createdService->Id;
        } else {
            $serviceChargeId = $existingService[0]->Id;
        }
        
        $arr = [
            'Amount' => number_format($amount, 2, "."),
            "DetailType" => "SalesItemLineDetail",
            "Description" => "County Recorders Fees",
            "SalesItemLineDetail" => [
                "ItemRef" => [
                    "value" => $serviceChargeId,
                    "name" => $serviceChargeName
                ],
                "Qty" => 1,
                "UnitPrice" => number_format($amount, 2, "."),
                "ServiceDate" => date('Y-m-d')
            ],
        ];

        $serviceTrasactionName = 'Transaction Fees';

        $existingService = $dataService->Query("SELECT * FROM Item WHERE Type = 'Service' AND Name = '$serviceTrasactionName'");

        if (!$existingService) {
            $serviceData = [
                "Name" => $serviceTrasactionName,
                "IncomeAccountRef" => [
                    "value" => $accounts[0]->Id,
                ],
                "UnitPrice" => env("E_RECORD_DOCUMENT_TRANSACTION_FEE"),
                "Type" => "Service",
            ];

            $service = Item::create($serviceData);
            $createdService = $dataService->Add($service);

            if (!$createdService) {
                $error = $dataService->getLastError();
            }

            $serviceTransactionId = $createdService->Id;
        } else {
            $serviceTransactionId = $existingService[0]->Id;
        }

        $transaction_arr = [
            'Amount' => env("E_RECORD_DOCUMENT_TRANSACTION_FEE"),
            "DetailType" => "SalesItemLineDetail",
            "Description" => "Document Transaction Fee",
            "SalesItemLineDetail" => [
                "ItemRef" => [
                    "value" => $serviceTransactionId,
                    "name" => $serviceTrasactionName
                ],
                "Qty" => 1,
                "UnitPrice" => env("E_RECORD_DOCUMENT_TRANSACTION_FEE"),
                "ServiceDate" => date('Y-m-d')
            ],
        ];

        $serviceProcessingName = 'Processing Fees';

        $existingService = $dataService->Query("SELECT * FROM Item WHERE Type = 'Service' AND Name = '$serviceProcessingName'");

        if (!$existingService) {
            $serviceData = [
                "Name" => $serviceProcessingName,
                "IncomeAccountRef" => [
                    "value" => $accounts[0]->Id,
                ],
                "UnitPrice" => $processingAmount,
                "Type" => "Service",
            ];

            $service = Item::create($serviceData);
            $createdService = $dataService->Add($service);

            if (!$createdService) {
                $error = $dataService->getLastError();
            }

            $serviceTransactionId = $createdService->Id;
        } else {
            $serviceTransactionId = $existingService[0]->Id;
        }

        $processing_arr = [
            'Amount' => $processingAmount,
            "DetailType" => "SalesItemLineDetail",
            "Description" => "Payment Processing Fee",
            "SalesItemLineDetail" => [
                "ItemRef" => [
                    "value" => $serviceTransactionId,
                    "name" => $serviceTrasactionName
                ],
                "Qty" => 1,
                "UnitPrice" => $processingAmount,
                "ServiceDate" => date('Y-m-d')
            ],
        ];

        $invoiceData = [
            "Line" => [
                [
                    "Amount" => $erecords_fees_charges,
                    "DetailType" => "SalesItemLineDetail",
                    "Description" => $description,
                    "SalesItemLineDetail" => [
                        "ItemRef" => [
                            "value" => $serviceId,
                            "name" => $serviceTrasactionName
                        ],
                        "Qty" => 1,
                        "UnitPrice" => $erecords_fees_charges,
                        "ServiceDate" => date('Y-m-d')
                    ],
                ],
                $arr,
                $transaction_arr,
                $processing_arr
            ],
            "CustomerRef" => [
                "value" => $customerId
            ],
            "TxnDate" => date('Y-m-d'),
            "SalesTermRef" => [
                "value" => "3"
            ],
            "CustomField" => [
                [
                    "DefinitionId" => 3,
                    "Type" => "StringType",
                    "StringValue" => $orderDetails->order->b_code
                ]
            ],
            "DocNumber" => $orderDetails->order->order_id
        ];

        $final_amount =  $erecords_fees_charges + $amount + env("E_RECORD_DOCUMENT_TRANSACTION_FEE") + $processingAmount;

        $orderDetails->update([
            "final_amount" => $final_amount
        ]);

        return $invoiceData;
    }

    public function prepareInvoiceData($customerId, $amount, $userInfo, $orderDetails)
    {
        try {
            $dataService = $this->getDataService();

            $customer = $dataService->FindById('customer', $customerId);

            if (!$customer && empty($customer)) {
                return 404;
            }

            $accounts = $dataService->Query("SELECT * FROM Account WHERE AccountType = 'Income'");

            $serviceName = ucwords(str_replace('_', ' ', $orderDetails->order->order_type)) . ', ' . $orderDetails->attempt_type;
            
            $description = "$serviceName \n, " . date('Y-m-d') . " \n PARTY TO SERVE: " . $orderDetails->servee->p_t_serve . " \n " . $orderDetails->address . " \n eviction, whatever ";
            
            $existingService = $dataService->Query("SELECT * FROM Item WHERE Type = 'Service' AND Name = '$serviceName'");

            if (!$existingService) {
                $serviceData = [
                    "Name" => $serviceName,
                    "IncomeAccountRef" => [
                        "value" => $accounts[0]->Id,
                    ],
                    "UnitPrice" => $amount,
                    "Type" => "Service",
                ];

                $service = Item::create($serviceData);
                $createdService = $dataService->Add($service);

                if (!$createdService) {
                    $error = $dataService->getLastError();
                }

                $serviceId = $createdService->Id;
            } else {
                $serviceId = $existingService[0]->Id;
            }

            $serviceChargeName = 'Payment Processing Fee (formerly Convenience Fees)';
            $existingServiceCharge = $dataService->Query("SELECT * FROM Item WHERE Type = 'Service' AND Name = '$serviceChargeName'");

            $chargeAmount = $orderDetails->processing_fee;

            if( !empty($chargeAmount) ) {
                switch ($userInfo->adminInfo->payment_type) {
                    case 1:
                        $chargeAmount = $amount * (env('PAYMENT_CHARGE_CARD') / 100);
                        break;
                    case 2;
                        $chargeAmount = env('PAYMENT_CHARGE_BANK');
                        break;
                    default;
                        $chargeAmount = env('PAYMENT_CHARGE_OPEN_CREDIT');
                        break;
                }
            }

            if (!$existingServiceCharge) {
                $serviceData = [
                    "Name" => $serviceChargeName,
                    "IncomeAccountRef" => [
                        "value" => $accounts[0]->Id,
                    ],
                    "UnitPrice" => number_format($chargeAmount, 2, "."),
                    "Type" => "Service",
                ];

                $service = Item::create($serviceData);
                $createdService = $dataService->Add($service);

                if (!$createdService) {
                    $error = $dataService->getLastError();
                }

                $serviceChargeId = $createdService->Id;
            } else {
                $serviceChargeId = $existingServiceCharge[0]->Id;
            }

            $arr = [
                'Amount' => number_format($chargeAmount, 2, "."),
                "DetailType" => "SalesItemLineDetail",
                "Description" => "Payment Processing Fee",
                "SalesItemLineDetail" => [
                    "ItemRef" => [
                        "value" => $serviceChargeId,
                        "name" => $serviceChargeName
                    ],
                    "Qty" => 1,
                    "UnitPrice" => number_format($chargeAmount, 2, "."),
                    "ServiceDate" => date('Y-m-d')
                ],
            ];

            $invoiceData = [
                "Line" => [
                    [
                        "Amount" => $amount,
                        "DetailType" => "SalesItemLineDetail",
                        "Description" => $description,
                        "SalesItemLineDetail" => [
                            "ItemRef" => [
                                "value" => $serviceId,
                                "name" => $serviceName
                            ],
                            "Qty" => 1,
                            "UnitPrice" => $amount,
                            "ServiceDate" => date('Y-m-d')
                        ],
                    ],
                    $arr
                ],
                "CustomerRef" => [
                    "value" => $customerId
                ],
                "TxnDate" => date('Y-m-d'),
                "SalesTermRef" => [
                    "value" => "3"
                ],
                "CustomField" => [
                    [
                        "DefinitionId" => 3,
                        "Type" => "StringType",
                        "StringValue" => $orderDetails->order->b_code
                    ]
                ],
                "DocNumber" => $orderDetails->order_number
            ];

            foreach( $orderDetails->order_fees as $key => $fee )
            {
                if( $fee->type == OrderFee::TYPE_SERVICE )
                {
                    $serviceName = $fee->service_info->name;
                } else {
                    $serviceName = $fee->paid_by;
                }

                $exists = $dataService->Query("SELECT * FROM Item WHERE Type = 'Service' AND Name = '$serviceName'");

                if (!$exists) {
                    $serviceData = [
                        "Name" => $serviceName,
                        "IncomeAccountRef" => [
                            "value" => $accounts[0]->Id,
                        ],
                        "UnitPrice" => number_format(($fee->amount), 2, "."),
                        "Type" => "Service",
                    ];

                    $service = Item::create($serviceData);
                    $createdService = $dataService->Add($service);

                    if (!$createdService) {
                        $error = $dataService->getLastError();
                    }

                    $serviceId = $createdService->Id;
                } else {
                    $serviceId = $exists[0]->Id;
                }

                $feesArr = [
                    'Amount' => number_format(($fee->amount * $fee->quantity), 2, "."),
                    "DetailType" => "SalesItemLineDetail",
                    "SalesItemLineDetail" => [
                        "ItemRef" => [
                            "value" => $serviceId,
                            "name" => $serviceName
                        ],
                        "Qty" => intval($fee->quantity),
                        "UnitPrice" => number_format(($fee->amount), 2, "."),
                        "ServiceDate" => date('Y-m-d')
                    ],
                ];

                $invoiceData['Line'][] = $feesArr;
                $serviceArr[] = [
                    'name' => $serviceName,
                    'id' => $serviceId
                ];
                $feesArr = [];
            }

            return $invoiceData;
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to process order. Please try again.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }


    public function createInvoiceForCustomer($customerId, $amount, $quickbook, $userInfo, $jobId, $orderDetails)
    {
        $dataService = $this->getDataService();

        $customer = $dataService->FindById('customer', $customerId);

        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }

        $accounts = $dataService->Query("SELECT * FROM Account WHERE AccountType = 'Income'");

        $serviceName = 'Process Serving';

        $existingService = $dataService->Query("SELECT * FROM Item WHERE Type = 'Service' AND Name = '$serviceName'");

        $description = "$serviceName \n, {".date('Y-m-d')."} \n PARTY TO SERVE: {". $orderDetails->servee->p_t_serve ."} \n {". $orderDetails->address ."} \n eviction, whatever ";

        if (!$existingService) {
            $serviceData = [
                "Name" => $serviceName, // Name of the service item
                "IncomeAccountRef" => [
                    "value" => $accounts[0]->Id, // Use the ID of your income account
                ],
                "UnitPrice" => $amount, // Price of the service
                "Type" => "Service",
                // Add any other necessary fields
            ];

            $service = Item::create($serviceData);

            // Add the service to QuickBooks
            $createdService = $dataService->Add($service);

            if (!$createdService) {
                $error = $dataService->getLastError();
                // Handle the error appropriately
            }

            $serviceId = $createdService->Id;
        } else {
            $serviceId = $existingService[0]->Id;
        }

        $serviceChargeName = 'Payment Processing Fee (formerly Convenience Fees)';
        $existingServiceCharge = $dataService->Query("SELECT * FROM Item WHERE Type = 'Service' AND Name = '$serviceChargeName'");

        switch ($userInfo->adminInfo->payment_type) {
            case 1:
                $chargeAmount = $amount * (env('PAYMENT_CHARGE_CARD') / 100);
                break;
            case 2;
                $chargeAmount = env('PAYMENT_CHARGE_BANK');
                break;
            default;
                $chargeAmount = env('PAYMENT_CHARGE_OPEN_CREDIT');
                break;
        }

        if (!$existingServiceCharge) {
            $serviceData = [
                "Name" => $serviceChargeName, // Name of the service item
                "IncomeAccountRef" => [
                    "value" => $accounts[0]->Id, // Use the ID of your income account
                ],
                "UnitPrice" => number_format($chargeAmount, 2, "."), // Price of the service
                "Type" => "Service",
                // Add any other necessary fields
            ];

            $service = Item::create($serviceData);

            // Add the service to QuickBooks
            $createdService = $dataService->Add($service);

            if (!$createdService) {
                $error = $dataService->getLastError();
                // Handle the error appropriately
            }

            $serviceChargeId = $createdService->Id;
        } else {
            // If the service already exists, use its ID
            $serviceChargeId = $existingServiceCharge[0]->Id;
        }

        $arr = [
            'Amount' => number_format($chargeAmount, 2, "."),
            "DetailType" => "SalesItemLineDetail",
            "Description" => "Payment Processing Fee",
            "SalesItemLineDetail" => [
                "ItemRef" => [
                    "value" => $serviceChargeId, // Use the ID of the service
                    "name" => $serviceChargeName // Set the name as the service name
                ],
                "Qty" => 1,
                "UnitPrice" => number_format($chargeAmount, 2, "."),
                "ServiceDate" => date('Y-m-d')
            ],
        ];

        $invoiceData = [
            "Line" => [
                [
                    "Amount" => $amount, // Net amount for the line item
                    "DetailType" => "SalesItemLineDetail",
                    "Description" => $description,
                    "SalesItemLineDetail" => [
                        "ItemRef" => [
                            "value" => $serviceId, // Use the ID of the service
                            "name" => $serviceName // Set the name as the service name
                        ],
                        "Qty" => 1,
                        "UnitPrice" => $amount,
                        "ServiceDate" => date('Y-m-d')
                    ],
                    // Additional columns
                ],
                $arr
            ],
            "CustomerRef" => [
                "value" => $customerId // Customer ID
            ],
            "TxnDate" => date('Y-md-d'),
            "SalesTermRef" => [
                "value" => "3" // Replace with your desired terms
            ],
            "CustomField" => [
                [
                    "DefinitionId" => 1, // Replace with your custom field's ID
                    "Type" => "StringType",
                    "StringValue" => "25231", // Replace with the value you want to prefill
                ],
                [
                    "DefinitionId" => 3,
                    "Type" => "StringType",
                    "StringValue" => $orderDetails->order->b_code
                ]
            ]
        ];

        // Create the invoice
        $invoice = Invoice::create($invoiceData);

        // Save the invoice to QuickBooks
        $createdInvoice = $dataService->Add($invoice);

        if (!$createdInvoice) {
            $error = $dataService->getLastError();

            // Check if the error response is a string
            if (is_string($error)) {
                return response()->json(['error' => 'Failed to create invoice: ' . $error], 500);
            }

            // Check if the error response contains the 'Fault' property
            if (isset($error->getResponseBody()->Fault)) {
                $errorMessage = $error->getResponseBody()->Fault->Error[0]->Message;
                return response()->json(['error' => 'Failed to create invoice: ' . $errorMessage], 500);
            }

            // If the error response does not match expected format, return a generic error message
            return response()->json(['error' => 'Failed to create invoice. Unexpected error response.'], 500);
        }

        // Get the ID of the created invoice
        $invoiceId = $createdInvoice->Id;

        return $invoiceId;
    }

    public function addQuickBooksCustomer($dataService, $customerData)
    {
        $customer = Customer::create($customerData);
        
        $resultingCustomer = $dataService->Add($customer);
        
        return $resultingCustomer;
    }
    
    public function getQuickBooksCustomers(DataService $dataService)
    {
        $customers = $dataService->Query("SELECT * FROM Customer");
        return $customers;
    }

    public function downloadInvoice($invoiceId)
    {
        $dataService = $this->getDataService();
        // Retrieve the invoice data
        $invoice = $dataService->FindById('invoice', $invoiceId);
        // Check if the invoice was found
        if ($invoice) {
            // Get the PDF content for the invoice
            $pdfContent = $dataService->DownloadPDF($invoice, null, true);

            $headers = [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename=invoice.pdf',
            ];

            return response()->streamDownload(function () use ($pdfContent) {
                echo $pdfContent;
            }, 'invoice.pdf', $headers);
        } else {
            // Handle the case where the invoice was not found
            return response()->json(['error' => 'Invoice not found'], 404);
        }
    }

    public function quickbooksDisconnect(Request $request)
    {
        return view('client.quickbooks-disconnect');
    }

    public static function invoiceComplete($jobDetails, $payDetails)
    {
        $instance = new self();
        $dataService = $instance->getDataService();

        $invoice = $dataService->FindById('invoice', $jobDetails->invoice_id);
        $payment = Payment::create([
            "CustomerRef" => [
                "value" => $invoice->CustomerRef
            ],
            "TotalAmt" => $invoice->TotalAmt,
            "PaymentRefNum" => $jobDetails->id,
            "TxnDate" => date('Y-m-d'),
            "Line" => [
                [
                    "Amount" => $invoice->TotalAmt,
                    "LinkedTxn" => [
                        [
                            "TxnId" => $jobDetails->invoice_id, // Link payment to invoice
                            "TxnType" => "Invoice"
                        ]
                    ]
                ]
            ]
        ]);

        // Send the payment to QuickBooks
        $result = $dataService->Add($payment);
        return $result;
    }

    public function connectQuickBooks(Request $request)
    {
        try {
            $dataService = DataService::Configure(array(
                'auth_mode' => 'oauth2',
                'ClientID' => env('QUICKBOOKS_CLIENT_ID'),
                'ClientSecret' => env('QUICKBOOKS_CLIENT_SECRET'),
                'RedirectURI' => env('QUICKBOOKS_REDIRECT_URI'),
                'scope' => 'com.intuit.quickbooks.accounting',
                'baseUrl' => env('QUICKBOOKS_ENV')
            ));
    
            $OAuth2LoginHelper = $dataService->getOAuth2LoginHelper();
            $url = $OAuth2LoginHelper->getAuthorizationCodeURL();
    
            return redirect()->away($url);
    
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Error connecting to QuickBooks: ' . $e->getMessage());
            return redirect()->route('errorPage')->with('error', 'Failed to connect to QuickBooks.');
        }
    }

    public function authenticateQuickBooks(Request $request)
    {
        $code = $request->input('code');
        $realmId = $request->input('realmId');

        $dataService = DataService::Configure(array(
            'auth_mode' => 'oauth2',
            'ClientID' => env('QUICKBOOKS_CLIENT_ID'),
            'ClientSecret' => env('QUICKBOOKS_CLIENT_SECRET'),
            'RedirectURI' => env('QUICKBOOKS_REDIRECT_URI'),
            'scope' => 'com.intuit.quickbooks.accounting',
            'baseUrl' => env('QUICKBOOKS_ENV'), // Use 'production' for live environment
        ));

        $OAuth2LoginHelper = $dataService->getOAuth2LoginHelper();
        $accessToken = $OAuth2LoginHelper->exchangeAuthorizationCodeForToken($code, $realmId);
        
        $this->storeTokens($accessToken, $realmId, $code);
    }

    protected function storeTokens($accessToken, $realmId, $code)
    {
        $quickbook = new QuickbookInfo;
        $quickbook->realm_id = $realmId;
        $quickbook->code = $code;
        $quickbook->access_token = $accessToken->getAccessToken();
        $quickbook->refresh_token = $accessToken->getRefreshToken();

        $expiresAt = $accessToken->getAccessTokenExpiresAt();
        if ($expiresAt instanceof \DateTime) {
            $quickbook->expires_at = $expiresAt->getTimestamp();
        } else {
            $quickbook->expires_at = $expiresAt;
        }

        $quickbook->save();
    }

    public function isAccessTokenExpired($accessToken)
    {
        return strtotime($accessToken->expires_at) <= time();
    }

    public function updateTokens($accessToken)
    {
        $quickbook = QuickbookInfo::first();
        $quickbook->access_token = $accessToken->getAccessToken();
        $quickbook->refresh_token = $accessToken->getRefreshToken();

        $expiresAt = $accessToken->getAccessTokenExpiresAt();
        if ($expiresAt instanceof \DateTime) {
            $quickbook->expires_at = $expiresAt->getTimestamp();
        } else {
            $quickbook->expires_at = $expiresAt;
        }
        $quickbook->save();
    }

    public function getDataService()
    {
        $quickbook = QuickbookInfo::first();

        $realmId = $quickbook->realm_id;
        $refreshToken = $quickbook->refresh_token;
        $accessToken = $quickbook->access_token;
        $expired = false;

        if ($this->isAccessTokenExpired($quickbook)) {
            $expired = true;
            $loginHelper = new OAuth2LoginHelper(env('QUICKBOOKS_CLIENT_ID'), env('QUICKBOOKS_CLIENT_SECRET'));
            $quickbook = $loginHelper->refreshAccessTokenWithRefreshToken($refreshToken);

            $accessToken = $quickbook->getAccessToken();
            $refreshToken = $quickbook->getRefreshToken();

            $this->updateTokens($quickbook);
        }

        $dataService = DataService::Configure(array(
            'auth_mode' => 'oauth2',
            'ClientID' => env('QUICKBOOKS_CLIENT_ID'),
            'ClientSecret' => env('QUICKBOOKS_CLIENT_SECRET'),
            'accessTokenKey' => $accessToken,
            'refreshTokenKey' => $refreshToken,
            'QBORealmID' => $realmId,
            'baseUrl' => env('QUICKBOOKS_ENV')
        ));
        
        return $dataService;
    }
}
