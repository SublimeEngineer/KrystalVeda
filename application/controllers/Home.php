<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

class Home extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Crud_model');
    }

    public function index()
    {
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');

        $page_data['top'] = 'home.php';
        $page_data['page'] = 'home';
        $page_data['title'] = 'Krystal Veda';

        $productsData = $this->Crud_model->read_table('raw_products');
        $page_data['products'] = $productsData;

        $this->load->view('front/home', $page_data);
    }
/*  -----------REGISTER----------*/
    public function register()
{
    $page_data['top'] = 'auth.php';
    $page_data['page'] = 'auth';
    $page_data['page_type'] = 'auth';
    $page_data['auth_type'] = 'register';
    $page_data['title'] = 'Register';

    $this->load->view('front/home', $page_data);
}   
/*  -----------LOGIN----------*/

  public function login()
{
    $page_data['top'] = 'auth.php';
    $page_data['page'] = 'auth';
    $page_data['page_type'] = 'auth';
    $page_data['auth_type'] = 'login';
    $page_data['title'] = 'Login';

    $this->load->view('front/home', $page_data);
}
/*  -----------OTP----------*/

//public function send_otp()
//{
//     echo "1<br>";
//
//    $email = $this->input->post('email');
//    $password = $this->input->post('password');
//
//    echo "2<br>";
//
//    $otp = rand(100000,999999);
//
//    $data = array(
//        'email' => $email,
//        'password' => password_hash($password, PASSWORD_DEFAULT),
//        'otp' => $otp,
//        'otp_status' => 0
//    );
//
//    echo "3<br>";
//
//    $user = $this->Crud_model->get_user_by_email($email);
//
//    echo "4<br>";
//
//    if($user)
//    {
//        echo "Email already exists";
//        exit;
//    }
//
//    echo "5<br>";
//
//   $result = $this->Crud_model->insert_user($data);
//
//    if($result)
//    {
//        echo "6 - Inserted successfully<br>";
//    }
//    else
//    {
//        echo "Insert Failed";
//        exit;
//    }
//
//    echo "7<br>";
//
//    $this->load->model('Email_model');
//
//    echo "8<br>";
//
//    $subject = "Email Verification OTP";
//
//    $message = "Your OTP is ".$otp;
//
//    $this->Email_model->send_message_by_mail($email,$subject,$message);
//
//$this->session->set_userdata('otp_email', $email);
//
//redirect('home/verify_otp');
//}


public function send_otp()
{
    $email = $this->input->post('email');
    $password = $this->input->post('password');

    $user = $this->Crud_model->get_user_by_email($email);

    if($user)
    {
        $this->session->set_flashdata('error','Email already exists.');
        redirect('home/register');
    }

    $otp = rand(100000,999999);

    // Store in Session only
    $this->session->set_userdata('register_email',$email);
    $this->session->set_userdata(
        'register_password',
        password_hash($password,PASSWORD_DEFAULT)
    );
    $this->session->set_userdata('register_otp',$otp);

    $this->load->model('Email_model');

    $subject = "Email Verification OTP";

    $message = "Your OTP is : ".$otp;

    $this->Email_model->send_message_by_mail(
        $email,
        $subject,
        $message
    );

    redirect('home/verify_otp');
}

public function verify_otp()
{
    $page_data['top'] = 'auth.php';
    $page_data['page'] = 'auth';
    $page_data['page_type'] = 'auth';
    $page_data['auth_type'] = 'register';
    $page_data['show_otp'] = true;
    $page_data['title'] = 'Verify OTP';

    $this->load->view('front/home', $page_data);
}

//public function check_otp()
//{
//    $otp = $this->input->post('otp');
//    $email = $this->session->userdata('otp_email');
//
//    $user = $this->Crud_model->verify_otp($email, $otp);
//
//    if($user)
//    {
//        $this->Crud_model->update_otp_status($email);
//
//        redirect('home/registration_form');
//    }
//    else
//    {
//        $this->session->set_flashdata('error', 'Invalid OTP');
//        redirect('home/verify_otp');
//    }
//}

public function check_otp()
{
    $otp = $this->input->post('otp');

    if($otp == $this->session->userdata('register_otp'))
    {
        redirect('home/registration_form');
    }
    else
    {
        $this->session->set_flashdata('error','Invalid OTP');
        redirect('home/verify_otp');
    }
}

public function registration_form()
{
//    $this->load->view('front/auth/registration_form');
    $page_data['top'] = 'auth.php';
    $page_data['page'] = 'auth';
    $page_data['page_type'] = 'auth';
    $page_data['auth_type'] = 'registration_form';
    $page_data['title'] = 'Registration';

    $this->load->view('front/home', $page_data);
}

public function save_registration()
{
    $data = array(

        'email' => $this->session->userdata('register_email'),

        'password' => $this->session->userdata('register_password'),

        'otp' => $this->session->userdata('register_otp'),

        'otp_status' => 1,

        'name' => $this->input->post('name'),

        'mobile' => $this->input->post('mobile'),

        'gender' => $this->input->post('gender'),
        
        'address' => $this->input->post('address'),

        'city' => $this->input->post('city'),

        'pincode' => $this->input->post('pincode')

    );

    $this->Crud_model->insert_user($data);

    $this->session->unset_userdata('register_email');
    $this->session->unset_userdata('register_password');
    $this->session->unset_userdata('register_otp');

    $this->session->set_flashdata(
        'success',
        'Registration Completed Successfully. Please Login.'
    );

    redirect('home/login');
}

public function login_user()
{
    $email = $this->input->post('email');
    $password = $this->input->post('password');

    // Check if email exists
    $user = $this->Crud_model->get_user_by_email($email);

    if($user)
    {
        // Check if OTP is verified
        if($user->otp_status == 1)
        {
            // Verify password
            if(password_verify($password, $user->password))
            {
                // Store session
                $this->session->set_userdata('user_id', $user->id);
                $this->session->set_userdata('email', $user->email);

                redirect('home/products');
            }
            else
            {
                $this->session->set_flashdata('error', 'Wrong Password');
                redirect('home/login');
            }
        }
        else
        {
            $this->session->set_flashdata('error', 'Please verify your OTP first.');
            redirect('home/login');
        }
    }
    else
    {
        $this->session->set_flashdata('error', 'Email not found.');
        redirect('home/login');
    }
}
/*  -----------DASHBOARD----------*/

public function dashboard()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
//          redirect('home/dashboard');

    }
    
    $this->load->view('front/dashboard/index');
}

/*----------- MY ORDERS ----------*/

public function orders()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $data['page'] = 'orders';

    $this->load->view('front/dashboard/index', $data);
}

/*----------- WISHLIST ----------*/

public function wishlist()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $data['wishlist'] = $this->Crud_model->get_wishlist(
        $this->session->userdata('user_id')
    );

    $data['page'] = 'wishlist';

    $this->load->view('front/dashboard/index', $data);
}

public function add_to_wishlist()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $user_id = $this->session->userdata('user_id');
    $product_id = $this->input->post('product_id');

    $check = $this->Crud_model->check_wishlist($user_id,$product_id);

    if(!$check)
    {
        $data = array(
            'user_id' => $user_id,
            'product_id' => $product_id
        );

        $this->Crud_model->add_to_wishlist($data);
    }

    redirect($_SERVER['HTTP_REFERER']);
}

public function remove_wishlist($id)
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $this->Crud_model->remove_wishlist($id);

    redirect('home/wishlist');
}

/*----------- CART ----------*/

public function cart()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $data['cart'] = $this->Crud_model->get_cart(
        $this->session->userdata('user_id')
    );

    $data['page'] = 'cart';

    $this->load->view('front/dashboard/index',$data);
}

public function add_to_cart()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $user_id = $this->session->userdata('user_id');

    $product_id = $this->input->post('product_id');

    $check = $this->Crud_model->check_cart($user_id,$product_id);

    if(!$check)
    {
        $data = array(

            'user_id'=>$user_id,

            'product_id'=>$product_id,

            'quantity'=>1

        );

        $this->Crud_model->add_to_cart($data);
    }

    redirect($_SERVER['HTTP_REFERER']);
}


public function remove_cart($id)
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $this->Crud_model->remove_cart($id);

    redirect('home/cart');
}

public function update_cart_quantity()
{
    if(!$this->session->userdata('user_id'))
    {
        return;
    }

    $cart_id = $this->input->post('cart_id');
    $action  = $this->input->post('action');

    $cart = $this->Crud_model->get_single_cart($cart_id);

    if(!$cart)
    {
        return;
    }

    if($action == "plus")
    {
    $quantity = min(10, $cart->quantity + 1);
    }
    else
    {
        $quantity = max(1, $cart->quantity - 1);
    }

    $this->Crud_model->update_cart_quantity($cart_id, $quantity);

    echo $quantity;
}

/*----------- SAVED ADDRESS ----------*/

public function address()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }
    
    $user_id = $this->session->userdata('user_id');
    $data['address'] = $this->Crud_model->get_user_address($user_id);
    $data['page'] = 'address';

    $this->load->view('front/dashboard/index', $data);
}

/*----------- EDIT PROFILE ----------*/
public function profile()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $id = $this->session->userdata('user_id');

    $data['profile'] = $this->Crud_model->get_user($id);

    $data['page'] = 'profile';

    $this->load->view('front/dashboard/index',$data);
}

public function update_profile()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $id = $this->session->userdata('user_id');

    $data = array(
        'name'     => $this->input->post('name'),
        'mobile'   => $this->input->post('mobile'),
        'gender'   => $this->input->post('gender'),
        'address'  => $this->input->post('address'),
        'city'     => $this->input->post('city'),
        'pincode'  => $this->input->post('pincode')
    );

    $this->Crud_model->update_profile($id,$data);

    redirect('home/address');
}

/*----------- CHANGE PASSWORD ----------*/

public function password()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $data['page'] = 'password';

    $this->load->view('front/dashboard/index', $data);
}

/*----------- LOGOUT ----------*/

public function logout()
{
    $this->session->unset_userdata('user_id');
    $this->session->unset_userdata('email');

    redirect('home/login');
}




/*  -----------PRODUCTS----------*/
    
    public function products()
    {
        $this->load->library('pagination');

        $config['base_url'] = base_url().'index.php/home/products';
        $config['total_rows'] = $this->Crud_model->create_products();
        $config['per_page'] = 6;
        $config['uri_segment'] = 3;
        $config['use_page_numbers'] = TRUE;
        $config['num_links'] = 5;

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

        $page = $this->uri->segment(3);

        if (!$page)
        {
            $page = 1;
        }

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

        $page_data['product']  = $this->db->get_where(
            'raw_products',
            array('id' => $id)
        )->row();

        $this->load->view('front/home', $page_data);
    }

}