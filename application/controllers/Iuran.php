<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Iuran extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
    }

    public function index() {
        // Ambil data iuran dari database (diurutkan descending oleh model)
        $data['iuran_list'] = $this->Keuangan_model->get_all('iuran');
        
        $this->load->view('templates/header', $data);
        $this->load->view('iuran/index', $data);
        $this->load->view('templates/footer');
    }

    public function simpan() {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $data = array(
                'nama' => $this->input->post('nama', TRUE),
                'bulan' => $this->input->post('bulan', TRUE),
                'kas' => (double)$this->input->post('kas', TRUE),
                'konsumsi' => (double)$this->input->post('konsumsi', TRUE),
                'pendidikan' => (double)$this->input->post('pendidikan', TRUE),
                'sosial' => (double)$this->input->post('sosial', TRUE),
                'catatan' => $this->input->post('catatan', TRUE)
            );

            if (!empty($data['nama']) && !empty($data['bulan'])) {
                $this->Keuangan_model->insert('iuran', $data);
                // Optional: set flashdata for success message
            }
        }
        redirect('iuran');
    }

    public function hapus($id) {
        $this->Keuangan_model->delete('iuran', $id);
        redirect('iuran');
    }
}
