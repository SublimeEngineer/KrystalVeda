<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

if($this->session->flashdata('success'))
{
    echo '<div class="success-msg">'
        .$this->session->flashdata('success').
    '</div>';
}

if($this->session->flashdata('error'))
{
    echo '<div class="error-msg">'
        .$this->session->flashdata('error').
    '</div>';
}

echo '

<h2 class="password-title">Change Password</h2>

<form action="'.base_url('index.php/home/update_password').'" method="post">

    <div class="password-form">

        <input
            type="password"
            name="current_password"
            placeholder="Current Password"
            required>

        <input
            type="password"
            name="new_password"
            placeholder="New Password"
            required>

        <input
            type="password"
            name="confirm_password"
            placeholder="Confirm New Password"
            required>

        <button
            type="submit"
            class="update-password-btn">

            Update Password

        </button>

    </div>

</form>

';

?>