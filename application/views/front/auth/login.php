<?php
if($auth_type === 'login') {
echo '<link rel="stylesheet" href="'.base_url().'resources/front/css/auth.css">';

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

echo '<div class="auth-container">'

    .'<div class="auth-panel login-panel">'

        .'<h2>Hello, Welcome!</h2>'

        .'<p>Don\'t have an account?</p>'

        .'<a href="'.base_url().'index.php/home/register" class="switch-btn">
        Sign Up
        </a>'

    .'</div>'

    .'<div class="auth-form">'

        .'<h1>Login</h1>'

        .'<form method="post" action="'.base_url().'index.php/home/login_user">'

            .'<input type="email" name="email" placeholder="Email" required>'

            .'<input type="password" name="password" placeholder="Password" required>'

            .'<a href="'.base_url().'index.php/home/forgot_password" class="forgot-password">
    Forgot Password?
</a>'
            .'<button type="submit">Login</button>'

        .'</form>'

    .'</div>'

.'</div>';
}
