<?php

namespace App\Http\Controllers;

use App\Models\lead;
use App\Models\User;
use App\Models\agency;
use App\Models\agent;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\visaInvoice;
use App\models\agentInvoice;
use App\Models\agentPayment;
use Illuminate\Http\Request;
use App\Models\collegeInvoice;
use App\Models\collegePayment;
use App\Models\studentInvoice;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
// reference the Dompdf namespace
// use Dompdf\Dompdf;
// use Barryvdh\DomPDF\Facade as PDF;
use PDF;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

include_once 'phpmailer/PHPMailer.php';
include_once 'phpmailer/SMTP.php';
include_once 'phpmailer/Exception.php';


class accountscontroller extends Controller
{
    public function collageInvoice()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->where('agencyId', '=', session('agency'))->first();
        $Agency = agency::find(session('agency'));
        $collagepending = collegeInvoice::select('college_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'institutes.invoiceTo', 'application.course')->join('lead', 'college_invoices.clientId', '=', 'lead.id')->join('application', 'college_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('college_invoices.agencyId', '=', session('agency'))->where('college_invoices.outstandingAmount', '>', '0')->get();
        $collagepaid = collegeInvoice::select('college_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'institutes.invoiceTo', 'application.course')->join('lead', 'college_invoices.clientId', '=', 'lead.id')->join('application', 'college_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('college_invoices.agencyId', '=', session('agency'))->where('college_invoices.outstandingAmount', '<=', '0')->get();
        $future = collegeInvoice::select('college_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'institutes.invoiceTo', 'application.course')->join('lead', 'college_invoices.clientId', '=', 'lead.id')->join('application', 'college_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('college_invoices.agencyId', '=', session('agency'))->whereDate('college_invoices.invoiceDate', '>', now())->get();
        $totalAmount = 0;
        $totalPaid = 0;
        $totalDue = 0;
        foreach ($collagepending as $pending) {
            $totalAmount = $totalAmount + ($pending->subTotal + $pending->GST);
            $totalDue = $totalDue + $pending->outstandingAmount;
            $totalPaid = $totalPaid + (($pending->subTotal + $pending->GST) - $pending->outstandingAmount);
        }
        return view('collageInvoices', ['totalAmount' => $totalAmount, 'totalDue' => $totalDue, 'totalPaid' => $totalPaid, 'pending' => $collagepending, 'paid' => $collagepaid, 'future' => $future, 'AuthUser' => $AuthUser, 'Agency' => $Agency]);
    }
    public function collageAdvanced(Request $req)
    {


        $invoice = collegeInvoice::query();
        $invoice->select('college_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'institutes.invoiceTo', 'application.course')->join('lead', 'college_invoices.clientId', '=', 'lead.id')->join('application', 'college_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id');
        if ($req->status != "") {
            if ($req->status == "pending") {
                $invoice->where('college_invoices.outstandingAmount', '>', '0');
            } else if ($req->status == "paid") {
                $invoice->where('college_invoices.outstandingAmount', '<=', '0');
            } else if ($req->status == "future") {
                $invoice->whereDate('college_invoices.invoiceDate', '>', now());
            }
        }
        if ($req->superAgent != "") {
            $invoice->where('application.superAgent', '=', $req->superAgent);
        }
        if ($req->institute != "") {
            $invoice->where('application.instuteId', '=', $req->institute);
        }
        if ($req->client != "") {
            $invoice->where('college_invoices.clientId', '=', $req->client);
        }
        // if($req->invoice != ""){
        //     $date = explode('-',$req->invoice);
        //     // $dateFrom = explode('/',$date[0]);
        //     // $dateTo = explode('/',$date[1]);
        //     // $dateFrom = $dateFrom[2].'-'.$dateFrom[1].'-'.$dateFrom[0];
        //     // $dateFrom =  str_replace(' ', '', $dateFrom);
        //     // $dateTo = $dateTo[2].'-'.$dateTo[1].'-'.$dateTo[0];
        //     // $dateTo =  str_replace(' ', '', $dateTo);
        //     // $invoice->whereBetween('college_invoices.invoiceDate',array(strtotime($dateFrom),strtotime($dateTo)));
        //     $invoice->where('college_invoices.invoiceDate','<=',$date[0])->where('college_invoices.invoiceDate','=>',$date[1]);

        // }
        if ($req->tutionfrom != "" && $req->tutionto != "") {
            $invoice->whereBetween('college_invoices.subTotal', [$req->tutionfrom, $req->tutionto]);
        }
        return response()->json($invoice->where('college_invoices.agencyId', '=', session('agency'))->get());
    }
    public function subAgentInvoice()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->where('agencyId', '=', session('agency'))->first();
        $Agency = agency::find(session('agency'));
        $collagepending = agentInvoice::select('agent_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'agent.name AS agentName')->join('lead', 'agent_invoices.clientId', '=', 'lead.id')->join('application', 'agent_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->join('agent', 'application.subAgent', '=', 'agent.id')->where('agent_invoices.agencyId', '=', session('agency'))->where('agent_invoices.outstandingAmount', '>', '0')->get();
        $collagepaid = agentInvoice::select('agent_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'agent.name AS agentName')->join('lead', 'agent_invoices.clientId', '=', 'lead.id')->join('application', 'agent_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->join('agent', 'application.subAgent', '=', 'agent.id')->where('agent_invoices.agencyId', '=', session('agency'))->where('agent_invoices.outstandingAmount', '<=', '0')->get();
        $future = agentInvoice::select('agent_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'agent.name AS agentName')->join('lead', 'agent_invoices.clientId', '=', 'lead.id')->join('application', 'agent_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->join('agent', 'application.subAgent', '=', 'agent.id')->where('agent_invoices.agencyId', '=', session('agency'))->whereDate('agent_invoices.invoiceDate', '>', now())->get();
        $totalAmount = 0;
        $totalPaid = 0;
        $totalDue = 0;
        foreach ($collagepending as $pending) {
            $totalAmount = $totalAmount + ($pending->commissionAmount + $pending->commissionGST);
            $totalDue = $totalDue + $pending->outstandingAmount;
            $totalPaid = $totalPaid + (($pending->commissionAmount + $pending->commissionGST) - $pending->outstandingAmount);
        }
        return view('subAgentInvoices', ['totalAmount' => $totalAmount, 'totalDue' => $totalDue, 'totalPaid' => $totalPaid, 'pending' => $collagepending, 'paid' => $collagepaid, 'future' => $future, 'AuthUser' => $AuthUser, 'Agency' => $Agency]);
    }
    public function subAgentAdvance(Request $req)
    {


        $invoice = agentInvoice::query();
        $invoice->select('agent_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'agent.name AS agentName')->join('lead', 'agent_invoices.clientId', '=', 'lead.id')->join('application', 'agent_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->join('agent', 'application.subAgent', '=', 'agent.id');
        if ($req->status != "") {
            if ($req->status == "pending") {
                $invoice->where('agent_invoices.outstandingAmount', '>', '0');
            } else if ($req->status == "paid") {
                $invoice->where('agent_invoices.outstandingAmount', '<=', '0');
            } else if ($req->status == "future") {
                $invoice->where('agent_invoices.invoiceDate', '>', now());
            }
        }
        if ($req->superAgent != "") {
            $invoice->where('application.superAgent', '=', $req->superAgent);
        }
        if ($req->institute != "") {
            $invoice->where('application.instuteId', '=', $req->institute);
        }

        // if($req->invoice != ""){
        //     $date = explode('-',$req->invoice);
        //     // $dateFrom = explode('/',$date[0]);
        //     // $dateTo = explode('/',$date[1]);
        //     // $dateFrom = $dateFrom[2].'-'.$dateFrom[1].'-'.$dateFrom[0];
        //     // $dateFrom =  str_replace(' ', '', $dateFrom);
        //     // $dateTo = $dateTo[2].'-'.$dateTo[1].'-'.$dateTo[0];
        //     // $dateTo =  str_replace(' ', '', $dateTo);
        //     // $invoice->whereBetween('agent_invoices.invoiceDate',array(strtotime($dateFrom),strtotime($dateTo)));
        //     $invoice->where('agent_invoices.invoiceDate','<=',$date[0])->where('agent_invoices.invoiceDate','=>',$date[1]);

        // }
        if ($req->tutionfrom != "" && $req->tutionto != "") {
            $invoice->whereBetween('agent_invoices.commissionAmount', [$req->tutionfrom, $req->tutionto]);
        }
        return response()->json($invoice->where('agent_invoices.agencyId', '=', session('agency'))->get());
    }
    public function studentInvoice()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->where('agencyId', '=', session('agency'))->first();
        $Agency = agency::find(session('agency'));
        $collagepending = studentInvoice::select('student_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'application.course', 'lead.phoneNumber', 'lead.emailAddress')->join('lead', 'student_invoices.clientId', '=', 'lead.id')->join('application', 'student_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('student_invoices.agencyId', '=', session('agency'))->where('student_invoices.outstandingAmount', '>', '0')->get();
        $collagepaid = studentInvoice::select('student_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'application.course', 'lead.phoneNumber', 'lead.emailAddress')->join('lead', 'student_invoices.clientId', '=', 'lead.id')->join('application', 'student_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('student_invoices.agencyId', '=', session('agency'))->where('student_invoices.outstandingAmount', '<=', '0')->get();
        $future = studentInvoice::select('student_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'application.course', 'lead.phoneNumber', 'lead.emailAddress')->join('lead', 'student_invoices.clientId', '=', 'lead.id')->join('application', 'student_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('student_invoices.agencyId', '=', session('agency'))->whereDate('student_invoices.invoiceDate', '>', now())->get();
        $totalAmount = 0;
        $totalPaid = 0;
        $totalDue = 0;
        foreach ($collagepending as $pending) {
            $totalAmount = $totalAmount + ($pending->finalTotal - $pending->gstTotal);
            $totalDue = $totalDue + $pending->outstandingAmount;
            $totalPaid = $totalPaid + (($pending->finalTotal - $pending->gstTotal) - $pending->outstandingAmount);
        }
        return view('studentInvoices', ['totalAmount' => $totalAmount, 'totalDue' => $totalDue, 'totalPaid' => $totalPaid, 'pending' => $collagepending, 'paid' => $collagepaid, 'future' => $future, 'AuthUser' => $AuthUser, 'Agency' => $Agency]);
    }
    public function studentAdvanced(Request $req)
    {


        $invoice = studentInvoice::query();
        $invoice->select('student_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'application.course', 'lead.phoneNumber', 'lead.emailAddress')->join('lead', 'student_invoices.clientId', '=', 'lead.id')->join('application', 'student_invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id');
        if ($req->status != "") {
            if ($req->status == "pending") {
                $invoice->where('student_invoices.outstandingAmount', '>', '0');
            } else if ($req->status == "paid") {
                $invoice->where('student_invoices.outstandingAmount', '<=', '0');
            } else if ($req->status == "future") {
                $invoice->where('student_invoices.invoiceDate', '>', now());
            }
        }

        if ($req->institute != "") {
            $invoice->where('application.instuteId', '=', $req->institute);
        }
        if ($req->client != "") {
            $invoice->where('college_invoices.clientId', '=', $req->client);
        }

        // if($req->invoice != ""){
        //     $date = explode('-',$req->invoice);
        //     // $dateFrom = explode('/',$date[0]);
        //     // $dateTo = explode('/',$date[1]);
        //     // $dateFrom = $dateFrom[2].'-'.$dateFrom[1].'-'.$dateFrom[0];
        //     // $dateFrom =  str_replace(' ', '', $dateFrom);
        //     // $dateTo = $dateTo[2].'-'.$dateTo[1].'-'.$dateTo[0];
        //     // $dateTo =  str_replace(' ', '', $dateTo);
        //     // $invoice->whereBetween('student_invoices.invoiceDate',array(strtotime($dateFrom),strtotime($dateTo)));
        //     $invoice->where('student_invoices.invoiceDate','<=',$date[0])->where('student_invoices.invoiceDate','=>',$date[1]);

        // }
        if ($req->tutionfrom != "" && $req->tutionto != "") {
            $invoice->whereBetween('student_invoices.finalTotal', [$req->tutionfrom, $req->tutionto]);
        }
        return response()->json($invoice->where('student_invoices.agencyId', '=', session('agency'))->get());
    }
    public function generalInvoice()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->where('agencyId', '=', session('agency'))->first();
        $Agency = agency::find(session('agency'));
        $collagepending = Invoice::select('invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'application.course', 'lead.phoneNumber', 'lead.emailAddress')->join('lead', 'invoices.clientId', '=', 'lead.id')->join('application', 'invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('invoices.agencyId', '=', session('agency'))->where('invoices.outstandingAmount', '>', '0')->get();
        $collagepaid = Invoice::select('invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'application.course', 'lead.phoneNumber', 'lead.emailAddress')->join('lead', 'invoices.clientId', '=', 'lead.id')->join('application', 'invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('invoices.agencyId', '=', session('agency'))->where('invoices.outstandingAmount', '<=', '0')->get();
        $future = Invoice::select('invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'application.course', 'lead.phoneNumber', 'lead.emailAddress')->join('lead', 'invoices.clientId', '=', 'lead.id')->join('application', 'invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('invoices.agencyId', '=', session('agency'))->whereDate('invoices.invoiceDate', '>', now())->get();
        $totalAmount = 0;
        $totalPaid = 0;
        $totalDue = 0;
        foreach ($collagepending as $pending) {
            $totalAmount = $totalAmount + ($pending->finalTotal - $pending->gstTotal);
            $totalDue = $totalDue + $pending->outstandingAmount;
            $totalPaid = $totalPaid + (($pending->finalTotal - $pending->gstTotal) - $pending->outstandingAmount);
        }
        return view('generalInvoices', ['totalAmount' => $totalAmount, 'totalDue' => $totalDue, 'totalPaid' => $totalPaid, 'pending' => $collagepending, 'paid' => $collagepaid, 'future' => $future, 'AuthUser' => $AuthUser, 'Agency' => $Agency]);
    }
    public function generalAdvanced(Request $req)
    {


        $invoice = Invoice::query();
        $invoice->select('invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name', 'application.course', 'lead.phoneNumber', 'lead.emailAddress')->join('lead', 'invoices.clientId', '=', 'lead.id')->join('application', 'invoices.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id');
        if ($req->status != "") {
            if ($req->status == "pending") {
                $invoice->where('invoices.outstandingAmount', '>', '0');
            } else if ($req->status == "paid") {
                $invoice->where('invoices.outstandingAmount', '<=', '0');
            } else if ($req->status == "future") {
                $invoice->where('invoices.invoiceDate', '>', now());
            }
        }

        if ($req->institute != "") {
            $invoice->where('application.instuteId', '=', $req->institute);
        }
        if ($req->client != "") {
            $invoice->where('college_invoices.clientId', '=', $req->client);
        }

        // if($req->invoice != ""){
        //     $date = explode('-',$req->invoice);
        //     // $dateFrom = explode('/',$date[0]);
        //     // $dateTo = explode('/',$date[1]);
        //     // $dateFrom = $dateFrom[2].'-'.$dateFrom[1].'-'.$dateFrom[0];
        //     // $dateFrom =  str_replace(' ', '', $dateFrom);
        //     // $dateTo = $dateTo[2].'-'.$dateTo[1].'-'.$dateTo[0];
        //     // $dateTo =  str_replace(' ', '', $dateTo);
        //     // $invoice->whereBetween('invoices.invoiceDate',array(strtotime($dateFrom),strtotime($dateTo)));
        //     $invoice->where('invoices.invoiceDate','<=',$date[0])->where('invoices.invoiceDate','=>',$date[1]);

        // }
        if ($req->tutionfrom != "" && $req->tutionto != "") {
            $invoice->whereBetween('invoices.finalTotal', [$req->tutionfrom, $req->tutionto]);
        }
        return response()->json($invoice->where('invoices.agencyId', '=', session('agency'))->get());
    }
    public function payment()
    {
        $client = Payment::select('payments.*', 'lead.firstName', 'lead.middleName', 'lead.lastName')->where('payments.agencyId', '=', session('agency'))->join('lead', 'payments.clientId', '=', 'lead.id')->get();
        $institute = collegePayment::select('college_payments.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'institutes.name')->where('college_payments.agencyId', '=', session('agency'))->join('lead', 'college_payments.clientId', '=', 'lead.id')->join('institutes', 'college_payments.instituteId', '=', 'institutes.id')->get();
        $subAgent = agentPayment::select('agent_payments.*', 'agent.name as agentName', 'institutes.name', 'lead.firstName', 'lead.middleName', 'lead.lastName')->where('agent_payments.agencyId', '=', session('agency'))->join('application', 'agent_payments.applicationId', '=', 'application.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->join('agent', 'application.subAgent', '=', 'agent.id')->join('lead', 'agent_payments.clientId', '=', 'lead.id')->get();
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->where('agencyId', '=', session('agency'))->first();
        $Agency = agency::find(session('agency'));
        return view('payments', ['subAgent' => $subAgent, 'clientPayment' => $client, 'collegePayment' => $institute, 'AuthUser' => $AuthUser, 'Agency' => $Agency]);
    }
    public function paymentAdvanced(Request $req)
    {
        if ($req->payments == 'college') {
            $collage = collegePayment::query();
            $collage->select('college_payments.*', 'lead.firstName', 'lead.middleName', 'lead.lastName')->join('lead', 'college_payments.clientId', '=', 'lead.id');
            if ($req->client != "") {
                $collage->where('college_payments.clientId', '=', $req->client);
            }
            if ($req->client != "") {
                $collage->where('college_payments.clientId', '=', $req->client);
            }
        } else if ($req->payments == 'client') {
        } else if ($req->payments == 'subAgent') {
        }
    }
    public function visaInvoice()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->where('agencyId', '=', session('agency'))->first();
        $Agency = agency::find(session('agency'));
        $collagepending = visaInvoice::select('visa_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'visatypes.type', 'visatypes.class')->join('lead', 'visa_invoices.clientId', '=', 'lead.id')->join('visa', 'visa_invoices.applicationId', '=', 'visa.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa_invoices.agencyId', '=', session('agency'))->where('visa_invoices.outstandingAmount', '>', '0')->get();
        $collagepaid = visaInvoice::select('visa_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'visatypes.type', 'visatypes.class')->join('lead', 'visa_invoices.clientId', '=', 'lead.id')->join('visa', 'visa_invoices.applicationId', '=', 'visa.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa_invoices.agencyId', '=', session('agency'))->where('visa_invoices.outstandingAmount', '<=', '0')->get();
        $future = visaInvoice::select('visa_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'visatypes.type', 'visatypes.class')->join('lead', 'visa_invoices.clientId', '=', 'lead.id')->join('visa', 'visa_invoices.applicationId', '=', 'visa.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa_invoices.agencyId', '=', session('agency'))->whereDate('visa_invoices.invoiceDate', '>', now())->get();
        $totalAmount = 0;
        $totalPaid = 0;
        $totalDue = 0;
        foreach ($collagepending as $pending) {
            $totalAmount = $totalAmount + ($pending->subTotal + $pending->GST);
            $totalDue = $totalDue + $pending->outstandingAmount;
            $totalPaid = $totalPaid + (($pending->subTotal + $pending->GST) - $pending->outstandingAmount);
        }
        return view('visaInvoice', ['totalAmount' => $totalAmount, 'totalDue' => $totalDue, 'totalPaid' => $totalPaid, 'pending' => $collagepending, 'paid' => $collagepaid, 'future' => $future, 'AuthUser' => $AuthUser, 'Agency' => $Agency]);
    }
    public function visaAdvanced(Request $req)
    {


        $invoice = visaInvoice::query();
        $invoice->select('visa_invoices.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'visatypes.type', 'visatypes.class')->join('lead', 'college_invoices.clientId', '=', 'lead.id')->join('visa', 'visa_invoices.applicationId', '=', 'visa.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id');
        if ($req->status != "") {
            if ($req->status == "pending") {
                $invoice->where('visa_invoices.outstandingAmount', '>', '0');
            } else if ($req->status == "paid") {
                $invoice->where('visa_invoices.outstandingAmount', '<=', '0');
            } else if ($req->status == "future") {
                $invoice->whereDate('visa_invoices.invoiceDate', '>', now());
            }
        }


        if ($req->client != "") {
            $invoice->where('visa_invoices.clientId', '=', $req->client);
        }
        // if($req->invoice != ""){
        //     $date = explode('-',$req->invoice);
        //     // $dateFrom = explode('/',$date[0]);
        //     // $dateTo = explode('/',$date[1]);
        //     // $dateFrom = $dateFrom[2].'-'.$dateFrom[1].'-'.$dateFrom[0];
        //     // $dateFrom =  str_replace(' ', '', $dateFrom);
        //     // $dateTo = $dateTo[2].'-'.$dateTo[1].'-'.$dateTo[0];
        //     // $dateTo =  str_replace(' ', '', $dateTo);
        //     // $invoice->whereBetween('visa_invoices.invoiceDate',array(strtotime($dateFrom),strtotime($dateTo)));
        //     $invoice->where('visa_invoices.invoiceDate','<=',$date[0])->where('visa_invoices.invoiceDate','=>',$date[1]);

        // }
        if ($req->tutionfrom != "" && $req->tutionto != "") {
            $invoice->whereBetween('visa_invoices.subTotal', [$req->tutionfrom, $req->tutionto]);
        }
        return response()->json($invoice->where('visa_invoices.agencyId', '=', session('agency'))->get());
    }
    public function accountOverview()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->where('agencyId', '=', session('agency'))->first();
        $Agency = agency::find(session('agency'));
        return view('accountOverview', ['AuthUser' => $AuthUser, 'Agency' => $Agency]);
    }
    public function overViewSearch(Request $req)
    {
        $current = explode('-', $req->current);
        $previous = explode('-', $req->previous);
        $fromDateCurrent = explode('/', $current[0]);
        $toDateCurrent = explode('/', $current[1]);

        $fromDateprevious = explode('/', $previous[0]);
        $toDateprevious = explode('/', $previous[1]);
        $fromDateCurrent = $fromDateCurrent[2] . "-" . $fromDateCurrent[0] . "-" . $fromDateCurrent[1];
        $toDateCurrent = $toDateCurrent[2] . "-" . $toDateCurrent[0] . "-" . $toDateCurrent[1];
        $fromDateprevious = $fromDateprevious[2] . "-" . $fromDateprevious[0] . "-" . $fromDateprevious[1];
        $toDateprevious = $toDateprevious[2] . "-" . $toDateprevious[0] . "-" . $toDateprevious[1];

        $fromprevious =preg_replace('/\s+/', '', $fromDateprevious);
        $toprevious = preg_replace('/\s+/', '', $toDateprevious);
        $fromDateCurrent = preg_replace('/\s+/', '', $fromDateCurrent);
        $toDateCurrent = preg_replace('/\s+/', '', $toDateCurrent);
        $daterange = CarbonPeriod::create($fromDateCurrent,$toDateCurrent);
        $formatted =array();
        foreach ($daterange as $date){
            array_push($formatted,date('M d', strtotime($date)));
        }
        //for chart
        $collageInvoiceChart = [];
        $collageTotalChart = [];
        $collagePaymentChart = [];
        $clientDiscountChart = [];
        $clientTotalChart = [];
        $agentTotalChart = [];
        $agentInvoiceChart = [];
        foreach($daterange as $date){
            $college = collegeInvoice::where('agencyId','=',session('agency'))->where('invoiceDate','=',$date)->get();
            $collegePayment = collegePayment::where('agencyId','=',session('agency'))->where('paymentDate','=',$date)->get();
            $client = Invoice::where('agencyId','=',session('agency'))->where('invoiceDate','=',$date)->get();
            $clientPayment = payment::where('agencyId','=',session('agency'))->where('paymentDate','=',$date)->get();
            $agent = agentInvoice::where('agencyId','=',session('agency'))->where('invoiceDate','=',$date)->get();
            $agentPayment = agentPayment::where('agencyId','=',session('agency'))->where('paymentDate','=',$date)->get();
            // for college
            array_push($collageInvoiceChart, $college->count());
            $collegeTotal = 0;
            foreach($college as $college){
                $collegeTotal = $collegeTotal + ($college->subTotal + $college->GST);

            }

            }
            array_push($collageTotalChart,$collegeTotal);
            //for client
            $clientTotal = 0;
            $clientDiscount = 0;
            foreach($client as $client){
                $clientTotal= $clientTotal+ ($client->finalTotal - $client->gstTotal);
                $clientDiscount += $client->gstTotal;
            }
            array_push($clientTotalChart,$clientTotal);
            array_push($clientDiscountChart,$clientDiscount);
            //for agent
            $totalAgent = 0;
            array_push($agentInvoiceChart,$agent->count());
            foreach($agent as $agent){
                $totalAgent = $totalAgent + ($agent->commissionAmount + $agent->commissionGST);
            }
            $totalagentPayment = 0;
            foreach($agentPayment as $agentPayment){
                $totalagentPayment = $totalagentPayment + ($agentPayment->commissionAmount + $agentPayment->commissionGST);
            }
            array_push($agentTotalChart,$totalAgent);

        //for collage
        $collagepending = collegeInvoice::where('agencyId', '=', session('agency'))->whereBetween('invoiceDate', [$fromDateCurrent, $toDateCurrent])->get();
        $totalAmount = 0;
        $totalPaid = 0;
        $totalDue = 0;
        foreach ($collagepending as $pending) {
            $totalAmount = $totalAmount + ($pending->subTotal + $pending->GST);
            $totalDue = $totalDue + $pending->outstandingAmount;
            $totalPaid = $totalPaid + (($pending->subTotal + $pending->GST) - $pending->outstandingAmount);
        }
        $collageprevious = collegeInvoice::where('agencyId', '=', session('agency'))->whereBetween('invoiceDate', [$fromprevious, $toprevious])->get();
        $totalprevious = 0;
        foreach ($collageprevious as $pendingPrevious) {
            $totalprevious = $totalprevious + ($pendingPrevious->subTotal + $pendingPrevious->GST);
        }
        //end for collage
        // for agent
        $collageagent = agentInvoice::where('agencyId', '=', session('agency'))->whereBetween('invoiceDate', [$fromDateCurrent, $toDateCurrent])->get();
        $totalAmountagent = 0;
        $totalPaidagent = 0;
        $totalDueagent = 0;
        foreach ($collageagent as $pending) {
            $totalAmountagent = $totalAmountagent + ($pending->commissionAmount + $pending->commissionGST);
            $totalDueagent = $totalDueagent + $pending->outstandingAmount;
            $totalPaidagent = $totalPaidagent + (($pending->commissionAmount + $pending->commissionGST) - $pending->outstandingAmount);
        }
        $agentprevious = agentInvoice::where('agencyId', '=', session('agency'))->whereBetween('invoiceDate', [$fromprevious, $toprevious])->get();
        $totalpreviousagent= 0;
        foreach ($agentprevious as $pendingPrevious) {
            $totalprevious = $totalprevious + ($pendingPrevious->commissionAmount + $pendingPrevious->commissionGST);
        }
        //end for agent
        //for client invoice
        $invoice = Invoice::where('agencyId', '=', session('agency'))->whereBetween('invoiceDate', [$fromDateCurrent, $toDateCurrent])->get();
        $totalAmountGeneral= 0;
        $totalPaidGeneral= 0;
        $totalDueGeneral= 0;
        $discount = 0;
        foreach ($invoice as $pending) {
            $totalAmountGeneral= $totalAmountGeneral+ ($pending->finalTotal - $pending->gstTotal);
            $totalDueGeneral= $totalDueGeneral+ $pending->outstandingAmount;
            $totalPaidGeneral= $totalPaidGeneral+ (($pending->finalTotal - $pending->gstTotal) - $pending->outstandingAmount);
            $discount += $pending->gstTotal;
        }
        $agentprevious = Invoice::where('agencyId', '=', session('agency'))->whereBetween('invoiceDate', [$fromprevious, $toprevious])->get();
        $totalpreviousgeneral= 0;
        $discountPrevious = 0;
        foreach ($agentprevious as $pendingPrevious) {
            $totalprevious = $totalprevious + ($pendingPrevious->subTotal + $pendingPrevious->GST);
            $discountPrevious = $discountPrevious +  $pending->gstTotal;
        }
        //end for client invoice
        return response()->json([
            'collage' => ['paid' => $totalPaid, 'pending' => $totalDue, 'totalAmount' => $totalAmount, 'invoice' => $collagepending->count(), 'totalPrevious' => $totalprevious, 'invoicePrevious' => $collageprevious->count()],
            'client' => ['paid' => $totalPaidGeneral, 'pending' => $totalDueGeneral, 'totalAmount' => $totalAmountGeneral, 'discount' => $discount, 'totalPrevious' => $totalpreviousgeneral, 'discountPrevious' => $discountPrevious],
            'agent' => ['paid' => $totalPaidagent, 'pending' => $totalDueagent, 'totalAmount' => $totalAmountagent, 'invoice' => $collageagent->count(), 'totalPrevious' => $totalpreviousagent, 'invoicePrevious' => $agentprevious->count()],
            'daterange'=>$formatted,
            'chart'=>['collegeTotal'=>$collageTotalChart,'collegeInvoice'=>$collageInvoiceChart,'clientTotal'=>$clientTotalChart,'clientDiscount'=>$clientDiscountChart,'agentTotal'=>$agentTotalChart,'agentInvoice'=>$agentInvoiceChart]

        ]);
    }
    public function mailgeneral($id, $inv_id)
    {
        $payment = Payment::where('agencyId', '=', session('agency'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        // $invoice = Invoice::where('agencyId', '=', session('agency'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoiceUniq = Invoice::where('agencyId', '=', session('agency'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        $paymentUniq = Payment::where('agencyId', '=', session('agency'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        $invoice = Invoice::where('id','=',$inv_id,)->where('agencyId','=',session('agency'))->orderBy('updated_at', 'DESC')->first();
        $Agency = agency::find(session('agency'));
        $clientView = lead::where('id', '=', $invoice->id)->where('agencyId','=',session('agency'))->first();

        $pdf =  PDF::loadView('invoice.printMail',[
                'Agency' => $Agency,
                'clientView' => $clientView,
                'invoice' => $invoice,
                'payment' => $payment,
                'invoiceUniq' => $invoiceUniq,
                'paymentUniq' => $paymentUniq,
            ])->setPaper('A4', 'potrait')->setWarnings(false)->setOptions(['dpi'=> '2000','defaultFont' => 'sans-serif','isRemoteEnabled', true]);
            // $pdf->stream();
        $mail = new PHPMailer();
        // set mailer to use smtp
        $mail->isSMTP();
        $mail->SMTPDebug = 2;
        // define smtp host
        $mail->Host = "smtp.titan.email";
        // enable smtp authentication
        $mail->SMTPAuth = "true";
        // set type of encryption
        $mail->SMTPSecure = "ssl";
        // set port of smtp
        $mail->Port = "465";
        // set gmail username
        $mail->Username = "info@encsfood.com";
        // set gmail password
        $mail->Password = "Nungsidip@9862";
        // set email subject
        $mail->Subject ="Invoice";
        // set sender email
        $mail->setFrom("info@encsfood.com");
        // set body
        $mail->isHTML(true);
        $mail->Body = '<th><th>';
        // set address
        $mail->addAddress($clientView->emailAddress);
        //add attachment
        $mail->addStringAttachment($pdf->output(),'Invoice.pdf');
        if ($mail->Send()) {
            return back()->with('status','Mail send successfully.');
        }else{
            echo "failed";
        }


// echo $clientView;
    }
}
