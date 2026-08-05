<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

echo '<div class = "product-section" id="prod-sect">'
 . '<span class = "product-tag"> PRODUCTS </span>'
 .'<h1>'
.'Sacred Tools for <span class ="golden">  Transformation </span>'
.' </h1>'
.'<p> Thoughtfully curated tools and sacred essentials to support your healing journey.<br>
Designed to bring balance, positivity, and harmony into everyday life.'
.'</p>'        
        
        
        
        . '<div class="home-products-container">';

$count = 0;


    foreach($products as $product)
{
    if($count >= 8)
    {
        break;
    }

    echo '<div class="home-product-card">';

        echo '<div class="home-product-image">';
echo '<img src="'.base_url('resources/front/images/amazonite.jpg').'" alt="'.$product->name.'">';
echo '</div>';

        echo '<div class="home-product-content">';

            echo '<h3>'.$product->name.'</h3>';

            echo '<p>'.substr(strip_tags($product->description),0,90).'...</p>';

            echo '<h4>₹'.$product->price.'</h4>';
        echo '</div>';

    echo '</div>';

 $count++;

if($count >= 8)
{
    break;
}
}

echo '</div>';

echo '<div class="view-more-section">'
    .'<a href="'.base_url('home/products').'" class="view-more-btn">View More →</a>'
.'</div>';

echo '</div>';

echo '</div>';
        


        
      
//.'</div>';