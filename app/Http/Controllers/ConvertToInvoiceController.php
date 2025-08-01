<?php

namespace App\Http\Controllers;

use App\Models\agentInvoice;
use App\Models\collegeInvoice;
use App\Models\Invoice;
use App\Models\Quote;
use App\Models\studentInvoice;
use App\Models\visaInvoice;
use Illuminate\Http\Request;

class ConvertToInvoiceController extends Controller
{
    public function addFromQuoteGeneral($id, $clientId)
    {
        $General = Quote::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['convertToInvoiceGeneral'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function editInvoiceGenerals($id, $clientId)
    {
        $General = Invoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['editInvoiceGeneral'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function editInvoiceGeneralsSt($id, $clientId)
    {
        $General = studentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['editInvoiceGeneralSt'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function editInvoiceGeneralsStVisa($id, $clientId)
    {
        $General = visaInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['editInvoiceGeneralStVisa'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function editInvoiceGeneralsStVisaColl($id, $clientId)
    {
        $General = collegeInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['editInvoiceGeneralStVisaColl'] = $General;
        echo json_encode($userData);
        exit;
    }
    public function editInvoiceGeneralsStVisaCollAg($id, $clientId)
    {
        $General = agentInvoice::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->where('invoiceId', '=', $id)->where('clientId', '=', $clientId)->get();
        $userData['editInvoiceGeneralStVisaCollAg'] = $General;
        echo json_encode($userData);
        exit;
    }
    
}
