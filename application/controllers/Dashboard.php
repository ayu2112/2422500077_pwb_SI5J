<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property Produk_model $produk_model
 * @property Produk_gambar_model $produk_gambar_model
 */
class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
    }

    public function index()
    {
        $data['list_produk'] = $this->produk_model->get_all();
        $data['gambar_model'] = $this->produk_gambar_model;

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/template/carausel');
        $this->load->view('ecom/home', $data);
        $this->load->view('ecom/template/footer');
    }
}
