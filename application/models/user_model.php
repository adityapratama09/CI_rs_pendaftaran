<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function get_all_pasien()
    {
        return $this->db
            ->where('role', 'pasien')
            ->order_by('id_user', 'DESC')
            ->get('users')
            ->result();
    }

    public function get_by_id($id_user)
    {
        return $this->db
            ->where('id_user', $id_user)
            ->get('users')
            ->row();
    }

    public function cek_username($username, $id_user = null)
    {
        $this->db->where('username', $username);

        if ($id_user != null) {
            $this->db->where('id_user !=', $id_user);
        }

        return $this->db->get('users')->row();
    }

    public function insert_pasien($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update_pasien($id_user, $data)
    {
        $this->db->where('id_user', $id_user);
        return $this->db->update('users', $data);
    }

    public function delete_pasien($id_user)
    {
        $this->db->where('id_user', $id_user);
        return $this->db->delete('users');
    }

    public function cek_pendaftaran_pasien($id_user)
    {
        return $this->db
            ->where('id_pasien', $id_user)
            ->count_all_results('pendaftaran');
    }
}