<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        if ($this->session->userdata('role') != 'admin') {
            $this->session->sess_destroy();
            redirect('login');
        }

        $this->load->model('Pendaftaran_model');
        $this->load->model('User_model');
        $this->load->model('Laporan_model');
    }

public function dashboard()
{
    $data['title'] = 'Dashboard Admin';

    $data['total_pendaftaran'] = $this->db->count_all('pendaftaran');

    $data['total_disetujui'] = $this->db
        ->where('status', 'disetujui')
        ->count_all_results('pendaftaran');

    $data['total_ditolak'] = $this->db
        ->where('status', 'ditolak')
        ->count_all_results('pendaftaran');

    $data['total_proses'] = $this->db
        ->where('status', 'proses')
        ->count_all_results('pendaftaran');

    

    $this->load->view('admin/dashboard', $data);

    $this->load->view('templates/footer');
}

    public function pendaftaran()
    {
        $data['pendaftaran'] = $this->Pendaftaran_model->get_all_pendaftaran();
        $this->load->view('admin/pendaftaran', $data);
    }

    public function setujui($id)
    {
        $this->db->where('id_daftar', $id);
        $this->db->update('pendaftaran', [
            'status' => 'disetujui'
        ]);

        $this->session->set_flashdata(
            'success',
            'Pendaftaran pasien berhasil disetujui.'
        );

        redirect('admin/pendaftaran');
    }

    public function tolak($id)
    {
        $this->db->where('id_daftar', $id);
        $this->db->update('pendaftaran', [
            'status' => 'ditolak'
        ]);

        $this->session->set_flashdata(
            'error',
            'Pendaftaran pasien berhasil ditolak.'
        );

        redirect('admin/pendaftaran');
    }

    public function jadwal()
    {
        $data['jadwal'] = $this->db
            ->select('pendaftaran.*, dokter.nama_dokter, dokter.spesialis')
            ->from('pendaftaran')
            ->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter')
            ->where('pendaftaran.status', 'disetujui')
            ->order_by('tgl_kunjungan', 'ASC')
            ->get()
            ->result();

        $this->load->view('admin/jadwal', $data);
    }
    public function pasien()
    {
        $data['pasien'] = $this->User_model->get_all_pasien();
        $this->load->view('admin/pasien', $data);
    }

    public function tambah_pasien()
    {
        $this->load->view('admin/pasien_tambah');
    }

    public function simpan_pasien()
    {
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/pasien_tambah');
        } else {
            $username = $this->input->post('username', TRUE);

            if ($this->User_model->cek_username($username)) {
                $this->session->set_flashdata('error', 'Username sudah digunakan.');
                redirect('admin/pasien/tambah');
            }

            $data = array(
                'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
                'username' => $username,
                'password' => password_hash($this->input->post('password', TRUE), PASSWORD_DEFAULT),
                'role' => 'pasien'
            );

            $this->User_model->insert_pasien($data);

            $this->session->set_flashdata('success', 'Data pasien berhasil ditambahkan.');
            redirect('admin/pasien');
        }
    }

    public function edit_pasien($id_user)
    {
        $data['pasien'] = $this->User_model->get_by_id($id_user);

        if (!$data['pasien'] || $data['pasien']->role != 'pasien') {
            show_404();
        }

        $this->load->view('admin/pasien_edit', $data);
    }

    public function update_pasien($id_user)
    {
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->edit_pasien($id_user);
        } else {
            $username = $this->input->post('username', TRUE);

            if ($this->User_model->cek_username($username, $id_user)) {
                $this->session->set_flashdata('error', 'Username sudah digunakan oleh pasien lain.');
                redirect('admin/pasien/edit/'.$id_user);
            }

            $data = array(
                'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
                'username' => $username
            );

            if ($this->input->post('password', TRUE) != '') {
                $data['password'] = password_hash($this->input->post('password', TRUE), PASSWORD_DEFAULT);
            }

            $this->User_model->update_pasien($id_user, $data);

            $this->session->set_flashdata('success', 'Data pasien berhasil diperbarui.');
            redirect('admin/pasien');
        }
    }

    public function hapus_pasien($id_user)
    {
        $jumlah_pendaftaran = $this->User_model->cek_pendaftaran_pasien($id_user);

        if ($jumlah_pendaftaran > 0) {
            $this->session->set_flashdata('error', 'Pasien tidak dapat dihapus karena sudah memiliki data pendaftaran.');
            redirect('admin/pasien');
        }

        $this->User_model->delete_pasien($id_user);

        $this->session->set_flashdata('success', 'Data pasien berhasil dihapus.');
        redirect('admin/pasien');
    }

    public function laporan()
    {
        $data['laporan'] = $this->Laporan_model->get_laporan();

        $data['total_pendaftaran'] = $this->Laporan_model->total_pendaftaran();
        $data['total_proses'] = $this->Laporan_model->total_by_status('proses');
        $data['total_disetujui'] = $this->Laporan_model->total_by_status('disetujui');
        $data['total_ditolak'] = $this->Laporan_model->total_by_status('ditolak');

        $this->load->view('admin/laporan', $data);
    }

    public function laporan_csv()
    {
        $laporan = $this->Laporan_model->get_laporan();

        $filename = 'laporan_pendaftaran_pasien_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        fputcsv($output, array(
            'No',
            'Nama Pasien',
            'Tanggal Lahir',
            'Alamat',
            'No Telepon',
            'Dokter',
            'Spesialis',
            'Keluhan',
            'Tanggal Kunjungan',
            'Status'
        ), ';');

        $no = 1;
        foreach ($laporan as $row) {
            fputcsv($output, array(
                $no++,
                $row->nama_pasien,
                date('d-m-Y', strtotime($row->tgl_lahir)),
                $row->alamat,
                $row->no_telp,
                $row->nama_dokter,
                $row->spesialis,
                $row->keluhan,
                date('d-m-Y H:i', strtotime($row->tgl_kunjungan)),
                ucfirst($row->status)
            ), ';');
        }

        fclose($output);
        exit;
    }

    public function laporan_pdf()
    {
        $data['laporan'] = $this->Laporan_model->get_laporan();

        $data['total_pendaftaran'] = $this->Laporan_model->total_pendaftaran();
        $data['total_proses'] = $this->Laporan_model->total_by_status('proses');
        $data['total_disetujui'] = $this->Laporan_model->total_by_status('disetujui');
        $data['total_ditolak'] = $this->Laporan_model->total_by_status('ditolak');

        $this->load->view('admin/laporan_pdf', $data);
    }

    public function search()
{
    $keyword = $this->input->get('keyword');

    $data['hasil'] = $this->db
        ->like('nama_pasien', $keyword)
        ->or_like('keluhan', $keyword)
        ->or_like('status', $keyword)
        ->get('pendaftaran')
        ->result();

    $data['keyword'] = $keyword;

    $this->load->view('admin/search_result', $data);
}
}