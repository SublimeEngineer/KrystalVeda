<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

defined('BASEPATH') OR exit('No direct script access allowed');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require APPPATH.'third_party/PHPMailer/src/Exception.php';
require APPPATH.'third_party/PHPMailer/src/PHPMailer.php';
require APPPATH.'third_party/PHPMailer/src/SMTP.php';

class Phpmailer_library
{
    public function load()
    {
        $mail = new PHPMailer(true);
        return $mail;
    }
}