<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welding_model extends CI_Model {

    public function save($data) {
        $this->db->insert('welding_consumption', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('welding_consumption', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('welding_consumption');
    }

    public function get($id) {
        $this->db->select('wc.*, w.name as welder_name, w.code as welder_code,
                           s.name as shift_name, rg.grade as rod_grade,
                           wm.name as machine_name, wm.number as machine_number,
                           u.username as created_by_user')
                 ->from('welding_consumption wc')
                 ->join('welders w', 'w.id = wc.welder_id')
                 ->join('shifts s', 's.id = wc.shift_id')
                 ->join('rod_grades rg', 'rg.id = wc.rod_grade_id')
                 ->join('welding_machines wm', 'wm.id = wc.machine_id')
                 ->join('users u', 'u.id = wc.created_by')
                 ->where('wc.id', $id);
        return $this->db->get()->row_array();
    }

    public function datatable($post, $filters = []) {
        $start  = (int)($post['start'] ?? 0);
        $length = (int)($post['length'] ?? 10);
        $search = $post['search']['value'] ?? '';
        $order_col = (int)($post['order'][0]['column'] ?? 0);
        $order_dir = ($post['order'][0]['dir'] ?? 'desc') === 'desc' ? 'DESC' : 'ASC';

        $cols = ['wc.id', 'w.name', 'wc.weld_datetime', 's.name', 'wc.heat_no',
                 'rg.grade', 'wm.name', 'wc.rod_consumption_kg'];
        $order_field = $cols[$order_col] ?? 'wc.weld_datetime';

        $base = function() {
            $this->db->select('wc.id, w.name as welder_name, wc.weld_datetime,
                               s.name as shift_name, wc.heat_no, wc.casting_item_desc,
                               rg.grade as rod_grade, wm.name as machine_name,
                               wm.number as machine_number, wc.rod_consumption_kg,
                               u.username as created_by_user')
                     ->from('welding_consumption wc')
                     ->join('welders w', 'w.id = wc.welder_id')
                     ->join('shifts s', 's.id = wc.shift_id')
                     ->join('rod_grades rg', 'rg.id = wc.rod_grade_id')
                     ->join('welding_machines wm', 'wm.id = wc.machine_id')
                     ->join('users u', 'u.id = wc.created_by');
        };

        $apply_filters = function() use ($filters, $search) {
            if (!empty($filters['welder_id']))   $this->db->where('wc.welder_id', $filters['welder_id']);
            if (!empty($filters['shift_id']))    $this->db->where('wc.shift_id', $filters['shift_id']);
            if (!empty($filters['machine_id']))  $this->db->where('wc.machine_id', $filters['machine_id']);
            if (!empty($filters['rod_grade_id'])) $this->db->where('wc.rod_grade_id', $filters['rod_grade_id']);
            if (!empty($filters['date_from']))   $this->db->where('DATE(wc.weld_datetime) >=', $filters['date_from']);
            if (!empty($filters['date_to']))     $this->db->where('DATE(wc.weld_datetime) <=', $filters['date_to']);
            if (!empty($search)) {
                $this->db->group_start()
                         ->or_like('w.name', $search)
                         ->or_like('wc.heat_no', $search)
                         ->or_like('rg.grade', $search)
                         ->or_like('wm.name', $search)
                         ->group_end();
            }
        };

        $base();
        $apply_filters();
        $total = $this->db->count_all_results('', FALSE);

        $base();
        $apply_filters();
        $filtered = $this->db->count_all_results('', FALSE);

        $base();
        $apply_filters();
        $data = $this->db->order_by($order_field, $order_dir)
                         ->limit($length, $start)
                         ->get()->result_array();

        return ['total' => $total, 'filtered' => $filtered, 'data' => $data];
    }
}
