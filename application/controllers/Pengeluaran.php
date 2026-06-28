<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
    }

    public function index() {
        $data['pengeluaran_list'] = $this->Keuangan_model->get_all('pengeluaran');
        
        // Calculate totals for each pos
        $data['tot_kas'] = $this->Keuangan_model->get_sum('pengeluaran', 'jumlah', ['pos' => 'kas']);
        $data['tot_konsumsi'] = $this->Keuangan_model->get_sum('pengeluaran', 'jumlah', ['pos' => 'konsumsi']);
        $data['tot_pendidikan'] = $this->Keuangan_model->get_sum('pengeluaran', 'jumlah', ['pos' => 'pendidikan']);
        $data['tot_sosial'] = $this->Keuangan_model->get_sum('pengeluaran', 'jumlah', ['pos' => 'sosial']);

        $this->load->view('templates/header', $data);
        $this->load->view('pengeluaran/index', $data);
        $this->load->view('templates/footer');
    }

    public function simpan() {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $data = array(
                'tanggal' => $this->input->post('tanggal', TRUE),
                'pos' => $this->input->post('pos', TRUE),
                'keterangan' => $this->input->post('keterangan', TRUE),
                'jumlah' => (double)$this->input->post('jumlah', TRUE)
            );

            if (!empty($data['tanggal']) && !empty($data['pos']) && !empty($data['keterangan'])) {
                $this->Keuangan_model->insert('pengeluaran', $data);
            }
        }
        redirect('pengeluaran');
    }

    public function hapus($id) {
        $this->Keuangan_model->delete('pengeluaran', $id);
        redirect('pengeluaran');
    }
}
