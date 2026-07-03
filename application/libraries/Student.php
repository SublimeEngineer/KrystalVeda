<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

class Student extends Person{
    private $marks;
    private $house;
    private $class;
    private $batch;
    
public function __construct() {
    $this->marks = '';
    $this->house = '';
    $this->class = '';
    $this->batch = '';
    
}
public function setMarks($marks)
{
  $this->marks = $marks;
  
}
public function setHouse($house)
{
  $this->house = $house;
  
}
public function setClass($class)
{
  $this->class = $class;
  
}
public function setBatch($batch)
{
  $this->batch = $batch;
  
}


public function getMarks()
{
  return $this->marks;
  
}
public function getHouse()
{
  return $this->house;
  
}
public function getClass()
{
  return $this->class;
  
}
public function getBatch()
{
  return $this->batch;
  
}
    //put your code here
}