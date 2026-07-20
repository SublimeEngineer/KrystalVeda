<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
use PHPMailer\PHPMailer\PHPMailer;
class Email_model extends CI_Model{
    
    function __construct() {
        parent::__construct();
    }
   
   function send_message_by_mail($mail_id, $subject, $message)
   {
        $this->load->library("Phpmailer_library");
        $mail = $this->phpmailer_library->load();
        $protocol = 'smtp';//$settings->get_mail_status();
        $system_name = 'krystal';//$settings->get_system_name();
        $from ="";
        /*if($protocol === 'smtp')
        {
            $from = $settings->get_smtp_user();
        }
        else
        {
            $from = $settings->get_system_email();
        }*/
        
//        $email_data ='abc';
//        if($email_data !== '')
//        {
//            $data_type = gettype($email_data);
//           
//            if($data_type === 'array')
//            {
//                
//                $subject = $email_data['subject'];
//                $attachment = $email_data['attachment'];
//                
//               
//            }
//        }
        
        $to = $mail_id;
        $mail->CharSet = 'utf-8';
        $mail->isSMTP();
        $mail->Host ="smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Port = 587;
        $mail->SMTPSecure = 'tls';
        $mail->Username ="ariba1529@gmail.com";
        $mail->Password ="qfnyqpzionmeodhf";
        $mail->From = "ariba1529@gmail.com";
        $mail->FromName = "Krystal";
        $mail->AddAddress($to);      
        $mail->IsHTML(true);
        $mail->Subject =$subject;
        $mail->Body = $message;
        $mail->SMTPDebug = 0;
        $mail->Debugoutput = 'html';
        $mail->SMTPOptions=array(
            'ssl' =>array(
                
                'verify_peer'=> false,
                'verify_peer_name'=> false,
                'allow_self_signed'=> true,
            ));
        if(! $mail -> Send())
        {
            echo 'Message could not send';
            echo 'Mailer Error: ' . $mail->ErrorInfo;
            return false;
        }
        
        return true;
//        $mail->clearAddresses();
//        $mail->AddAddress('careers@1pointhr.com');
//        $mail-> Body = "Dear madam , we have a new contact inquiry!";
//        
//        if($attachment !== '')
//        {
//            $mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/'.$attachment);
//        }
//        log_message('debug','attachment Name'.$_SERVER['DOCUMENT_ROOT'].'/'.$attachment);
//        if(!$mail->send())
//        {
//            echo 'Message could not send';
//            echo 'Mailer Error: ' . $mail->ErrorInfo;
//            return  false ;
//            exit;    
//            
//        }
//        $send_mail = 1;
//        return $send_mail;
//       
   }
}