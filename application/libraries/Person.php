<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

class Person {
   private $id;
   private $name;
   private $age;
   private $contact;
   private $city;
   private $state;
   private $hobby;
   
public function __construct() {
    $this->id = '';
    $this->name = '';
    $this->age = '';
    $this->contact = '';
    $this->city = '';
    $this->state = '';
    $this->hobby = '';
    
}
   //put your code here
public function setId($id)
{
  $this->id = $id;
  
}
public function setName($name)
{
  $this->name = $name;

}
public function setAge($age)
{
  $this->age = $age;
  
}
public function setContact($contact)
{
  $this->contact= $contact;
  
}
public function setCity($city)
{
  $this->city = $city;
  
}
public function setState($state)
{
  $this->state = $state;
  
}
public function setHobby($hobby)
{
  $this->hobby = $hobby;
  
}
}