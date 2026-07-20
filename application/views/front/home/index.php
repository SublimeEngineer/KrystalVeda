<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
/*
echo '<div class="my_table">';
echo '<table><tr><th>ID</th><th>name</th><th>age</th><th>contact</th><th>city</td>'
. '<th>state</th><th>hobby</th><th>marks</th><th>house</th><th>class</th><th>batch</th></tr>';

foreach ($table_data as $row) 
{
    echo '<tr><td>'.$row->student_id.'</td>';
    echo '<td>'.$row->name.'</td>';
    echo '<td>'.$row->age.'</td>';
    echo '<td>'.$row->mobile_no.'</td>';
    echo '<td>'.$row->city.'</td>';
    echo '<td>'.$row->state.'</td>';
    echo '<td>'.$row->hobby.'</td>';
    echo '<td>'.$row->marks.'</td>';
    echo '<td>'.$row->house.'</td>';
    echo '<td>'.$row->class.'</td>';
    echo '<td>'.$row->batch.'</td> </tr>';
    
    
    
}

echo '</table></div>';
*/

$this->load->view('front/home/Banner');
$this->load->view('front/home/Product');
$this->load->view('front/home/About');
$this->load->view('front/home/Services');
$this->load->view('front/home/Whyus');
$this->load->view('front/home/Stories');
$this->load->view('front/home/Book');
