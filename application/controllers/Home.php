<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

class Home extends CI_Controller{
    
   public function index()
	{
                $page_data['top']= 'home.php';
                $page_data['page'] = 'home';
                $page_data['title']= 'Krystal Veda -:Home';
                //$mystudent = new Student();
               // $result = $this->Crud_model->get_type_name_by_id('student',1,'age');
                //$page_data['age'] = $result;
                //$tableData = $this->Crud_model->read_table('student');
                //$page_data['table_data'] = $tableData;
                $this->load->view('front/home', $page_data);
	}
         public function about_us()
	{
                $page_data['top']= 'home.php';
                $page_data['page'] = 'about_us';
                 $page_data['title']= 'My Title';
		$this->load->view('front/home', $page_data);
	}
    //put your code here
}