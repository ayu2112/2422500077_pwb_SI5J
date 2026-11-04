<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ekspedisi2422500077_model extends CI_Model
{
    private $_table = "ekspedisi2422500077";

    public function get_all()
    {
        return $this->db->get($this->_table)->result_array();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }

    public function get_by_id($id)
    {
        $this->db->where('id_ekspedisi077', $id);
        return $this->db->get($this->_table)->row_array();
    }

    public function ubah($data, $id)
    {
        $this->db->where('id_ekspedisi077', $id);
        return $this->db->update($this->_table, $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_ekspedisi077', $id);
        return $this->db->delete($this->_table);
    }
}