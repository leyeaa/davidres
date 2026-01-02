<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class ContactController extends Controller
{
    //
    public function contact(){
        return view('webpages.contact');
    }

    public function feedback(Request $request){
        $secretKey = '6LchMJYnAAAAAGRoRLfkgPVYNfufIIQhz5dVVX7S';
        $captcha = $request['g-recaptcha-response'];
        
        if(!$captcha){
            $status='Please check the captcha form';
            $a=0;
        }else{

            $ip = $_SERVER['REMOTE_ADDR'];
            $response=file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secretKey."&response=".$captcha."&remoteip=".$ip);
            $responseKeys = json_decode($response,true);
            if(intval($responseKeys["success"]) !== 1) {
                $status='Please check the captcha form.';
                $a=0;
            }else{
                $formFields = $request->validate([
                    'name'=> 'required',
                    'email' => ['required', 'email'],
                    'subject' => 'required',
                    'mobile' => 'required',
                    'message' => 'required'
                ]);

                //send feedback/enquiry to email
                // $data = $formFields;
                
                // $data = ['messageDetails' => $formFields];
                // dd($formFields->name);
                $message = view('email.contact-feedback', ['enquiry' => $formFields])->render();

                // dd($message);
                require 'PHPMailer/vendor/autoload.php';
                $mail = new PHPMailer(true);
                $mail->SMTPDebug = 0;                                      
                $mail->isSMTP();                                          
                $mail->Host       = env('EMAIL_HOST');                        
                $mail->SMTPAuth   = true;                                  
                $mail->Username   = env('EMAIL_USERNAME');                  
                $mail->Password   = env('EMAIL_PASSWORD');                              
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
                $mail->Port       = 587;
                $mail->setFrom($formFields['email'], $formFields['name']); 
                $mail->addAddress('info@davidrex.org');
                $mail->isHTML(true);  
                $mail->Subject =  $formFields['subject'];
                $mail->Body    = $message;
                $dt = $mail->send();
                if($dt){
                    $status = 'Enquiry Successfully Sent, We will contact you shortly';
                } else{
                    $status = 'Something went wrong, Message not submitted';
                }
            }
        }

        return redirect('/contact-us')->with('message', $status);
    }
}
