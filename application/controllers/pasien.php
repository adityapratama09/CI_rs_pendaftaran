<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        if ($this->session->userdata('role') != 'pasien') {
            redirect('login');
        }

        $this->load->model('Pendaftaran_model');
        $this->load->model('Dokter_model');
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function dashboard()
    {
        $id_pasien = $this->session->userdata('id_user');
        $data['pendaftaran'] = $this->Pendaftaran_model->get_by_pasien($id_pasien);
        $this->load->view('pasien/dashboard', $data);
    }

    public function daftar()
    {
        $data['dokter'] = $this->Dokter_model->get_all();
        $this->load->view('pasien/daftar', $data);
    }

    public function simpan_pendaftaran()
    {
        $this->form_validation->set_rules('nama_pasien', 'Nama Pasien', 'required');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('no_telp', 'Nomor Telepon', 'required');
        $this->form_validation->set_rules('keluhan', 'Keluhan', 'required');
        $this->form_validation->set_rules('tgl_kunjungan', 'Tanggal Kunjungan', 'required');
        $this->form_validation->set_rules('id_dokter', 'Dokter', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['dokter'] = $this->Dokter_model->get_all();
            $this->load->view('pasien/daftar', $data);
        } else {
            $data = array(
                'id_pasien' => $this->session->userdata('id_user'),
                'id_dokter' => $this->input->post('id_dokter', TRUE),
                'nama_pasien' => $this->input->post('nama_pasien', TRUE),
                'tgl_lahir' => $this->input->post('tgl_lahir', TRUE),
                'alamat' => $this->input->post('alamat', TRUE),
                'no_telp' => $this->input->post('no_telp', TRUE),
                'keluhan' => $this->input->post('keluhan', TRUE),
                'tgl_kunjungan' => $this->input->post('tgl_kunjungan', TRUE),
                'status' => 'proses'
            );

            $insert = $this->Pendaftaran_model->insert_pendaftaran($data);

            if ($insert) {
                $this->session->set_flashdata('pendaftaran_success', 'Data pendaftaran Anda telah berhasil dikirim dan sedang diproses oleh admin.');
                redirect('pasien/daftar');
            } else {
                $this->session->set_flashdata('pendaftaran_error', 'Gagal menyimpan pendaftaran. Silakan coba lagi.');
                redirect('pasien/daftar');
            }
        }
    }

    // ============================================================
    // PROFIL PASIEN
    // ============================================================
    public function profil() {
        $id_user = $this->session->userdata('id_user');
        $data['user'] = $this->User_model->get_by_id($id_user);
        
        // Debug: cek isi data (hapus setelah selesai)
        // var_dump($data['user']); die();
        
        $this->load->view('pasien/profil', $data);
    }

    public function update_profil() {
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('no_telp', 'Nomor Telepon', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $id_user = $this->session->userdata('id_user');
            $data['user'] = $this->User_model->get_by_id($id_user);
            $this->load->view('pasien/profil', $data);
        } else {
            $id_user = $this->session->userdata('id_user');
            
            $email = $this->input->post('email', TRUE);
            $cek_email = $this->User_model->cek_email($email, $id_user);
            
            if ($cek_email) {
                $this->session->set_flashdata('profil_error', 'Email sudah digunakan oleh user lain!');
                redirect('pasien/profil');
                return;
            }
            
            $data = array(
                'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
                'email' => $email,
                'no_telp' => $this->input->post('no_telp', TRUE),
                'alamat' => $this->input->post('alamat', TRUE)
            );
            
            $update = $this->User_model->update($id_user, $data);
            
            if ($update) {
                $this->session->set_userdata('nama_lengkap', $data['nama_lengkap']);
                $this->session->set_userdata('email', $data['email']);
                
                $this->session->set_flashdata('profil_success', 'Profil berhasil diperbarui!');
            } else {
                $this->session->set_flashdata('profil_error', 'Gagal memperbarui profil. Silakan coba lagi.');
            }
            
            redirect('pasien/profil');
        }
    }

    public function ganti_password() {
        $this->form_validation->set_rules('password_lama', 'Password Lama', 'required');
        $this->form_validation->set_rules('password_baru', 'Password Baru', 'required|min_length[6]');
        $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|matches[password_baru]');
        
        if ($this->form_validation->run() == FALSE) {
            $id_user = $this->session->userdata('id_user');
            $data['user'] = $this->User_model->get_by_id($id_user);
            $this->load->view('pasien/profil', $data);
        } else {
            $id_user = $this->session->userdata('id_user');
            $user = $this->User_model->get_by_id($id_user);
            
            if (password_verify($this->input->post('password_lama'), $user->password)) {
                $data = array(
                    'password' => password_hash($this->input->post('password_baru'), PASSWORD_DEFAULT)
                );
                $update = $this->User_model->update($id_user, $data);
                
                if ($update) {
                    $this->session->set_flashdata('profil_success', 'Password berhasil diubah!');
                } else {
                    $this->session->set_flashdata('password_error', 'Gagal mengubah password. Silakan coba lagi.');
                }
                
                redirect('pasien/profil');
            } else {
                $this->session->set_flashdata('password_error', 'Password lama salah!');
                redirect('pasien/profil');
            }
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

}