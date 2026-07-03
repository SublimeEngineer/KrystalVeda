<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
echo '<link rel="stylesheet" href="'.base_url().'resources/front/css/auth.css">';

echo '<div class="auth-container">'

    .'<div class="auth-panel login-panel">'

        .'<h2>Hello, Welcome!</h2>'

        .'<p>Don\'t have an account?</p>'

        . '<a href="'.base_url().'index.php/auth/register" class="switch-btn">
Sign Up
</a>'

    .'</div>'

    .'<div class="auth-form">'

        .'<h1>Login</h1>'

        .'<form method="post" action="">'

            .'<input type="text" name="username" placeholder="Username">'

            .'<input type="password" name="password" placeholder="Password">'

            .'<a href="#" class="forgot">Forgot Password?</a>'

            .'<button type="submit">Login</button>'

        .'</form>'

    .'</div>'

.'</div>';