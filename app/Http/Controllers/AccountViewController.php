<?php

namespace App\Http\Controllers;

use App\Models\agency;
use App\Models\agentInvoice;
use App\Models\agentPayment;
use App\Models\collegeInvoice;
use App\Models\collegePayment;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quote;
use App\Models\studentInvoice;
use App\Models\studentPayment;
use App\Models\User;
use App\Models\visaInvoice;
use App\Models\visaPayment;
use Illuminate\Http\Request;

class AccountViewController extends Controller
{
    public function generalInformationInvoice($id, $clientId)
    {
        $invoice = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get()->unique('invoiceId');
        return response()->json([
            'status' => 200,
            'invoiceGeneral' => $invoice,
        ]);
    }
    public function generalInformationPayment($id, $clientId)
    {
        if (is_numeric($id)) {
            $id = (int)$id;
            $id = (string)$id;
        } else {
            $id = (string)$id;
        }
        $payment = Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $clientId)->where('invoiceId', '=', $id)->get();
        $userData['paymentGeneral'] = $payment;
        echo json_encode($userData);
        exit;
    }
    public function addPaymentInvoice(Request $req, $id, $userName)
    {
        // try {
        $out_amount = $req->invoutstandingAmountForUpdate;
        $inv_Id = $req->invinvoiceIdForPayment;
        $rem_amount = $req->invremainingAmount;
        $rem = (int)$rem_amount;
        if ($rem > 0) {
            $outstand = 'Outstanding';
            $rem_amount = $req->invremainingAmount;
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
            $payment->applicationId = $req->payGenAppView;
            $payment->paymentDate = $req->invpaymentDateGeneral;
            $payment->paymentAmount = $req->invpaymentAmountGeneral;
            $payment->paymentMethod = $req->invpaymentMethodGeneral;
            $payment->paymentType = $req->invpaymentTypeGeneral;
            $payment->paymentDescription = $req->invpaymentDescriptionGeneral;
            $payment->save();
        }

        return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'Payment Added Successfully.');
        // } catch (\Throwable $th) {
        //     return back()->with('status', 'Payment cannot be saved, Please try again');
        // }
    }
    public function generalInformationInvoiceSt($id, $clientId)
    {
        $invoice = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get()->unique('invoiceId');
        return response()->json([
            'status' => 200,
            'invoiceGeneralSt' => $invoice,
        ]);
    }
    public function generalInformationPaymentSt($id, $clientId)
    {
        if (is_numeric($id)) {
            $id = (int)$id;
            $id = (string)$id;
        } else {
            $id = (string)$id;
        }
        $payment = studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $clientId)->where('invoiceId', '=', $id)->get();
        $userData['paymentGeneralSt'] = $payment;
        echo json_encode($userData);
        exit;
    }
    public function addPaymentInvoiceSt(Request $req, $id, $userName)
    {
        // try {
        $out_amount = $req->invoutstandingAmountForUpdateSt;
        $inv_Id = $req->invinvoiceIdForPaymentSt;
        $rem_amount = $req->invremainingAmountSt;
        $rem = (int)$rem_amount;
        if ($rem > 0) {
            $outstand = 'Outstanding';
            $rem_amount = $req->invremainingAmountSt;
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
            $payment->applicationId = $req->payGenAppViewSt;
            $payment->paymentDate = $req->invpaymentDateGeneralSt;
            $payment->paymentAmount = $req->invpaymentAmountGeneralSt;
            $payment->paymentMethod = $req->invpaymentMethodGeneralSt;
            $payment->paymentType = $req->invpaymentTypeGeneralSt;
            $payment->paymentDescription = $req->invpaymentDescriptionGeneralSt;
            $payment->save();
        }

        return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'studentAccount'])->with('message', 'Payment Added Successfully.');
        // } catch (\Throwable $th) {
        //     return back()->with('status', 'Payment cannot be saved, Please try again');
        // }
    }
    public function generalInformationInvoiceStCol($id, $clientId)
    {
        $invoice = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get()->unique('invoiceId');
        return response()->json([
            'status' => 200,
            'invoiceGeneralStCol' => $invoice,
        ]);
    }
    public function generalInformationPaymentStCol($id, $clientId)
    {
        if (is_numeric($id)) {
            $id = (int)$id;
            $id = (string)$id;
        } else {
            $id = (string)$id;
        }
        $payment = collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $clientId)->where('invoiceId', '=', $id)->get();
        $userData['paymentGeneralStCol'] = $payment;
        echo json_encode($userData);
        exit;
    }
    public function addPaymentInvoiceStCol(Request $req, $id, $userName)
    {
        // try {
        $out_amount = $req->invoutstandingAmountForUpdateStCol;
        $inv_Id = $req->invinvoiceIdForPaymentStCol;
        $rem_amount = $req->invremainingAmountStCol;
        $rem = (int)$rem_amount;
        if ($rem > 0) {
            $outstand = 'Outstanding';
            $rem_amount = $req->invremainingAmountStCol;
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
            $payment->applicationId = $req->payGenAppViewCol;
            $payment->paymentDate = $req->invpaymentDateGeneralStCol;
            $payment->paymentAmount = $req->invpaymentAmountGeneralStCol;
            $payment->paymentMethod = $req->invpaymentMethodGeneralStCol;
            $payment->paymentType = $req->invpaymentTypeGeneralStCol;
            $payment->paymentDescription = $req->invpaymentDescriptionGeneralStCol;
            $payment->save();
        }

        return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'collegeAccount'])->with('message', 'Payment Added Successfully.');
        // } catch (\Throwable $th) {
        //     return back()->with('status', 'Payment cannot be saved, Please try again');
        // }
    }
    public function generalInformationInvoiceAgn($id, $clientId)
    {
        $invoice = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get()->unique('invoiceId');
        return response()->json([
            'status' => 200,
            'invoiceGeneralAgn' => $invoice,
        ]);
    }
    public function generalInformationPaymentAgn($id, $clientId)
    {
        if (is_numeric($id)) {
            $id = (int)$id;
            $id = (string)$id;
        } else {
            $id = (string)$id;
        }
        $payment = agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $clientId)->where('invoiceId', '=', $id)->get();
        $userData['paymentGeneralAgn'] = $payment;
        echo json_encode($userData);
        exit;
    }
    public function addPaymentInvoiceAgn(Request $req, $id, $userName)
    {
        // try {
        $out_amount = $req->invoutstandingAmountForUpdateAgn;
        $inv_Id = $req->invinvoiceIdForPaymentAgn;
        $rem_amount = $req->invremainingAmountAgn;
        $rem = (int)$rem_amount;
        if ($rem > 0) {
            $outstand = 'Outstanding';
            $rem_amount = $req->invremainingAmountAgn;
        } else {
            $outstand = 'Paid';
            $rem_amount = 0;
        }
        if (trim($out_amount) == 'Nothing') {
        } else {
            agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $inv_Id)->where('clientId', '=', $id)->update(['outstandingAmount' =>  $rem_amount, 'status' =>  $outstand]);
            $saveId = session("agency");
            $payment = new agentPayment();
            $payment->agencyId = $saveId;
            $payment->userName = $userName;
            $payment->clientId = $id;
            $payment->invoiceId = $inv_Id;
            $payment->applicationId = $req->payGenAppViewAg;
            $payment->paymentDate = $req->invpaymentDateGeneralAgn;
            $payment->paymentAmount = $req->invpaymentAmountGeneralAgn;
            $payment->paymentMethod = $req->invpaymentMethodGeneralAgn;
            $payment->paymentType = $req->invpaymentTypeGeneralAgn;
            $payment->paymentDescription = $req->invpaymentDescriptionGeneralAgn;
            $payment->save();
        }

        return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'subAgentAccount'])->with('message', 'Payment Added Successfully.');
        // } catch (\Throwable $th) {
        //     return back()->with('status', 'Payment cannot be saved, Please try again');
        // }
    }
    public function generalInformationInvoiceVisa($id, $clientId)
    {
        $invoice = visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get()->unique('invoiceId');
        return response()->json([
            'status' => 200,
            'invoiceGeneralVis' => $invoice,
        ]);
    }
    public function generalInformationPaymentVisa($id, $clientId)
    {
        if (is_numeric($id)) {
            $id = (int)$id;
            $id = (string)$id;
        } else {
            $id = (string)$id;
        }
        $payment = visaPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $clientId)->where('invoiceId', '=', $id)->get();
        $userData['paymentGeneralVis'] = $payment;
        echo json_encode($userData);
        exit;
    }
    public function addPaymentInvoiceVisa(Request $req, $id, $userName)
    {
        // try {
        $out_amount = $req->invoutstandingAmountForUpdateVis;
        $inv_Id = $req->invinvoiceIdForPaymentVis;
        $rem_amount = $req->invremainingAmountVis;
        $rem = (int)$rem_amount;
        if ($rem > 0) {
            $outstand = 'Outstanding';
            $rem_amount = $req->invremainingAmountVis;
        } else {
            $outstand = 'Paid';
            $rem_amount = 0;
        }
        if (trim($out_amount) == 'Nothing') {
        } else {
            visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $inv_Id)->where('clientId', '=', $id)->update(['outstandingAmount' =>  $rem_amount, 'status' =>  $outstand]);
            $saveId = session("agency");
            $payment = new visaPayment();
            $payment->agencyId = $saveId;
            $payment->userName = $userName;
            $payment->clientId = $id;
            $payment->invoiceId = $inv_Id;
            $payment->applicationId = $req->payGenAppViewVis;
            $payment->paymentDate = $req->invpaymentDateGeneralVis;
            $payment->paymentAmount = $req->invpaymentAmountGeneralVis;
            $payment->paymentMethod = $req->invpaymentMethodGeneralVis;
            $payment->paymentType = $req->invpaymentTypeGeneralVis;
            $payment->paymentDescription = $req->invpaymentDescriptionGeneralVis;
            $payment->save();
        }

        return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'visaAccount'])->with('message', 'Payment Added Successfully.');
        // } catch (\Throwable $th) {
        //     return back()->with('status', 'Payment cannot be saved, Please try again');
        // }
    }
    public function clientDeleteQuote($id, $clientId)
    {
        try {
            Quote::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'quotes'])->with('message', 'Quotes Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Quotes cannot delete, Please try again');
        }
    }
    public function clientDeleteGeneral($id, $clientId)
    {
        try {
            Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'General Invoice Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'General Invoice cannot be deleted, Please try again');
        }
    }
    public function clientDeleteGeneralSt($id, $clientId)
    {
        try {
            studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'studentAccount'])->with('message', 'Student Invoice Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Student Invoice cannot be deleted, Please try again');
        }
    }
    public function clientDeleteGeneralStVisa($id, $clientId)
    {
        try {
            visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'visaAccount'])->with('message', 'Visa Invoice Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Visa Invoice cannot be deleted, Please try again');
        }
    }
    public function clientDeleteGeneralStVisaColl($id, $clientId)
    {
        try {
            collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'collegeAccount'])->with('message', 'College Invoice Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'College Invoice cannot be deleted, Please try again');
        }
    }
    public function clientDeleteGeneralStVisaCollAg($id, $clientId)
    {
        try {
            agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'subAgentAccount'])->with('message', 'Agent Invoice Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Agent Invoice cannot be deleted, Please try again');
        }
    }
    
}
