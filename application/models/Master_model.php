<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_model extends CI_Model {

    // ── Generic DataTable handler ─────────────────────────────────
    public function datatable($table, $columns, $search_cols, $post) {
        $start  = (int)($post['start'] ?? 0);
        $length = (int)($post['length'] ?? 10);
        $search = $post['search']['value'] ?? '';
        $order_col  = (int)($post['order'][0]['column'] ?? 0);
        $order_dir  = ($post['order'][0]['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';

        $col_name = $columns[$order_col] ?? $columns[0];

        // Total records
        $total = $this->db->count_all($table);

        // Filtered
        $this->db->from($table);
        if (!empty($search)) {
            $this->db->group_start();
            foreach ($search_cols as $c) {
                $this->db->or_like($c, $search);
            }
            $this->db->group_end();
        }
        $filtered = $this->db->count_all_results('', FALSE);

        // Data
        $this->db->order_by($col_name, $order_dir)
                 ->limit($length, $start);
        $data = $this->db->get($table)->result_array();

        return ['total' => $total, 'filtered' => $filtered, 'data' => $data];
    }

    // ── Welding Machines ─────────────────────────────────────────
    public function get_machines($active_only = FALSE) {
        if ($active_only) $this->db->where('is_active', 1);
        return $this->db->get('welding_machines')->result_array();
    }

    public function get_machine($id) {
        return $this->db->get_where('welding_machines', ['id' => $id])->row_array();
    }

    public function machines_datatable($post) {
        return $this->datatable('welding_machines',
            ['id', 'number', 'name', 'is_active'],
            ['number', 'name'], $post);
    }

    public function save_machine($data, $id = NULL) {
        if ($id) {
            $this->db->where('id', $id)->update('welding_machines', $data);
            return $id;
        }
        $this->db->insert('welding_machines', $data);
        return $this->db->insert_id();
    }

    public function delete_machine($id) {
        return $this->db->where('id', $id)->update('welding_machines', ['is_active' => 0]);
    }

    // ── Shifts ───────────────────────────────────────────────────
    public function get_shifts($active_only = FALSE) {
        if ($active_only) $this->db->where('is_active', 1);
        return $this->db->get('shifts')->result_array();
    }

    public function get_shift($id) {
        return $this->db->get_where('shifts', ['id' => $id])->row_array();
    }

    public function shifts_datatable($post) {
        return $this->datatable('shifts', ['id', 'name', 'is_active'], ['name'], $post);
    }

    public function save_shift($data, $id = NULL) {
        if ($id) {
            $this->db->where('id', $id)->update('shifts', $data);
            return $id;
        }
        $this->db->insert('shifts', $data);
        return $this->db->insert_id();
    }

    public function delete_shift($id) {
        return $this->db->where('id', $id)->update('shifts', ['is_active' => 0]);
    }

    // ── Welders ──────────────────────────────────────────────────
    public function get_welders($active_only = FALSE) {
        if ($active_only) $this->db->where('is_active', 1);
        return $this->db->get('welders')->result_array();
    }

    public function get_welder($id) {
        return $this->db->get_where('welders', ['id' => $id])->row_array();
    }

    public function welders_datatable($post) {
        return $this->datatable('welders', ['id', 'name', 'code', 'is_active'], ['name', 'code'], $post);
    }

    public function save_welder($data, $id = NULL) {
        if ($id) {
            $this->db->where('id', $id)->update('welders', $data);
            return $id;
        }
        $this->db->insert('welders', $data);
        return $this->db->insert_id();
    }

    public function delete_welder($id) {
        return $this->db->where('id', $id)->update('welders', ['is_active' => 0]);
    }

    // ── Rod Grades ───────────────────────────────────────────────
    public function get_rod_grades($active_only = FALSE) {
        if ($active_only) $this->db->where('is_active', 1);
        return $this->db->get('rod_grades')->result_array();
    }

    public function get_rod_grade($id) {
        return $this->db->get_where('rod_grades', ['id' => $id])->row_array();
    }

    public function rod_grades_datatable($post) {
        return $this->datatable('rod_grades', ['id', 'grade', 'is_active'], ['grade'], $post);
    }

    public function save_rod_grade($data, $id = NULL) {
        if ($id) {
            $this->db->where('id', $id)->update('rod_grades', $data);
            return $id;
        }
        $this->db->insert('rod_grades', $data);
        return $this->db->insert_id();
    }

    public function delete_rod_grade($id) {
        return $this->db->where('id', $id)->update('rod_grades', ['is_active' => 0]);
    }

    // ── Roles ────────────────────────────────────────────────────
    public function get_roles() {
        return $this->db->get('roles')->result_array();
    }

    public function get_role($id) {
        return $this->db->get_where('roles', ['id' => $id])->row_array();
    }

    public function roles_datatable($post) {
        return $this->datatable('roles', ['id', 'name'], ['name'], $post);
    }

    public function save_role($data, $id = NULL) {
        if ($id) {
            $this->db->where('id', $id)->update('roles', $data);
            return $id;
        }
        $this->db->insert('roles', $data);
        return $this->db->insert_id();
    }

    public function delete_role($id) {
        $this->db->where('id', $id)->delete('roles');
        return TRUE;
    }

    // ── Users ────────────────────────────────────────────────────
    public function get_users() {
        $this->db->select('u.*, r.name as role_name')
                 ->from('users u')
                 ->join('roles r', 'r.id = u.role_id');
        return $this->db->get()->result_array();
    }

    public function get_user($id) {
        $this->db->select('u.*, r.name as role_name')
                 ->from('users u')
                 ->join('roles r', 'r.id = u.role_id')
                 ->where('u.id', $id);
        return $this->db->get()->row_array();
    }

    public function users_datatable($post) {
        $start  = (int)($post['start'] ?? 0);
        $length = (int)($post['length'] ?? 10);
        $search = $post['search']['value'] ?? '';

        $this->db->select('u.id, u.username, r.name as role_name, u.is_active')
                 ->from('users u')
                 ->join('roles r', 'r.id = u.role_id');
        $total = $this->db->count_all_results('', FALSE);

        if (!empty($search)) {
            $this->db->group_start()
                     ->or_like('u.username', $search)
                     ->or_like('r.name', $search)
                     ->group_end();
        }
        $filtered = $this->db->count_all_results('', FALSE);

        $this->db->limit($length, $start);
        $data = $this->db->get()->result_array();

        return ['total' => $total, 'filtered' => $filtered, 'data' => $data];
    }

    public function save_user($data, $id = NULL) {
        if (!empty($data['password'])) {
            $data['password'] = MD5($data['password']);
        } else {
            unset($data['password']);
        }
        if ($id) {
            $this->db->where('id', $id)->update('users', $data);
            return $id;
        }
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function delete_user($id) {
        return $this->db->where('id', $id)->update('users', ['is_active' => 0]);
    }

    public function username_exists($username, $exclude_id = NULL) {
        $this->db->where('username', $username);
        if ($exclude_id) $this->db->where('id !=', $exclude_id);
        return $this->db->count_all_results('users') > 0;
    }
}
