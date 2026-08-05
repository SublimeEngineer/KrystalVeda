<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

class TestController extends CI_Controller {
    
    public function index()
    {
        $this->load->library('Person');
        $this->load->library('unit_test');
        
        
        $customer=new Person();
        
        $customer->setId('1');
        $id=$customer->getId();
        $expected_result='1';
        $test_name="get_id";
        echo $this->unit->run($id,$expected_result,$test_name);
        
        $customer->setName('Tanishka');
        $name=$customer->getName();
        $expected_result='Tanishka';
        $test_name="get_system_name";
        echo $this->unit->run($name,$expected_result,$test_name);
 
        $customer->setAge('16');
        $age=$customer->getAge();
        $expected_result='16';
        $test_name="get_age";
        echo $this->unit->run($age,$expected_result,$test_name);
 
        $customer->setContact('7303465157');
        $contact=$customer->getContact();
        $expected_result='7303465157';
        $test_name="get_contact";
        echo $this->unit->run($contact,$expected_result,$test_name);
        
        
        $customer->setCity('Mumbai');
        $city=$customer->getCity();
        $expected_result='Mumbai';
        $test_name="get_city_name";
        echo $this->unit->run($city,$expected_result,$test_name);
        
        $customer->setState('Maharashtra');
        $state=$customer->getState();
        $expected_result='Maharashtra';
        $test_name="get_state_name";
        echo $this->unit->run($state,$expected_result,$test_name);
        
        $customer->setHobby('Dancing');
        $hobby=$customer->getHobby();
        $expected_result='Dancing';
        $test_name="get_hobby";
        echo $this->unit->run($hobby,$expected_result,$test_name);
        
    }
}