<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

//defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function register()
    {
        $this->load->view('front/auth/register');
    }

    public function login()
    {
        $this->load->view('front/auth/login');
    }
    
    public function send_otp()
    {

        $data['show_otp'] = true;

        $this->load->view('front/auth/register', $data);
    }


}

