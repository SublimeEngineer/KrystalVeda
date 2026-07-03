<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

class Home extends CI_Controller{
    
   public function index()
{
    // Load Helper & Library
    $this->load->helper(array('form','url'));
    $this->load->library('form_validation');

    $page_data['top']= 'home.php';
    $page_data['page'] = 'home';
    $page_data['title']= 'Krystal Veda';

    $productsData = $this->Crud_model->read_table('raw_products');
    $page_data['products'] = $productsData;

    $this->load->view('front/home', $page_data);
}

public function register()
    {
        $this->load->view('front/auth/register');
    }

    public function login()
    {
        $this->load->view('front/auth/login');
    }
    
    public function send_otp()
    {

        $data['show_otp'] = true;

        $this->load->view('front/auth/register', $data);
    }

//         public function about_us()
//	{
//                $page_data['top']= 'home.php';
//                $page_data['page'] = 'about_us';
//                 $page_data['title']= 'My Title';
//		$this->load->view('front/home', $page_data);
//	}
//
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

 


}

