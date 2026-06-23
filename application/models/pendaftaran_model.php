<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran_model extends CI_Model
{
    public function get_all_pendaftaran()
    {
        $this->db->select('pendaftaran.*, dokter.nama_dokter, dokter.spesialis');
        $this->db->from('pendaftaran');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter', 'left');
        $this->db->order_by('pendaftaran.tgl_kunjungan', 'DESC');
        return $this->db->get()->result();
    }

    public function get_jadwal_pendaftaran()
    {
        $this->db->select('pendaftaran.*, dokter.nama_dokter, dokter.spesialis');
        $this->db->from('pendaftaran');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter', 'left');
        $this->db->order_by('pendaftaran.tgl_kunjungan', 'ASC');
        return $this->db->get()->result();
    }

    public function insert_pendaftaran($data)
    {
        return $this->db->insert('pendaftaran', $data);
    }

    public function get_by_pasien($id_pasien)
    {
        $this->db->select('pendaftaran.*, dokter.nama_dokter, dokter.spesialis');
        $this->db->from('pendaftaran');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter', 'left');
        $this->db->where('pendaftaran.id_pasien', $id_pasien);
        $this->db->order_by('pendaftaran.id_daftar', 'DESC');
        return $this->db->get()->result();
    }

    public function update_status($id_daftar, $status)
    {
        $this->db->where('id_daftar', $id_daftar);
        return $this->db->update('pendaftaran', array(
            'status' => $status
        ));
    }
}