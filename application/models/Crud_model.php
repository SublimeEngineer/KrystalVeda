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
}