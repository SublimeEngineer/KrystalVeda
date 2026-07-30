<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->model('Crud_model');
    }

    public function index() {
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');

        $page_data['top'] = 'home.php';
        $page_data['page'] = 'home';
        $page_data['title'] = 'Krystal Veda';

        $productsData = $this->Crud_model->read_table('raw_products');
        $page_data['products'] = $productsData;

        $this->load->view('front/home', $page_data);
    }

    /*  -----------REGISTER---------- */            

    public function register() {
        $page_data['top'] = 'auth.php';
        $page_data['page'] = 'auth';
        $page_data['page_type'] = 'auth';
        $page_data['auth_type'] = 'register';
        $page_data['title'] = 'Register';

        $this->load->view('front/home', $page_data);
    }

    /*  -----------LOGIN---------- */

        public function login() {
            $page_data['top'] = 'auth.php';
            $page_data['page'] = 'auth';
            $page_data['page_type'] = 'auth';
            $page_data['auth_type'] = 'login';
            $page_data['title'] = 'Login';

            $this->load->view('front/home', $page_data);
        }

    public function forgot_password() {
        $this->load->view('front/auth/forgot_password');
    }

    public function send_new_password() {
        $email = $this->input->post('email');

        $this->load->model('Crud_model');

        $user = $this->Crud_model->get_user_by_email($email);

        if (!$user) {
            $this->session->set_flashdata(
                    'error',
                    'Email not found.'
            );

            redirect('home/forgot_password');
        }

        $password = substr(
                str_shuffle(
                        'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'
                ),
                0,
                8
        );

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $this->Crud_model->update_pass(
                $email,
                $hash
        );

        $this->load->model('Email_model');

        $message = "

    Hello,<br><br>

    Your new password is

    <h2>" . $password . "</h2>

    Please login using this password.

    ";
        $subject = "New Password";

        $this->Email_model->send_message_by_mail(
                $email,
                "New Password",
                $message
        );

        $this->session->set_flashdata(
                'message',
                'A new password has been sent to your email.'
        );

        redirect('home/login');
    }

    /*  -----------OTP---------- */

    public function send_otp() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->Crud_model->get_user_by_email($email);

        if ($user) {
            $this->session->set_flashdata('error', 'Email already exists.');
            redirect('home/register');
        }

        $otp = rand(100000, 999999);

        // Store in Session only
        $this->session->set_userdata('register_email', $email);
        $this->session->set_userdata(
                'register_password',
                password_hash($password, PASSWORD_DEFAULT)
        );
        $this->session->set_userdata('register_otp', $otp);

        $this->load->model('Email_model');

        $message = "

Hello,<br><br>

Welcome to Krystal!<br><br>

Your One-Time Password (OTP) for verification is:

<h2>" . $otp . "</h2>

Please enter this OTP to complete your registration.<br><br>

This OTP is valid for a limited time. Please do not share this OTP with anyone.

<br><br>

Thank you,<br>
<strong>Krystal Team</strong>

";

        $this->Email_model->send_message_by_mail(
                $email,
                "Your Krystal Registration OTP",
                $message
        );

        redirect('home/verify_otp');
    }

    public function verify_otp() {
        $page_data['top'] = 'auth.php';
        $page_data['page'] = 'auth';
        $page_data['page_type'] = 'auth';
        $page_data['auth_type'] = 'register';
        $page_data['show_otp'] = true;
        $page_data['title'] = 'Verify OTP';

        $this->load->view('front/home', $page_data);
    }

    public function check_otp() {
        $otp = $this->input->post('otp');

        if ($otp == $this->session->userdata('register_otp')) {
            redirect('home/registration_form');
        } else {
            $this->session->set_flashdata('error', 'Invalid OTP');
            redirect('home/verify_otp');
        }
    }

    /* -----------REGISTRATION------------- */

    public function registration_form() {
//    $this->load->view('front/auth/registration_form');
        $page_data['top'] = 'auth.php';
        $page_data['page'] = 'auth';
        $page_data['page_type'] = 'auth';
        $page_data['auth_type'] = 'registration_form';
        $page_data['title'] = 'Registration';

        $this->load->view('front/home', $page_data);
    }

    public function save_registration() {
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

    public function login_user() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->Crud_model->get_user_by_email($email);

        if ($user) {
            if ($user->otp_status == 1) {
                if (password_verify($password, $user->password)) {
                    $this->session->set_userdata(array(
                      'user_id' => $user->id,
                      'email'   => $user->email,
                      'name'    => $user->name
        ));

                    redirect('home/products');
                } else {
                    $this->session->set_flashdata('error', 'Wrong Password');
                    redirect('home/login');
                }
            } else {
                $this->session->set_flashdata('error', 'Please verify your OTP first.');
                redirect('home/login');
            }
        } else {
            $this->session->set_flashdata('error', 'Email not found.');
            redirect('home/login');
        }
    }

    /*  -----------DASHBOARD---------- */

 public function dashboard()
{
    if(!$this->session->userdata('user_id'))
    {
        redirect('home/login');
    }

    $this->load->view('front/dashboard/index');
}
    /* ----------- MY ORDERS ---------- */

    public function orders() {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $data['page'] = 'orders';

        $this->load->view('front/dashboard/index', $data);
    }

    /* ----------- WISHLIST ---------- */

    public function wishlist() {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $data['wishlist'] = $this->Crud_model->get_wishlist(
                $this->session->userdata('user_id')
        );

        $data['page'] = 'wishlist';

        $this->load->view('front/dashboard/index', $data);
    }

    public function add_to_wishlist() {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $user_id = $this->session->userdata('user_id');
        $product_id = $this->input->post('product_id');

        $check = $this->Crud_model->check_wishlist($user_id, $product_id);

        if (!$check) {
            $data = array(
                'user_id' => $user_id,
                'product_id' => $product_id
            );

            $this->Crud_model->add_to_wishlist($data);
        }

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function remove_wishlist($id) {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $this->Crud_model->remove_wishlist($id);

        redirect('home/wishlist');
    }

    /* ----------- CART ---------- */

    public function cart() {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $data['cart'] = $this->Crud_model->get_cart(
                $this->session->userdata('user_id')
        );

        $data['page'] = 'cart';

        $this->load->view('front/dashboard/index', $data);
    }

    public function add_to_cart() {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $user_id = $this->session->userdata('user_id');

        $product_id = $this->input->post('product_id');

        $check = $this->Crud_model->check_cart($user_id, $product_id);

        if (!$check) {
            $data = array(
                'user_id' => $user_id,
                'product_id' => $product_id,
                'quantity' => 1
            );

            $this->Crud_model->add_to_cart($data);
        }

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function remove_cart($id) {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $this->Crud_model->remove_cart($id);

        redirect('home/cart');
    }

    public function update_cart_quantity() {
        if (!$this->session->userdata('user_id')) {
            return;
        }

        $cart_id = $this->input->post('cart_id');
        $action = $this->input->post('action');

        $cart = $this->Crud_model->get_single_cart($cart_id);

        if (!$cart) {
            return;
        }

        if ($action == "plus") {
            $quantity = min(20, $cart->quantity + 1);
        } else {
            $quantity = max(1, $cart->quantity - 1);
        }

        $this->Crud_model->update_cart_quantity($cart_id, $quantity);

        echo $quantity;
    }

    /* ----------- SAVED ADDRESS ---------- */

    public function address() {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $user_id = $this->session->userdata('user_id');
        $data['address'] = $this->Crud_model->get_user_address($user_id);
        $data['page'] = 'address';

        $this->load->view('front/dashboard/index', $data);
    }

    /* ----------- EDIT PROFILE ---------- */

    public function profile() {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $id = $this->session->userdata('user_id');

        $data['profile'] = $this->Crud_model->get_user($id);

        $data['page'] = 'profile';

        $this->load->view('front/dashboard/index', $data);
    }

    public function update_profile() {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $id = $this->session->userdata('user_id');

        $data = array(
            'name' => $this->input->post('name'),
            'mobile' => $this->input->post('mobile'),
            'gender' => $this->input->post('gender'),
            'address' => $this->input->post('address'),
            'city' => $this->input->post('city'),
            'pincode' => $this->input->post('pincode')
        );

        $this->Crud_model->update_profile($id, $data);

        redirect('home/address');
    }

    /* ----------- CHANGE PASSWORD ---------- */

    public function password() {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $data['page'] = 'password';

        $this->load->view('front/dashboard/index', $data);
    }

    public function update_password() {
        if (!$this->session->userdata('user_id')) {
            redirect('home/login');
        }

        $id = $this->session->userdata('user_id');

        $current_password = $this->input->post('current_password');

        $new_password = $this->input->post('new_password');

        $confirm_password = $this->input->post('confirm_password');

        $user = $this->Crud_model->get_user($id);

        if (!password_verify($current_password, $user->password)) {
            $this->session->set_flashdata('error', 'Current Password is incorrect.');

            redirect('home/password');
        }

        if ($new_password != $confirm_password) {
            $this->session->set_flashdata('error', 'Passwords do not match.');

            redirect('home/password');
        }
        $password = password_hash($new_password, PASSWORD_DEFAULT);

        $this->Crud_model->update_password($id, $password);

        $this->session->set_flashdata('success', 'Password Updated Successfully.');

        redirect('home/password');
    }

    /* ----------- LOGOUT ---------- */

    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('email');

        redirect('home/login');
    }

    /*  -----------PRODUCTS---------- */

    public function products() {
        $this->load->library('pagination');

        $config['base_url'] = base_url() . 'index.php/home/products';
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

        if (!$page) {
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

    public function product_details($id) {
        $page_data['top'] = 'product_details.php';
        $page_data['page'] = 'product_details';
        $page_data['title'] = 'Product Details';

        $page_data['product'] = $this->db->get_where(
                        'raw_products',
                        array('id' => $id)
                )->row();

        $this->load->view('front/home', $page_data);
    }
    
    public function remove_all_wishlist()
{
    // Check if user is logged in
    if (!$this->session->userdata('user_id')) {
        redirect('home/login');
        return;
    }

    // Get logged-in user's ID
    $user_id = $this->session->userdata('user_id');

    // Remove all wishlist items
    $this->Crud_model->remove_all_wishlist($user_id);

    // Redirect back to wishlist
    redirect('home/wishlist');
}
}



