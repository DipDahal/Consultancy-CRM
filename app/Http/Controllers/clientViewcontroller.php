<?php

namespace App\Http\Controllers;

use App\Models\agency;
use App\Models\agentInvoice;
use App\Models\agentPayment;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Bankinfo;
use App\Models\Emergency;
use App\Models\Institute;
use App\Models\Personals;
use App\Models\Familyinfo;
use App\Models\application;
use App\Models\collegeInvoice;
use App\Models\collegePayment;
use Illuminate\Http\Request;
use App\Models\Educationinfo;
use App\Models\Personal_info;
use App\Models\Experienceinfo;
use App\Models\lead;
use App\Models\Quote;
use App\Models\studentInvoice;
use App\Models\studentPayment;
use App\Models\visaInvoice;
use App\Models\visaPayment;
use App\Models\visa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Auth;
use App\Models\activityLog;
use App\Models\task;
use function PHPUnit\Framework\isEmpty;

class clientViewcontroller extends Controller
{
    public function index($id)
    {
        try {
              //for recent activities
            $recent = activityLog::where('clientId','=',$id)->where('agencyId', '=', session('agency'))->limit(5)->orderBy('id','Desc')->get();
            //for header
            $aap = application::select('application.*','institutes.name')->join('institutes','application.instuteId','=','institutes.id')->where('application.agencyId', '=', session('agency'))->get();
            $aapss = application::select('application.*','institutes.name')->join('institutes','application.instuteId','=','institutes.id')->where('application.agencyId', '=', session('agency'))->get();
            $aapsss = application::select('application.*','institutes.name')->join('institutes','application.instuteId','=','institutes.id')->where('application.agencyId', '=', session('agency'))->get();
            $AuthUser = User::where('userName', '=', session('LoggedIn'))->first();
            $Agency = agency::find(session('agency'));
            // for task
            $task = task::where('taggedClient','=',$id)->where('agencyId','=',session('agency'))->get();
            //for visa
            $visaClient = visa::select('visa.*','visatypes.class','visatypes.type')->join('visatypes','visa.visaType','=','visatypes.id')->where('visa.clientId','=',$id)->where('visa.agencyId',session('agency'))->get();
            $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
            $Agency = agency::find(session('agency'));
            $paymentClient = Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->orderBy('updated_at', 'DESC')->get()->unique('id');
            $invoiceClient = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
            $users = User::all()->toArray();
            $institute = Institute::all()->toArray();
            $applicationClient = application::select('application.*','institutes.name','lead.branch')->join('lead','application.clientId','=','lead.id')->join('institutes','application.instuteId','=','institutes.id')->where('application.clientId','=',$id)->where('application.agencyId','=',session('agency'))->get();
            $quotes = Quote::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
            $invoiceGeneral = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->whereDate('invoiceDate', '<=', Carbon::now())->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
            $personal = Personals::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->get();
            $personalInfo = Personal_info::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->first();
            $emergency = Emergency::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->first();
            $panno = Bankinfo::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->first();
            $additionalfamily = Familyinfo::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->orderBy('updated_at', 'DESC')->get();
            $profileEducation = Educationinfo::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->orderBy('updated_at', 'DESC')->get();
            $profileExperience = Experienceinfo::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->orderBy('updated_at', 'DESC')->get();
            $leadPersonalData = lead::where('agencyId', '=', session('agency'))->where('Addedby', '=', session('LoggedIn'))->where('id', '=', $id)->first();
            $invoiceForPayment = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');

            // Student account info
            $invoiceGeneralStudent = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->whereDate('invoiceDate', '<=', Carbon::now())->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
            $paymentClientStudent = studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->orderBy('updated_at', 'DESC')->get()->unique('id');
            $invoiceClientFuture = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->whereDate('invoiceDate', '>', Carbon::now())->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');

            // Visa account info
            $invoiceGeneralVisa = visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->whereDate('invoiceDate', '<=', Carbon::now())->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
            $paymentClientVisa = visaPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->orderBy('updated_at', 'DESC')->get()->unique('id');
            $invoiceClientVisa = visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->whereDate('invoiceDate', '>', Carbon::now())->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');

            //college account Info
            $invoiceGeneralStudentCollege = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->whereDate('invoiceDate', '<=', Carbon::now())->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
            $paymentClientStudentCollege = collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->orderBy('updated_at', 'DESC')->get()->unique('id');
            $invoiceClientFutureCollege = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->whereDate('invoiceDate', '>', Carbon::now())->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');

            $invoiceClientInvoiceFuture = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->whereDate('invoiceDate', '>', Carbon::now())->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');


            // for amount calculation
            $retriveInvoiceAmount = Invoice::select('Amount', 'GST', 'outstandingAmount')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get();
            $retrivePaymentAmount = Payment::select('paymentAmount')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get();
            $totalAmount = floatval(0);
            $totalPayment = floatval(0);
            $remamount = floatval(0);
            if ($retriveInvoiceAmount != '' || $retriveInvoiceAmount != null || isset($retriveInvoiceAmount)) {
                foreach ($retriveInvoiceAmount as $retamount) {
                    $amount = floatval($retamount->Amount);
                    $gst = floatval($retamount->GST);
                    $total = $amount + $gst;
                    $totalAmount += $total;
                }
            }

            if ($retrivePaymentAmount != '' || $retrivePaymentAmount != null || isset($retrivePaymentAmount)) {
                foreach ($retrivePaymentAmount as $payamount) {
                    $pay = floatval($payamount->paymentAmount);
                    $totalPayment += $pay;
                }
            }
            $remamount = $totalAmount - $totalPayment;
            $totalAmount = number_format((float)$totalAmount, 2, '.', '');
            $totalPayment = number_format((float)$totalPayment, 2, '.', '');
            $remamount = number_format((float)$remamount, 2, '.', '');


            // Student Invoice amount calculation
            $retriveInvoiceAmountStudent = studentInvoice::select('Amount', 'gstTotal', 'outstandingAmount')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get();
            $retriveInvoiceAmountStudentUnique = studentInvoice::select('invoiceId', 'gstTotal')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get()->unique('invoiceId');
            $retrivePaymentAmountStudent = studentPayment::select('paymentAmount')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get();
            $totalAmountStudent = floatval(0);
            $totalPaymentStudent = floatval(0);
            $remamountStudent = floatval(0);
            $gstAmountUnique = floatval(0);
            $totalAmountStudentUniqueGst = floatval(0);
            if ($retriveInvoiceAmountStudent != '' || $retriveInvoiceAmountStudent != null || isset($retriveInvoiceAmountStudent)) {
                foreach ($retriveInvoiceAmountStudentUnique as $retamountStudentUnique) {
                    $gstAmountUnique = floatval($retamountStudentUnique->gstTotal);
                    $totalAmountStudentUniqueGst += $gstAmountUnique;
                }
                foreach ($retriveInvoiceAmountStudent as $retamountStudent) {
                    $amountStudent = floatval($retamountStudent->Amount);
                    $totalStudent = $amountStudent;
                    $totalAmountStudent += $totalStudent;
                }
            }
            $totalAmountStudent -= $totalAmountStudentUniqueGst;

            if ($retrivePaymentAmountStudent != '' || $retrivePaymentAmountStudent != null || isset($retrivePaymentAmountStudent)) {
                foreach ($retrivePaymentAmountStudent as $payamountStudent) {
                    $payStudent = floatval($payamountStudent->paymentAmount);
                    $totalPaymentStudent += $payStudent;
                }
            }
            $remamountStudent = $totalAmountStudent - $totalPaymentStudent;
            $totalAmountStudent = number_format((float)$totalAmountStudent, 2, '.', '');
            $totalPaymentStudent = number_format((float)$totalPaymentStudent, 2, '.', '');
            $remamountStudent = number_format((float)$remamountStudent, 2, '.', '');

            // College Invoice Calculation
            $retriveInvoiceAmountCollege = collegeInvoice::select('totalWithGST', 'totalGST', 'outstandingAmount')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get();
            $retrivePaymentAmountCollege = collegePayment::select('paymentAmount')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get();
            $totalAmountCollege = floatval(0);
            $totalPaymentCollege = floatval(0);
            $remamountCollege = floatval(0);
            if ($retriveInvoiceAmountCollege != '' || $retriveInvoiceAmountCollege != null || isset($retriveInvoiceAmountCollege)) {
                foreach ($retriveInvoiceAmountCollege as $retamountCollege) {
                    $amountCollege = floatval($retamountCollege->totalWithGST);
                    // $gstCollege = floatval($retamountCollege->totalGST);
                    $totalCollege = $amountCollege;
                    $totalAmountCollege += $totalCollege;
                }
            }

            if ($retrivePaymentAmountCollege != '' || $retrivePaymentAmountCollege != null || isset($retrivePaymentAmountCollege)) {
                foreach ($retrivePaymentAmountCollege as $payamountCollege) {
                    $payCollege = floatval($payamountCollege->paymentAmount);
                    $totalPaymentCollege += $payCollege;
                }
            }
            $remamountCollege = $totalAmountCollege - $totalPaymentCollege;
            $totalAmountCollege = number_format((float)$totalAmountCollege, 2, '.', '');
            $totalPaymentCollege = number_format((float)$totalPaymentCollege, 2, '.', '');
            $remamountCollege = number_format((float)$remamountCollege, 2, '.', '');

            // Sub Agent Invoice
            $invoiceGeneralStudentCollegeAg = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->whereDate('invoiceDate', '<=', Carbon::now())->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
            $paymentClientStudentCollegeAg = agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->orderBy('updated_at', 'DESC')->get()->unique('id');
            $invoiceClientFutureCollegeAg = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->whereDate('invoiceDate', '>', Carbon::now())->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');

            // Sub Agent Invoice Calculation

            $retriveInvoiceAmountCollegeAg = agentInvoice::select('commissionAmount', 'commissionGST', 'outstandingAmount')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get();
            $retrivePaymentAmountCollegeAg = agentPayment::select('paymentAmount')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get();
            $totalAmountCollegeAg = floatval(0);
            $totalPaymentCollegeAg = floatval(0);
            $remamountCollegeAg = floatval(0);
            if ($retriveInvoiceAmountCollegeAg != '' || $retriveInvoiceAmountCollegeAg != null || isset($retriveInvoiceAmountCollegeAg)) {
                foreach ($retriveInvoiceAmountCollegeAg as $retamountCollegeAg) {
                    $amountCollegeAg = floatval($retamountCollegeAg->commissionAmount);
                    $gstCollegeAg = floatval($retamountCollegeAg->commissionGST);
                    $totalCollegeAg = $amountCollegeAg + $gstCollegeAg;
                    $totalAmountCollegeAg += $totalCollegeAg;
                }
            }

            if ($retrivePaymentAmountCollegeAg != '' || $retrivePaymentAmountCollegeAg != null || isset($retrivePaymentAmountCollegeAg)) {
                foreach ($retrivePaymentAmountCollegeAg as $payamountCollegeAg) {
                    $payCollegeAg = floatval($payamountCollegeAg->paymentAmount);
                    $totalPaymentCollegeAg += $payCollegeAg;
                }
            }
            $remamountCollegeAg = $totalAmountCollegeAg - $totalPaymentCollegeAg;
            $totalAmountCollegeAg = number_format((float)$totalAmountCollegeAg, 2, '.', '');
            $totalPaymentCollegeAg = number_format((float)$totalPaymentCollegeAg, 2, '.', '');
            $remamountCollegeAg = number_format((float)$remamountCollegeAg, 2, '.', '');

            // for amount calculation Visa Account
            $retriveInvoiceAmountVis = visaInvoice::select('Amount', 'GST', 'outstandingAmount')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get();
            $retrivePaymentAmountVis = visaPayment::select('paymentAmount')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->get();
            $totalAmountVis = floatval(0);
            $totalPaymentVis = floatval(0);
            $remamountVis = floatval(0);
            if ($retriveInvoiceAmountVis != '' || $retriveInvoiceAmountVis != null || isset($retriveInvoiceAmountVis)) {
                foreach ($retriveInvoiceAmountVis as $retamountVis) {
                    $amountVis = floatval($retamountVis->Amount);
                    $gstVis = floatval($retamountVis->GST);
                    $totalVis = $amountVis + $gstVis;
                    $totalAmountVis += $totalVis;
                }
            }

            if ($retrivePaymentAmountVis != '' || $retrivePaymentAmountVis != null || isset($retrivePaymentAmountVis)) {
                foreach ($retrivePaymentAmountVis as $payamountVis) {
                    $payVis = floatval($payamountVis->paymentAmount);
                    $totalPaymentVis += $payVis;
                }
            }
            $remamountVis = $totalAmountVis - $totalPaymentVis;
            $totalAmountVis = number_format((float)$totalAmountVis, 2, '.', '');
            $totalPaymentVis = number_format((float)$totalPaymentVis, 2, '.', '');
            $remamountVis = number_format((float)$remamountVis, 2, '.', '');


            return view('clientView', [
              'visaClient'=>$visaClient,
                'userId'=>$id,
                'task'=>$task,
                'recent'=>$recent,
                'invoiceClient' => $invoiceClient,
                'paymentClient' => $paymentClient,
                'applicationClient' => $applicationClient,
                'profile' => $personal,
                'quotes' => $quotes,
                'invoiceGeneral' => $invoiceGeneral,
                'profileInfo' => $personalInfo,
                'emergency' => $emergency,
                'panno' => $panno,
                'additionalfamily' => $additionalfamily,
                'profileEducation' => $profileEducation,
                'profileExperience' => $profileExperience,
                'users' => $users,
                'AuthUser' => $AuthUser[0],
                'Agency' => $Agency,
                'institutes' => $institute,
                'clientId' => $id,
                'leadPersonalData' => $leadPersonalData,
                'totalInvoiceAmount' => $totalAmount,
                'totalPaymentAmount' => $totalPayment,
                'totalRemainingAmount' => $remamount,
                'totalInvoiceAmountStudent' => $totalAmountStudent,
                'invoiceClientFuture' => $invoiceClientFuture,
                'invoiceClientInvoiceFuture' => $invoiceClientInvoiceFuture,
                'totalPaymentAmountStudent' => $totalPaymentStudent,
                'totalRemainingAmountStudent' => $remamountStudent,
                'invoiceGeneralStudent' => $invoiceGeneralStudent,
                'paymentClientStudent' => $paymentClientStudent,
                'totalAmountCollege' => $totalAmountCollege,
                'totalPaymentCollege' => $totalPaymentCollege,
                'remamountCollege' => $remamountCollege,
                'invoiceGeneralStudentCollege' => $invoiceGeneralStudentCollege,
                'paymentClientStudentCollege' => $paymentClientStudentCollege,
                'invoiceClientFutureCollege' => $invoiceClientFutureCollege,
                'totalAmountCollegeAg' => $totalAmountCollegeAg,
                'totalPaymentCollegeAg' => $totalPaymentCollegeAg,
                'remamountCollegeAg' => $remamountCollegeAg,
                'invoiceGeneralStudentCollegeAg' => $invoiceGeneralStudentCollegeAg,
                'paymentClientStudentCollegeAg' => $paymentClientStudentCollegeAg,
                'invoiceClientFutureCollegeAg' => $invoiceClientFutureCollegeAg,
                'invoiceGeneralVisa' => $invoiceGeneralVisa,
                'paymentClientVisa' => $paymentClientVisa,
                'invoiceClientVisaFuture' => $invoiceClientVisa,
                'totalInvoiceAmountVis' => $totalAmountVis,
                'totalPaymentAmountVis' => $totalPaymentVis,
                'totalRemainingAmountVis' => $remamountVis,
                 'aap' => $aap,
                 'aapss' => $aapss,
                 'payOption' => $aapsss,
                 'payOptionView' => $aapsss,
                 'payOptionViewNew' => $aapsss,
                 'payOptionViewSt' => $aapsss,
                 'payOptionViewCol' => $aapsss,
                 'payOptionViewAg' => $aapsss,
                 'payOptionViewVis' => $aapsss,
                 'payOptionViewa' => $aapsss,
                 'payOptionViewb' => $aapsss,

            ]);
        } catch (\Throwable $th) {
            return back()->with('status', 'Complete Course and application Id First');
        }
    }
    public function storeProfileInfo(Request $req, $id)
    {
        try {
            $user = Personal_info::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->first();
            $user->userName = $req->input('profileUsernameInfo');
            $user->passportNo = $req->input('profilePassportInfo');
            $user->passportExpire = $req->input('passportExpiry');
            $user->nationality = $req->input('nationality');
            $user->religion = $req->input('religion');
            $user->maritalStatus = $req->input('maritalStatus');
            $user->empOfSpouse = $req->input('occupation');
            $user->noOfChildren = $req->input('children');
            $user->save();
            $leadSave = lead::where('agencyId', '=', session('agency'))->where('Addedby', '=', session('LoggedIn'))->where('id', '=', $id)->first();
            $leadSave->passportNo = $req->input('profilePassportInfo');
            $leadSave->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeemergencyClient(Request $req, $id)
    {
        try {
            $user = Emergency::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->first();
            $user->userName = $req->input('profileUsernameEmergencyP');
            $user->emergencyPrimaryName = $req->input('profileNameEmergencyP');
            $user->emergencyPrimaryRel = $req->input('profileRelationEmergencyP');
            $user->emergencyPrimaryPhone1 = $req->input('phoneNumberPrimary1');
            $user->emergencyPrimaryPhone2 = $req->input('phoneNumberPrimary2');
            $user->emergencySecName = $req->input('profileNameEmergencyS');
            $user->emergencySecRel = $req->input('profileRelationEmergencyS');
            $user->emergencySecPhone1 = $req->input('emergencyPhoneSec');
            $user->emergencySecPhone2 = $req->input('emergencyPhoneSec2');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeProfileBankClient(Request $req, $id)
    {
        try {
            $user = Bankinfo::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->first();
            $user->userName = $req->input('profileUsernameBank');
            $user->bankName = $req->input('profileNameBank');
            $user->bankAcc = $req->input('accountNoBranch');
            $user->bankBranch = $req->input('branchBank');
            $user->bankPan = $req->input('PANNoBranch');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeProfileFamilyClient(Request $req, $id)
    {
        try {
            $user = new Familyinfo();
            $saveId = session('agency');
            $clId = $id;
            $user->agencyId = $saveId;
            $user->clientId = $clId;
            $user->userName = session('LoggedIn');
            $user->familyName = $req->input('profilefamilyName');
            $user->familyRelation = $req->input('profileFamilyRelation');
            $user->familyDOB = $req->input('dateOfBirthFamily');
            $user->familyPhone = $req->input('phoneFamily');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeProfileEducationClient(Request $req, $id)
    {
        try {
            $user = new Educationinfo();
            $saveId = session('agency');
            $clId = $id;
            $user->agencyId = $saveId;
            $user->clientId = $clId;
            $user->userName = session('LoggedIn');
            $user->eduUnivName = $req->input('profileUniversity');
            $user->eduDegree = $req->input('profileEduDegree');
            $user->eduDegreeName = $req->input('profileEduStream');
            $user->eduYearFrom = $req->input('eduYearFrom');
            $user->eduYearTo = $req->input('eduYearTo');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeProfileExperienceClient(Request $req, $id)
    {
        try {
            $user = new Experienceinfo();
            $saveId = session('agency');
            $clId = $id;
            $user->agencyId = $saveId;
            $user->clientId = $clId;
            $user->userName = session('LoggedIn');
            $user->expOrgName = $req->input('profileOrganization');
            $user->expOrgPosition = $req->input('profilePosition');
            $user->expJoinDate = $req->input('expYearFrom');
            $user->expFinishDate = $req->input('expYearTo');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function addData(Request $req, $id)
    {
        try {
            $clientId = $id;
            $invoiceDate = $req->invoiceDateQuotes;
            $invoiceDesc = $req->invoicedescriptionQuotes;
            $invoiceDueDate = $req->invoiceDueDateQuotes;
            $invoiceAmount = $req->amountQuotes;
            $invoiceGST =  $req->gst_valQuotes;
            $invoiceSubTotal = $req->sub_totalQuotes;
            $invoiceGstTotal = $req->tax_amountQuotes;
            $invoiceFinalTotal = $req->total_amountQuotes;
            for ($i = 0; $i < count($invoiceDesc); $i++) {
                $invoice = [
                    'clientId' => $clientId,
                    'invoiceDate' => $invoiceDate,
                    'dueDate' => $invoiceDueDate,
                    'description' => $invoiceDesc[$i],
                    'Amount' => $invoiceAmount[$i],
                    'GST' => $invoiceGST[$i],
                    'subTotal' => $invoiceSubTotal,
                    'gstTotal' => $invoiceGstTotal,
                    'finalTotal' => $invoiceFinalTotal
                ];

                DB::table('invoices')->insert($invoice);
            }
            return back()->with('status', 'Invoice Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Invoice cannot be saved, Please try again');
        }
    }
    public function addDataQuotes(Request $req, $id, $userName)
    {
        try {
            $inv = DB::table('quotes')->max('invoiceId');
            $maxId = intval($inv);
            $saveId = session("agency");

            $invoiceIdHidden = $req->invoiceQuoteHidden;
            if ($invoiceIdHidden != '') {
                $invoiceId = $req->invoiceQuoteHidden;
            } else {
                $invoiceId = $maxId + 1;
            }
            $invoiceDate = $req->invoiceDateQuotes;
            $notesQuotes = $req->notesQuotes;
            $invoiceDesc = $req->invoicedescriptionQuotes;
            $invoiceDueDate = $req->invoiceDueDateQuotes;
            $invoiceAmount = $req->amountQuotes;
            $invoiceGST =  $req->gst_valQuotes;
            $invoiceSubTotal = $req->sub_totalQuotes;
            $invoiceGstTotal = $req->tax_amountQuotes;
            $invoiceFinalTotal = $req->total_amountQuotes;
            for ($i = 0; $i < count($invoiceDesc); $i++) {
                $invoice = [
                    'sno' => $i,
                    'agencyId' => $saveId,
                    'invoiceId' => $invoiceId,
                    'userName' => $userName,
                    'clientId' => $id,
                    'notes' => $notesQuotes,
                    'invoiceDate' => $invoiceDate,
                    'dueDate' => $invoiceDueDate,
                    'description' => $invoiceDesc[$i],
                    'Amount' => $invoiceAmount[$i],
                    'GST' => $invoiceGST[$i],
                    'subTotal' => $invoiceSubTotal,
                    'gstTotal' => $invoiceGstTotal,
                    'finalTotal' => $invoiceFinalTotal
                ];
                if ($invoiceIdHidden != '') {
                    $row = DB::table('quotes')->where('invoiceId', $invoiceIdHidden)->where('sno', $i)->update($invoice);
                    if ($row == '' || $row == null) {
                        DB::table('quotes')->insert($invoice);
                    }
                } else {
                    DB::table('quotes')->insert($invoice);
                }
            }
            $data = Quote::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $invoiceIdHidden)->count();
            $viewCount = count($invoiceDesc);
            if ($data > $viewCount) {
                $delCnt = $data - $viewCount;
                for ($j = $viewCount; $j <= $data; $j++) {
                    DB::table('quotes')->where('invoiceId', $invoiceIdHidden)->where('sno', $j)->delete();
                }
            }
            // $row = DB::table('quotes')->where('invoiceId', $invoiceIdHidden);
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'quotes'])->with('message', 'Quotes Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Quotes cannot be saved, Please try again');
        }
    }
    public function addDataGeneral(Request $req, $id, $userName)
    {
        try {
            $saveId = session("agency");
            $inv = DB::table('invoices')->max('invoiceId');
            $maxId = intval($inv);

            $invoiceIdHidden = $req->invoiceGeneralHidden;
            $QuoteIdHidden = $req->quoteIdData;
            if ($invoiceIdHidden != '') {
                $invoiceId = $req->invoiceGeneralHidden;
            } else {
                $invoiceId = $maxId + 1;
            }
            $invoiceDate = $req->invoiceDateGeneral;
            $invoiceDesc = $req->invoicedescriptionGeneral;
            $invoiceDueDate = $req->invoiceDueDateGeneral;
            $invoiceAmount = $req->amountGeneral;
            $applicationId = $req->invoiceApplicationGener;
            $invoiceGST =  $req->gst_valGeneral;
            $invoiceSubTotal = $req->sub_totalGeneral;
            $invoiceGstTotal = $req->tax_amountGeneral;
            $invoiceFinalTotal = $req->total_amountGeneral;
            for ($i = 0; $i < count($invoiceDesc); $i++) {
                $invoice = [
                    'sno' => $i,
                    'agencyId' => $saveId,
                    'invoiceId' => $invoiceId,
                    'applications' => $applicationId,
                    'applicationId' => $applicationId,
                    'userName' => $userName,
                    'clientId' => $id,
                    'invoiceDate' => $invoiceDate,
                    'dueDate' => $invoiceDueDate,
                    'description' => $invoiceDesc[$i],
                    'Amount' => $invoiceAmount[$i],
                    'GST' => $invoiceGST[$i],
                    'subTotal' => $invoiceSubTotal,
                    'gstTotal' => $invoiceGstTotal,
                    'finalTotal' => $invoiceFinalTotal,
                    'outstandingAmount' => $invoiceFinalTotal
                ];
                if ($invoiceIdHidden != '') {
                    $row = DB::table('invoices')->where('invoiceId', $invoiceIdHidden)->where('sno', $i)->update($invoice);
                    if ($row == '' || $row == null) {
                        DB::table('invoices')->insert($invoice);
                    }
                } else {
                    DB::table('invoices')->insert($invoice);
                }
            }
            $data = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $invoiceIdHidden)->count();
            $viewCount = count($invoiceDesc);
            if ($data > $viewCount) {
                $delCnt = $data - $viewCount;
                for ($j = $viewCount; $j <= $data; $j++) {
                    DB::table('invoices')->where('invoiceId', $invoiceIdHidden)->where('sno', $j)->delete();
                }
            }
            if ($QuoteIdHidden != '') {
                DB::table('quotes')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', $QuoteIdHidden)->update(['stage' => 'Invoiced']);
            }
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'Invoice Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Invoice cannot be saved, Please try again');
        }
    }
    public function addPaymentData(Request $req)
    {
        try {

            $payment = new Payment();
            $payment->paymentDate = $req->paymentDate;
            $payment->paymentAmount = $req->paymentAmount;
            $payment->paymentMethod = $req->paymentMethod;
            $payment->paymentType = $req->paymentType;
            $payment->paymentDescription = $req->paymentDescription;
            $payment->save();
            return redirect()->with('status', 'Payment done Successfully')->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'Payment Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }
    public function addPaymentDataGeneral(Request $req, $id, $userName)
    {
        try {
            $out_amount = $req->outstandingAmountForUpdate;
            $inv_Id = $req->invoiceIdForPayment;
            $rem_amount = $req->remainingAmount;
            $rem = (int)$rem_amount;
            if ($rem > 0) {
                $outstand = 'Outstanding';
                $rem_amount = $req->remainingAmount;
            } else {
                $outstand = 'Paid';
                $rem_amount = 0;
            }
            if (trim($out_amount) == 'Nothing') {
            } else {
                Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $inv_Id)->where('clientId', '=', $id)->update(['outstandingAmount' =>  $rem_amount, 'status' =>  $outstand]);
                $saveId = session("agency");
                $payment = new Payment();
                $payment->agencyId = $saveId;
                $payment->userName = $userName;
                $payment->clientId = $id;
                $payment->invoiceId = $inv_Id;
                $payment->applicationId = $req->payGenApp;
                $payment->paymentDate = $req->paymentDateGeneral;
                $payment->paymentAmount = $req->paymentAmountGeneral;
                $payment->paymentMethod = $req->paymentMethodGeneral;
                $payment->paymentType = $req->paymentTypeGeneral;
                $payment->paymentDescription = $req->paymentDescriptionGeneral;
                $payment->save();
            }

            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'Payment Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }

    public function addPaymentDataGeneralPayOnly(Request $req, $id, $userName)
    {
        try {
            $inv_Id = $req->invoiceIdForPaymentPO;
            $invoiceOrNot = $req->paymentInvoiceIdPO;
            $idd = $req->iddPO;

            $saveId = session("agency");
            if ($invoiceOrNot != 'Uninvoiced') {
                return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'Payment is Invoiced, Cannot Be edited.');
            }
            $invoice = [
                'agencyId' => $saveId,
                'userName' => $userName,
                'clientId' => $id,
                'invoiceId' => $inv_Id,
                'applicationId' => $req->payGenAppPayOnly,
                'paymentDate' => $req->paymentDateGeneralPO,
                'paymentAmount' => $req->paymentAmountGeneralPO,
                'paymentMethod' => $req->paymentMethodGeneralPO,
                'paymentType' => $req->paymentTypeGeneralPO,
                'paymentDescription' => $req->paymentDescriptionGeneralPO
            ];
            $row = DB::table('payments')->where('id', $idd)->update($invoice);
            if ($row == '' || $row == null) {
                DB::table('payments')->insert($invoice);
                return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'Payment Added Successfully.');
            }
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'Payment Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }
    // for future
    public function addPaymentDataGeneralFuture(Request $req, $id, $userName)
    {
        try {
            $out_amount = $req->outstandingAmountForUpdateFuture;
            $inv_Id = $req->invoiceIdForPaymentFuture;
            $rem_amount = $req->remainingAmountFuture;
            $rem = (int)$rem_amount;
            if ($rem > 0) {
                $outstand = 'Outstanding';
                $rem_amount = $req->remainingAmountFuture;
            } else {
                $outstand = 'Paid';
                $rem_amount = 0;
            }
            if (trim($out_amount) == 'Nothing') {
            } else {
                Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $inv_Id)->where('clientId', '=', $id)->update(['outstandingAmount' =>  $rem_amount, 'status' =>  $outstand]);
                $saveId = session("agency");
                $payment = new Payment();
                $payment->agencyId = $saveId;
                $payment->userName = $userName;
                $payment->clientId = $id;
                $payment->invoiceId = $inv_Id;
                $payment->paymentDate = $req->paymentDateGeneralFuture;
                $payment->applicationId = $req->payGenAppFut;
                $payment->paymentAmount = $req->paymentAmountGeneralFuture;
                $payment->paymentMethod = $req->paymentMethodGeneralFuture;
                $payment->paymentType = $req->paymentTypeGeneralFuture;
                $payment->paymentDescription = $req->paymentDescriptionGeneralFuture;
                $payment->save();
            }

            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'Payment Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }
    public function outstandingAmountChangeInvoiceFuture($id, $clientId)
    {
        $quote = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'outstandingAmountChangeFuture' => $quote,
        ]);
    }
    public function descriptionHoverGeneralFuture($id, $clientId)
    {
        $General = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['dataFuture'] = $General;
        echo json_encode($userData);
        exit;
    }
    function storeData(Request $req)
    {
        try {
            $institute = new Institute();
            $institute->name = $req->name;
            $institute->shortName = $req->shortName;
            $institute->email = $req->email;
            $institute->website = $req->website;
            $institute->phoneNumber = $req->phoneNumber;
            $institute->invoiceTo = $req->invoiceTo;
            $institute->assessmentLevel = $req->assessmentLevel;
            $institute->street = $req->street;
            $institute->district = $req->district;
            $institute->state = $req->state;
            $institute->postCode = $req->postCode;
            $institute->country = $req->country;
            $institute->save();
            return back()->with('status', 'Institute Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Institute cannot be saved, Please try again');
        }
    }
    public function storeProfilePicClient(Request $req, $id)
    {
        //ready to upload but not fuctional
        try {
            $inv = DB::table('users')->max('id');
            $maxId = intval($inv);
            $userId = $maxId + 1;
            $user = User::find($id);
            if (empty($req->file('avatar'))) {
                return back()->with('status', 'same Profile Loaded');
            } else {
                $originalImage = $req->file('avatar');
                $thumbnailImage = Image::make($originalImage);
                $thumbnailPath = public_path() . '/thumbnail/';
                $originalPath = public_path() . '/images/';
                $saveTime = time() + $userId;
                $thumbnailImage->save($originalPath . $saveTime . $originalImage->getClientOriginalName());
                $thumbnailImage->resize(150, 150);
                $thumbnailImage->save($thumbnailPath . $saveTime . $originalImage->getClientOriginalName());

                $user->avatar = $saveTime . $originalImage->getClientOriginalName();
            }
            $user->save();
            return back()->with('status', 'Image Uploaded Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Your Image format is invalid!! Try again']);
        }
    }
    public function descriptionHover($id, $clientId)
    {
        $quote = Quote::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['data'] = $quote;
        echo json_encode($userData);
        exit;
    }
    public function stageChangeQuote($id, $clientId)
    {
        $quote = Quote::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'stageChange' => $quote,
        ]);
    }
    public function stageChangeQuotedatabase(Request $req, $clientId)
    {
        try {
            $id = $req->invoiceIdQuote;
            $stages = $req->stages;
            Quote::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['stage' =>  $stages]);
            // $user->save();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'quotes'])->with('message', 'Stage Changes Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Error Occur!! Try again']);
        }
    }
    public function descriptionHoverGeneral($id, $clientId)
    {
        $General = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['data'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function outstandingAmountChangeInvoice($id, $clientId)
    {
        $quote = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'outstandingAmountChange' => $quote,
        ]);
    }
    public function assignInvoiceGeneralPayment($clientId)
    {
        $General = Invoice::select('invoiceId', 'outstandingAmount')->where('outstandingAmount', '>', 0)->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $clientId)->distinct()->get();
        $assignStatus['statusdata'] = $General;
        echo json_encode($assignStatus);
        exit;
    }
    public function assignInvoiceGeneralPaymentUpdate(Request $req, $clientId)
    {
        try {
            $id = $req->invoiceIdQuote;
            $stages = $req->stages;
            Quote::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['stage' =>  $stages]);
            // $user->save();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'Stages Changes Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Error Occur!! Try again']);
        }
    }
    public function changeStatusForPayment(Request $req, $clientId)
    {
        try {
            $id = $req->invoiceIdForStatusInput;
            $paymentId = $req->idPayment;
            $payId = $req->payAmtGen;
            if ($payId != "") {
                $aaam = floatval($payId);
            } else {
                $aaam = floatval(0);
            }
            Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $paymentId)->where('clientId', '=', $clientId)->update(['invoiceId' =>  $id]);
            $amountCal = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get()->unique('invoiceId');
            $payAmount = $aaam;
            $remamount = floatval(0);
            if ($amountCal != '' || $amountCal != null || isset($amountCal)) {
                foreach ($amountCal as $retamount) {
                    $totalAmount = floatval($retamount->finalTotal);
                    $outAmount = floatval($retamount->outstandingAmount);
                }
                $remamount = $outAmount - $payAmount;
            }
            if ($remamount > 0) {
                Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  $remamount, 'status' => 'Outstanding']);
            } else {
                Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  $remamount, 'status' => 'Paid']);
            }

            //
            // $user->save();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'Invoice Changes Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Error Occur!! Try again']);
        }
    }


    //StudentAccount
    public function descriptionHoverGeneralStudent($id, $clientId)
    {
        $General = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['dataStudent'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function outstandingAmountChangeInvoiceStudent($id, $clientId)
    {
        $quote = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'outstandingAmountChangeStudent' => $quote,
        ]);
    }
    public function assignInvoiceGeneralPaymentStudent($clientId)
    {
        $General = studentInvoice::select('invoiceId', 'outstandingAmount')->where('outstandingAmount', '>', 0)->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $clientId)->distinct()->get();
        $assignStatus['statusdataStudent'] = $General;
        echo json_encode($assignStatus);
        exit;
    }
    public function addPaymentDataGeneralStudent(Request $req, $id, $userName)
    {
        try {
            $out_amount = $req->outstandingAmountForUpdateStudent;
            $inv_Id = $req->invoiceIdForPaymentStudent;
            $rem_amount = $req->remainingAmountStudent;
            $rem = (int)$rem_amount;
            if ($rem > 0) {
                $outstand = 'Outstanding';
                $rem_amount = $req->remainingAmountStudent;
            } else {
                $outstand = 'Paid';
                $rem_amount = 0;
            }
            if (trim($out_amount) == 'Nothing') {
            } else {
                studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $inv_Id)->where('clientId', '=', $id)->update(['outstandingAmount' =>  $rem_amount, 'status' =>  $outstand]);
                $saveId = session("agency");
                $payment = new studentPayment();
                $payment->agencyId = $saveId;
                $payment->userName = $userName;
                $payment->clientId = $id;
                $payment->invoiceId = $inv_Id;
                $payment->applicationId = $req->payGenAppSt;
                $payment->paymentDate = $req->paymentDateGeneralStudent;
                $payment->paymentAmount = $req->paymentAmountGeneralStudent;
                $payment->paymentMethod = $req->paymentMethodGeneralStudent;
                $payment->paymentType = $req->paymentTypeGeneralStudent;
                $payment->paymentDescription = $req->paymentDescriptionGeneralStudent;
                $payment->save();
            }

            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'studentAccount'])->with('message', 'Payment Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }

    public function addPaymentDataGeneralStudentPayOnly(Request $req, $id, $userName)
    {
        try {
            $inv_Id = $req->invoiceIdForPaymentStudentPO;
            $invoiceOrNot = $req->paymentInvoiceIdPOSt;
            $idd = $req->iddPOSt;

            $saveId = session("agency");
            if ($invoiceOrNot != 'Uninvoiced') {
                return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'studentAccount'])->with('message', 'Payment is Invoiced, Cannot Be edited.');
            }
            $invoice = [
                'agencyId' => $saveId,
                'userName' => $userName,
                'clientId' => $id,
                'invoiceId' => $inv_Id,
                'applicationId' => $req->payGenAppPayOnlySt,
                'paymentDate' => $req->paymentDateGeneralStudentPO,
                'paymentAmount' => $req->paymentAmountGeneralStudentPO,
                'paymentMethod' => $req->paymentMethodGeneralStudentPO,
                'paymentType' => $req->paymentTypeGeneralStudentPO,
                'paymentDescription' => $req->paymentDescriptionGeneralStudentPO
            ];
            $row = DB::table('student_payments')->where('id', $idd)->update($invoice);
            if ($row == '' || $row == null) {
                DB::table('student_payments')->insert($invoice);
                return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'studentAccount'])->with('message', 'Payment Added Successfully.');
            }
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'studentAccount'])->with('message', 'Payment Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }
    public function changeStatusForPaymentStudent(Request $req, $clientId)
    {
        try {
            $id = $req->invoiceIdForStatusInputStudent;
            $paymentId = $req->idPaymentStudent;
            $payId = $req->payAmtGenStu;
            if ($payId != "") {
                $aaam = floatval($payId);
            } else {
                $aaam = floatval(0);
            }
            // studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  '0','status' => 'Paid']);
            studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $paymentId)->where('clientId', '=', $clientId)->update(['invoiceId' =>  $id]);
            // $user->save();
            $amountCal = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get()->unique('invoiceId');
            $payAmount = $aaam;
            $remamount = floatval(0);
            if ($amountCal != '' || $amountCal != null || isset($amountCal)) {
                foreach ($amountCal as $retamount) {
                    $totalAmount = floatval($retamount->finalTotal);
                    $outAmount = floatval($retamount->outstandingAmount);
                }
                $remamount = $outAmount - $payAmount;
            }
            if ($remamount > 0) {
                studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  $remamount, 'status' => 'Outstanding']);
            } else {
                studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  $remamount, 'status' => 'Paid']);
            }
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'studentAccount'])->with('message', 'Invoice Changes Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Error Occur!! Try again']);
        }
    }

    public function addDataGeneralStudent(Request $req, $id, $userName)
    {
        // try {
            $saveId = session("agency");
            $inv = DB::table('student_invoices')->max('invoiceId');
            $maxId = intval($inv);

            $QuoteIdHidden = $req->quoteIdDataSt;
            $invoiceIdHidden = $req->invoiceGeneralHiddenSt;
            if ($invoiceIdHidden != '') {
                $invoiceId = $req->invoiceGeneralHiddenSt;
            } else {
                $invoiceId = $maxId + 1;
            }
            $applicationId = $req->invoiceApplicationStud;
            $invoiceDate = $req->invoiceDateGeneralStudent;
            $invoiceDesc = $req->invoicedescriptionGeneralStudent;
            $invoiceDueDate = $req->invoiceDueDateGeneralStudent;
            $invoiceAmount = $req->amountGeneralStudent;
            // $invoiceGST =  $req->gst_valGeneralStudent;
            $invoiceSubTotal = $req->sub_totalGeneralStudent;
            $invoiceGstTotal = $req->tax_amountGeneralStudent;
            $invoiceFinalTotal = $req->total_amountGeneralStudent;
            for ($i = 0; $i < count($invoiceDesc); $i++) {
                $invoice = [
                    'sno' => $i,
                    'agencyId' => $saveId,
                    'invoiceId' => $invoiceId,
                    'userName' => $userName,
                    'clientId' => $id,
                    'applications' => $applicationId,
                    'applicationId' => $applicationId,
                    'invoiceDate' => $invoiceDate,
                    'dueDate' => $invoiceDueDate,
                    'description' => $invoiceDesc[$i],
                    'Amount' => $invoiceAmount[$i],
                    // 'GST' => $invoiceGST[$i],
                    'subTotal' => $invoiceSubTotal,
                    'gstTotal' => $invoiceGstTotal,
                    'finalTotal' => $invoiceFinalTotal,
                    'outstandingAmount' => $invoiceFinalTotal
                ];
                if ($invoiceIdHidden != '') {
                    $row = DB::table('student_invoices')->where('invoiceId', $invoiceIdHidden)->where('sno', $i)->update($invoice);
                    if ($row == '' || $row == null) {
                        DB::table('student_invoices')->insert($invoice);
                    }
                } else {
                    DB::table('student_invoices')->insert($invoice);
                }
            }
            $data = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $invoiceIdHidden)->count();
            $viewCount = count($invoiceDesc);
            if ($data > $viewCount) {
                $delCnt = $data - $viewCount;
                for ($j = $viewCount; $j <= $data; $j++) {
                    DB::table('student_invoices')->where('invoiceId', $invoiceIdHidden)->where('sno', $j)->delete();
                }
            }
            if ($QuoteIdHidden != '') {
                DB::table('quotes')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', $QuoteIdHidden)->update(['stage' => 'Invoiced']);
            }
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'studentAccount'])->with('message', 'Student Invoice Added Successfully.');
        // } catch (\Throwable $th) {
        //     return back()->with('status', 'Student Invoice cannot be saved, Please try again');
        // }
    }

    // for future
    public function outstandingAmountChangeInvoiceStudentFuture($id, $clientId)
    {
        $quote = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'outstandingAmountChangeStudentFuture' => $quote,
        ]);
    }
    public function descriptionHoverGeneralStudentFuture($id, $clientId)
    {
        $General = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['dataStudentFuture'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function addPaymentDataGeneralStudentFuture(Request $req, $id, $userName)
    {
        try {
            $out_amount = $req->outstandingAmountForUpdateStudentFuture;
            $inv_Id = $req->invoiceIdForPaymentStudentFuture;
            $rem_amount = $req->remainingAmountStudentFuture;
            $rem = (int)$rem_amount;
            if ($rem > 0) {
                $outstand = 'Outstanding';
                $rem_amount = $req->remainingAmountStudentFuture;
            } else {
                $outstand = 'Paid';
                $rem_amount = 0;
            }
            if (trim($out_amount) == 'Nothing') {
            } else {
                studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $inv_Id)->where('clientId', '=', $id)->update(['outstandingAmount' =>  $rem_amount, 'status' =>  $outstand]);
                $saveId = session("agency");
                $payment = new studentPayment();
                $payment->agencyId = $saveId;
                $payment->userName = $userName;
                $payment->clientId = $id;
                $payment->invoiceId = $inv_Id;
                $payment->applicationId = $req->payGenAppFutSt;
                $payment->paymentDate = $req->paymentDateGeneralStudentFuture;
                $payment->paymentAmount = $req->paymentAmountGeneralStudentFuture;
                $payment->paymentMethod = $req->paymentMethodGeneralStudentFuture;
                $payment->paymentType = $req->paymentTypeGeneralStudentFuture;
                $payment->paymentDescription = $req->paymentDescriptionGeneralStudentFuture;
                $payment->save();
            }

            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'studentAccount'])->with('message', 'Payment Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }

    //College Invoice Controller
    public function descriptionHoverGeneralStudentCollege($id, $clientId)
    {
        $General = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['dataStudentCollege'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function outstandingAmountChangeInvoiceStudentCollege($id, $clientId)
    {
        $quote = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'outstandingAmountChangeStudentCollege' => $quote,
        ]);
    }
    public function assignInvoiceGeneralPaymentStudentCollege($clientId)
    {
        $General = collegeInvoice::select('invoiceId', 'outstandingAmount')->where('outstandingAmount', '>', 0)->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $clientId)->distinct()->get();
        $assignStatus['statusdataStudentCollege'] = $General;
        echo json_encode($assignStatus);
        exit;
    }
    public function addPaymentDataGeneralStudentCollege(Request $req, $id, $userName)
    {
        try {
            $out_amount = $req->outstandingAmountForUpdateStudentCollege;
            $inv_Id = $req->invoiceIdForPaymentStudentCollege;
            $rem_amount = $req->remainingAmountStudentCollege;
            $rem = (int)$rem_amount;
            if ($rem > 0) {
                $outstand = 'Outstanding';
                $rem_amount = $req->remainingAmountStudentCollege;
            } else {
                $outstand = 'Paid';
                $rem_amount = 0;
            }
            if (trim($out_amount) == 'Nothing') {
            } else {
                collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $inv_Id)->where('clientId', '=', $id)->update(['outstandingAmount' =>  $rem_amount, 'status' =>  $outstand]);
                $saveId = session("agency");
                $payment = new collegePayment();
                $payment->agencyId = $saveId;
                $payment->userName = $userName;
                $payment->clientId = $id;
                $payment->invoiceId = $inv_Id;
                $payment->applicationId = $req->paymentApplication;
                $payment->applications = $req->paymentApplication;
                $payment->paymentDate = $req->paymentDateGeneralStudentCollege;
                $payment->paymentAmount = $req->paymentAmountGeneralStudentCollege;
                $payment->paymentMethod = $req->paymentMethodGeneralStudentCollege;
                $payment->paymentType = $req->paymentTypeGeneralStudentCollege;
                $payment->paymentDescription = $req->paymentDescriptionGeneralStudentCollege;
                $payment->save();
            }

            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'collegeAccount'])->with('message', 'Payment Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }
    public function addPaymentDataGeneralStudentCollegePayOnly(Request $req, $id, $userName)
    {
        try {
            $inv_Id = $req->invoiceIdForPaymentStudentCollegePO;
            $invoiceOrNot = $req->paymentInvoiceIdPOStCol;
            $idd = $req->iddPOStCol;

            $saveId = session("agency");
            if ($invoiceOrNot != 'Uninvoiced') {
                return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'collegeAccount'])->with('message', 'Payment is Invoiced, Cannot Be edited.');
            }
            $invoice = [
                'agencyId' => $saveId,
                'userName' => $userName,
                'clientId' => $id,
                'invoiceId' => $inv_Id,
                'applicationId' => $req->paymentApplicationPO,
                'paymentDate' => $req->paymentDateGeneralStudentCollegePO,
                'paymentAmount' => $req->paymentAmountGeneralStudentCollegePO,
                'paymentMethod' => $req->paymentMethodGeneralStudentCollegePO,
                'paymentType' => $req->paymentTypeGeneralStudentCollegePO,
                'paymentDescription' => $req->paymentDescriptionGeneralStudentCollegePO
            ];
            $row = DB::table('college_payments')->where('id', $idd)->update($invoice);
            if ($row == '' || $row == null) {
                DB::table('college_payments')->insert($invoice);
                return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'collegeAccount'])->with('message', 'Payment Added Successfully.');
            }
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'collegeAccount'])->with('message', 'Payment Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }
    public function changeStatusForPaymentStudentCollege(Request $req, $clientId)
    {
        try {
            $id = $req->invoiceIdForStatusInputStudentCollege;
            $payIddd = $req->idPaymentStudentCollege;
            $payId = $req->payAmtGenCol;
            if ($payId != "") {
                $aaam = floatval($payId);
            } else {
                $aaam = floatval(0);
            }
            //  collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  '0','status' => 'Paid']);
            collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $payIddd)->where('clientId', '=', $clientId)->update(['invoiceId' =>  $id]);
            // $user->save();
            $amountCal = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get()->unique('invoiceId');
            $payAmount = $aaam;
            $remamount = floatval(0);
            if ($amountCal != '' || $amountCal != null || isset($amountCal)) {
                foreach ($amountCal as $retamount) {
                    $totalAmount = floatval($retamount->finalTotal);
                    $outAmount = floatval($retamount->outstandingAmount);
                }
                $remamount = $outAmount - $payAmount;
            }
            if ($remamount > 0) {
                collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  $remamount, 'status' => 'Outstanding']);
            } else {
                collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  $remamount, 'status' => 'Paid']);
            }
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'collegeAccount'])->with('message', 'Invoice Changes Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Error Occur!! Try again']);
        }
    }
    public function addDataGeneralStudentCollege(Request $req, $id, $userName)
    {
        try {
            $saveId = session("agency");
            $inv = DB::table('college_invoices')->max('invoiceId');
            $maxId = intval($inv);
            $invoiceIdHidden = $req->invoiceGeneralHiddenStVisaColl;
            if ($invoiceIdHidden != '') {
                $invoiceId = $req->invoiceGeneralHiddenStVisaColl;
            } else {
                $invoiceId = $maxId + 1;
            }
            $invoice = [
                'agencyId' => $saveId,
                'userName' => $userName,
                'clientId' => $id,
                'invoiceId' => $invoiceId,
                'applications' => $req->invoiceApplication,
                'applicationId' => $req->invoiceApplication,
                'invoiceDate' => $req->dateCollege,
                'tution' => $req->tutionFee,
                'description' => $req->description,
                'enrollment' => $req->enrollmentFee,
                'commissionPercent' => $req->commission,
                'material' => $req->materialFee,
                'commissionAmount' => $req->commissionAmount,
                'coe' => $req->COEFee,
                'commissionGST' => $req->commissionGST,
                'otherFee' => $req->otherFee,
                'subTotal' => $req->subTotal,
                'amount' => $req->otherAmount,
                'descriptionOther' => $req->descriptionOther,
                'GST' => $req->commissionGSTOther,
                'subTotalOther' => $req->subTotalCollege,
                'totalWithGST' => $req->totalGSTCollege,
                'totalGST' => $req->totGST,
                'outstandingAmount' => $req->totalGSTCollege,
                'payableToCollege' => $req->payableCollege
            ];
            if ($invoiceIdHidden != '') {
                DB::table('college_invoices')->where('invoiceId', $invoiceIdHidden)->update($invoice);
            } else {
                DB::table('college_invoices')->insert($invoice);
            }

            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'collegeAccount'])->with('message', 'Invoice Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Invoice cannot be saved, Please try again');
        }
    }

    // for future
    public function outstandingAmountChangeInvoiceStudentFutureCollege($id, $clientId)
    {
        $quote = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'outstandingAmountChangeStudentFutureCollege' => $quote,
        ]);
    }
    public function descriptionHoverGeneralStudentFutureCollege($id, $clientId)
    {
        $General = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['dataStudentFutureCollege'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function addPaymentDataGeneralStudentFutureCollege(Request $req, $id, $userName)
    {
        try {
            $out_amount = $req->outstandingAmountForUpdateStudentFutureCollege;
            $inv_Id = $req->invoiceIdForPaymentStudentFutureCollege;
            $rem_amount = $req->remainingAmountStudentFutureCollege;
            $rem = (int)$rem_amount;
            if ($rem > 0) {
                $outstand = 'Outstanding';
                $rem_amount = $req->remainingAmountStudentFutureCollege;
            } else {
                $outstand = 'Paid';
                $rem_amount = 0;
            }
            if (trim($out_amount) == 'Nothing') {
            } else {
                collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $inv_Id)->where('clientId', '=', $id)->update(['outstandingAmount' =>  $rem_amount, 'status' =>  $outstand]);
                $saveId = session("agency");
                $payment = new collegePayment();
                $payment->agencyId = $saveId;
                $payment->userName = $userName;
                $payment->clientId = $id;
                $payment->invoiceId = $inv_Id;
                $payment->applicationId = $req->invoiceApplicationFuture;
                $payment->applications = $req->invoiceApplicationFuture;
                $payment->paymentDate = $req->paymentDateGeneralStudentFutureCollege;
                $payment->paymentAmount = $req->paymentAmountGeneralStudentFutureCollege;
                $payment->paymentMethod = $req->paymentMethodGeneralStudentFutureCollege;
                $payment->paymentType = $req->paymentTypeGeneralStudentFutureCollege;
                $payment->paymentDescription = $req->paymentDescriptionGeneralStudentFutureCollege;
                $payment->save();
            }

            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'collegeAccount'])->with('message', 'Payment Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }
}
