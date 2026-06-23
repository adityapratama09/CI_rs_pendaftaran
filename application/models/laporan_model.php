<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model
{
    public function get_laporan()
    {
        $this->db->select('pendaftaran.*, dokter.nama_dokter, dokter.spesialis');
        $this->db->from('pendaftaran');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter', 'left');
        $this->db->order_by('pendaftaran.tgl_kunjungan', 'DESC');
        return $this->db->get()->result();
    }

    public function total_pendaftaran()
    {
        return $this->db->count_all('pendaftaran');
    }

    public function total_by_status($status)
    {
        return $this->db
            ->where('status', $status)
            ->count_all_results('pendaftaran');
    }
}