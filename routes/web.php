<?php

use App\Http\Middleware\Authcheck;
use App\Http\Controllers\retriveUserData;
use App\Http\Controllers\AccountViewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\taskcontroller;
use App\Http\Controllers\UserController;
use App\Http\Controllers\branchcontroller;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\InstituteController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\VisitorsController;
use App\Http\Controllers\agentcontroller;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\leadcontroller;
use App\Http\Controllers\applicationcontroller;
use App\Http\Controllers\application_checklistController;
use App\Http\Controllers\noApplicationController;
use App\Http\Controllers\clientViewcontroller;
use App\Http\Controllers\ProfileUpdate;
use App\Http\Controllers\visaController;
use App\Http\Controllers\visaTypesController;
use App\Http\Controllers\emailTemplateController;
use App\Http\Controllers\downloadController;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\companyController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\SubagentController;
use App\Http\Controllers\accountscontroller;
use App\Http\Controllers\VisaAccountController;
use App\Http\Controllers\ConvertToInvoiceController;
use App\Http\Controllers\PdfController;

use App\Http\Controllers\PaymentEditDelController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::group(['middleware' => ['Authcheck']], function () {
    Route::get('/home', [HomeController::class, 'index']);
    Route::post('/all/loadActivity',[HomeController::class, 'load']);
    Route::post('/add/event',[HomeController::class, 'addEvent']);
    Route::get('/event/{start}/{stop}',[HomeController::class, 'fetchEvent']);
    // Route::get('/MyVisa', [HomeController::class, 'Myvisa']);
    //for downloading files
    Route::get('download/{filename}', [downloadController::class, 'index']);
    //end for downloading files

    // for branch
    Route::get('/branch', [branchcontroller::class, 'index']);
    Route::get('/branchDelete/{id}', [branchcontroller::class, 'delete']);
    Route::get('/viewBranch/{id}', [branchcontroller::class, 'view']);
    Route::get('/editBranch/{id}', [branchcontroller::class, 'edit']);
    Route::put('/editBranch', [branchcontroller::class, 'update']);
    Route::post('/branch', [branchcontroller::class, 'add']);
    // end for branch

    //for task
    Route::get('/task', [taskcontroller::class, 'index']);
    Route::post('/task', [taskcontroller::class, 'add']);
    Route::get('/filtertask/{sort}/{priority}/{assign}/{status}', [taskcontroller::class, 'filter']);
    Route::get('/cancelTask/{id}', [taskcontroller::class, 'cancel']);
    Route::get('/completeTask/{id}', [taskcontroller::class, 'complete']);
    Route::get('/viewTask/{id}', [taskcontroller::class, 'view']);
    Route::put('/task/edit',[taskcontroller::class, 'update']);
    //end for task
    //for users

    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'DeleteUser']);
    Route::post('/users', [UserController::class, 'addUserData']);
    Route::get('/editUsers/{id}', [UserController::class, 'edit']);
    Route::put('/editUsers', [UserController::class, 'update']);
    Route::put('/users/updatePassword', [UserController::class, 'updatePassword']);
    Route::put('/users/updateSignature', [UserController::class, 'updateSignature']);
    Route::get('/usersAdd', [UserController::class, 'AddModal']);
    Route::get('/PurchaseExtra', [UserController::class, 'ExtraModal']);
    Route::Put('/PurchaseExtra', [UserController::class, 'ExtraUsers']);

    //end for users
    //for category
    Route::get('/category', [categoryController::class, 'index']);
    Route::post('/category', [categoryController::class, 'add']);
    Route::get('/categoryDelete/{id}', [categoryController::class, 'delete']);
    Route::get('/editCategory/{id}', [categoryController::class, 'edit']);
    //end for category
    //for Lead
    Route::get('/lead', [leadcontroller::class, 'index']);
    Route::post('/lead', [leadcontroller::class, 'add']);
    Route::put('/assignUser', [leadcontroller::class, 'assignuser']);
    Route::get('/editLead/{id}', [leadcontroller::class, 'edit']);
    Route::put('/updateleads', [leadcontroller::class, 'update']);
    Route::get('/clientConvert/{id}', [leadcontroller::class, 'clientconvert']);
    Route::get('/clientClosed/{id}', [leadcontroller::class, 'clientClosed']);
    Route::get('/clientDelete/{id}', [leadcontroller::class, 'clientDelete']);
    Route::get('/editclient/{id}', [leadcontroller::class, 'editclient']);
    Route::get('/addlead', [leadcontroller::class, 'addleadmodal']);
    Route::put('/updateLead', [leadcontroller::class, 'updateLead']);
    Route::get('/reopenLead/{id}', [leadcontroller::class, 'reopenLead']);
    Route::get('/clientActive/{id}/{status}', [leadcontroller::class, 'activeClient']);
    Route::put('/followup', [leadcontroller::class, 'followup']);
    Route::get('/leadReport/{type}/{range}', [leadcontroller::class, 'leadReport']);
    Route::get('/leadReportStatus/{range}/{branch}/{marketing}/{added}/{stage}/{category}/{assigned}', [leadcontroller::class, 'leadReportStatus']);
    //For advanced Search
    Route::post('/lead/advanceSearch', [leadcontroller::class, 'advancedSearch']);
    Route::get('/lead/advanceSearch', [leadcontroller::class, 'clickAdvanced']);
    Route::get('/lead/tracker', [leadcontroller::class, 'clickTracker']);
    Route::get('/lead/report', [leadcontroller::class, 'clickReport']);
    Route::get('/lead/add', [leadcontroller::class, 'clickAdd']);
    Route::put('lead/multiple/stage',[leadcontroller::class, 'stagemultiple']);
    Route::put('lead/multiple/assign',[leadcontroller::class, 'usermultiple']);
    Route::put('lead/multiple/branch',[leadcontroller::class, 'branchmultiple']);


    //end for advanced search
    //end for Lead
    //for agent
    Route::get('/agent', [agentcontroller::class, 'index']);
    Route::get('/agent/Dashboard', [agentcontroller::class, 'dashboard']);
    Route::post('/agent', [agentcontroller::class, 'add']);
    Route::get('/agentDelete/{id}', [agentcontroller::class, 'delete']);
    Route::get('/editAgent/{id}', [agentcontroller::class, 'edit']);
    Route::put('/updateAgent', [agentcontroller::class, 'update']);
    Route::post('/agentAccount', [agentcontroller::class, 'addaccounts']);
    Route::post('/agent/loadActivity',[agentcontroller::class,'load']);
    //end for agent

    //for client view
    Route::get('/clientView/{id}', [clientViewcontroller::class, 'index']);
    Route::post('/client/loadActivity',[clientViewcontroller::class, 'load']);
    //end for client view

    //for visatypes
    Route::get('/visa/types', [visaTypesController::class, 'index']);
    Route::post('/visa/types', [visaTypesController::class, 'add']);
    Route::get('/visa/types/{id}', [visaTypesController::class, 'edit']);
    Route::put('/updateVisaTypes', [visaTypesController::class, 'update']);
    Route::get('deletevisatype/{id}', [visaTypesController::class, 'delete']);
    Route::post('/visa/types/upload',[visaTypesController::class, 'upload']);
    //end for visatypes
    //for visa manager
    Route::get('/visa', [visaController::class, 'index']);
    Route::get('/visa/myvisa', [visaController::class, 'home']);
    Route::get('/visa/add', [visaController::class, 'AddVisa']);
    Route::get('/visa/Tracker', [visaController::class, 'Tracker']);
    Route::get('/visa/Report/Show', [visaController::class, 'visaReport']);
    Route::get('/visa/AdvancedSearch', [visaController::class, 'visaAdvanceSearch']);
    Route::get('/visa/edit/{id}', [visaController::class, 'edit']);
    Route::get('/visa/editmail/{id}', [visaController::class, 'editmail']);
    Route::post('/visa', [visaController::class, 'add']);
    Route::put('/visa/assignuser', [visaController::class, 'assignuser']);
    Route::get('/visa/withdraw/{id}', [visaController::class, 'withdraw']);
    Route::get('/visa/drafted/{id}', [visaController::class, 'drafted']);
    Route::get('/visa/ready/{id}', [visaController::class, 'ready']);
    Route::put('/visa/applied', [visaController::class, 'applied']);
    Route::put('/visa/opened', [visaController::class, 'opened']);
    Route::put('/visa/granted', [visaController::class, 'granted']);
    Route::put('/visa/rejected', [visaController::class, 'rejected']);
    Route::post('/visa/advanced',[visaController::class, 'advanced']);
    Route::post('/visa/loadActivity',[visaController::class, 'load']);
    Route::get('/visa/report/{type}/{range}', [visaController::class, 'report']);
    Route::get('/visa/report/status/{range}/{branch}/{added}/{stage}/{visatype}/{assigned}', [visaController::class, 'reportStatus']);


    //end for visa manager
    Route::get('/addContacts', [ContactsController::class, 'showModal']);
    // Route::get('/importContacts',[ContactsController::class,'showImportModal']);
    Route::get('/contact/search', [ContactsController::class, 'contactsearch']);

    //profile edit
    Route::get('/profile', [ProfileUpdate::class, 'index']);
    Route::post('/profilePersonal/{id}', [ProfileUpdate::class, 'storePersonalData']);
    Route::post('/profileAvatar/{id}', [ProfileUpdate::class, 'storeProfilePic']);
    Route::post('/profilePersonalInfo/{id}', [ProfileUpdate::class, 'storeProfileInfo']);
    Route::post('/profilePersonalEmergency/{id}', [ProfileUpdate::class, 'storeProfileEmergency']);
    Route::post('/profilePersonalBank/{id}', [ProfileUpdate::class, 'storeProfileBank']);
    Route::post('/profilePersonalFamily', [ProfileUpdate::class, 'storeProfileFamily']);
    Route::post('/profilePersonalEducation', [ProfileUpdate::class, 'storeProfileEducation']);
    Route::post('/profilePersonalExperience', [ProfileUpdate::class, 'storeProfileExperience']);
    Route::put('/changePassword', [ProfileUpdate::class, 'changePassword']);

    //profile end here
    //contacts
    Route::get('/contacts', [ContactsController::class, 'index']);
    Route::get('/client/search/{name}', [ContactsController::class, 'search']);
    Route::get('/contact/add', [ContactsController::class, 'Add']);
    Route::get('/contact/import', [ContactsController::class, 'importModal']);
    Route::post('/contacts', [ContactsController::class, 'addData']);
    Route::get('/visitors', [VisitorsController::class, 'index']);
    Route::post('/import', [UserController::class, 'import'])->name('import');

    //end for contacts
    //institudecontroller begins
    Route::get('/institutes', [InstituteController::class, 'index']);
      Route::get('/institutes/add', [InstituteController::class, 'add']);
    Route::get('/institutes/delete/{id}', [InstituteController::class, 'delete']);
    Route::post('/institutes', [InstituteController::class, 'storeData']);
    Route::put('/institutes/update', [InstituteController::class, 'update']);
    //for Institute General Info
    Route::get('/generalInformation/{id}', [InstituteController::class, 'generalInformation']);
    Route::get('/generalInformation/{id}/fetch', [InstituteController::class, 'fetchDocument']);
    Route::post('/generalInformation/upload', [InstituteController::class, 'upload']);
    Route::get('/fetchInstitues/{id}', [InstituteController::class, 'fetchData']);
    Route::get('/generalInformation/editContactPerson/{id}', [InstituteController::class, 'editContact']);
    Route::post('/addContactPerson', [InstituteController::class, 'storeContactPerson']);
    Route::post('/updateContactPerson', [InstituteController::class, 'updateContactPerson']);
    Route::get('/deleteContactPerson/{id}', [InstituteController::class, 'deleteContactPerson']);
    Route::post('/addCourses', [InstituteController::class, 'storeCourses']);
    Route::get('generalInformation/editCourse/{id}', [InstituteController::class, 'editCourse']);
    Route::post('/updateCourse', [InstituteController::class, 'updateCourse']);
    Route::get('/deleteCourse/{id}', [InstituteController::class, 'deleteCourse']);
    Route::post('/addIntakes', [InstituteController::class, 'storeIntake']);
    Route::get('generalInformation/editIntake/{id}', [InstituteController::class, 'editIntake']);
    Route::post('/updateIntake', [InstituteController::class, 'updateIntake']);
    Route::get('/deleteIntake/{id}', [InstituteController::class, 'deleteIntake']);
    Route::post('/addRequirements', [InstituteController::class, 'storeRequirements']);
    Route::post('/add/location',[InstituteController::class, 'storeLocation']);
    Route::put('/update/location',[InstituteController::class, 'updateLocation']);
    Route::get('delete/location/{id}',[InstituteController::class,'deleteLocation']);
    Route::get('/edit/location/{id}',[InstituteController::class,'editLocation']);
    Route::get('/generalInformation/superAgent/delete/{id}',[InstituteController::class,'deleteAgent']);
    Route::post('/superAgent/add',[InstituteController::class,'addAgent']);
    //end for Institue general info
    //for Institute advanced search
    Route::get('/course/advanced',[InstituteController::class, 'advanced']);
    Route::post('/course/advanceSearch',[InstituteController::class, 'advancedSearch']);
    //end for Institute advanced search

     //for client view
    Route::get('/clientView/{id}', [clientViewcontroller::class, 'index']);
    Route::post('/clientViewAccountAddGenral/{id}/{userName}', [clientViewcontroller::class, 'addDataGeneral']);
    Route::post('/clientViewAccountAddQuotes/{id}/{userName}', [clientViewcontroller::class, 'addDataQuotes']);
    Route::post('/profilePersonalInfoClient/{id}', [clientViewcontroller::class, 'storeProfileInfo']);
    Route::post('/profilePersonalEmergencyClient/{id}', [clientViewcontroller::class, 'storeemergencyClient']);
    Route::post('/profilePersonalBankClient/{id}', [clientViewcontroller::class, 'storeProfileBankClient']);
    Route::post('/profilePersonalFamilyClient/{id}', [clientViewcontroller::class, 'storeProfileFamilyClient']);
    Route::post('/profilePersonalEducationClient/{id}', [clientViewcontroller::class, 'storeProfileEducationClient']);
    Route::post('/profilePersonalExperienceClient/{id}', [clientViewcontroller::class, 'storeProfileExperienceClient']);
    Route::post('/clientViewPaymentAddGeneral/{id}/{userName}', [clientViewcontroller::class, 'addPaymentDataGeneral']);
    Route::post('/clientViewPaymentAddGeneralPayOnly/{id}/{userName}', [clientViewcontroller::class, 'addPaymentDataGeneralPayOnly']);
    Route::post('/clientViewPaymentAdd', [clientViewcontroller::class, 'addPaymentData']);
    Route::post('/clientViewinstitutes', [clientViewcontroller::class, 'storeData']);
    Route::get('/descriptionHoverClient/{id}/{clientId}', [clientViewcontroller::class, 'descriptionHover']);
    Route::get('/getStageChangeQuote/{id}/{clientId}', [clientViewcontroller::class, 'stageChangeQuote']);
    Route::post('/changeStageQuotes/{clientId}', [clientViewcontroller::class, 'stageChangeQuotedatabase']);
    Route::get('/descriptionHoverClientGeneral/{id}/{clientId}', [clientViewcontroller::class, 'descriptionHoverGeneral']);
    Route::get('/assignInvoiceGeneralPayment/{clientId}', [clientViewcontroller::class, 'assignInvoiceGeneralPayment']);
    Route::get('/outstandingAmountChangeInvoice/{id}/{clientId}', [clientViewcontroller::class, 'outstandingAmountChangeInvoice']);
    Route::post('/changeStatusForPayment/{clientId}', [clientViewcontroller::class, 'changeStatusForPayment']);

    Route::get('/descriptionHoverClientGeneralStudent/{id}/{clientId}', [clientViewcontroller::class, 'descriptionHoverGeneralStudent']);
    Route::get('/outstandingAmountChangeInvoiceStudent/{id}/{clientId}', [clientViewcontroller::class, 'outstandingAmountChangeInvoiceStudent']);
    Route::get('/assignInvoiceGeneralPaymentStudent/{clientId}', [clientViewcontroller::class, 'assignInvoiceGeneralPaymentStudent']);
    Route::post('/clientViewPaymentAddGeneralStudent/{id}/{userName}', [clientViewcontroller::class, 'addPaymentDataGeneralStudent']);
    Route::post('/clientViewPaymentAddGeneralStudentPayOnly/{id}/{userName}', [clientViewcontroller::class, 'addPaymentDataGeneralStudentPayOnly']);
    Route::post('/changeStatusForPaymentStudent/{clientId}', [clientViewcontroller::class, 'changeStatusForPaymentStudent']);
    Route::post('/clientViewAccountAddGenralStudent/{id}/{userName}', [clientViewcontroller::class, 'addDataGeneralStudent']);

    //future invoice student
    Route::get('/descriptionHoverClientGeneralStudentFuture/{id}/{clientId}', [clientViewcontroller::class, 'descriptionHoverGeneralStudentFuture']);
    Route::post('/clientViewPaymentAddGeneralStudentFuture/{id}/{userName}', [clientViewcontroller::class, 'addPaymentDataGeneralStudentFuture']);
    Route::get('/outstandingAmountChangeInvoiceStudentFuture/{id}/{clientId}', [clientViewcontroller::class, 'outstandingAmountChangeInvoiceStudentFuture']);

    //college invoice account
    Route::get('/descriptionHoverClientGeneralStudentCollege/{id}/{clientId}', [clientViewcontroller::class, 'descriptionHoverGeneralStudentCollege']);
    Route::get('/outstandingAmountChangeInvoiceStudentCollege/{id}/{clientId}', [clientViewcontroller::class, 'outstandingAmountChangeInvoiceStudentCollege']);
    Route::get('/assignInvoiceGeneralPaymentStudentCollege/{clientId}', [clientViewcontroller::class, 'assignInvoiceGeneralPaymentStudentCollege']);
    Route::post('/clientViewPaymentAddGeneralStudentCollege/{id}/{userName}', [clientViewcontroller::class, 'addPaymentDataGeneralStudentCollege']);
    Route::post('/clientViewPaymentAddGeneralStudentCollegePayOnly/{id}/{userName}', [clientViewcontroller::class, 'addPaymentDataGeneralStudentCollegePayOnly']);
    Route::post('/changeStatusForPaymentStudentCollege/{clientId}', [clientViewcontroller::class, 'changeStatusForPaymentStudentCollege']);
    Route::post('/clientViewAccountAddGenralStudentCollege/{id}/{userName}', [clientViewcontroller::class, 'addDataGeneralStudentCollege']);

    //College future invoice student
    Route::get('/descriptionHoverClientGeneralStudentFutureCollege/{id}/{clientId}', [clientViewcontroller::class, 'descriptionHoverGeneralStudentFutureCollege']);
    Route::post('/clientViewPaymentAddGeneralStudentFutureCollege/{id}/{userName}', [clientViewcontroller::class, 'addPaymentDataGeneralStudentFutureCollege']);
    Route::get('/outstandingAmountChangeInvoiceStudentFutureCollege/{id}/{clientId}', [clientViewcontroller::class, 'outstandingAmountChangeInvoiceStudentFutureCollege']);


    // future invoice General
    Route::post('/clientViewPaymentAddGeneralFuture/{id}/{userName}', [clientViewcontroller::class, 'addPaymentDataGeneralFuture']);
    Route::get('/outstandingAmountChangeInvoiceFuture/{id}/{clientId}', [clientViewcontroller::class, 'outstandingAmountChangeInvoiceFuture']);
    Route::get('/descriptionHoverClientGeneralFuture/{id}/{clientId}', [clientViewcontroller::class, 'descriptionHoverGeneralFuture']);

    // Route::post('/clientProfile/{id}', [clientViewcontroller::class, 'storeProfilePicClient']);
    // Agent invoice and payment
    Route::get('/descriptionHoverClientGeneralStudentCollegeAg/{id}/{clientId}', [SubagentController::class, 'descriptionHoverGeneralStudentCollege']);
    Route::get('/outstandingAmountChangeInvoiceStudentCollegeAg/{id}/{clientId}', [SubagentController::class, 'outstandingAmountChangeInvoiceStudentCollege']);
    Route::get('/assignInvoiceGeneralPaymentStudentCollegeAg/{clientId}', [SubagentController::class, 'assignInvoiceGeneralPaymentStudentCollege']);
    Route::post('/clientViewPaymentAddGeneralStudentCollegeAg/{id}/{userName}', [SubagentController::class, 'addPaymentDataGeneralStudentCollege']);
    Route::post('/clientViewPaymentAddGeneralStudentCollegeAgPayOnly/{id}/{userName}', [SubagentController::class, 'addPaymentDataGeneralStudentCollegePayOnly']);
    Route::post('/changeStatusForPaymentStudentCollegeAg/{clientId}', [SubagentController::class, 'changeStatusForPaymentStudentCollege']);
    Route::post('/clientViewAccountAddGenralStudentCollegeAg/{id}/{userName}', [SubagentController::class, 'addDataGeneralStudentCollege']);

    //Agent future invoice
    Route::get('/descriptionHoverClientGeneralStudentFutureCollegeAg/{id}/{clientId}', [SubagentController::class, 'descriptionHoverGeneralStudentFutureCollege']);
    Route::post('/clientViewPaymentAddGeneralStudentFutureCollegeAg/{id}/{userName}', [SubagentController::class, 'addPaymentDataGeneralStudentFutureCollege']);
    Route::get('/outstandingAmountChangeInvoiceStudentFutureCollegeAg/{id}/{clientId}', [SubagentController::class, 'outstandingAmountChangeInvoiceStudentFutureCollege']);

    //end for client view
    // ClientView Invoice Actions
    Route::get('/clientViewInvoices/{id}/{clientId}', [AccountViewController::class, 'generalInformationInvoice']);
    Route::get('/clientViewPayment/{id}/{clientId}', [AccountViewController::class, 'generalInformationPayment']);

    // ClientView Invoice Actions Agent
    Route::get('/clientViewInvoicesAgn/{id}/{clientId}', [AccountViewController::class, 'generalInformationInvoiceAgn']);
    Route::get('/clientViewPaymentAgn/{id}/{clientId}', [AccountViewController::class, 'generalInformationPaymentAgn']);

    // ClientView Invoice Actions ends here

    // client invoice Payment
    Route::post('/invclientViewPaymentAgn/{id}/{userName}', [AccountViewController::class, 'addPaymentInvoiceAgn']);

    // client invoice Payment
    Route::post('/invclientViewPayment/{id}/{userName}', [AccountViewController::class, 'addPaymentInvoice']);

    // client view invoice for Students
    Route::get('/clientViewInvoicesSt/{id}/{clientId}', [AccountViewController::class, 'generalInformationInvoiceSt']);
    Route::get('/clientViewPaymentSt/{id}/{clientId}', [AccountViewController::class, 'generalInformationPaymentSt']);
    Route::post('/invclientViewPaymentSt/{id}/{userName}', [AccountViewController::class, 'addPaymentInvoiceSt']);

     // client view invoice for College
     Route::get('/clientViewInvoicesStCol/{id}/{clientId}', [AccountViewController::class, 'generalInformationInvoiceStCol']);
     Route::get('/clientViewPaymentStCol/{id}/{clientId}', [AccountViewController::class, 'generalInformationPaymentStCol']);
     Route::post('/invclientViewPaymentStCol/{id}/{userName}', [AccountViewController::class, 'addPaymentInvoiceStCol']);

    // for accounts
      Route::get('/accounts/collage',[accountscontroller::class, 'collageInvoice']);
      Route::post('/accounts/collage/advanced',[accountscontroller::class, 'collageAdvanced']);
      Route::get('/accounts/visa', [accountscontroller::class, 'visaInvoice']);
      Route::post('/accounts/visa/advanced', [accountscontroller::class, 'visaAdvanced']);
      Route::get('/accounts/general',[accountscontroller::class, 'generalInvoice']);
      Route::post('/accounts/general/advanced',[accountscontroller::class, 'generalAdvanced']);
      Route::get('/accounts/sub-agent',[accountscontroller::class, 'subAgentInvoice']);
      Route::post('/accounts/sub-agent/advanced',[accountscontroller::class, 'subAgentAdvance']);
      Route::get('/accounts/student',[accountscontroller::class, 'studentInvoice']);
      Route::post('/accounts/student/advanced',[accountscontroller::class, 'studentAdvanced']);
      Route::get('/accounts/general',[accountscontroller::class, 'generalInvoice']);
      Route::post('/accounts/general/advanced',[accountscontroller::class, 'generalAdvanced']);
      Route::get('/accounts/payment',[accountscontroller::class, 'payment']);
      Route::post('/accounts/payment/advanced',[accountscontroller::class, 'paymentAdvanced']);
          Route::get('/accounts/overview', [accountscontroller::class, 'accountOverview']);
    Route::post('/accounts/overview', [accountscontroller::class, 'overViewSearch']);


    //for EMail Templates
    Route::get('/email/templates', [emailTemplateController::class, 'index']);
    Route::get('/email/templates/delete/{id}', [emailTemplateController::class, 'delete']);
    Route::post('/email/templates', [emailTemplateController::class, 'add']);
    Route::get('/email/editTemplate/{id}', [emailTemplateController::class, 'edit']);
    Route::put('/email/templates/edit', [emailTemplateController::class, 'update']);
    //end for email templates
    //for email
    Route::get('/email/sendMail', [MailController::class, 'index']);
    Route::get('/email', [MailController::class, 'main']);
    Route::get('/email/viewEmail/{id}', [MailController::class, 'view']);
    Route::Post('/email/sendMail', [MailController::class, 'sendMail']);
    //end for email
    //for application
    Route::get('/application', [applicationcontroller::class, 'index']);
    Route::get('/fetchInstitue/{id}', [applicationcontroller::class, 'fetchInstitue']);
    Route::post('/application', [applicationcontroller::class, 'add']);
    Route::put('/Updateapplication', [applicationcontroller::class, 'update']);
    Route::put('/assignUserApp', [applicationcontroller::class, 'assignUser']);
    Route::get('/editApplication/{id}', [applicationcontroller::class, 'edit']);
    Route::get('/applicationClosed/{id}', [applicationcontroller::class, 'convertclosed']);
    Route::get('/application/applied/{id}', [applicationcontroller::class, 'convertNew']);
    Route::get('/application/offerprocessing/{id}', [applicationcontroller::class, 'convertoffer']);
    Route::get('/application/offerissued/{id}', [applicationcontroller::class, 'convertofferissued']);
    Route::get('/application/COE/{id}', [applicationcontroller::class, 'convertcoe']);
    Route::get('/application/COEIssued/{id}', [applicationcontroller::class, 'convertcoeissued']);
    Route::get('/application/Enrolled/{id}', [applicationcontroller::class, 'convertenrolled']);
    Route::get('/application/completed/{id}', [applicationcontroller::class, 'convertcompleted']);
    Route::get('/application/add', [applicationcontroller::class, 'openadd']);
    Route::get('/application/tracker', [applicationcontroller::class, 'opentracker']);
    Route::get('/application/report', [applicationcontroller::class, 'openreport']);
    Route::get('/application/advancedSearch', [applicationcontroller::class, 'openadvanced']);
    Route::post('/application/advanced',[applicationcontroller::class, 'advanceSearch']);
    Route::post('/application/report',[applicationcontroller::class,'report']);
    Route::post('/application/loadActivity',[applicationcontroller::class,'load']);

    //end for application
    //for application checklist
    Route::get('/checklist', [application_checklistController::class, 'index']);
    Route::post('/checklist', [application_checklistController::class, 'add']);
    Route::get('/editchecklist/{id}', [application_checklistController::class, 'edit']);
    Route::post('/editchecklist', [application_checklistController::class, 'update']);
    Route::get('/checklistDelete/{id}', [application_checklistController::class, 'delete']);
    //End  for application checklist
    //for no application clients
    Route::get('/noapplication', [noApplicationController::class, 'index']);
    //end for no application clients
     //for registering agency
   Route::get('/Agency/register',[Authcontroller::class, 'index']);
   Route::post('/Agency/register',[Authcontroller::class, 'Add']);

   Route::get('/Agency/login',[Authcontroller::class, 'AgencyLogin']);
   Route::post('/Agency/login',[Authcontroller::class, 'AgencyCheck']);

   //end for registering agency
   //for settings
   Route::get('/settings/profile',[companyController::class,'profile']);
   Route::put('/settings/profile',[companyController::class,'profileUpdate']);
   Route::get('/settings/subscription',[companyController::class,'subscription']);
   Route::post('/settings/subscription',[companyController::class,'subscriptionUpdate']);
   Route::post('/settings/sendMail',[companyController::class,'sendMailsetting']);
   Route::get('/settings/sendMail',[companyController::class,'sendmail']);
   Route::get('/settings/bank',[companyController::class,'bank']);
   Route::get('/bankDetails',[companyController::class,'bankDetails']);
   Route::put('/settings/bank',[companyController::class,'bankUpdate']);
   //end for settings
  // for print invoice for general
    Route::get('/printInvoice/{id}/{invId}', [PrintController::class, 'index']);
    //print from table for general
    Route::get('/printInvoiceFromTable/{id}/{invId}', [PrintController::class, 'printInvGen']);
     // for print invoice for Student
     Route::get('/printInvoiceSt/{id}/{invId}', [PrintController::class, 'indexSt']);
     //print from table for Student
     Route::get('/printInvoiceFromTableSt/{id}/{invId}', [PrintController::class, 'printInvGenSt']);
    // for print invoice for College
    Route::get('/printInvoiceStCol/{id}/{invId}', [PrintController::class, 'indexStCol']);
    //print from table for College
    Route::get('/printInvoiceFromTableStCol/{id}/{invId}', [PrintController::class, 'printInvGenStCol']);

    Route::get('/printInvoiceAgn/{id}/{invId}', [PrintController::class, 'indexAgn']);
    //print from table for general
    Route::get('/printInvoiceFromTableAgn/{id}/{invId}', [PrintController::class, 'printInvGenAgn']);

    //pdf converter and controller
    Route::get('generalInvoicePdf/{id}/{invId}', [PdfController::class, 'index']);

    // visa account
    Route::get('/descriptionHoverClientGeneralStudentVis/{id}/{clientId}', [VisaAccountController::class, 'descriptionHoverGeneralStudent']);
    Route::get('/outstandingAmountChangeInvoiceStudentVis/{id}/{clientId}', [VisaAccountController::class, 'outstandingAmountChangeInvoiceStudent']);
    Route::get('/assignInvoiceGeneralPaymentStudentVis/{clientId}', [VisaAccountController::class, 'assignInvoiceGeneralPaymentStudent']);
    Route::post('/clientViewPaymentAddGeneralStudentVis/{id}/{userName}', [VisaAccountController::class, 'addPaymentDataGeneralStudent']);
    Route::post('/clientViewPaymentAddGeneralStudentVisPayOnly/{id}/{userName}', [VisaAccountController::class, 'addPaymentDataGeneralStudentPayOnly']);
    Route::post('/changeStatusForPaymentStudentVis/{clientId}', [VisaAccountController::class, 'changeStatusForPaymentStudent']);
    Route::post('/clientViewAccountAddGenralStudentVis/{id}/{userName}', [VisaAccountController::class, 'addDataGeneralStudent']);

    //future invoice visa
    Route::get('/descriptionHoverClientGeneralStudentFutureVis/{id}/{clientId}', [VisaAccountController::class, 'descriptionHoverGeneralStudentFuture']);
    Route::post('/clientViewPaymentAddGeneralStudentFutureVis/{id}/{userName}', [VisaAccountController::class, 'addPaymentDataGeneralStudentFuture']);
    Route::get('/outstandingAmountChangeInvoiceStudentFutureVis/{id}/{clientId}', [VisaAccountController::class, 'outstandingAmountChangeInvoiceStudentFuture']);

     // ClientView Invoice Actions Visa
     Route::get('/clientViewInvoicesVis/{id}/{clientId}', [AccountViewController::class, 'generalInformationInvoiceVisa']);
     Route::get('/clientViewPaymentVis/{id}/{clientId}', [AccountViewController::class, 'generalInformationPaymentVisa']);

     // ClientView Invoice Actions ends here

     // client invoice Payment
     Route::post('/invclientViewPaymentVis/{id}/{userName}', [AccountViewController::class, 'addPaymentInvoiceVisa']);

    //  ConvertToInvoiceGeneral
    Route::get('/convertInvoiceFromQuote/{id}/{clientId}', [ConvertToInvoiceController::class, 'addFromQuoteGeneral']);
    // delete selected quote
    Route::get('/clientDeleteQuote/{id}/{clientId}', [AccountViewController::class, 'clientDeleteQuote']);

    // edit and delete general invoices
    Route::get('/editinvoicesGeneral/{id}/{clientId}', [ConvertToInvoiceController::class, 'editInvoiceGenerals']);
    Route::get('/clientDeleteGeneral/{id}/{clientId}', [AccountViewController::class, 'clientDeleteGeneral']);

    // edit and delete student invoice
    Route::get('/editinvoicesGeneralSt/{id}/{clientId}', [ConvertToInvoiceController::class, 'editInvoiceGeneralsSt']);
    Route::get('/clientDeleteGeneralSt/{id}/{clientId}', [AccountViewController::class, 'clientDeleteGeneralSt']);
    // edit and delete Visa invoice
    Route::get('/editinvoicesGeneralStVisa/{id}/{clientId}', [ConvertToInvoiceController::class, 'editInvoiceGeneralsStVisa']);
    Route::get('/clientDeleteGeneralStVisa/{id}/{clientId}', [AccountViewController::class, 'clientDeleteGeneralStVisa']);
    // edit and delete College invoice
    Route::get('/editinvoicesGeneralStVisaColl/{id}/{clientId}', [ConvertToInvoiceController::class, 'editInvoiceGeneralsStVisaColl']);
    Route::get('/clientDeleteGeneralStVisaColl/{id}/{clientId}', [AccountViewController::class, 'clientDeleteGeneralStVisaColl']);
    // edit and delete Agent invoice
    Route::get('/editinvoicesGeneralStVisaCollAg/{id}/{clientId}', [ConvertToInvoiceController::class, 'editInvoiceGeneralsStVisaCollAg']);
    Route::get('/clientDeleteGeneralStVisaCollAg/{id}/{clientId}', [AccountViewController::class, 'clientDeleteGeneralStVisaCollAg']);

    //    print quote
    Route::get('/printInvoiceFromTableQuote/{id}/{invId}', [PrintController::class, 'printInvGenQuote']);

    // General Payment Edit Delete & view Starts here
    Route::get('/editPayGen/{id}/{clientId}', [PaymentEditDelController::class, 'editPayGen']);
    Route::get('/deletePayGeneral/{id}/{clientId}', [PaymentEditDelController::class, 'deletePayGeneral']);
    Route::get('/printPayGeneral/{id}/{invId}', [PaymentEditDelController::class, 'printPayGeneral']);

    // Student Payment Edit Delete & view Starts here
    Route::get('/editPayGenSt/{id}/{clientId}', [PaymentEditDelController::class, 'editPayGenSt']);
    Route::get('/deletePayGeneralSt/{id}/{clientId}', [PaymentEditDelController::class, 'deletePayGeneralSt']);
    Route::get('/printPayGeneralSt/{id}/{invId}', [PaymentEditDelController::class, 'printPayGeneralSt']);

    // College Payment Edit Delete & view Starts here
    Route::get('/editPayGenStCol/{id}/{clientId}', [PaymentEditDelController::class, 'editPayGenStCol']);
    Route::get('/deletePayGeneralStCol/{id}/{clientId}', [PaymentEditDelController::class, 'deletePayGeneralStCol']);
    Route::get('/printPayGeneralStCol/{id}/{invId}', [PaymentEditDelController::class, 'printPayGeneralStCol']);
    // Agent Payment Edit Delete & view Starts here
    Route::get('/editPayGenStColAg/{id}/{clientId}', [PaymentEditDelController::class, 'editPayGenStColAg']);
    Route::get('/deletePayGeneralStColAg/{id}/{clientId}', [PaymentEditDelController::class, 'deletePayGeneralStColAg']);
    Route::get('/printPayGeneralStColAg/{id}/{invId}', [PaymentEditDelController::class, 'printPayGeneralStColAg']);
    // Visa Payment Edit Delete & view Starts here
    Route::get('/editPayGenStColAgVis/{id}/{clientId}', [PaymentEditDelController::class, 'editPayGenStColAgVis']);
    Route::get('/deletePayGeneralStColAgVis/{id}/{clientId}', [PaymentEditDelController::class, 'deletePayGeneralStColAgVis']);
    Route::get('/printPayGeneralStColAgVis/{id}/{invId}', [PaymentEditDelController::class, 'printPayGeneralStColAgVis']);

});
 //for registering agency
 Route::get('/Agency/register',[Authcontroller::class, 'index']);
Route::post('/Agency/register',[Authcontroller::class, 'Add']);

Route::get('/Agency/login',[Authcontroller::class, 'AgencyLogin']);
Route::post('/Agency/login',[Authcontroller::class, 'AgencyCheck']);
// Route::get('/agencyactivation/{id},',[Authcontroller::class, 'resend']);
Route::get('/verifyToken/{token}/{id}',[Authcontroller::class, 'verify']);
Route::post('/Agency/{id}/login',[Authcontroller::class, 'check']);
Route::get('/Agency/{id}/login',[Authcontroller::class, 'login']);
Route::get('/Logout',[Authcontroller::class,'logout']);
Route::get('/Agency/Activation/{id}',[Authcontroller::class, 'resend']);
Route::get('/Agency/{id}/Forgot',[Authcontroller::class, 'forgotView']);
Route::post('/Agency/{id}/Forgot',[Authcontroller::class, 'forgot']);

// Route::post('/users',[retriveUserData::class,'store']);//image controller post

Route::prefix('/prospects')->middleware('Authcheck')->name('admin.prospects.')->group(base_path('routes/web/Prospect.php'));




