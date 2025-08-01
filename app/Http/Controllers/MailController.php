<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\emailTemplate;
use Illuminate\Support\Facades\Mail;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use App\Models\lead;
use App\Models\mailSend;
use Illuminate\Support\Facades\Auth;
use App\Models\agency;
use App\Models\User;


require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

class MailController extends Controller
{
    public function index()
    {
        $AuthUser = User::where('userName','=',session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $template = emailTemplate::where('agencyId','=',session('agency'))->get();
        return view('sendMail', ['template' => $template,'AuthUser'=>$AuthUser[0],'Agency'=>$Agency]);
    }
    public function sendMail(Request $req)
    {
        $lead = lead::find($req->client);
        $email = new mailSend();
        $message = '<p>Dear ' . $lead->firstName . ',</p>'. $req->message;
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
        $mail->Body = $message;
        // set address
        $mail->addAddress($lead->emailAddress);
        //add attachment
        if($req->file('attachment') != ""){
        $fileName = array();
        foreach($req->file('attachment') as $attachment){

            $fileTmpName = time().'-crm'.$attachment->getClientOriginalName();
             $attachment->storeAs('public/attachment/',$fileTmpName);
             $mail->addAttachment($attachment->getPathName(),$attachment->getClientOriginalName());
             $Name = "public/attachment/". $fileTmpName;
             $fileName = array_merge($fileName,[$Name]);

        }
        $fileName = json_encode($fileName);

    }


        if ($mail->Send()) {


            try{
            $email->to = $lead->emailAddress;
            $email->body = $message;
            $email->sentBy =session('LoggedIn');
            $email->subject = $req->subject;
            $email->agencyId = session('agency');
            if($req->file('attachment') != ""){
            $email->attachments = $fileName;
            }
            $email->save();
            return back()->with('status','Message send successfully.');
            }catch(\Exception $e){
                return back()->with('status','Message Send Failed.');
            }
        } else {
            return back()->with('status', 'Message Send Failed.');
        }
        $mail->smtpClose();



    }
    public function main(){
        $AuthUser = User::where('userName','=',session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $email = mailSend::all();
        return view('mailLogs',['email'=>$email,'AuthUser'=>$AuthUser[0],'Agency'=>$Agency]);
    }
    public function view($id){
        $email = mailSend::find($id);
        return response()->json([
            'status'=>200,
            'email'=>$email
        ]);
    }
    // public function emailRoute(){
    //     $mails = MailSent::all();
    //     return new WelcomeMail(['mails' => $mails]);
    // }

    // public function emailsend(Request $req){
    //     $email = new MailSent();
    //     $email->to = $req->emailto;
    //     $email->template = $req->template;
    //     $email->subject = $req->subject;
    //     $email-> body=$req->textarea;
    //     $email->save();
    //     return redirect('email');
    // }
    // public function viewmail(){
    //     return view('emails.viewemail');
    // }
}
