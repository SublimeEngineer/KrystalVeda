<?php
 if($auth_type === 'register') {
     
     echo '<link rel="stylesheet" href="'.base_url().'resources/front/css/auth.css">';

echo '<div class="auth-container">';

    echo '<div class="auth-form">';

        // Show Register Form
        if(empty($show_otp))
        {
            echo '<div id="register-form">';

                echo '<h1>Sign Up</h1>';

                echo '<form action="'.base_url().'index.php/home/send_otp" method="post">';

                    echo '<input type="email" name="email" placeholder="Email" required>';

                    echo '<input type="password" name="password" placeholder="Password" required>';

                    echo '<button type="submit">Sign Up</button>';

                echo '</form>';
//                if($this->session->flashdata('success'))
//{
//    echo '<p style="color:green;
//                   text-align:center;
//                   font-weight:bold;
//                   margin-top:15px;">'
//         .$this->session->flashdata('success').
//         '</p>';
//}

            echo '</div>';
        }

        // Show OTP Form
        else
        {
            echo '<div id="otp-form">';

                echo '<h1>Verify OTP</h1>';

                echo '<p>Enter the OTP sent to your email.</p>';

                    echo '<form action="'.base_url().'index.php/home/check_otp" method="post">';
                    echo '<input type="text" name="otp" placeholder="Enter OTP" maxlength="6" required>';

                    echo '<button type="submit">Verify OTP</button>';

              // Success Message
if($this->session->flashdata('success'))
{
    echo '<p style="color:green;text-align:center;font-weight:bold;">'
    .$this->session->flashdata('success').
    '</p>';
}

// Error Message
if($this->session->flashdata('error'))
{
    echo '<p style="color:red;text-align:center;font-weight:bold;">'
    .$this->session->flashdata('error').
    '</p>';
}

                    
                echo '</form>';

            echo '</div>';
        }

    echo '</div>';

    echo '<div class="auth-panel">';

        echo '<h2>Welcome Back!</h2>';

        echo '<p>Already have an account?</p>';

       echo '<a href="'.base_url().'index.php/home/login" class="switch-btn">
Log In
</a>';

    echo '</div>';

echo '</div>';
 }