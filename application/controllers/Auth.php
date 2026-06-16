<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('form_validation');
    }

    public function index() {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }
        redirect('login');
    }

    public function login() {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('username', 'Username', 'required|trim');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run()) {
                $user = $this->Auth_model->login(
                    $this->input->post('username', TRUE),
                    $this->input->post('password')
                );

                if ($user) {
                    $this->session->set_userdata([
                        'user_id'   => $user['id'],
                        'username'  => $user['username'],
                        'role_id'   => $user['role_id'],
                        'role_name' => $user['role_name'],
                    ]);
                    redirect('dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Invalid username or password.');
                }
            }
        }

        $this->load->view('auth/login');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}
