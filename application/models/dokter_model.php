<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokter_model extends CI_Model
{
    public function get_all()
    {
        return $this->db
                    ->order_by('nama_dokter', 'ASC')
                    ->get('dokter')
                    ->result();
    }
}