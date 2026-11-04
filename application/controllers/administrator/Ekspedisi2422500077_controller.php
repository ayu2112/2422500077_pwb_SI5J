<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property Ekspedisi2422500077_model $ekspedisi2422500077_model
 */
class Ekspedisi2422500077_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        // Load model baru
        $this->load->model('ekspedisi2422500077_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Daftar Ekspedisi';
        $data['list_ekspedisi'] = $this->ekspedisi2422500077_model->get_all();
        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/ekspedisi2422500077/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function tambah_ekspedisi()
    {
        $data['title'] = 'Tambah Ekspedisi';
        $this->form_validation->set_rules('nama_ekspedisi', 'Nama Ekspedisi', 'required');
        $this->form_validation->set_rules('jenis_layanan', 'Jenis Layanan', 'required');
        $this->form_validation->set_rules('tarif_per_kg', 'Tarif per Kg', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('administrator/templates/header', $data);
            $this->load->view('administrator/templates/sidebar');
            $this->load->view('administrator/ekspedisi2422500077/tambah_ekspedisi');
            $this->load->view('administrator/templates/footer');
        } else {
            $data = [
                'nama_ekspedisi077' => $this->input->post('nama_ekspedisi'),
                'jenis_layanan077'  => $this->input->post('jenis_layanan'),
                'tarif_per_kg077'   => $this->input->post('tarif_per_kg'),
                'status077'         => $this->input->post('status')
            ];

            $this->ekspedisi2422500077_model->tambah($data);
            $this->session->set_flashdata('message', '
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Berhasil menambahkan data ekspedisi!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
            redirect('admin/ekspedisi');
        }
    }

    public function ubah_ekspedisi($id)
    {
        $ekspedisi = $this->ekspedisi2422500077_model->get_by_id($id);
        if ($ekspedisi) {
            $this->form_validation->set_rules('nama_ekspedisi', 'Nama Ekspedisi', 'required');
            $this->form_validation->set_rules('jenis_layanan', 'Jenis Layanan', 'required');
            $this->form_validation->set_rules('tarif_per_kg', 'Tarif per Kg', 'required');
            $this->form_validation->set_rules('status', 'Status', 'required');

            if ($this->form_validation->run() == FALSE) {
                $data['title'] = 'Ubah Ekspedisi';
                $data['ekspedisi'] = $ekspedisi;
                $this->load->view('administrator/templates/header', $data);
                $this->load->view('administrator/templates/sidebar');
                $this->load->view('administrator/ekspedisi2422500077/ubah_ekspedisi', $data);
                $this->load->view('administrator/templates/footer');
            } else {
                $data = [
                    'nama_ekspedisi077' => $this->input->post('nama_ekspedisi'),
                    'jenis_layanan077'  => $this->input->post('jenis_layanan'),
                    'tarif_per_kg077'   => $this->input->post('tarif_per_kg'),
                    'status077'         => $this->input->post('status')
                ];

                $this->ekspedisi2422500077_model->ubah($data, $id);
                $this->session->set_flashdata('message', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Berhasil memperbarui data ekspedisi!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>');
                redirect('admin/ekspedisi');
            }
        } else {
            redirect('admin/ekspedisi');
        }
    }

    public function hapus_ekspedisi($id)
    {
        $this->ekspedisi2422500077_model->hapus($id);
        $this->session->set_flashdata('message', '
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Berhasil menghapus data ekspedisi!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>');
        redirect('admin/ekspedisi');
    }
}