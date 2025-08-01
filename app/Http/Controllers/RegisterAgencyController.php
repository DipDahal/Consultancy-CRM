<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe;
use App\Models\agency;
use App\Models\User;
use App\Models\agent;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Hash;
use App\Models\Bankinfo;
use App\Models\Emergency;
use App\Models\Personals;
use App\Models\Familyinfo;
use App\Models\Personal_info;


// use Exception;
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

class RegisterAgencyController extends Controller
{
    public function index(){
        return view('registerAgency');
    }
    public function Add(Request $req)
    {
        // Generate a random string.
        $token = openssl_random_pseudo_bytes(16);

        // Convert the binary data into hexadecimal representation.
        $token = bin2hex($token);
        $req->validate([
            'companyName' => 'required',
            'shortName'=>'required',
            'domain' => 'required|unique:agency,domain',
            'abn' => 'required',
            'companyEmail' => 'required|email|unique:agency,email',
            'companyPhone' => 'required|numeric|',
            'country' => 'required',
            'street' => 'required',
            'state' => 'required',
            'postcode' => 'required',
            'subrub' => 'required',
            'firstName' => 'required',
            'lastName' => 'required',
            'adminEmail' => 'required|email|unique:users,email',
            'gender' => 'required',
            'password' => 'required|min:8|max:15',
            'subscription' => 'required',
            'userName'=>'required|unique:users,userName'
        ]);
        try {

            $agency = new agency();
            $agency->name = $req->companyName;
            $agency->shortName = $req->shortName;
            $agency->ABN = $req->abn;
            $agency->domain = $req->domain;
            $agency->email = $req->companyEmail;
            $agency->phone = $req->companyPhone;
            $agency->country = $req->country;
            $agency->street = $req->street;
            $agency->state = $req->state;
            $agency->subrub = $req->subrub;
            $agency->postcode = $req->postcode;
            $agency->userlimit = '2';
            $agency->status = '0';
            $agency->auth_token = $token;
            $agency->subscription = $req->subscription;
            $agency->save();
            $user = new User();
            $user->agencyId = $agency->id;
            $user->firstName = $req->firstName;
            $user->middleName = $req->middleName;
            $user->lastName = $req->lastName;
            $user->userName = $req->userName;
            $user->sex = $req->gender;
            $user->email = $req->adminEmail;
            $user->userType = "Branch Admin";
            $user->primaryBranch = "Head office";
            $user->replyEmail = $req->replyEmail;
            $user->password = Hash::make($req->password);
            $user->save();
                $user1 = new Personals();
            $user1->userName = $req->username;
            $user1->agencyId = session('agency');
            $user1->save();
            $user2 = new Personal_info();
            $user2->userName =  $req->username;
            $user2->agencyId = session('agency');
            $user2->save();
            $user3 = new Emergency;
            $user3->userName =  $req->username;
            $user3->agencyId = session('agency');
            $user3->save();
            $user4 = new Bankinfo;
            $user4->userName =  $req->username;
            $user4->agencyId = session('agency');
            $user4->save();
            $user5 = new Familyinfo;
            $user5->userName =  $req->username;
            $user5->agencyId = session('agency');
            $user5->save();
            Stripe\Stripe::setApiKey("REMOVED_SECRET");

            Stripe\Charge::create([
                "amount" => $req->subscription * 50000,
                "currency" => "usd",
                "source" => $req->stripeToken,
                "description" => "This payment is tested purpose"
            ]);
            $message = '<p>Dear ' . $req->firstName. ' '.$req->middleName.' '.$req->lastName.',</p>';
            $mail = new PHPMailer();
            // set mailer to use smtp
            $mail->isSMTP();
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
            $mail->Subject = "Verification";
            // set sender email
            $mail->setFrom("info@encsfood.com");
            // set body
            $mail->isHTML(true);
            $mail->Body = $message."<br>https://localhost:8000/verifyToken/".$token."/".$agency->id;
            // set address
            $mail->addAddress($req->companyEmail);

            if ($mail->Send()) {
                return back()->with('status','Your Agency is Registerd successfully.Check mail for Activating Account.');
            }
            $mail->smtpClose();
        }catch(\Exception $e){
            return back()->with('status','Their is a problem while Registering Agency!');
        }


    }
    public function verify($token,$id){
        $agency = agency::find($id);
        if($agency->auth_token == $token ){
            if($agency->status == 0){
                $agency->status = '1';
                $agency->update();
                return redirect('registerAgency')->with('status','Agency Activated Successfully.');
            }else{
                return back();
            }
        }else{
            return back();
        }
    }
}


