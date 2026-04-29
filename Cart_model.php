<?php
class Cart_model extends CI_Model {

    public function get_products($table,$where='', $order_by = false, $order = false, $join_array = false, $limit = false)
    {
        $this->db->from($table);

        if(!empty($where))
        {
            $this->db->where($where);
        }
        if(!empty($order_by))
        {
            $this->db->order_by($order_by, $order);     
        }

        if(!empty($join_array))
        {
            foreach ($join_array as $key => $value) {

                $this->db->join($key, $value);  
            }
            
        }

        if(!empty($limit))
        {
            $this->db->limit($limit);   
        }
        $result = $this->db->get();
               
        return $result->result();
        
    }

   public function get_product($tbl_name = false, $where = false, $join_array = false)
    {
        $this->db->select('*');
        $this->db->from($tbl_name);
        
        if(isset($where) && !empty($where))
        {
            $this->db->where($where);   
        }
        if(!empty($join_array))
        {
            foreach($join_array as $key=>$value){
                $this->db->join($key,$value);
            }   
        }
        $query = $this->db->get();
        $data_array = $query->row();

        if($data_array)
        {
            return $data_array;
        }
        else{
            return false;
        }
    }

    public function create_order($data, $items) {

        $this->db->insert('orders', $data);
        $order_id = $this->db->insert_id();

        foreach($items as $id => $item){
            $this->db->insert('order_items', [
                'order_id' => $order_id,
                'product_id' => $id,
                'quantity' => $item['qty'],
                'price' => $item['price']
            ]);
        }

        return $order_id;
    }
}