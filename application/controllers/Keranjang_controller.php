<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_DB_mysqli_driver $db
 * @property Keranjang_model $keranjang_model
 * @property Keranjang_produk_model $keranjang_produk_model
 * @property Produk_model $produk_model
 * @property Produk_gambar_model $produk_gambar_model
 */
class Keranjang_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            die;
        }
    }

    public function index()
    {
        $pelanggan_id = $this->session->userdata('id');
        $keranjang = $this->keranjang_model->get_by_pelanggan($pelanggan_id);

        if ($keranjang) {
            $keranjang_id = $keranjang[0]['id_keranjang'];
            $keranjang_produk = $this->keranjang_produk_model->get_by_keranjang($keranjang_id);

            $produk = [];
            foreach ($keranjang_produk as $item) {
                $produk_data = $this->produk_model->get_by_id($item['produk_id']);
                if ($produk_data) {
                    $produk_data['id_keranjang_produk'] = $item['id_keranjang_produk'];
                    $produk_data['jumlah'] = $item['jumlah'];
                    $produk_data['gambar'] = $this->produk_gambar_model->get_by_produk_id($item['produk_id']);
                    $produk[] = $produk_data;
                }
            }

            $total = 0;
            foreach ($produk as $item) {
                $total += $item['harga'] * $item['jumlah'];
            }

            $data['total']        = $total;
            $data['keranjang_id'] = $keranjang[0]['id_keranjang'];
            $data['produk']       = $produk;

            $this->load->view('ecom/template/header');
            $this->load->view('ecom/keranjang', $data);
            $this->load->view('ecom/template/footer');
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <div>Keranjang kosong!!</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');
            redirect(base_url());
        }
    }

    public function tambah()
    {
        $this->form_validation->set_rules('id_produk', 'ID produk', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required');

        if ($this->form_validation->run() !== FALSE) {
            $this->_tambah_produk_keranjang();
        } else {
            redirect(base_url());
        }
    }

    private function _tambah_produk_keranjang()
    {
        $id_produk    = $this->input->post('id_produk');
        $jumlah       = $this->input->post('jumlah');
        $pelanggan_id = $this->session->userdata('id');

        $produk = $this->produk_model->get_by_id($id_produk);
        if (!$produk || $produk['stok'] < $jumlah) {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Stok produk tidak cukup!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');
            redirect(base_url());
            return;
        }

        $keranjang = $this->keranjang_model->get_by_pelanggan($pelanggan_id);
        if (!$keranjang) {
            $this->db->insert('keranjang', [
                'pelanggan_id' => $pelanggan_id,
                'total'        => 0
            ]);
            $keranjang_id = $this->db->insert_id();
        } else {
            $keranjang_id = $keranjang[0]['id_keranjang'];
        }

        $produk_di_keranjang = $this->keranjang_produk_model->get_by_produk_keranjang($keranjang_id, $id_produk);

        if ($produk_di_keranjang) {
            $jumlah_baru = $produk_di_keranjang['jumlah'] + $jumlah;
            $this->keranjang_produk_model->ubah(['jumlah' => $jumlah_baru], $produk_di_keranjang['id_keranjang_produk']);
        } else {
            $this->keranjang_produk_model->tambah([
                'keranjang_id' => $keranjang_id,
                'produk_id'    => $id_produk,
                'jumlah'       => $jumlah
            ]);
        }

        $total = 0;
        $keranjang_produk = $this->keranjang_produk_model->get_by_keranjang($keranjang_id);
        foreach ($keranjang_produk as $item) {
            $produk_data = $this->produk_model->get_by_id($item['produk_id']);
            if ($produk_data) {
                $total += $produk_data['harga'] * $item['jumlah'];
            }
        }

        $this->keranjang_model->ubah(['total' => $total], $keranjang_id);
        $this->session->set_flashdata('message', '
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Produk berhasil ditambahkan ke keranjang!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>');
        redirect(base_url("keranjang"));
    }

    public function ubah_keranjang()
    {
        $this->form_validation->set_rules('id_produk', 'ID produk', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required');
        $this->form_validation->set_rules('id_keranjang_produk', 'ID keranjang', 'required');

        if ($this->form_validation->run() !== FALSE) {
            $this->_ubah_produk_keranjang();
        } else {
            redirect(base_url('keranjang'));
        }
    }

    private function _ubah_produk_keranjang()
    {
        $id_produk           = $this->input->post('id_produk');
        $jumlah              = $this->input->post('jumlah');
        $id_keranjang_produk = $this->input->post('id_keranjang_produk');

        $keranjang_produk = $this->keranjang_produk_model->get_by_id($id_keranjang_produk);
        if (!$keranjang_produk) {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Produk tidak ada di keranjang!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');
            redirect(base_url('keranjang'));
            return;
        }

        $produk = $this->produk_model->get_by_id($id_produk);
        if (!$produk || $produk['stok'] < $jumlah) {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Stok produk tidak cukup!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');
            redirect(base_url('keranjang'));
            return;
        }

        $this->keranjang_produk_model->ubah(['jumlah' => $jumlah], $id_keranjang_produk);

        $keranjang_id = $keranjang_produk['keranjang_id'];
        $keranjang_produk = $this->keranjang_produk_model->get_by_keranjang($keranjang_id);
        $total = 0;
        foreach ($keranjang_produk as $item) {
            $produk_data = $this->produk_model->get_by_id($item['produk_id']);
            if ($produk_data) {
                $total += $produk_data['harga'] * $item['jumlah'];
            }
        }

        $this->keranjang_model->ubah(['total' => $total], $keranjang_id);
        $this->session->set_flashdata('message', '
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Produk berhasil diubah di keranjang!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>');
        redirect(base_url('keranjang'));
    }

    public function hapus_produk_keranjang()
    {
        $this->form_validation->set_rules('id_keranjang_produk', 'ID keranjang produk', 'required');
        if ($this->form_validation->run() !== FALSE) {
            $this->_hapus_produk_keranjang();
        } else {
            redirect(base_url('keranjang'));
        }
    }

    private function _hapus_produk_keranjang()
    {
        $id_keranjang_produk = $this->input->post('id_keranjang_produk');
        $keranjang_produk = $this->keranjang_produk_model->get_by_id($id_keranjang_produk);
        if (!$keranjang_produk) {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Produk tidak ada di keranjang!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');
            redirect(base_url('keranjang'));
            return;
        }

        $this->keranjang_produk_model->hapus($id_keranjang_produk);

        $keranjang_id = $keranjang_produk['keranjang_id'];
        $keranjang_produk = $this->keranjang_produk_model->get_by_keranjang($keranjang_id);

        if (empty($keranjang_produk)) {
            $this->keranjang_model->hapus($keranjang_id);
            $this->session->set_flashdata('message', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Keranjang kosong!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');
            redirect(base_url('keranjang'));
            return;
        }

        $total = 0;
        foreach ($keranjang_produk as $item) {
            $produk_data = $this->produk_model->get_by_id($item['produk_id']);
            if ($produk_data) {
                $total += $produk_data['harga'] * $item['jumlah'];
            }
        }

        $this->keranjang_model->ubah(['total' => $total], $keranjang_id);
        $this->session->set_flashdata('message', '
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Produk berhasil dihapus dari keranjang!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>');
        redirect(base_url('keranjang'));
    }
}