<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Masters extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) redirect('login');
        // Only admin can manage masters
        if ($this->session->userdata('role_id') != 1) {
            $this->session->set_flashdata('error', 'Access denied. Admin only.');
            redirect('dashboard');
        }
        $this->load->model('Master_model');
        $this->load->library('form_validation');
    }

    // ── Machines ─────────────────────────────────────────────────
    public function machines() {
        $data['page_title'] = 'Welding Machines';
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('masters/machines');
        $this->load->view('layouts/footer');
    }

    public function machines_data() {
        $this->output->set_content_type('application/json');
        $result = $this->Master_model->machines_datatable($_POST);
        echo json_encode([
            'draw'            => (int)($this->input->post('draw') ?? 1),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data'            => $result['data'],
        ]);
    }

    public function machine_save() {
        $id   = (int)$this->input->post('id');
        $data = [
            'number' => $this->input->post('number', TRUE),
            'name'   => $this->input->post('name', TRUE),
        ];
        if (empty($data['number']) || empty($data['name'])) {
            echo json_encode(['status' => 'error', 'message' => 'All fields required.']);
            return;
        }
        $this->Master_model->save_machine($data, $id ?: NULL);
        echo json_encode(['status' => 'success']);
    }

    public function machine_get() {
        $id  = (int)$this->input->get('id');
        $row = $this->Master_model->get_machine($id);
        echo json_encode($row ?: []);
    }

    public function machine_delete() {
        $id = (int)$this->input->post('id');
        $this->Master_model->delete_machine($id);
        echo json_encode(['status' => 'success']);
    }

    // ── Shifts ───────────────────────────────────────────────────
    public function shifts() {
        $data['page_title'] = 'Shifts';
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('masters/shifts');
        $this->load->view('layouts/footer');
    }

    public function shifts_data() {
        $this->output->set_content_type('application/json');
        $result = $this->Master_model->shifts_datatable($_POST);
        echo json_encode([
            'draw'            => (int)($this->input->post('draw') ?? 1),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data'            => $result['data'],
        ]);
    }

    public function shift_save() {
        $id   = (int)$this->input->post('id');
        $data = ['name' => $this->input->post('name', TRUE)];
        if (empty($data['name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Name required.']);
            return;
        }
        $this->Master_model->save_shift($data, $id ?: NULL);
        echo json_encode(['status' => 'success']);
    }

    public function shift_get() {
        $id  = (int)$this->input->get('id');
        echo json_encode($this->Master_model->get_shift($id) ?: []);
    }

    public function shift_delete() {
        $this->Master_model->delete_shift((int)$this->input->post('id'));
        echo json_encode(['status' => 'success']);
    }

    // ── Welders ──────────────────────────────────────────────────
    public function welders() {
        $data['page_title'] = 'Welders';
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('masters/welders');
        $this->load->view('layouts/footer');
    }

    public function welders_data() {
        $this->output->set_content_type('application/json');
        $result = $this->Master_model->welders_datatable($_POST);
        echo json_encode([
            'draw'            => (int)($this->input->post('draw') ?? 1),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data'            => $result['data'],
        ]);
    }

    public function welder_save() {
        $id   = (int)$this->input->post('id');
        $data = [
            'name' => $this->input->post('name', TRUE),
            'code' => $this->input->post('code', TRUE),
        ];
        if (empty($data['name']) || empty($data['code'])) {
            echo json_encode(['status' => 'error', 'message' => 'All fields required.']);
            return;
        }
        $this->Master_model->save_welder($data, $id ?: NULL);
        echo json_encode(['status' => 'success']);
    }

    public function welder_get() {
        echo json_encode($this->Master_model->get_welder((int)$this->input->get('id')) ?: []);
    }

    public function welder_delete() {
        $this->Master_model->delete_welder((int)$this->input->post('id'));
        echo json_encode(['status' => 'success']);
    }

    // ── Rod Grades ───────────────────────────────────────────────
    public function rod_grades() {
        $data['page_title'] = 'Rod Grades';
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('masters/rod_grades');
        $this->load->view('layouts/footer');
    }

    public function rod_grades_data() {
        $this->output->set_content_type('application/json');
        $result = $this->Master_model->rod_grades_datatable($_POST);
        echo json_encode([
            'draw'            => (int)($this->input->post('draw') ?? 1),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data'            => $result['data'],
        ]);
    }

    public function rod_grade_save() {
        $id   = (int)$this->input->post('id');
        $data = ['grade' => $this->input->post('grade', TRUE)];
        if (empty($data['grade'])) {
            echo json_encode(['status' => 'error', 'message' => 'Grade required.']);
            return;
        }
        $this->Master_model->save_rod_grade($data, $id ?: NULL);
        echo json_encode(['status' => 'success']);
    }

    public function rod_grade_get() {
        echo json_encode($this->Master_model->get_rod_grade((int)$this->input->get('id')) ?: []);
    }

    public function rod_grade_delete() {
        $this->Master_model->delete_rod_grade((int)$this->input->post('id'));
        echo json_encode(['status' => 'success']);
    }

    // ── Roles ────────────────────────────────────────────────────
    public function roles() {
        $data['page_title'] = 'Roles';
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('masters/roles');
        $this->load->view('layouts/footer');
    }

    public function roles_data() {
        $this->output->set_content_type('application/json');
        $result = $this->Master_model->roles_datatable($_POST);
        echo json_encode([
            'draw'            => (int)($this->input->post('draw') ?? 1),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data'            => $result['data'],
        ]);
    }

    public function role_save() {
        $id   = (int)$this->input->post('id');
        $data = ['name' => $this->input->post('name', TRUE)];
        if (empty($data['name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Name required.']);
            return;
        }
        $this->Master_model->save_role($data, $id ?: NULL);
        echo json_encode(['status' => 'success']);
    }

    public function role_get() {
        echo json_encode($this->Master_model->get_role((int)$this->input->get('id')) ?: []);
    }

    public function role_delete() {
        $this->Master_model->delete_role((int)$this->input->post('id'));
        echo json_encode(['status' => 'success']);
    }

    // ── Users ────────────────────────────────────────────────────
    public function users() {
        $data['page_title'] = 'Users';
        $data['roles']      = $this->Master_model->get_roles();
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('masters/users', $data);
        $this->load->view('layouts/footer');
    }

    public function users_data() {
        $this->output->set_content_type('application/json');
        $result = $this->Master_model->users_datatable($_POST);
        echo json_encode([
            'draw'            => (int)($this->input->post('draw') ?? 1),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data'            => $result['data'],
        ]);
    }

    public function user_save() {
        $id       = (int)$this->input->post('id');
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password');
        $role_id  = (int)$this->input->post('role_id');

        if (empty($username) || !$role_id || (!$id && empty($password))) {
            echo json_encode(['status' => 'error', 'message' => 'Required fields missing.']);
            return;
        }
        if ($this->Master_model->username_exists($username, $id ?: NULL)) {
            echo json_encode(['status' => 'error', 'message' => 'Username already exists.']);
            return;
        }
        $data = ['username' => $username, 'role_id' => $role_id, 'password' => $password];
        $this->Master_model->save_user($data, $id ?: NULL);
        echo json_encode(['status' => 'success']);
    }

    public function user_get() {
        $row = $this->Master_model->get_user((int)$this->input->get('id'));
        if ($row) unset($row['password']);
        echo json_encode($row ?: []);
    }

    public function user_delete() {
        $this->Master_model->delete_user((int)$this->input->post('id'));
        echo json_encode(['status' => 'success']);
    }
}
