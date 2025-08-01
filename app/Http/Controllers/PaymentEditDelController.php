<?php

namespace App\Http\Controllers;

use App\Models\agency;
use App\Models\agentPayment;
use App\Models\collegePayment;
use App\Models\lead;
use App\Models\Payment;
use App\Models\studentPayment;
use App\Models\visaPayment;
use Illuminate\Http\Request;

class PaymentEditDelController extends Controller
{
    public function editPayGen($id, $clientId)
    {
        $General = Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['editInvGen'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function printPayGeneral($id, $inv_id)
    {
        $payment = Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('id', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $paymentUniq = Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('id', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        $agType = 'General';
        return view('invoice/payGen', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'payment' => $payment,
            'paymentUniq' => $paymentUniq,
            'invType' => $agType
        ]);
    }
    public function deletePayGeneral($id, $clientId)
    {
        try {
            Payment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'general'])->with('message', 'General Payment Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'General Payment cannot be deleted, Please try again');
        }
    }
    public function editPayGenSt($id, $clientId)
    {
        $General = studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['editInvGenSt'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function printPayGeneralSt($id, $inv_id)
    {
        $payment = studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('id', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $paymentUniq = studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('id', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        $agType = 'Student';
        return view('invoice/payGen', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'payment' => $payment,
            'paymentUniq' => $paymentUniq,
            'invType' => $agType
        ]);
    }
    public function deletePayGeneralSt($id, $clientId)
    {
        try {
            studentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'studentAccount'])->with('message', 'Student Payment Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Student Payment cannot be deleted, Please try again');
        }
    }
    public function editPayGenStCol($id, $clientId)
    {
        $General = collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['editInvGenStCol'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function printPayGeneralStCol($id, $inv_id)
    {
        $payment = collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('id', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $paymentUniq = collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('id', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        $agType = 'College';
        return view('invoice/payGen', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'payment' => $payment,
            'paymentUniq' => $paymentUniq,
            'invType' => $agType
        ]);
    }
    public function deletePayGeneralStCol($id, $clientId)
    {
        try {
            collegePayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'collegeAccount'])->with('message', 'College Payment Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'College Payment cannot be deleted, Please try again');
        }
    }
    public function editPayGenStColAg($id, $clientId)
    {
        $General = agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['editInvGenStCol'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function printPayGeneralStColAg($id, $inv_id)
    {
        $payment = agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('id', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $paymentUniq = agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('id', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        $agType = 'Agent';
        return view('invoice/payGen', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'payment' => $payment,
            'paymentUniq' => $paymentUniq,
            'invType' => $agType
        ]);
    }
    public function deletePayGeneralStColAg($id, $clientId)
    {
        try {
            agentPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'subAgentAccount'])->with('message', 'Agent Payment Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Agent Payment cannot be deleted, Please try again');
        }
    }
    public function editPayGenStColAgVis($id, $clientId)
    {
        $General = visaPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['editInvGenStColVis'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function printPayGeneralStColAgVis($id, $inv_id)
    {
        $payment = visaPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('id', '=', $inv_id)->orderBy('updated_at', 'DESC')->get();
        $paymentUniq = visaPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('clientId', '=', $id)->where('id', '=', $inv_id)->orderBy('updated_at', 'DESC')->get()->unique('invoiceId');
        
        $clientView = lead::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->first();
        $Agency = agency::find(session('agency'));
        $agType= 'Visa';
        return view('invoice/payGen', [
            'Agency'=>$Agency,
            'clientView' => $clientView,
            'payment' => $payment,
            'paymentUniq' => $paymentUniq,
            'invType' => $agType
        ]);
    }
    public function deletePayGeneralStColAgVis($id, $clientId)
    {
        try {
            visaPayment::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('id', '=', $id)->where('clientId', '=', $clientId)->delete();
            return redirect()->back()->withInput(['tab' => 'accounts', 'tab1' => 'visaAccount'])->with('message', 'Visa Payment Deleted Successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Visa Payment cannot be deleted, Please try again');
        }
    }
}
