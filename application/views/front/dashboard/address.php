<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

echo '<h2 class="address-title">Saved Address</h2>';

if($address)
{

echo '<div class="address-card">'

    .'<h3>'
        .$address->name.
    '</h3>'

    .'<p>'
        .'<strong>Mobile :</strong> '
        .$address->mobile.
    '</p>'

    .'<p>'
        .'<strong>Address :</strong><br>'
        .$address->address.
    '</p>'

    .'<p>'
        .'<strong>City :</strong> '
        .$address->city.
    '</p>'

    .'<p>'
        .'<strong>Pincode :</strong> '
        .$address->pincode.
    '</p>'

    .'<a href="'.base_url('index.php/home/profile').'" class="edit-address-btn">'
        .'Edit Address'
    .'</a>'

.'</div>';

}
else
{

echo '<div class="empty-address">'

    .'<h3>'
        .'No Saved Address'
    .'</h3>'

    .'<p>'
        .'Please update your address from your profile.'
    .'</p>'

.'</div>';

}

?>