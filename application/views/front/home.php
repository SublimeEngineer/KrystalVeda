<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
?>
<html>
    <head>
        
        <?php 
        
        
    include_once 'includes/top/'.$top;
        ?>
        <title>
            <?php
            echo $title;
            ?>
        </title>
    </head>
  <body>
      <div class="content">
         <?php
         if(isset($page_type) && $page_type == 'auth')
{
    // Login/Register/OTP pages
    include_once $page.'/index.php';
}
else
{
    // Normal website pages
    include_once 'header/header.php';
    include_once $page.'/index.php';
    include_once 'footer/footer.php';
}
        
         ?>
          
          
      </div>
        
  </body>
  </html>
