<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function login($username, $password) {
        $this->db->select('u.*, r.name as role_name')
                 ->from('users u')
                 ->join('roles r', 'r.id = u.role_id')
                 ->where('u.username', $username)
                 ->where('u.password', MD5($password))
                 ->where('u.is_active', 1);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_user($id) {
        $this->db->select('u.*, r.name as role_name')
                 ->from('users u')
                 ->join('roles r', 'r.id = u.role_id')
                 ->where('u.id', $id);
        return $this->db->get()->row_array();
    }
}
