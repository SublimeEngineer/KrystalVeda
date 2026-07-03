<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

echo '<div class="header">'

    . '<div class="logo">'
    . '<img src = "'.base_url().'resources/front/images/Org logo.png">'
    . '<h2 class="title">Krystal Veda</h2>'
    . '</div>'

    . '<div class="menu">'
    . '<a href="' . base_url() . 'index.php/home/index#about-sect">About</a>'
    . '<a href="' . base_url() . 'index.php/home/index#serv-sect">Services</a>'
    . '<a href="' . base_url() . 'index.php/home/index#prod-sect">Products</a>'
    . '<a href="' . base_url() . 'index.php/home/index#whyus-sect">Why Us</a>'
    . '<a href="' . base_url() . 'index.php/home/index#story-sect">Stories</a>'
    . '<a href="' . base_url() . 'index.php/home/index#book-sect">Book</a>'
    . '</div>'
    . '<a href="'.base_url().'index.php/home/register"
           class="consult-btn">
           Log In / Sign Up
    </a>'
    . '</div>';