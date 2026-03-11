<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageManageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ServeController;
use App\Http\Controllers\AttorneyController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\PartyController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderDetailsController;
use App\Http\Controllers\QuickbookController;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CronjobController;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\InvoicePostManageController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\OrderStatusController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\ServerManageController;
use App\Http\Controllers\UserInformationController;
use App\Http\Controllers\VendorController;

Route::get('quickbooks-disconnect', [QuickbookController::class, 'quickbooksDisconnect']);
Route::get('logout', function () {
    session()->flush();
    return redirect('/');
});

// Admin Login
Route::view('admin/login', 'client.login')->middleware('check_login');

// Client
Route::view('/', 'client.login')->middleware('check_login');
Route::post('auth', [AdminController::class, 'login']);
Route::post('register', [AdminController::class, 'register']);

// Server
Route::get('server', [ServerController::class, 'login']);
Route::get('server/login', [ServerController::class, 'login'])->name('server_login');
Route::post('server/login', [ServerController::class, 'server_login_submit'])->name('server_login_submit');
Route::get('server/registration', [ServerController::class, 'register'])->name('server_register');
Route::post('server/register', [ServerController::class, 'server_register_submit'])->name('server_register_submit');

Route::get('test_order', [AdminController::class, 'test_order']);
Route::get('subpoena', [PageManageController::class, 'subpoena'])->name('subpoena');
Route::post('saveSignature', [PageManageController::class, 'saveSignature'])->name("saveSignature");

Route::controller(ServerManageController::class)
    ->middleware(['server_login'])
    ->prefix('server/')
    ->group(function () {
        Route::Get('server-logout', 'server_logout')->name('server_logout');

        Route::Get('dashboard', 'dashboard')->name('server_dashboard');
        Route::Get('process-server-child-types/{id}', 'fetch_child_server_status')->name('fetch_child_server_status');
        
        Route::post('create-order-status', [OrderStatusController::class, 'store'])->name('create_order_status');

        Route::Get('affiliates', 'affiliates')->name('server_affiliates');
        Route::Get('affiliate/add', 'add_affiliate')->name('add_affiliate');
        Route::post('affiliate/store', 'store_affiliates')->name('store_affiliates');

        Route::Get('pending-orders', 'pending_orders')->name('pending_server_orders');
        Route::Get('incoming-orders', 'incoming_orders')->name('incoming_server_orders');
        Route::Post('accept-orders', 'accept_order')->name('accept_incoming_server_orders');
        Route::Post('reject-orders', 'reject_order')->name('reject_incoming_server_orders');
        Route::Get('executed-orders', 'executed_orders')->name('executed_server_orders');
        Route::Post('close-orders', 'close_order')->name('close_pending_server_orders');
        Route::Get('closed-orders', 'closed_orders')->name('closed_server_orders');
        Route::Get('order_details/{id}', 'order_details')->name('server_order_details');
        Route::get('settings', 'settings');
        
        Route::Post('generate-sig', 'generate_sig')->name('generate_sig');
        
        Route::post('update-job-settings', 'update_job_settings')->name('update_job_settings');
        Route::post('server-update', 'server_update')->name('server_update');
        Route::post('update-server-password-info', 'update_server_password_info');
        Route::get('get-server-s3-files/{name}', [OrderController::class, 'getS3File'])->name('getServerS3File');
        Route::Get('affiliates', 'affiliates')->name('server_affiliates');
        Route::Get('server-profile', 'server_profile')->name('server_profile');
        Route::post('update-vendor/{id}', [ServerManageController::class, 'update_server_vendors'])->name('update_server_vendors');
        Route::post('update-process-server-status-change', [ServerManageController::class, 'processServersStatusChange']);
        Route::post('store-field-agents', [ServerManageController::class, 'store_server_field_agents'])->name('store_server_field_agents');
        Route::post('update-field-agents/{id}', [ServerManageController::class, 'update_server_field_agents'])->name('update_server_field_agents');
        Route::get('view-field-agent/{id}', [ServerManageController::class, 'view_server_field_agent'])->name('view_server_field_agent');
        Route::get('filter-field-agents', [ServerManageController::class, 'filterFieldAgents']);
        Route::get('assign-agent-coverage-area', [ServerManageController::class, 'assignAgentCoverageArea']);
        Route::post('field-agent-profile-update/{id}', [ServerManageController::class, 'field_agent_profile_update'])->name('field_agent_profile_update');
        
    });
    
    Route::controller(PageManageController::class)
    ->middleware(['admin_login'])
    ->group(function () {
        Route::Get('process-server-child-types/{id}', [OrderController::class, 'fetch_child_server_status'])->name('fetch_child_server_status_admin');
        Route::Get('subpoena-process-server-child-types/{id}', [OrderController::class, 'subpoena_fetch_child_server_status'])->name('subpoena_fetch_child_server_status_admin');

        Route::post('create-order-status', [OrderController::class, 'create_order_status'])->name('create_order_status_admin');
        Route::post('create-order-status-edit', [OrderController::class, 'create_order_status_edit'])->name('create_order_status_admin_edit');
        Route::post('add-new-fee', [OrderController::class, 'addNewFee'])->name('add_new_fee');
        Route::post('add-subpoena-new-fee', [OrderController::class, 'addSubpoenaNewFee'])->name('add_Subpoena_new_fee');
        Route::post('edit-vendor-fee', [OrderController::class, 'editVendorFee'])->name('editVendorFee');
        Route::post('edit-subpoena-vendor-fee', [OrderController::class, 'editSubpoenaVendorFee'])->name('editSubpoenaVendorFee');
        Route::post('edit-statutory-fee', [OrderController::class, 'editStatutoryFee'])->name('editStatutoryFee');
        Route::post('edit-subpoena-statutory-fee', [OrderController::class, 'editSubpoenaStatutoryFee'])->name('editSubpoenaStatutoryFee');
        Route::post('edit-service-fee', [OrderController::class, 'editServiceFee'])->name('editServiceFee');
        Route::post('edit-default-fee', [OrderController::class, 'editDefaultFee'])->name('editDefaultFee');
        Route::post('edit-subpoena-default-fee', [OrderController::class, 'editSubpoenaDefaultFee'])->name('editSubpoenaDefaultFee');
        Route::post('delete-fee', [OrderController::class, 'deleteFee'])->name('deleteFee');
        Route::post('delete-subpoena-fee', [OrderController::class, 'deleteSubpoenaFee'])->name('deleteSubpoenaFee');

        Route::post('create-subpoena-order-status', [OrderController::class, 'create_subpoena_order_status']);
        Route::post('create-subpoena-order-status-edit', [OrderController::class, 'create_subpoena_order_status_edit']);
        // Request Status
        Route::post('send-request-status', [OrderStatusController::class, 'sendRequestStatus'])->name('sendRequestStatus');
        Route::post('subpoena-send-request-status', [OrderStatusController::class, 'subpoenaSendRequestStatus'])->name('subpoenaSendRequestStatus');

        Route::post('fetch-location-info', [OrderController::class, 'fetchLocationInfo'])->name('fetchLocationInfo');
        Route::post('subpoena-fetch-location-info', [OrderController::class, 'subpoenaFetchLocationInfo'])->name('subpoenaFetchLocationInfo');
        Route::post('update-location-info', [OrderController::class, 'updateLocationInfo'])->name('updateLocationInfo');
        Route::post('subpoena-update-location-info', [OrderController::class, 'subpoenaUpdateLocationInfo'])->name('subpoenaUpdateLocationInfo');
        Route::post('update-document', [DocumentController::class, 'updateDocument'])->name('updateDocument');
        Route::post('delete-document', [DocumentController::class, 'deleteDocument'])->name('deleteDocument');

        Route::post('delete-status', [OrderStatusController::class, 'deleteStatus'])->name('deleteStatus');
        Route::post('subpoena-delete-status', [OrderStatusController::class, 'subpoenaDeleteStatus'])->name('subpoenaDeleteStatus');

        Route::post('fetch-fee-info', [OrderController::class, 'fetchFeeInfo'])->name('fetchFeeInfo');

        Route::post('process-single-order', [OrderController::class, 'processSingleOrder'])->name('process_single_order');
        Route::post('subpoena-process-single-order', [OrderController::class, 'subpoenaProcessSingleOrder'])->name('subpoena_process_single_order');
        
        Route::post('create-order-status-erecording', [OrderController::class, 'create_order_status_erecording'])->name('create_order_status_erecording');
        Route::post('add-signature-to-pos', [OrderController::class, 'addSignaturePos'])->name('addSignaturePos');

        Route::post('check-status-type', [OrderStatusController::class, 'check_status_type'])->name('check_status_type');
        Route::post('subpoena-check-status-type', [OrderStatusController::class, 'subpoena_check_status_type'])->name('subpoena_check_status_type');

        Route::post('add-notes-jobs', [OrderController::class, 'addNotesToJob'])->name('add_notes_to_jobs');

        Route::get('generate-service-copy/{job_number}', 'generate_service_copy')->name('generate_service_copy');
        Route::get('subpoena-generate-service-copy/{job_number}', 'subpoena_generate_service_copy')->name('subpoena_generate_service_copy');

        Route::post('recreate-deliverables-document-generate',[ServerManageController::class, 'recreate_deliverables_document_generate']);
        Route::post('deliver-email-send',[ServerManageController::class, 'deliver_email_send']);

        Route::post('fetch-zip-price', 'fetch_zip_price')->name('fetch_zip_price');

        Route::get('print-work-order/{job_number}', 'print_work_order')->name('print_work_order');
        Route::get('print-service-copy/{job_number}', 'print_service_copy')->name('print_service_copy');

        Route::get('subpoena-print-work-order/{job_number}', 'subpoena_print_work_order')->name('subpoena_print_work_order');
        Route::POST('subpoena-print-service-copy/{job_number}', 'subpoena_print_service_copy')->name('subpoena_print_service_copy');

        Route::post('dispatch-job', [OrderController::class, 'dispatchJob'])->name('dispatchJob');
        Route::post('subpoena-dispatch-job', [OrderController::class, 'subpoenaDispatchJob'])->name('subpoenaDispatchJob');

        Route::post('ldmax-subpoena-save', [OrderController::class, 'ldmaxSubpoenaSave']);

        Route::get('print-order-summary/{jobId}/{id}', [PrintController::class, 'orderSummary'])->name('printOrderSummary');
        Route::get('print-order-status/{jobId}/{id}', [PrintController::class, 'orderStatus'])->name('printOrderStatus');

        Route::get('download-pdf-order-summary/{jobId}/{id}', [PrintController::class, 'downloadOrderSummary'])->name('downloadOrderSummary');
        Route::get('download-pdf-order-status/{jobId}/{id}', [PrintController::class, 'downloadOrderStatus'])->name('downloadOrderStatus');
        Route::get('download-pdf-all-order-summary/{id}', [PrintController::class, 'downloadAllOrderSummary']);

        Route::get('cases', 'cases')->name('cases');
        Route::get('case-details/{id}', 'case_details')->name('viewCaseDetails');
        Route::get('county-by-zip/{zip_code}', 'zip_code_details')->name('viewZipCodeDetails');

        Route::get('dashboard', 'dashboard');
        Route::get('subpoena-order', 'subpoena_order');
        Route::get('e-recording-order', 'e_recording_order');
        Route::get('get-document/{county_id}', 'getDcument');
        Route::post('final_record', [RecordController::class, 'finalRecord']);
        Route::post('add_record_form', [RecordController::class, 'add_record_form']);
        Route::post('another_record_form', [RecordController::class, 'another_record_form']);
        Route::post('add_record_document', [RecordController::class, 'add_record_document']);
        Route::get('settings', 'settings');
        Route::get('profile', 'clientProfile');
        Route::get('invoices', [InvoiceController::class, 'invoices'])->name('invoices');
        Route::post('ready-to-post-invoices', [InvoicePostManageController::class, 'ready_to_post_invoices']);
        Route::get('ready-to-post-errors', [InvoicePostManageController::class, 'ready_to_post_errors']);
        Route::get('ready-to-payment', [InvoicePostManageController::class, 'ready_to_payment']);
        Route::post('ready-to-pay-action', [InvoicePostManageController::class, 'ready_to_pay_action']);
        Route::get('invoice-payment-failure', [InvoicePostManageController::class, 'paynment_failure']);
        Route::get('invoice-payment-success', [InvoicePostManageController::class, 'paynment_success']);
        Route::get('invoice-statement', [InvoicePostManageController::class, 'invoiceStatement']);
        Route::get('filter-invoice-statement', [InvoicePostManageController::class, 'filterInvoiceStatement']);

        Route::get('open-requests', [AdminController::class, 'open_credit_requests'])->name('open_credit_requests');

        Route::post('update_payment_method', [AdminController::class, 'update_payment_method'])->name('update_payment_method');
        Route::post('client_update_payment_method', [AdminController::class, 'client_update_payment_method'])->name('client_update_payment_method');
        Route::post('update_payment_method_for_client', [AdminController::class, 'update_payment_method_for_client'])->name('update_payment_method_for_client');
        Route::post('update_payment_method_for_account_user', [AdminController::class, 'update_payment_method_for_account_user'])->name('update_payment_method_for_account_user');
        Route::get('reset_order', [OrderController::class, 'reset_order'])->name('reset_order');
        Route::get('order_details/{id}', [OrderController::class, 'order_details_view'])->name('order_details_view');
        Route::get('order_view/{id}', 'orderView')->name('order_views');
        Route::get('/get-attachment/{jobId}/{id}', 'generatePDF');
        Route::post('/generate-invoice-statement', 'generateInvoiceStatementPDF')->name('invoiceStatementPdf');
        Route::get('add_case_prev_step', [CaseController::class, 'previous_step']);
        Route::get('place-order', 'place_order');
        Route::post('get-attorney-list', [OrderController::class,'get_attorney_list']);
        Route::get('submitted-order/{id}', 'submitted_order');
        Route::get('submitted-subpoena-order/{id}', 'submitted_subpoena_order');
        Route::post('update_account_info', [AdminController::class, 'update_info']);
        Route::post('update_password_info', [AdminController::class, 'update_password_info']);
        Route::post('set_session', [ServeController::class, 'set_session']);
        Route::post('add_serve', [ServeController::class, 'add_serve']);
        Route::post('subpoena_add_serve', [ServeController::class, 'subpoena_add_serve']);
        Route::post('upd_serve', [ServeController::class, 'upd_serve']);
        Route::post('subpoena_upd_serve', [ServeController::class, 'subpoena_upd_serve']);
        Route::post('get-selected-business-day-time', [ServeController::class, 'getSelectedBusinessDayTime']);
        Route::post('add_address', [ServeController::class, 'add_address']);
        Route::get('process-servers', [ServeController::class, 'processServers'])->name('processServers');
        Route::post('add_attorney', [AttorneyController::class, 'add_attorney']);
        Route::post('subpoena_add_attorney', [AttorneyController::class, 'subpoena_add_attorney']);
        Route::post('update_attorney', [AttorneyController::class, 'update_attorney']);
        Route::post('subpoena_update_attorney', [AttorneyController::class, 'subpoena_update_attorney']);
        Route::get('get_attorney/{name}', [AttorneyController::class, 'get_attorney']);
        Route::get('subpoena_get_attorney/{name}', [AttorneyController::class, 'subpoena_get_attorney']);
        Route::get('get_case/{ccase}', [CaseController::class, 'get_case']);
        Route::get('get_case_subpoena/{ccase}', [CaseController::class, 'get_case_subpoena']);
        Route::delete('del_serves/{id}', [ServeController::class, 'del_serves']);
        Route::delete('del-order/{id}', [OrderController::class, 'del_order']);
        Route::post('add_case', [CaseController::class, 'add_case']);
        Route::post('subpoena_add_case', [CaseController::class, 'subpoena_add_case']);
        Route::post('save_document_step', [DocumentController::class, 'save_document']);
        Route::post('save_document_form_step', [DocumentController::class, 'save_document_form']);
        Route::post('save_document_form_steps', [DocumentController::class, 'save_document_forms']);
        Route::post('add_document', [DocumentController::class, 'add_document']);
        Route::post('get-options', [DocumentController::class, 'getOptions']);
        Route::delete('del_document/{id}', [DocumentController::class, 'del_document']);
        Route::post('add_d', [DocumentController::class, 'add']);
        Route::post('add_dd', [DocumentController::class, 'addd']);
        Route::post('add_subpoena_document', [DocumentController::class, 'add_subpoena_document']);
        Route::post('delete_subpoena_document', [DocumentController::class, 'delete_subpoena_document']);
        Route::post('toggle_doc_check', [DocumentController::class, 'toggleDocCheck'])->name('toggleDocCheck');
        Route::post('toggle_add_check', [DocumentController::class, 'toggleAddCheck'])->name('toggleAddCheck');
        Route::post('update-document-order', [DocumentController::class, 'updateDocumentOrder'])->name('updateDocumentOrder');
        Route::post('add_another_document', [DocumentController::class, 'addAnotherDocument']);
        Route::post('subpoena_add_another_document', [DocumentController::class, 'subpoenaAddAnotherDocument']);
        Route::post('change_party_lead', [PartyController::class, 'change_party_lead']);
        Route::post('add_party', [PartyController::class, 'add_party']);
        Route::post('add_existing_party', [PartyController::class, 'add_existing_party']);
        Route::post('delete_existing_party', [PartyController::class, 'delete_existing_party']);
        Route::post('add_partyd', [PartyController::class, 'add_partyd']);
        Route::post('edit_party', [PartyController::class, 'edit_party']);
        Route::get('get_party/{id}', [PartyController::class, 'get_party']);
        Route::get('get_party_all_c', [PartyController::class, 'get_party_all_c']);
        Route::get('get_party_all', [PartyController::class, 'get_party_all']);
        Route::get('subpoena_get_party_all', [PartyController::class, 'subpoena_get_party_all']);
        Route::delete('del_party/{id}', [PartyController::class, 'del_party']);
        Route::get('check_party/{name}', [PartyController::class, 'check_party']);
        Route::get('subpoena_check_party/{name}', [PartyController::class, 'subpoena_check_party']);
        Route::post('order_details', [OrderDetailsController::class, 'order_details']);
        Route::post('final_step', [OrderController::class, 'final_step']);
        Route::post('hold_until_update', [OrderController::class, 'hold_until_update']);
        Route::post('hold_until_update_subpoena', [OrderController::class, 'hold_until_update_subpoena']);
        Route::post('hrg_depo_update', [OrderController::class, 'hrg_depo_update']);
        Route::post('dept_div_update', [OrderController::class, 'dept_div_update']);
        Route::post('order_job_status_proof_type_update', [OrderController::class, 'orderJobStatusProofTypeUpdate']);
        Route::post('change-mail-receipt', [OrderController::class, 'changeMailReceipt']);
        Route::post('dispatch_details_update', [OrderController::class, 'dispatchDetailsUpdate'])->name('update_dispatch_details');
        Route::post('subpoena_dispatch_details_update', [OrderController::class, 'subpoenaDispatchDetailsUpdate'])->name('subpoena_update_dispatch_details');
        Route::post('order_job_settings', [OrderController::class, 'orderJobSettings']);
        Route::post('order_job_status_address_update', [OrderController::class, 'orderJobStatusAddressUpdate']);
        Route::post('subpoena_order_step', [OrderController::class, 'subpoena_order_step']);
        Route::post('subpoena_final_step', [OrderController::class, 'subpoena_final_step']);
        Route::get('get-serving-forms', [OrderController::class, 'get_serving_forms']);
        Route::get('get-subpoena-forms', [OrderController::class, 'get_subpoena_forms']);
        Route::post('create_pos_information', [OrderController::class, 'create_pos_information']);
        Route::post('create_subpoena_pos_information', [OrderController::class, 'create_subpoena_pos_information']);
        Route::post('new_generate_pos_information', [OrderController::class, 'new_generate_pos_information']);
        Route::post('new_generate_pos_information_subpoena', [OrderController::class, 'new_generate_pos_information_subpoena']);
        Route::post('update-pos-order', [OrderController::class, 'updatePosOrder']);
        Route::get('delete-pos', [OrderController::class, 'deletePos']);
        Route::get('delete-multiple-pos', [OrderController::class, 'deleteMultiplePos']);
        Route::post('update-pos-document', [OrderController::class, 'updatePosDocument']);
        Route::get('get-pdf-image-local-path', [OrderController::class, 'getPdfImageLocalPath']);
        Route::post('update-pos-server-signature', [OrderController::class, 'updatePosServerSignature']);
        Route::get('get-servee-image-local-path', [OrderController::class, 'getServeeImageLocalPath']);
        Route::post('update-pos-server-photo', [OrderController::class, 'updatePosServerPhoto']);
        Route::post('update-subpoena-pos-server-photo', [OrderController::class, 'updateSubpoenaPosServerPhoto']);
        Route::post('order_draft', [OrderDetailsController::class, 'order_draft']);
        Route::get('edit-draft-order/{id}', [OrderController::class, 'edit_draft_order'])->name('edit_draft_order');
        Route::get('save-as-draft', [OrderController::class, 'save_as_draft'])->name('save_as_draft');
        Route::get('close-order', 'closed_order');
        Route::get('pending-order', 'pending_order');
        Route::post('save-pdf', 'savePdf');
        Route::get('order', 'order');
        Route::get('executed-order', 'executedOrder');
        Route::get('order-dispatch-email/{zipcode}/{jobId}/{id}', 'dispatch_email')->name('dispatch_order');
        Route::get('draft-order', 'draft_order');
        Route::get('users', [UserController::class, 'users'])->name('users');
        Route::get('add-user', [UserController::class, 'add_users'])->name('add_users');
        Route::post('store-user', [UserController::class, 'store_users'])->name('store_users');
        Route::get('edit-user/{id}', [UserController::class, 'edit_users'])->name('edit_users');
        Route::post('update-user/{id}', [UserController::class, 'update_users'])->name('update_users');
        Route::get('delete-user/{id}', [UserController::class, 'delete_users'])->name('delete_users');
        Route::get('user-details/{id}', [UserController::class, 'user_details'])->name('user_details');
        Route::get('view-user/{id}', [UserController::class, 'view_users'])->name('view_users');
        Route::get('account-details/{id}', [UserController::class, 'userDetails'])->name('userDetails');
        Route::post('invite-user', [UserController::class, 'inviteUser'])->name('inviteUser');
        Route::get('accounts', [UserController::class, 'accounts'])->name('accounts');
        Route::get('add-client', [UserController::class, 'add_clients'])->name('add_clients');
        Route::get('view-client/{id}', [UserController::class, 'view_clients'])->name('view_clients');
        Route::post('update-client/{id}', [UserController::class, 'update_clients'])->name('update_clients');
        Route::post('update-client-profile/{id}', [UserController::class, 'update_clients_profile'])->name('update_clients_profile');
        Route::post('update-account-profile/{id}', [UserController::class, 'update_account_users_profile'])->name('update_account_users_profile');
        Route::get('filter-users', [UserController::class, 'filterUsers']);
        Route::post('store-account-user', [UserController::class, 'store_account_users'])->name('store_account_users');
        Route::post('store-account-user-for-client', [UserController::class, 'store_account_users_for_client'])->name('store_account_users_for_client');
        Route::post('update-account-user', [UserController::class, 'update_account_users'])->name('update_account_users');
        Route::post('update-account-user-for-client', [UserController::class, 'update_account_users_for_client'])->name('update_account_users_for_client');
        Route::get('filter-account-users', [UserController::class, 'filterAccountUsers']);
        Route::get('add-vendor', [ServerManageController::class, 'add_vendors'])->name('add_vendors');
        Route::post('store-vendor', [ServerManageController::class, 'store_vendors'])->name('store_vendors');
        Route::get('view-vendor/{id}', [ServerManageController::class, 'view_vendors'])->name('view_vendors');
        Route::post('update-vendor/{id}', [ServerManageController::class, 'update_vendors'])->name('update_vendors');
        Route::post('filter-process-servers', [ServerManageController::class, 'filterProcessServers']);
        Route::post('update-process-server-status-change', [ServerManageController::class, 'processServersStatusChange']);
        Route::post('store-field-agents', [ServerManageController::class, 'store_field_agents'])->name('store_field_agents');
        Route::post('update-field-agents/{id}', [ServerManageController::class, 'update_field_agents'])->name('update_field_agents');
        Route::get('view-field-agent/{id}', [ServerManageController::class, 'view_field_agent'])->name('view_field_agent');
        Route::get('filter-field-agents', [ServerManageController::class, 'filterFieldAgents']);
        Route::post('store-location-commissions', [ServerManageController::class, 'store_location_commissions'])->name('store_location_commissions');
        Route::post('store-coverage-area', [ServerManageController::class, 'store_coverage_area'])->name('store_coverage_area');
        Route::post('store-multiple-coverage-areas', [ServerManageController::class, 'store_multiple_coverage_areas'])->name('store_multiple_coverage_areas');
        Route::post('status-update-coverage-area', [ServerManageController::class, 'status_update_coverage_area'])->name('status_update_coverage_area');
        Route::get('assign-agent-coverage-area', [ServerManageController::class, 'assignAgentCoverageArea']);

        
        Route::get('offices', [AdminController::class, 'offices'])->name('offices');
        Route::get('add-office', [AdminController::class, 'add_offices'])->name('add_offices');
        Route::post('office-information/store', [AdminController::class, 'officeStore'])->name('officeinformation_form_store');
        Route::get('view-office/{id}', [AdminController::class, 'view_offices'])->name('view_offices');
        Route::post('update-office/{id}', [AdminController::class, 'update_offices'])->name('update_offices');
        Route::get('filter-offices', [AdminController::class, 'filterOffices']);
        Route::post('update-office-status/{id}', [AdminController::class, 'update_office_status'])->name('update_office_status');
        Route::post('update-office-hours/{id}', [AdminController::class, 'updateOfficeHours'])->name('updateOfficeHours');


        Route::get('filter-accounts', [UserController::class, 'filterAccounts']);
        Route::post('open-credit-status-change', [UserController::class, 'openCreditStatusChange'])->name('openCreditStatusChange');

        Route::get('approve-user-credit/{id}', [UserController::class, 'approve_users'])->name('approve_users');
        Route::get('reject-user-credit/{id}', [UserController::class, 'reject_users'])->name('reject_users');

        Route::get('charge-job/{id}/{amount}', [OrderController::class, 'chargeJob'])->name('chargeJob');


        Route::get('get-order-files-from-id/{id}', [OrderController::class, 'getOrderFile'])->name('getOrderFile');
        Route::get('get-order-files/{id}', [OrderController::class, 'getStorageFile'])->name('getStorageFile');
        Route::get('get-s3-files/{name}', [OrderController::class, 'getS3File'])->name('getS3File');
        
        Route::get('order-details-view/{jobId}/{id}', [OrderDetailsController::class, 'index'])->name('orderDetailsView');
        Route::get('subpoena-order-details-view/{jobId}/{id}', [OrderDetailsController::class, 'subpoena_index'])->name('subpoenaOrderDetailsView');

        Route::post('updated/serve/information', [OrderDetailsController::class, 'update_serve_information']);
        Route::post('updated/subpoena/serve/information', [OrderDetailsController::class, 'update_subpoena_serve_information']);
        
        Route::get('order-details-e-recording-view/{id}', [OrderDetailsController::class, 'eRecordingView'])->name('orderDetailsERecordingView');
        
        Route::post('order-details-e-recording-change-status', [OrderDetailsController::class, 'eRecordingChangeStatus'])->name('orderDetailsERecordingChangeStatus');
        //for csv import
        Route::get('/vendor-fees-export/{jobId}/{id}', [OrderDetailsController::class, 'vendorFeesExport'])->name('vendor.csv.export');



        Route::get('customer-add-quickbook-callback', [QuickbookController::class, 'authenticateQuickBooks'])->name('customer_add_quickbook_callback');
        Route::get('add-quickbook-customer', [QuickbookController::class, 'connectQuickBooks'])->name('addCustomer');
        Route::post('order-support-email', [OrderController::class, 'orderSupportEmail'])->name('orderSupportEmail');
        Route::get('send-email/{id}', [OrderController::class, 'sendEmail'])->name('sendEmail');

        Route::post('/upload-to-s3', [DocumentController::class, 'uploadToS3']);

        Route::post('/reupload-rejected-recording', [PageManageController::class, 'reuploadRejectedRecording']);
        
        Route::Post('/auto_generate_sig', [PageManageController::class, 'auto_generate_sig'])->name('auto_generate_sig');
    
        Route::get('/vendor-report', [VendorController::class, 'index']);
        Route::post('/vendor-report-process-servers', [VendorController::class, 'report_vendor']);
        Route::get('/vendor-report-view/{id}', [VendorController::class, 'report_view']);
        Route::get('/vendor-export-view/{id}', [VendorController::class, 'export_view']);

        Route::post('fetch-court-details', [OrderController::class, 'fetchCourtDetails']);

    });

//user form
Route::get('user-information', [UserInformationController::class, 'index'])->name('userinformation_form');
Route::get('register', [UserInformationController::class, 'register'])->name('userinformation_register');
Route::get('user-information-login', [UserInformationController::class, 'login'])->name('userinformation_login_form');
Route::post('user-information/store', [UserInformationController::class, 'store'])->name('userinformation_form_store');
Route::post('user-information/store_by_admin', [UserInformationController::class, 'store_by_admin'])->name('userinformation_form_store_by_admin');
Route::post('newsletter-submit', [UserInformationController::class, 'newsLetter'])->name('newsletter_submit');
Route::post('check-email', [UserInformationController::class, 'checkEmail']);
Route::post('check-billingemail', [UserInformationController::class, 'checkBillingEmail']);

Route::post('download_invoice', [QuickbookController::class, 'download_invoice'])->name('download_invoice');
Route::get('email-verify/{id}', [AdminController::class, 'verify']);
Route::get('forgot-password/{verifyCode?}', [PageManageController::class, 'forgot_Pass']);
Route::post('forgot-password-action', [PageManageController::class, 'forgot_Pass_action']);
Route::post('change-password-action', [PageManageController::class, 'pass_change_action']);
Route::get('download-ldmax-attatchment/{id}/{filename}', [OrderController::class, 'downloadLdmaxAttatchment'])->name('downloadLdmaxAttatchment');
Route::get('download-ldmax-attatchment/{id}', [OrderController::class, 'downloadLdmaxAttatchments3'])->name('downloadLdmaxAttatchments3');
Route::get('aws-temporary-url/{id}', [OrderController::class, 'awsTemporaryUrl'])->name('awsTemporaryUrl');
Route::get('aws-temporary-image-url/{name}', [OrderController::class, 'awsTemporaryImageUrl'])->name('awsTemporaryImageUrl');
Route::get('aws-temporary-image-data/{name}', [OrderController::class, 'awsTemporaryImageData'])->name('awsTemporaryImageData');

Route::get('download-invoice/{id}', [QuickbookController::class, 'downloadInvoice'])->name('downloadInvoice');
Route::get('/documents/{documentId}/download', [DocumentController::class, 'downloadDocument'])->name('downloadDocument');

Route::get('/get-s3-by-document-type/{filename}/{fileType}', [DocumentController::class, 'getS3DocumentByType'])->name('getS3DocumentByType');

// Cronjob
Route::get('fetch-new-closed-orders', [CronjobController::class, 'new_closed_orders'])->name('new_closed_orders');

// Bugsnag

Route::get('/bugsnag-test', function () {
    throw new \Exception('Test Bugsnag!');
});

Route::Get('get-county/{id}', [PageManageController::class, 'getCounty'])->name('getCounty');
Route::Get('get-city/{state_id}/{city_id}', [PageManageController::class, 'getCity'])->name('getCity');
Route::Get('get-counties-by-multiple-states', [PageManageController::class, 'getCountiesByMultipleStates'])->name('getCountiesByMultipleStates');
Route::Get('get-cities-by-multiple-counties', [PageManageController::class, 'getCitiesByMultipleCounties'])->name('getCitiesByMultipleCounties');
Route::Get('get_zipcode/{city_id}/{server_id}', [ServerManageController::class, 'getZipCode'])->name('getZipCode');
Route::Post('save-server-location', [ServerManageController::class, 'saveServerLocation'])->name('saveServerLocation');
Route::get('filter-zips', [PageManageController::class, 'filterZips']);
Route::post('filter-zips-by-multiple-data', [PageManageController::class, 'filterZipsByMultipleData']);

// US Location API
Route::get('/location/us/states', [LocationController::class, 'getStates']);
Route::get('/location/us/counties/{stateId}', [LocationController::class, 'getCountiesByState']);
Route::get('/location/us/cities/{countyId}', [LocationController::class, 'getCitiesByCounty']);
Route::get('/location/us/zip/{cityName}', [LocationController::class, 'getZipCodesByCity']);
