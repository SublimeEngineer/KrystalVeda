<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

if($auth_type == 'registration_form')
{
    echo '<link rel="stylesheet" href="'.base_url().'resources/front/css/auth.css">';

    echo '<div class="registration-container">';

        echo '<div class="registration-form">';

            echo '<h1>Complete Registration</h1>';

            echo '<form action="'.base_url().'index.php/home/save_registration" method="post">';

                echo '<input type="text" name="name" placeholder="Full Name" required>';

                echo '<input type="text" name="mobile" placeholder="Mobile Number" required>';

//                echo '<select name="gender" required>';
//
//                    echo '<option value="">Select Gender</option>';
//
//                    echo '<option value="Male">Male</option>';
//
//                    echo '<option value="Female">Female</option>';
//
//                    echo '<option value="Other">Other</option>';
//
//                echo '</select>';
                echo '<input type="text" name="gender" placeholder="Gender" required>';


                echo '<textarea name="address" placeholder="Address" required></textarea>';

                echo '<input type="text" name="city" placeholder="City" required>';

                echo '<input type="text" name="pincode" placeholder="Pincode" required>';

                echo '<button type="submit">Complete Registration</button>';

            echo '</form>';

        echo '</div>';

        echo '<div class="auth-panel">';

            echo '<h2>Almost Done!</h2>';

            echo '<p>Please complete your profile to continue shopping.</p>';

        echo '</div>';

    echo '</div>';
}
?>