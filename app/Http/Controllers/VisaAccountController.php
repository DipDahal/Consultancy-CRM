<?php

namespace App\Http\Controllers;

use App\Models\visaInvoice;
use App\Models\visaPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisaAccountController extends Controller
{
    public function descriptionHoverGeneralStudent($id, $clientId)
    {
        $General = visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['dataStudentVis'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function outstandingAmountChangeInvoiceStudent($id, $clientId)
    {
        $quote = visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'outstandingAmountChangeStudentVis' => $quote,
        ]);
    }
    public function assignInvoiceGeneralPaymentStudent($clientId)
    {
        $General = visaInvoice::select('invoiceId', 'outstandingAmount')->where('outstandingAmount', '>', 0)->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $clientId)->distinct()->get();
        $assignStatus['statusdataStudentVis'] = $General;
        echo json_encode($assignStatus);
        exit;
    }
    public function addPaymentDataGeneralStudent(Request $req, $id, $userName)
    {
        // try {
        $out_amount = $req->outstandingAmountForUpdateStudentVis;
        $inv_Id = $req->invoiceIdForPaymentStudentVis;
        $rem_amount = $req->remainingAmountStudentVis;
        $rem = (int)$rem_amount;
        if ($rem > 0) {
            $outstand = 'Outstanding';
            $rem_amount = $req->remainingAmountStudentVis;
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
            $payment->applications = $req->paymentApplicationInv;
            $payment->applicationId = $req->paymentApplicationInv;
            $payment->paymentDate = $req->paymentDateGeneralStudentVis;
            $payment->paymentAmount = $req->paymentAmountGeneralStudentVis;
            $payment->paymentMethod = $req->paymentMethodGeneralStudentVis;
            $payment->paymentType = $req->paymentTypeGeneralStudentVis;
            $payment->paymentDescription = $req->paymentDescriptionGeneralStudentVis;
            $payment->save();
        }

        return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'visaAccount'])->with('message', 'Payment Added Successfully.');
        // } catch (\Throwable $th) {
        //     return back()->with('status', 'Payment cannot be saved, Please try again');
        // }
    }
    public function addPaymentDataGeneralStudentPayOnly(Request $req, $id, $userName)
    {
        // try {
            $inv_Id = $req->invoiceIdForPaymentStudentVisPO;
            $invoiceOrNot = $req->paymentInvoiceIdPOStColAgVis;
            $idd = $req->iddPOStColAgVis;

            $saveId = session("agency");
            if ($invoiceOrNot != 'Uninvoiced') {
                return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'subAgentAccount'])->with('message', 'Payment is Invoiced, Cannot Be edited.');
            }
            $invoice = [
                'agencyId' => $saveId,
                'userName' => $userName,
                'clientId' => $id,
                'invoiceId' => $inv_Id,
                'applications' => $req->paymentApplicationInvPO,
                'applicationId' => $req->paymentApplicationInvPO,
                'paymentDate' => $req->paymentDateGeneralStudentVisPO,
                'paymentAmount' => $req->paymentAmountGeneralStudentVisPO,
                'paymentMethod' => $req->paymentMethodGeneralStudentVisPO,
                'paymentType' => $req->paymentTypeGeneralStudentVisPO,
                'paymentDescription' => $req->paymentDescriptionGeneralStudentVisPO
            ];
            $row = DB::table('visa_payments')->where('id', $idd)->update($invoice);
            if ($row == '' || $row == null) {
                DB::table('visa_payments')->insert($invoice);
                return redirect()->back()->withInput(['tab' => 'accounts','tab1' => 'visaAccount'])->with('message', 'Payment Added Successfully.');
            }
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'visaAccount'])->with('message', 'Payment Updated Successfully.');
        // } catch (\Throwable $th) {
        //     return back()->with('status', 'Payment cannot be saved, Please try again');
        // }
    }
    public function changeStatusForPaymentStudent(Request $req, $clientId)
    {
        try {
            $id = $req->invoiceIdForStatusInputStudentVis;
            $paymentId = $req->idPaymentStudentVis;
            $payId = $req->payAmtGenStuVis;
            if ($payId != "") {
                $aaam = floatval($payId);
            } else {
                $aaam = floatval(0);
            }
            // studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  '0','status' => 'Paid']);
            visaPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $paymentId)->where('clientId', '=', $clientId)->update(['invoiceId' =>  $id]);
            // $user->save();
            $amountCal = visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get()->unique('invoiceId');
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
                visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  $remamount, 'status' => 'Outstanding']);
            } else {
                visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  $remamount, 'status' => 'Paid']);
            }
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'visaAccount'])->with('message', 'Invoice Changes Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Error Occur!! Try again']);
        }
    }
    
    public function addDataGeneralStudent(Request $req, $id, $userName)
    {
        try {
            $saveId = session("agency");
            $inv = DB::table('visa_invoices')->max('invoiceId');
            $maxId = intval($inv);
            $QuoteIdHidden = $req->quoteIdDataStVis;
            $invoiceIdHidden = $req->invoiceGeneralHiddenStVisa;
            if ($invoiceIdHidden != '') {
                $invoiceId = $req->invoiceGeneralHiddenStVisa;
            } else {
                $invoiceId = $maxId + 1;
            }
            $invoiceApplication = $req->paymentApplicationAnother;
            $invoiceDate = $req->invoiceDateGeneralStudentVis;
            $invoiceDesc = $req->invoicedescriptionGeneralStudentVis;
            $invoiceDueDate = $req->invoiceDueDateGeneralStudentVis;
            $invoiceAmount = $req->amountGeneralStudentVis;
            $invoiceGST =  $req->gst_valGeneralStudentVis;
            $invoiceSubTotal = $req->sub_totalGeneralStudentVis;
            $invoiceGstTotal = $req->tax_amountGeneralStudentVis;
            $invoiceFinalTotal = $req->total_amountGeneralStudentVis;
            for ($i = 0; $i < count($invoiceDesc); $i++) {
                $invoice = [
                    'sno' => $i,
                    'agencyId' => $saveId,
                    'invoiceId' => $invoiceId,
                    'userName' => $userName,
                    'clientId' => $id,
                    'applications' => $invoiceApplication,
                    'applicationId' => $invoiceApplication,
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
                    $row = DB::table('visa_invoices')->where('invoiceId', $invoiceIdHidden)->where('sno', $i)->update($invoice);
                    if ($row == '' || $row == null) {
                        DB::table('visa_invoices')->insert($invoice);
                    }
                } else {
                    DB::table('visa_invoices')->insert($invoice);
                }
            }
            $data = visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('invoiceId', '=', $invoiceIdHidden)->count();
            $viewCount = count($invoiceDesc);
            if ($data > $viewCount) {
                $delCnt = $data - $viewCount;
                for ($j = $viewCount; $j <= $data; $j++) {
                    DB::table('visa_invoices')->where('invoiceId', $invoiceIdHidden)->where('sno', $j)->delete();
                }
            }
            if ($QuoteIdHidden != '') {
                DB::table('quotes')->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', $QuoteIdHidden)->update(['stage' => 'Invoiced']);
            }
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'visaAccount'])->with('message', 'Invoice Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Invoice cannot be saved, Please try again');
        }
    }

    // for future
    public function outstandingAmountChangeInvoiceStudentFuture($id, $clientId)
    {
        $quote = visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'outstandingAmountChangeStudentFutureVis' => $quote,
        ]);
    }
    public function descriptionHoverGeneralStudentFuture($id, $clientId)
    {
        $General = visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['dataStudentFutureVis'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function addPaymentDataGeneralStudentFuture(Request $req, $id, $userName)
    {
        try {
        $out_amount = $req->outstandingAmountForUpdateStudentFutureVis;
        $inv_Id = $req->invoiceIdForPaymentStudentFutureVis;
        $rem_amount = $req->remainingAmountStudentFutureVis;
        $rem = (int)$rem_amount;
        if ($rem > 0) {
            $outstand = 'Outstanding';
            $rem_amount = $req->remainingAmountStudentFutureVis;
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
            $payment->applications = $req->paymentApplicationFut;
            $payment->applicationId = $req->paymentApplicationFut;
            $payment->paymentDate = $req->paymentDateGeneralStudentFutureVis;
            $payment->paymentAmount = $req->paymentAmountGeneralStudentFutureVis;
            $payment->paymentMethod = $req->paymentMethodGeneralStudentFutureVis;
            $payment->paymentType = $req->paymentTypeGeneralStudentFutureVis;
            $payment->paymentDescription = $req->paymentDescriptionGeneralStudentFutureVis;
            $payment->save();
        }

        return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'visaAccount'])->with('message', 'Payment Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }
}
