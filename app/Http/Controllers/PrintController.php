<?php

namespace App\Http\Controllers;

use App\Models\agency;
use App\Models\agentInvoice;
use App\Models\agentPayment;
use App\Models\collegeInvoice;
use App\Models\collegePayment;
use App\Models\Contact;
use App\Models\Invoice;
use App\Models\lead;
use App\Models\Payment;
use App\Models\Quote;
use App\Models\studentInvoice;
use App\Models\studentPayment;
use App\Models\User;
use Illuminate\Http\Request;

class PrintController extends Controller
{
    public function index($id, $inv_id)
    {
        $payment = Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoice = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoiceUniq = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        $paymentUniq = Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        return view('invoice/print', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'invoice' => $invoice,
            'payment' => $payment,
            'invoiceUniq' => $invoiceUniq,
            'paymentUniq' => $paymentUniq,
        ]);
    }

    public function printInvGen($id, $inv_id)
    {
        $payment = Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoice = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoiceUniq = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        $paymentUniq = Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        return view('invoice/print', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'invoice' => $invoice,
            'payment' => $payment,
            'invoiceUniq' => $invoiceUniq,
            'paymentUniq' => $paymentUniq,
        ]);
    }
    public function indexSt($id, $inv_id)
    {
        $payment = studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoice = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoiceUniq = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        $paymentUniq = studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        return view('invoice/print', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'invoice' => $invoice,
            'payment' => $payment,
            'invoiceUniq' => $invoiceUniq,
            'paymentUniq' => $paymentUniq,
        ]);
    }

    public function printInvGenSt($id, $inv_id)
    {
        $payment = studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoice = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoiceUniq = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        $paymentUniq = studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        return view('invoice/print', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'invoice' => $invoice,
            'payment' => $payment,
            'invoiceUniq' => $invoiceUniq,
            'paymentUniq' => $paymentUniq,
        ]);
    }

    public function indexStCol($id, $inv_id)
    {
        $payment = collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoice = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoiceUniq = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        $paymentUniq = collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        return view('invoice/collegePrint', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'invoice' => $invoice,
            'payment' => $payment,
            'invoiceUniq' => $invoiceUniq,
            'paymentUniq' => $paymentUniq,
        ]);
    }

    public function printInvGenStCol($id, $inv_id)
    {
        $payment = collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoice = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoiceUniq = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        $paymentUniq = collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        return view('invoice/collegePrint', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'invoice' => $invoice,
            'payment' => $payment,
            'invoiceUniq' => $invoiceUniq,
            'paymentUniq' => $paymentUniq,
        ]);
    }
    public function indexAgn($id, $inv_id)
    {
        $payment = agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoice = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoiceUniq = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        $paymentUniq = agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        return view('invoice/print', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'invoice' => $invoice,
            'payment' => $payment,
            'invoiceUniq' => $invoiceUniq,
            'paymentUniq' => $paymentUniq,
        ]);
    }

    public function printInvGenAgn($id, $inv_id)
    {
        $payment = agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoice = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoiceUniq = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        $paymentUniq = agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        return view('invoice/print', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'invoice' => $invoice,
            'payment' => $payment,
            'invoiceUniq' => $invoiceUniq,
            'paymentUniq' => $paymentUniq,
        ]);
    }
    public function printInvGenQuote($id, $inv_id)
    {
        $invoice = Quote::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $invoiceUniq = Quote::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        return view('invoice/quotePrint', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'invoice' => $invoice,
            'invoiceUniq' => $invoiceUniq,
        ]);
    }
}
