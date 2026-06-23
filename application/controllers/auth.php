<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            if ($this->session->userdata('role') == 'admin') {
                redirect('admin/dashboard');
            } elseif ($this->session->userdata('role') == 'pasien') {
                redirect('pasien/dashboard');
            } else {
                $this->session->sess_destroy();
                redirect('login');
            }
        }

        $this->load->view('auth/login');
    }

    public function proses_login()
    {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        $user = $this->Auth_model->get_user_by_username($username);

        if ($user && password_verify($password, $user->password)) {

            $session_data = array(
                'id_user'       => $user->id_user,
                'username'      => $user->username,
                'nama_lengkap'  => $user->nama_lengkap,
                'role'          => $user->role,
                'logged_in'     => TRUE
            );

            $this->session->set_userdata($session_data);

            $this->session->set_flashdata(
                'login_success',
                'Selamat datang, '.$user->nama_lengkap.' 👋'
            );

            if ($user->role == 'admin') {
                redirect('admin/dashboard');
            } else {
                redirect('pasien/dashboard');
            }
        } else {
            $this->session->set_flashdata('login_error', 'Username atau password salah!');
            redirect('login');
        }
    }

    public function register()
    {
        // Cek jika ada flashdata success dari registrasi
        $this->load->view('auth/register');
    }

    public function proses_register()
    {
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/register');
        } else {
            $data = array(
                'username' => $this->input->post('username', TRUE),
                'password' => password_hash($this->input->post('password', TRUE), PASSWORD_DEFAULT),
                'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
                'role' => 'pasien'
            );

            $insert = $this->db->insert('users', $data);

            if ($insert) {
                // Set flashdata sukses
                $this->session->set_flashdata('register_success', 'Akun Anda berhasil dibuat! Silakan login untuk melanjutkan.');
                redirect('auth/register');
            } else {
                $this->session->set_flashdata('register_error', 'Gagal mendaftar. Silakan coba lagi.');
                redirect('auth/register');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}