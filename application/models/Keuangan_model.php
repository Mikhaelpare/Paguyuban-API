<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keuangan_model extends CI_Model {
    
    public function get_all($table) {
        return $this->db->order_by('id', 'DESC')->get($table)->result();
    }
    
    public function get_where($table, $where) {
        return $this->db->where($where)->order_by('id', 'DESC')->get($table)->result();
    }
    
    public function get_by_id($table, $id) {
        return $this->db->where('id', $id)->get($table)->row();
    }
    
    public function insert($table, $data) {
        $this->db->insert($table, $data);
        return $this->db->insert_id();
    }
    
    public function update($table, $id, $data) {
        return $this->db->where('id', $id)->update($table, $data);
    }
    
    public function delete($table, $id) {
        return $this->db->where('id', $id)->delete($table);
    }

    public function get_sum($table, $field, $where = []) {
        $this->db->select_sum($field);
        if(!empty($where)) {
            $this->db->where($where);
        }
        $query = $this->db->get($table);
        return $query->row()->$field ?? 0;
    }
}
