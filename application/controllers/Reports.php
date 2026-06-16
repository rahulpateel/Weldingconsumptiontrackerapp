<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) redirect('login');
        $this->load->model(['Report_model', 'Master_model']);
    }

    private function get_filters() {
        return [
            'welder_id'    => $this->input->post('welder_id') ?: $this->input->get('welder_id'),
            'shift_id'     => $this->input->post('shift_id') ?: $this->input->get('shift_id'),
            'machine_id'   => $this->input->post('machine_id') ?: $this->input->get('machine_id'),
            'rod_grade_id' => $this->input->post('rod_grade_id') ?: $this->input->get('rod_grade_id'),
            'date_from'    => $this->input->post('date_from') ?: $this->input->get('date_from'),
            'date_to'      => $this->input->post('date_to') ?: $this->input->get('date_to'),
        ];
    }

    public function index() {
        $data['page_title'] = 'Reports';
        $data['welders']    = $this->Master_model->get_welders(TRUE);
        $data['shifts']     = $this->Master_model->get_shifts(TRUE);
        $data['machines']   = $this->Master_model->get_machines(TRUE);
        $data['rod_grades'] = $this->Master_model->get_rod_grades(TRUE);
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('reports/index', $data);
        $this->load->view('layouts/footer');
    }

    public function consumption_data() {
        $this->output->set_content_type('application/json');
        $filters = $this->get_filters();
        $result  = $this->Report_model->consumption_datatable($_POST, $filters);
        echo json_encode([
            'draw'            => (int)($this->input->post('draw') ?? 1),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data'            => $result['data'],
        ]);
    }

    public function performance_data() {
        $this->output->set_content_type('application/json');
        $filters = $this->get_filters();
        $rows    = $this->Report_model->welder_performance($filters);
        echo json_encode([
            'draw'            => (int)($this->input->post('draw') ?? 1),
            'recordsTotal'    => count($rows),
            'recordsFiltered' => count($rows),
            'data'            => $rows,
        ]);
    }

    // ── Exports ──────────────────────────────────────────────────
    public function export_consumption_excel() {
        $filters = $this->get_filters();
        $rows    = $this->Report_model->get_all_for_export($filters);

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="consumption_report_' . date('Ymd_His') . '.xls"');
        header('Cache-Control: max-age=0');

        echo '<table border="1">';
        echo '<tr style="background:#003366;color:#fff;font-weight:bold;">';
        foreach (['#', 'Welder', 'Date & Time', 'Shift', 'Heat No', 'Casting Description',
                  'Rod Grade', 'Machine', 'Rod Consumption (KG)', 'Recorded By'] as $h) {
            echo "<th>$h</th>";
        }
        echo '</tr>';
        $i = 1;
        foreach ($rows as $r) {
            $dt = DateTime::createFromFormat('Y-m-d H:i:s', $r['weld_datetime']);
            echo '<tr>';
            echo '<td>' . $i++ . '</td>';
            echo '<td>' . htmlspecialchars($r['welder_name']) . '</td>';
            echo '<td>' . ($dt ? $dt->format('d/m/Y H:i') : $r['weld_datetime']) . '</td>';
            echo '<td>' . htmlspecialchars($r['shift_name']) . '</td>';
            echo '<td>' . htmlspecialchars($r['heat_no']) . '</td>';
            echo '<td>' . htmlspecialchars($r['casting_item_desc']) . '</td>';
            echo '<td>' . htmlspecialchars($r['rod_grade']) . '</td>';
            echo '<td>' . htmlspecialchars($r['machine_name'] . '(' . $r['machine_number'] . ')') . '</td>';
            echo '<td>' . number_format((float)$r['rod_consumption_kg'], 3) . '</td>';
            echo '<td>' . htmlspecialchars($r['created_by_user']) . '</td>';
            echo '</tr>';
        }
        $total = array_sum(array_column($rows, 'rod_consumption_kg'));
        echo '<tr style="font-weight:bold;background:#f0f0f0;">';
        echo '<td colspan="8" align="right">Total:</td>';
        echo '<td>' . number_format($total, 3) . '</td><td></td>';
        echo '</tr></table>';
    }

    public function export_performance_excel() {
        $filters = $this->get_filters();
        $rows    = $this->Report_model->get_performance_for_export($filters);

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="welder_performance_' . date('Ymd_His') . '.xls"');
        header('Cache-Control: max-age=0');

        echo '<table border="1">';
        echo '<tr style="background:#003366;color:#fff;font-weight:bold;">';
        foreach (['Welder', 'Code', 'Total Jobs', 'Total KG', 'Avg KG/Job', 'First Date', 'Last Date'] as $h) {
            echo "<th>$h</th>";
        }
        echo '</tr>';
        foreach ($rows as $r) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($r['welder_name']) . '</td>';
            echo '<td>' . htmlspecialchars($r['welder_code']) . '</td>';
            echo '<td>' . $r['total_jobs'] . '</td>';
            echo '<td>' . number_format((float)$r['total_kg'], 3) . '</td>';
            echo '<td>' . number_format((float)$r['avg_kg'], 3) . '</td>';
            echo '<td>' . ($r['first_date'] ? date('d/m/Y', strtotime($r['first_date'])) : '-') . '</td>';
            echo '<td>' . ($r['last_date'] ? date('d/m/Y', strtotime($r['last_date'])) : '-') . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
}
