<?php

namespace App\Http\Controllers;

use App\Models\agentInvoice;
use App\Models\agentPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubagentController extends Controller
{
    //College Invoice Controller
    public function descriptionHoverGeneralStudentCollege($id, $clientId)
    {
        $General = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['dataStudentCollegeAg'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function outstandingAmountChangeInvoiceStudentCollege($id, $clientId)
    {
        $quote = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'outstandingAmountChangeStudentCollegeAg' => $quote,
        ]);
    }
    public function assignInvoiceGeneralPaymentStudentCollege($clientId)
    {
        $General = agentInvoice::select('invoiceId','outstandingAmount')->where('outstandingAmount', '!=', 0)->where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $clientId)->distinct()->get();
        $assignStatus['statusdataStudentCollegeAg'] = $General;
        echo json_encode($assignStatus);
        exit;
    }
    public function addPaymentDataGeneralStudentCollege(Request $req, $id, $userName)
    {
        // try {
            $out_amount = $req->outstandingAmountForUpdateStudentCollegeAg;
            $inv_Id = $req->invoiceIdForPaymentStudentCollegeAg;
            $rem_amount = $req->remainingAmountStudentCollegeAg;
            $rem = (int)$rem_amount;
            if($rem > 0){
                $outstand = 'Outstanding';
                $rem_amount = $req->remainingAmountStudentCollegeAg;
            }
            else{
                $outstand = 'Paid';
                $rem_amount = 0;
            }
            if(trim($out_amount) == 'Nothing'){
                
            }
            else{
                agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $inv_Id)->where('clientId', '=', $id)->update(['outstandingAmount' =>  $rem_amount, 'status' =>  $outstand]);
            }
            $saveId = session("agency");
            $payment = new agentPayment();
            $payment->agencyId = $saveId;
            $payment->userName = $userName;
            $payment->clientId = $id;
            $payment->invoiceId = $inv_Id;
            $payment->applicationId = $req->paymentApplication;
            $payment->applications = $req->paymentApplication;
            $payment->paymentDate = $req->paymentDateGeneralStudentCollegeAg;
            $payment->paymentAmount = $req->paymentAmountGeneralStudentCollegeAg;
            $payment->paymentMethod = $req->paymentMethodGeneralStudentCollegeAg;
            $payment->paymentType = $req->paymentTypeGeneralStudentCollegeAg;
            $payment->paymentDescription = $req->paymentDescriptionGeneralStudentCollegeAg;
            $payment->save();
            return redirect()->back()->withInput(['tab' => 'accounts','tab1' => 'subAgentAccount'])->with('message', 'Payment Added Successfully.');
        // } catch (\Throwable $th) {
        //     return back()->with('status', 'Payment cannot be saved, Please try again');
        // }
    }
    public function addPaymentDataGeneralStudentCollegePayOnly(Request $req, $id, $userName)
    {
        try {
            $inv_Id = $req->invoiceIdForPaymentStudentCollegeAgPO;
            $invoiceOrNot = $req->paymentInvoiceIdPOStColAg;
            $idd = $req->iddPOStColAg;

            $saveId = session("agency");
            if ($invoiceOrNot != 'Uninvoiced') {
                return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'subAgentAccount'])->with('message', 'Payment is Invoiced, Cannot Be edited.');
            }
            $invoice = [
                'agencyId' => $saveId,
                'userName' => $userName,
                'clientId' => $id,
                'invoiceId' => $inv_Id,
                'applicationId' => $req->paymentApplicationAgPo,
                'applications' => $req->paymentApplicationAgPo,
                'paymentDate' => $req->paymentDateGeneralStudentCollegeAgPO,
                'paymentAmount' => $req->paymentAmountGeneralStudentCollegeAgPO,
                'paymentMethod' => $req->paymentMethodGeneralStudentCollegeAgPO,
                'paymentType' => $req->paymentTypeGeneralStudentCollegeAgPO,
                'paymentDescription' => $req->paymentDescriptionGeneralStudentCollegeAgPO
            ];
            $row = DB::table('agent_payments')->where('id', $idd)->update($invoice);
            if ($row == '' || $row == null) {
                DB::table('agent_payments')->insert($invoice);
                return redirect()->back()->withInput(['tab' => 'accounts','tab1' => 'subAgentAccount'])->with('message', 'Payment Added Successfully.');
            }
            return redirect()->back()->withInput(['tab' => 'accounts','tab1' => 'subAgentAccount'])->with('message', 'Payment Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }
    public function changeStatusForPaymentStudentCollege(Request $req, $clientId)
    {
        try {
            $id = $req->invoiceIdForStatusInputStudentCollegeAg;
            $payIddd = $req->idPaymentStudentCollegeAg;
            $payId = $req->payAmtGenColAg;
            if($payId != ""){
                $aaam = floatval($payId);
            }else{
                $aaam = floatval(0);
            }
            // agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  '0','status' => 'Paid']);
            agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $payIddd)->where('clientId', '=', $clientId)->update(['invoiceId' =>  $id]);
            // $user->save();
            $amountCal = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get()->unique('invoiceId');
            $payAmount = $aaam;
            $remamount = floatval(0);
            if($amountCal != '' || $amountCal != null || isset($amountCal)){
                foreach($amountCal as $retamount){
                    $totalAmount = floatval($retamount->finalTotal);
                    $outAmount = floatval($retamount->outstandingAmount);
                }
                $remamount = $outAmount - $payAmount;
            }
            if($remamount>0){
                agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  $remamount,'status' => 'Outstanding']);
            }
            else{
                agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->update(['outstandingAmount' =>  $remamount,'status' => 'Paid']);
            }
            return redirect()->back()->withInput(['tab' => 'accounts','tab1' => 'subAgentAccount'])->with('message', 'Invoice Changes Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Error Occur!! Try again']);
        }
    }
    public function addDataGeneralStudentCollege(Request $req, $id, $userName)
    {
        // try {
            $agen = session("agency");
            $inv = DB::table('agent_invoices')->max('invoiceId');
            $maxId = intval($inv);
            $invoiceIdHidden = $req->invoiceGeneralHiddenStVisaCollAg;
            if ($invoiceIdHidden != '') {
                $invoiceId = $req->invoiceGeneralHiddenStVisaCollAg;
            } else {
                $invoiceId = $maxId + 1;
            }
            $userName = $userName;
            $invoiceId = $invoiceId;
            $applications = $req->invoiceApplicationAg;
            $invoiceDate = $req->dateCollegeAg;
            $tution = $req->tutionFeeAg;
            $description = $req->descriptionAg;
            $commissionPercent = $req->commissionAg;
            $commissionAmount = $req->commissionAmountAg;
            $commissionGST = $req->commissionGSTAg;
            $dueDate = $req->dueDateCollegeAg;
            $add = floatval($req->commissionAmountAg);
            $gst =  floatval($req->commissionGSTAg);
            $total = $add + $gst;
            $outstandingAmount = $total;
            $invoice = [
                'agencyId' => $agen,
                'invoiceId' => $invoiceId,
                'userName' => $userName,
                'clientId' => $id,
                'invoiceId' => $invoiceId,
                'applications' => $applications,
                'applicationId' => $applications,
                'invoiceDate' => $invoiceDate,
                'tution' => $tution,
                'description' => $description,
                'commissionPercent' => $commissionPercent,
                'commissionAmount' => $commissionAmount,
                'commissionGST' => $commissionGST,
                'dueDate' => $dueDate,
                'outstandingAmount' => $outstandingAmount
            ];
            if ($invoiceIdHidden != '') {
                DB::table('agent_invoices')->where('invoiceId', $invoiceIdHidden)->update($invoice);
            } else {
                DB::table('agent_invoices')->insert($invoice);
            }
            return redirect()->back()->withInput(['tab' => 'accounts','tab1' => 'subAgentAccount'])->with('message', 'Invoice Added Successfully.');
        // } catch (\Throwable $th) {
        //     return back()->with('status', 'Invoice cannot be saved, Please try again');
        // }
    }

    // for future
    public function outstandingAmountChangeInvoiceStudentFutureCollege($id, $clientId)
    {
        $quote = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->first();
        return response()->json([
            'status' => 200,
            'outstandingAmountChangeStudentFutureCollegeAg' => $quote,
        ]);
    }
    public function descriptionHoverGeneralStudentFutureCollege($id, $clientId)
    {
        $General = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['dataStudentFutureCollegeAg'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function addPaymentDataGeneralStudentFutureCollege(Request $req, $id, $userName)
    {
        try {
            $out_amount = $req->outstandingAmountForUpdateStudentFutureCollegeAg;
            $inv_Id = $req->invoiceIdForPaymentStudentFutureCollegeAg;
            $rem_amount = $req->remainingAmountStudentFutureCollegeAg;
            $rem = (int)$rem_amount;
            if($rem > 0){
                $outstand = 'Outstanding';
                $rem_amount = $req->remainingAmountStudentFutureCollegeAg;
            }
            else{
                $outstand = 'Paid';
                $rem_amount = 0;
            }
            if(trim($out_amount) == 'Nothing'){
                
            }
            else{
                agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $inv_Id)->where('clientId', '=', $id)->update(['outstandingAmount' =>  $rem_amount, 'status' =>  $outstand]);
            }
            $saveId = session("agency");
            $payment = new agentPayment();
            $payment->agencyId = $saveId;
            $payment->userName = $userName;
            $payment->clientId = $id;
            $payment->invoiceId = $inv_Id;
            $payment->applicationId = $req->invoiceApplicationFutureAg;
            $payment->applications = $req->invoiceApplicationFutureAg;
            $payment->paymentDate = $req->paymentDateGeneralStudentFutureCollegeAg;
            $payment->paymentAmount = $req->paymentAmountGeneralStudentFutureCollegeAg;
            $payment->paymentMethod = $req->paymentMethodGeneralStudentFutureCollegeAg;
            $payment->paymentType = $req->paymentTypeGeneralStudentFutureCollegeAg;
            $payment->paymentDescription = $req->paymentDescriptionGeneralStudentFutureCollegeAg;
            $payment->save();
            return redirect()->back()->withInput(['tab' => 'accounts','tab1' => 'subAgentAccount'])->with('message', 'Payment Added Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Payment cannot be saved, Please try again');
        }
    }
}
