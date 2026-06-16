<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welding extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) redirect('login');
        // Admin and Supervisor can enter data
        if (!in_array($this->session->userdata('role_id'), [1, 2])) {
            $this->session->set_flashdata('error', 'Access denied.');
            redirect('dashboard');
        }
        $this->load->model(['Welding_model', 'Master_model']);
    }

    public function index() {
        $data['page_title'] = 'Welding Consumption Entry';
        $data['welders']    = $this->Master_model->get_welders(TRUE);
        $data['shifts']     = $this->Master_model->get_shifts(TRUE);
        $data['machines']   = $this->Master_model->get_machines(TRUE);
        $data['rod_grades'] = $this->Master_model->get_rod_grades(TRUE);
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('welding/index', $data);
        $this->load->view('layouts/footer');
    }

    public function save() {
        $this->output->set_content_type('application/json');
        $id = (int)$this->input->post('id');

        $data = [
            'welder_id'          => (int)$this->input->post('welder_id'),
            'weld_datetime'      => $this->input->post('weld_datetime', TRUE),
            'shift_id'           => (int)$this->input->post('shift_id'),
            'heat_no'            => $this->input->post('heat_no', TRUE),
            'casting_item_desc'  => $this->input->post('casting_item_desc', TRUE),
            'rod_grade_id'       => (int)$this->input->post('rod_grade_id'),
            'machine_id'         => (int)$this->input->post('machine_id'),
            'rod_consumption_kg' => (float)$this->input->post('rod_consumption_kg'),
            'created_by'         => (int)$this->session->userdata('user_id'),
        ];

        // Validate
        if (!$data['welder_id'] || !$data['shift_id'] || !$data['rod_grade_id'] ||
            !$data['machine_id'] || empty($data['heat_no']) || empty($data['weld_datetime']) ||
            $data['rod_consumption_kg'] <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields correctly.']);
            return;
        }

        // Convert display datetime to MySQL format
        $dt = DateTime::createFromFormat('d/m/Y H:i', $data['weld_datetime']);
        if (!$dt) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid date/time format.']);
            return;
        }
        $data['weld_datetime'] = $dt->format('Y-m-d H:i:s');

        if ($id) {
            $this->Welding_model->update($id, $data);
            echo json_encode(['status' => 'success', 'message' => 'Record updated successfully.']);
        } else {
            $this->Welding_model->save($data);
            echo json_encode(['status' => 'success', 'message' => 'Record saved successfully.']);
        }
    }

    public function get_record() {
        $this->output->set_content_type('application/json');
        $row = $this->Welding_model->get((int)$this->input->get('id'));
        if ($row) {
            // Format datetime for picker
            $dt = DateTime::createFromFormat('Y-m-d H:i:s', $row['weld_datetime']);
            $row['weld_datetime_display'] = $dt ? $dt->format('d/m/Y H:i') : $row['weld_datetime'];
        }
        echo json_encode($row ?: []);
    }

    public function delete() {
        $this->output->set_content_type('application/json');
        $id = (int)$this->input->post('id');
        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid ID.']);
            return;
        }
        $this->Welding_model->delete($id);
        echo json_encode(['status' => 'success']);
    }

    public function data() {
        $this->output->set_content_type('application/json');
        $filters = [
            'welder_id'    => $this->input->post('welder_id'),
            'shift_id'     => $this->input->post('shift_id'),
            'machine_id'   => $this->input->post('machine_id'),
            'rod_grade_id' => $this->input->post('rod_grade_id'),
            'date_from'    => $this->input->post('date_from'),
            'date_to'      => $this->input->post('date_to'),
        ];
        $result = $this->Welding_model->datatable($_POST, $filters);
        echo json_encode([
            'draw'            => (int)($this->input->post('draw') ?? 1),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data'            => $result['data'],
        ]);
    }
}
