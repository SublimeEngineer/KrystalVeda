<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */


echo '<link rel="stylesheet" href="'.base_url('resources/front/css/dashboard.css').'">';


echo '<div class="dashboard-container">';

echo '<div class="dashboard-content">';

if(isset($page))
{
    include(APPPATH.'views/front/dashboard/'.$page.'.php');
}
else
{
    echo '<div class="welcome-box">';
    echo '<h1>Welcome to your Dashboard</h1>';
    echo '</div>';
}

echo '</div>';

/* Sidebar */

echo '<div class="dashboard-sidebar">';

echo '<ul>';

echo '<li class="active"><a href="'.base_url('index.php/home/dashboard').'">Dashboard</a></li>';

echo '<li><a href="'.base_url('index.php/home/orders').'">My Orders</a></li>';

echo '<li><a href="'.base_url('index.php/home/wishlist').'">Wishlist</a></li>';

echo '<li><a href="'.base_url('index.php/home/cart').'">Cart</a></li>';

echo '<li><a href="'.base_url('index.php/home/address').'">Saved Address</a></li>';

echo '<li><a href="'.base_url('index.php/home/profile').'">Edit Profile</a></li>';

echo '<li><a href="'.base_url('index.php/home/password').'">Change Password</a></li>';

echo '<li><a href="'.base_url('index.php/home/logout').'">Logout</a></li>';

echo '</ul>';

echo '</div>';

/* Welcome Section */



echo '</div>';

?>