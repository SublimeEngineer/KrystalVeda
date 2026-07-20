<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

if($auth_type === 'otp') {
echo '<div class="otp-container">'

. '<h1>Verify OTP</h1>'

. '<p>Enter the OTP sent to your email.</p>'

. '<form action="'.base_url().'index.php/home/verify_otp" method="post">'
. '<input type="text" name="otp" placeholder="Enter OTP" required>'

. '<button type="submit">Verify OTP</button>'

. '</form>'

. '</div>';
}
