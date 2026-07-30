<?php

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
    . '</div>';

echo '<a href="'.base_url().'index.php/home/profile"
       class="consult-btn">';

if($this->session->userdata('user_id'))
{
    echo 'Hi,';
    echo    $this->session->userdata('name');
}
else
{
    echo 'Log In / Sign Up';
}

echo '</a>';

echo '</div>';