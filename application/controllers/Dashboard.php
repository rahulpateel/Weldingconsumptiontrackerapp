<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) redirect('login');
        $this->load->model('Report_model');
    }

    public function index() {
        $data['stats']      = $this->Report_model->summary_stats();
        $data['page_title'] = 'Dashboard';
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('dashboard/index', $data);
        $this->load->view('layouts/footer');
    }
}
