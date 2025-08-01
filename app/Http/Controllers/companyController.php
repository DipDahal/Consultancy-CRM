<?php

namespace App\Http\Controllers;


use App\Models\bank;
use App\Models\User;
use App\Models\agency;
use Illuminate\Http\Request;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use Stripe;

require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';
class companyController extends Controller
{
    public function profile()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        return view('companyProfile', ['AuthUser' => $AuthUser[0], 'Agency' => $Agency]);
    }
    public function profileUpdate(Request $req)
    {
        try {
            if ($req->file('logo') != "") {
                $fileTmpName = time() . '-crm' . $req->file('logo')->getClientOriginalName();
            }
            $Agency = agency::find(session('agency'));
            $Agency->name = $req->name;
            $Agency->phone = $req->phone;
            $Agency->email = $req->email;
            $Agency->ABN = $req->ABN;
            $Agency->website = $req->website;
            $Agency->street = $req->street;
            $Agency->postcode = $req->postcode;
            $Agency->subrub = $req->subrub;
            $Agency->state = $req->state;
            $Agency->country = $req->country;
            if ($req->file('logo') != "") {
                $Agency->logo = '/storage/companylogo/' . $fileTmpName;
                $req->file('logo')->move(public_path('/storage/companylogo'), $fileTmpName);
            }
            $Agency->companyDescription = $req->description;
            $Agency->update();
            return back()->with('status', 'Company Profile Updated Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while Updating Company Profile.');
        }
    }
    public function sendmail()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        return view('settingMailsend', ['AuthUser' => $AuthUser[0], 'Agency' => $Agency]);
    }
    public function sendMailsetting(Request $req)
    {

        $mail = new PHPMailer();
        // set mailer to use smtp
        $mail->isMail();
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
        $mail->Subject = $req->subject;
        // set sender email
        $mail->setFrom("info@encsfood.com");
        // set body
        $mail->isHTML(true);
        $mail->Body = $req->message;
        // set address
        $mail->addAddress($req->client);
        //add attachment

        if ($mail->Send()) {
            return back()->with('status', 'Message send successfully.');
        } else {
            return back()->with('status', 'Message send successfully.');
        }
        $mail->smtpClose();
    }
    public function subscription()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        return view('renewsubscription', ['AuthUser' => $AuthUser[0], 'Agency' => $Agency]);
    }
    public function bank()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        return view('bankdetails', ['AuthUser' => $AuthUser[0], 'Agency' => $Agency]);
    }
    public function bankUpdate(Request $req)
    {
        $req->validate([
            'type' => 'required|numeric|digits_between:-1,2',
            'name' => 'required',
            'accountName' => 'required',
            'accountNumber' => 'required'

        ]);
        try{

            $bank = bank::where('agencyId','=',session('agency'))->where('type','=',$req->type)->first();
            $bank->name = $req->name;
            $bank->accnumber = $req->accountNumber;
            $bank->accname = $req->accountName;
            $bank->bsb = $req->BSB;
            $bank->description = $req->description;
            $bank->update();
            return back()->with('status','Bank updated Successfully.');
        }catch(\Exception $e){
            return back()->with('status','Their is a problem while updating bank.');
        }

    }
    public function bankDetails(){
        $bank = bank::where('agencyId','=',session('agency'))->get();
        return response()->json([
            'status'=>200,
            'bank'=>$bank
        ]);
    }
    public function subscriptionUpdate(Request $req){
        $Agency = agency::find(session('agency'));
        $Agency->endDate = date('Y-m-d', strtotime($Agency->endDate. '+'.$req->duration.'years'));
        $Agency->update();
        $Amount = ($req->duration * 50000)+($Agency->userLimit * 1000);

        Stripe\Stripe::setApiKey("REMOVED_SECRET");

        Stripe\Charge::create([
            "amount" => $Amount,
            "currency" => "usd",
            "source" => $req->stripeToken,
            "description" => "This payment is tested purpose"
        ]);

    }
}
