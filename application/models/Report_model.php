<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {

    private function base_query($filters = []) {
        $this->db->select('wc.id, w.name as welder_name, w.code as welder_code,
                           wc.weld_datetime, s.name as shift_name, wc.heat_no,
                           wc.casting_item_desc, rg.grade as rod_grade,
                           wm.name as machine_name, wm.number as machine_number,
                           wc.rod_consumption_kg, u.username as created_by_user')
                 ->from('welding_consumption wc')
                 ->join('welders w', 'w.id = wc.welder_id')
                 ->join('shifts s', 's.id = wc.shift_id')
                 ->join('rod_grades rg', 'rg.id = wc.rod_grade_id')
                 ->join('welding_machines wm', 'wm.id = wc.machine_id')
                 ->join('users u', 'u.id = wc.created_by');

        if (!empty($filters['welder_id']))    $this->db->where('wc.welder_id', $filters['welder_id']);
        if (!empty($filters['shift_id']))     $this->db->where('wc.shift_id', $filters['shift_id']);
        if (!empty($filters['machine_id']))   $this->db->where('wc.machine_id', $filters['machine_id']);
        if (!empty($filters['rod_grade_id'])) $this->db->where('wc.rod_grade_id', $filters['rod_grade_id']);
        if (!empty($filters['date_from']))    $this->db->where('DATE(wc.weld_datetime) >=', $filters['date_from']);
        if (!empty($filters['date_to']))      $this->db->where('DATE(wc.weld_datetime) <=', $filters['date_to']);
    }

    // Consumption report with DataTables server-side
    public function consumption_datatable($post, $filters = []) {
        $start   = (int)($post['start'] ?? 0);
        $length  = (int)($post['length'] ?? 10);
        $search  = $post['search']['value'] ?? '';
        $order_col = (int)($post['order'][0]['column'] ?? 2);
        $order_dir = ($post['order'][0]['dir'] ?? 'desc') === 'desc' ? 'DESC' : 'ASC';

        $col_map = [
            0 => 'wc.id',
            1 => 'w.name',
            2 => 'wc.weld_datetime',
            3 => 's.name',
            4 => 'wc.heat_no',
            5 => 'rg.grade',
            6 => 'wm.name',
            7 => 'wc.rod_consumption_kg',
        ];
        $order_field = $col_map[$order_col] ?? 'wc.weld_datetime';

        // Total (no filters/search)
        $this->db->from('welding_consumption wc');
        $total = $this->db->count_all_results('', FALSE);

        // Filtered + search count
        $this->base_query($filters);
        if (!empty($search)) {
            $this->db->group_start()
                     ->or_like('w.name', $search)
                     ->or_like('wc.heat_no', $search)
                     ->or_like('rg.grade', $search)
                     ->or_like('wm.name', $search)
                     ->group_end();
        }
        $filtered = $this->db->count_all_results('', FALSE);

        // Actual data
        $this->base_query($filters);
        if (!empty($search)) {
            $this->db->group_start()
                     ->or_like('w.name', $search)
                     ->or_like('wc.heat_no', $search)
                     ->or_like('rg.grade', $search)
                     ->or_like('wm.name', $search)
                     ->group_end();
        }
        $data = $this->db->order_by($order_field, $order_dir)
                         ->limit($length, $start)
                         ->get()->result_array();

        return ['total' => $total, 'filtered' => $filtered, 'data' => $data];
    }

    // Welder performance summary
    public function welder_performance($filters = []) {
        $this->db->select('w.id as welder_id, w.name as welder_name, w.code as welder_code,
                           COUNT(wc.id) as total_jobs,
                           SUM(wc.rod_consumption_kg) as total_kg,
                           AVG(wc.rod_consumption_kg) as avg_kg,
                           MIN(wc.weld_datetime) as first_date,
                           MAX(wc.weld_datetime) as last_date')
                 ->from('welding_consumption wc')
                 ->join('welders w', 'w.id = wc.welder_id');

        if (!empty($filters['welder_id']))    $this->db->where('wc.welder_id', $filters['welder_id']);
        if (!empty($filters['shift_id']))     $this->db->where('wc.shift_id', $filters['shift_id']);
        if (!empty($filters['machine_id']))   $this->db->where('wc.machine_id', $filters['machine_id']);
        if (!empty($filters['rod_grade_id'])) $this->db->where('wc.rod_grade_id', $filters['rod_grade_id']);
        if (!empty($filters['date_from']))    $this->db->where('DATE(wc.weld_datetime) >=', $filters['date_from']);
        if (!empty($filters['date_to']))      $this->db->where('DATE(wc.weld_datetime) <=', $filters['date_to']);

        return $this->db->group_by('w.id, w.name, w.code')
                        ->order_by('total_kg', 'DESC')
                        ->get()->result_array();
    }

    // Summary stats for dashboard
    public function summary_stats() {
        $stats = [];
        $stats['total_records'] = $this->db->count_all('welding_consumption');
        $stats['total_kg'] = $this->db->select_sum('rod_consumption_kg')->get('welding_consumption')->row()->rod_consumption_kg ?? 0;
        $stats['total_welders'] = $this->db->where('is_active', 1)->count_all_results('welders');
        $stats['total_machines'] = $this->db->where('is_active', 1)->count_all_results('welding_machines');

        // This month
        $stats['month_kg'] = $this->db->select_sum('rod_consumption_kg')
                                      ->where('MONTH(weld_datetime)', date('m'))
                                      ->where('YEAR(weld_datetime)', date('Y'))
                                      ->get('welding_consumption')->row()->rod_consumption_kg ?? 0;
        return $stats;
    }

    // All records (for export - no pagination)
    public function get_all_for_export($filters = []) {
        $this->base_query($filters);
        return $this->db->order_by('wc.weld_datetime', 'DESC')->get()->result_array();
    }

    // Welder performance all (for export)
    public function get_performance_for_export($filters = []) {
        return $this->welder_performance($filters);
    }
}
