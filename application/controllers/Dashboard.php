<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index() {
        // Calculate Metrics
        $tot_kas = $this->Keuangan_model->get_sum('iuran', 'kas');
        $tot_konsumsi = $this->Keuangan_model->get_sum('iuran', 'konsumsi');
        $tot_pendidikan = $this->Keuangan_model->get_sum('iuran', 'pendidikan');
        $tot_sosial = $this->Keuangan_model->get_sum('iuran', 'sosial');
        $tot_iuran = $tot_kas + $tot_konsumsi + $tot_pendidikan + $tot_sosial;

        $tot_pengeluaran = $this->Keuangan_model->get_sum('pengeluaran', 'jumlah');
        $tot_admin = $this->Keuangan_model->get_sum('biaya_admin', 'jumlah');
        $tot_bunga = $this->Keuangan_model->get_sum('angsuran', 'bunga');
        
        $tot_pinjaman_sisa = $this->Keuangan_model->get_sum('pinjaman', 'sisa_pokok');
        
        $titip_belum = $this->Keuangan_model->get_sum('titipan', 'jumlah', ['status' => 'belum']);

        $saldo_bersih = $tot_iuran - $tot_pengeluaran - $tot_admin + $tot_bunga;

        // Pos Saldo calculation
        $keluar_kas = $this->Keuangan_model->get_sum('pengeluaran', 'jumlah', ['pos' => 'kas']);
        $keluar_konsumsi = $this->Keuangan_model->get_sum('pengeluaran', 'jumlah', ['pos' => 'konsumsi']);
        $keluar_pendidikan = $this->Keuangan_model->get_sum('pengeluaran', 'jumlah', ['pos' => 'pendidikan']);
        $keluar_sosial = $this->Keuangan_model->get_sum('pengeluaran', 'jumlah', ['pos' => 'sosial']);

        $data['saldo'] = $saldo_bersih;
        $data['tot_iuran'] = $tot_iuran;
        $data['tot_pengeluaran'] = $tot_pengeluaran + $tot_admin;
        $data['piutang_pinjaman'] = $tot_pinjaman_sisa;
        $data['pendapatan_bunga'] = $tot_bunga;
        $data['uang_titipan'] = $titip_belum;

        $data['pos_kas'] = $tot_kas - $keluar_kas;
        $data['pos_konsumsi'] = $tot_konsumsi - $keluar_konsumsi;
        $data['pos_pendidikan'] = $tot_pendidikan - $keluar_pendidikan;
        $data['pos_sosial'] = $tot_sosial - $keluar_sosial;

        $data['pinjaman_aktif'] = $this->Keuangan_model->get_where('pinjaman', ['sisa_pokok >' => 0]);

        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
