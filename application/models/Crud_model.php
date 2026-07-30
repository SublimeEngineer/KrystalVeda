  <?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

class Crud_model extends CI_Model {
    function __construct()
    {
        parent::__construct();
        
        $this->load->library("pagination");
    }
    
    function get_type_name_by_id($type, $type_id = '', $field = 'name')
    {
        if ($type_id != '') {
            $l = $this->db->get_where($type,array(
                $type . '_id' => $type_id
            ));
            $n = $l->num_rows();
            if ($n > 0){
                return $l->row()->$field;
            }
        }
    }
    function read_table($type)
    {
        $result = $this->db->get($type);
        return $result->result();
    }
   
    
public function create_products()
{
    return $this->db->count_all('raw_products');
}

public function fetch_products($limit, $start)
{
    $this->db->limit($limit, $start);
    $query = $this->db->get('raw_products');

    if ($query->num_rows() > 0)
    {
        return $query->result();
    }

    return array();
}

public function insert_user($data)
    {
        return $this->db->insert('users', $data);
    }

    // Check if email already exists
    public function get_user_by_email($email)
    {
        return $this->db->get_where('users', array(
            'email' => $email
        ))->row();
    }

    public function verify_otp($email, $otp)
    {
        return $this->db->get_where('users', array(
            'email' => $email,
            'otp' => $otp
        ))->row();
    }

    public function update_otp_status($email)
    {
        $this->db->where('email', $email);

        return $this->db->update('users', array(
            'otp_status' => 1
        ));
    }
    
/*-----------WISHLIST-----------*/

    public function add_to_wishlist($data)
    {
        return $this->db->insert('wishlist',$data);
    }

    public function check_wishlist($user_id,$product_id)
    {
        return $this->db
                ->where('user_id',$user_id)
                ->where('product_id',$product_id)
                ->get('wishlist')
                ->row();
    }

    public function get_wishlist($user_id)
{
    $this->db->select('
        wishlist.id as wishlist_id,
        wishlist.user_id,
        wishlist.product_id,
        raw_products.*
    ');

    $this->db->from('wishlist');

    $this->db->join('raw_products','raw_products.id = wishlist.product_id');

    $this->db->where('wishlist.user_id',$user_id);

    return $this->db->get()->result();
}

public function remove_wishlist($id)
{
    $this->db->where('id', $id);
    return $this->db->delete('wishlist');
}

/*-----------CART-----------*/

public function add_to_cart($data)
{
    return $this->db->insert('cart',$data);
}

public function check_cart($user_id,$product_id)
{
    return $this->db
            ->where('user_id',$user_id)
            ->where('product_id',$product_id)
            ->get('cart')
            ->row();
}

public function get_cart($user_id)
{
    $this->db->select('
        cart.id as cart_id,
        cart.user_id,
        cart.product_id,
        cart.quantity,
        raw_products.*
    ');

    $this->db->from('cart');

    $this->db->join('raw_products','raw_products.id = cart.product_id');

    $this->db->where('cart.user_id',$user_id);

    return $this->db->get()->result();
}

public function remove_cart($id)
{
    $this->db->where('id',$id);
    return $this->db->delete('cart');
    
}

public function get_single_cart($cart_id){
    return $this->db->
            where('id',$cart_id)
            ->get('cart')
            ->row();
}

public function update_cart_quantity($cart_id,$quantity){
    $this->db->where('id',$cart_id);
    return $this->db->update('cart',array(
        'quantity' => $quantity
    ));
}

public function get_user_address($user_id){
    return $this->db->
            where('id',$user_id)
            ->get('users')
            ->row();
}

public function update_profile($id,$data)
{
    $this->db->where('id',$id);
    return $this->db->update('users',$data);
}

public function get_user($id)
{
    $this->db->where('id',$id);
    return $this->db->get('users')->row();
}
//
//public function get_user($id)
//{
//    $this->db->where('id',$id);
//
//    return $this->db->get('users')->row();
//}

public function update_password($id,$password)
{
    $this->db->where('id',$id);

    return $this->db->update('users',array(

        'password'=>$password

    ));
}

public function update_pass($email,$password){
    $this->db->where('email',$email);
    return $this->db->update(
            'users',
            array(
                'password' => $password
            )
    );
}
public function remove_all_wishlist($user_id)
{
    $this->db
         ->where('user_id', $user_id)
         ->delete('wishlist');
}                                                               

}