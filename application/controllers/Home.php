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
                $page_data['title']= 'KrystalVeda -: Home';
//                $mystudent = new Student();
//                $result = $this->Crud_model->get_type_name_by_id('student',1,'age');
//                $page_data['age'] = $result;
//                $tableData = $this->Crud_model->read_table('student');
//                $page_data['table_data'] = $tableData;
                $productsData = $this->Crud_model->read_table('raw_products');
                 $page_data['products'] = $productsData;
                
                $this->load->view('front/home', $page_data);
	}
        
    public function products()
    {
        $this->load->library('pagination');

        $config['base_url'] = base_url().'index.php/home/products';
        $config['total_rows'] = $this->Crud_model->create_products();
        $config['per_page'] = 6;
        $config['uri_segment'] = 3;
        $config['use_page_numbers'] = TRUE;
        $config['num_links'] = 5;

        // Pagination styling
        $config['full_tag_open'] = '<div class="pagination">';
        $config['full_tag_close'] = '</div>';

        $config['num_tag_open'] = '';
        $config['num_tag_close'] = '';

        $config['cur_tag_open'] = '<span class="active">';
        $config['cur_tag_close'] = '</span>';

        $config['next_link'] = 'Next';
        $config['prev_link'] = 'Previous';

        $config['next_tag_open'] = '';
        $config['next_tag_close'] = '';

        $config['prev_tag_open'] = '';
        $config['prev_tag_close'] = '';

        $this->pagination->initialize($config);

        // Current page
        $page = $this->uri->segment(3);

        if (!$page)
        {
            $page = 1;
        }

        // IMPORTANT: convert page number to offset
        $start = ($page - 1) * $config['per_page'];

        $page_data['top'] = 'products.php';
        $page_data['page'] = 'products';
        $page_data['title'] = 'KrystalVeda -: Products';

        $page_data['products'] = $this->Crud_model->fetch_products(
            $config['per_page'],
            $start
        );

        $page_data['links'] = $this->pagination->create_links();

        $this->load->view('front/home', $page_data);
    }
    
    public function booking_enquiry()
    {
        

        
    }
    public function update_booking_enquiry()
{
    $this->load->helper('form');
    $this->load->library('form_validation');

    $this->form_validation->set_rules('name','Name','required');
    $this->form_validation->set_rules('email','Email','required');
    $this->form_validation->set_rules('phone','Phone','required');
    $this->form_validation->set_rules('service','Service','required');
    $this->form_validation->set_rules('mode','Mode','required');
    $this->form_validation->set_rules('message','Message','required');

    $page_data['top'] = 'home.php';
    $page_data['page'] = 'home';
    $page_data['title'] = 'KrystalVeda -: Home';
    $page_data['products'] = $this->Crud_model->read_table('raw_products');

    if ($this->form_validation->run() == FALSE)
    {
         $page_data['formStatus'] = '';
        $page_data['formMessage'] = '';
        
        $this->load->view('front/home', $page_data);
    }
    else
{
    // Send the booking email
    $this->send_booking();

    // Success message for the view
    $page_data['formStatus'] = 'success';
    $page_data['formMessage'] = 'Your form has been submitted successfully.';

    // Reload the page with the success message
    $this->load->view('front/home', $page_data);
}
}
//         public function about_us()
//	{
//                $page_data['top']= 'home.php';
//                $page_data['page'] = 'about_us';
//                 $page_data['title']= 'My Title';
//		$this->load->view('front/home', $page_data);
//	}
    
public function product_details($id)
{
    $page_data['top'] = 'product_details.php';
    $page_data['page'] = 'product_details';
    $page_data['title'] = 'Product Details';

    $page_data['product'] = $this->db->get_where(
        'raw_products',
        array('id' => $id)
    )->row();

    $this->load->view('front/home', $page_data);
}

public function send_booking()

{
    $name = $this->input->post('name');
    $email = $this->input->post('email');
    $phone = $this->input->post('phone');
    $service = $this->input->post('service');
    $message = $this->input->post('message');

    $mail_message =
        "Name : ".$name."<br>".
        "Email : ".$email."<br>".
        "Phone : ".$phone."<br>".
        "Service : ".$service."<br>".
        "Message : ".$message;

    $this->load->model('Email_model');

//    $this->Email_model->send_message_by_mail(
//        $email,
//        $mail_message,
//        $this->settings
//    );
    $subject = "Booking Enquiry";

$this->Email_model->send_message_by_mail(
    $email,
    $subject,
    $mail_message
);

//$this->session->set_flashdata('booking_success', 'Your form has been submitted successfully.');
//
//redirect(base_url().'index.php/home');
        return true;
}

}




