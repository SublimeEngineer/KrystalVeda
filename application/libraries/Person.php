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


// <editor-fold defaultstate="collapsed" desc="Getters">
public function getId()
{
  return $this->id;
  
}
public function getName()
{
  return $this->name;
  
}
public function getAge()
{
  return $this->age;
  
}
public function getContact()
{
  return $this->contact;
  
}
public function getCity()
{
  return $this->city;
  
}
public function getState()
{
  return $this->state;
  
}
public function getHobby()
{
  return $this->hobby;
  
}
// </editor-fold>

}