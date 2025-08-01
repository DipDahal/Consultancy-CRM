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
use App\Models\bank;
use App\Models\Bankinfo;
use App\Models\Emergency;
use App\Models\Familyinfo;
use App\Models\Personal_info;
use App\Models\Personals;
// use PHPMailer\PHPMailer;

// use Exception;
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';


class Authcontroller extends Controller
{

    public function index()
    {
        return view('registerAgency');
    }
    public function Add(Request $req)
    {
        $users = User::where('agencyId', '=', session('agency'))->count();
        $users = $users + 1;
        // Generate a random string.
        $token = openssl_random_pseudo_bytes(16);

        // Convert the binary data into hexadecimal representation.
        $token = bin2hex($token);
        $futureDate = date('Y-m-d', strtotime('+'.$req->subscription.' year'));
        $req->validate([
            'companyName' => 'required',
            'domain' => 'required|unique:agency,domain',
            'abn' => 'required',
            'shortName' => 'required',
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
            'password' => 'required|min:8|max:15|confirmed',
            'subscription' => 'required',
            'userName' => 'required|unique:users,userName'
        ]);
        // try {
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
        $agency->endDate = $futureDate;
        $agency->save();
        $user = new User();
        $user->userid = $users;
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
        $bank = new bank();
        $bank->agencyId = $agency->id;
        $bank->type = '0';
        $bank->save();
        $bank = new bank();
        $bank->agencyId = $agency->id;
        $bank->type = '1';
        $bank->save();
        $user1 = new Personals();
        $user1->userName = $req->userName;
        $user1->agencyId = $agency->id;
        $user1->save();
        $user2 = new Personal_info();
        $user2->userName =  $req->userName;
        $user2->agencyId = $agency->id;
        $user2->save();
        $user3 = new Emergency;
        $user3->userName =  $req->userName;
        $user3->agencyId = $agency->id;
        $user3->save();
        $user4 = new Bankinfo;
        $user4->userName =  $req->userName;
        $user4->agencyId = $agency->id;
        $user4->save();
        $user5 = new Familyinfo;
        $user5->userName =  $req->userName;
        $user5->agencyId = $agency->id;
        $user5->save();

        Stripe\Stripe::setApiKey("REMOVED_SECRET");

        Stripe\Charge::create([
            "amount" => $req->subscription * 50000,
            "currency" => "usd",
            "source" => $req->stripeToken,
            "description" => "Register Agency"
        ]);
        $message = '<h4>Hi ' . $req->companyName . ',</h4>
        <p>Thanks for getting started with Edutech CRM!<p>
        <P>We need a little more information to complete your registration, including a confirmation of your email address.</P>
        <p><b>Click below to confirm your email address:</b></p>
        ' . url('/') . "/verifyToken/" . $token . "/" . $agency->id . '
        <p>If you have problems, please paste the above URL into your web browser.</p>
        <p>Best regards, the Edutech team</p>';
        $mail = new PHPMailer();
        // set mailer to use smtp
        $mail->isMail();
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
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
        $mail->Body = $message;
        // set address
        $mail->addAddress($req->companyEmail);

        if ($mail->Send()) {
            return back()->with('status', 'Your Agency is Registerd successfully.Check mail for Activating Account.');
        } else {
            return back()->with('status', 'Their is a problem while sending token.Please wait until admin activate your account.');
        }
        $mail->smtpClose();
    }
    public function verify($token, $id)
    {
        $agency = agency::find($id);
        if ($agency->auth_token == $token) {
            if ($agency->status == 0) {
                $agency->status = '1';
                $agency->update();
                return redirect('/Agency/login')->with('status', 'Agency Activated Successfully.');
            } else {
                return back();
            }
        } else {
            return back();
        }
    }
    public function login($id)
    {
        $agency = agency::find($id);
        if ($agency != "") {
            return view('loginAgency', ['agency' => $agency]);
        } else {
            return back();
        }
    }
    public function forgotView($id)
    {
        $agency = agency::find($id);
        if ($agency != "") {
            if($agency->status == 0){
                return redirect('/Agency/'.$id.'/login')->with('Activation','Please activate your agency to login.');
            }else{

                return view('forgot', ['agency' => $agency]);
            }
        } else {
            return back();
        }
    }
    public function forgot($id, Request $req)
    {
        $user = User::where('email', '=', $req->email)->where('agencyId', '=', $id)->get();
        $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < 8; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }

        if ($user->count() > 0) {
            $message = '<h4>Dear ' .$user[0]->name. ",</h4>
        <P>Please don't share your password to anyone.</P>
        <p><b>Your new password is:</b></p>
         ".implode($pass)."<p>Best regards, the Edutech team</p>";
            $mail = new PHPMailer();
            // set mailer to use smtp
            $mail->isMail();
            // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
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
            $mail->Body = $message;
            // set address
            $mail->addAddress($user[0]->email);

            if ($mail->Send()) {
                $user[0]->password = Hash::make(implode($pass));
                $user[0]->update();
                return redirect('/Agency/'.$id.'/login')->with('status', 'Please check your mail for the password.');
            } else {
                return back()->with('status', 'Their is a problem while sending password. Please contact your agency administrator for new password.');
            }
            $mail->smtpClose();
        } else {
            return back()->with('status', 'The email is not registered yet. Please recheck your email.');
        }
    }
    public function check($id, Request $req)
    {

        $req->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $agency = agency::find($id);
        if ($agency->status == '1') {

            $user = User::where('email', '=', $req->email)->where('agencyId', '=', $id)->first();
            if (!$user) {
                return back()->with('fail', 'Invalid Credentials!');
            } else {
                if (Hash::check($req->password, $user->password)) {
                    $token = bin2hex(random_bytes(16));
                    $req->session()->put('LoggedIn', $user->userName);
                    $req->session()->put('agency', $agency->id);
                    $req->session()->put('session_id', $token);
                    $user->session_id = $token;
                    $user->update();
                    return redirect('/home');
                } else {
                    return back()->with('fail', 'Invalid Credentialsss!');
                }
            }
        } else {
            return redirect('Agency/' . $id . '/login')->with('Activation', 'Please activate your agency to login.');
        }
    }
    public function resend($id)
    {


        // echo $id;
        // Generate a random string.
        $token = openssl_random_pseudo_bytes(16);

        // Convert the binary data into hexadecimal representation.
        $token = bin2hex($token);
        $agency = agency::find($id);
        if ($agency != "") {
            if ($agency->status == 0) {

                $message = '<h4>Hi ' . $agency->name . ',</h4>
        <p>Thanks for getting started with Edutech CRM!<p>
        <P>We need a little more information to complete your registration, including a confirmation of your email address.</P>
        <p><b>Click below to confirm your email address:</b></p>
        ' . url('/') . "/verifyToken/" . $token . "/" . $agency->id . '
        <p>If you have problems, please paste the above URL into your web browser.</p>
        <p>Best regards, the Edutech team</p>';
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
                $mail->Subject = "Verification";
                // set sender email
                $mail->setFrom("info@encsfood.com");
                // set body
                $mail->isHTML(true);
                $mail->Body = $message;
                // set address
                $mail->addAddress($agency->email);

                if ($mail->Send()) {
                    $agency->auth_token = $token;
                    $agency->update();
                    return redirect('Agency/' . $id . '/login')->with('status', 'Your Activation Mail is send to your Account.Check mail for Activating Account.');
                } else {
                    echo "failed";
                }
                $mail->smtpClose();
            } else {
                return redirect('Agency/' . $id . '/login')->with('status', 'The Agency is already activated.');
            }
        } else {
            return back();
        }
    }
    public function logout()
    {
        if (session()->has('LoggedIn') && session('agency')) {
            $agency = session('agency');
            session()->pull('LoggedIn');
            session()->pull('agency');
            session()->pull('session_id');
            return redirect('Agency/' . $agency . '/login');
        }
    }
    public function AgencyLogin()
    {
        return view('Agency-Login');
    }
    public function AgencyCheck(Request $req)
    {
        $req->validate([
            'domain' => 'required|exists:agency,domain'
        ]);
        $agency = agency::where('domain', '=', $req->domain)->get();
        // return json_encode($agency);
        return redirect('Agency/' . $agency[0]->id . '/login/');
    }
}
