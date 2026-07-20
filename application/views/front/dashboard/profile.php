<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

?>

<div class="welcome-box">

    <h1>Edit Profile</h1>

<form action="<?php echo base_url('index.php/home/update_profile'); ?>" method="post">
        <input type="text"
       name="name"
       value="<?php echo $profile->name;?>"
       placeholder="Full Name">

        <input type="text"
       name="mobile"
       value="<?php echo $profile->mobile;?>"
       placeholder="Mobile Number">

<input type="text"
       name="gender"
       value="<?php echo $profile->gender;?>"
       placeholder="Gender">

<input type="text"
       name="address"
       value="<?php echo $profile->address;?>"
       placeholder="Address">

<input type="text"
       name="city"
       value="<?php echo $profile->city;?>"
       placeholder="City">

<input type="text"
       name="pincode"
       value="<?php echo $profile->pincode;?>"
       placeholder="Pincode">

        <button type="submit">Update Profile</button>

    </form>

</div>