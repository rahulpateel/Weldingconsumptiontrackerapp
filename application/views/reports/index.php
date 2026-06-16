<div class="container-fluid px-4 py-4">
    <div class="page-header mb-4">
        <h2><i class="fas fa-chart-bar mr-2 text-danger"></i>Reports</h2>
        <p class="text-muted mb-0">Welding rod consumption analysis & welder performance</p>
    </div>

    <!-- Filters -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-filter mr-2 text-danger"></i>Filter Options</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 col-sm-6 mb-3">
                    <label class="form-label">Welder</label>
                    <select id="f_welder" class="form-control select2-rpt">
                        <option value="">All Welders</option>
                        <?php foreach ($welders as $w): ?>
                        <option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?> (<?= htmlspecialchars($w['code']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 col-sm-6 mb-3">
                    <label class="form-label">Shift</label>
                    <select id="f_shift" class="form-control select2-rpt">
                        <option value="">All Shifts</option>
                        <?php foreach ($shifts as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 col-sm-6 mb-3">
                    <label class="form-label">Machine</label>
                    <select id="f_machine" class="form-control select2-rpt">
                        <option value="">All Machines</option>
                        <?php foreach ($machines as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?>(<?= htmlspecialchars($m['number']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 col-sm-6 mb-3">
                    <label class="form-label">Rod Grade</label>
                    <select id="f_rod_grade" class="form-control select2-rpt">
                        <option value="">All Grades</option>
                        <?php foreach ($rod_grades as $g): ?>
                        <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['grade']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 col-sm-6 mb-3">
                    <label class="form-label">Date From</label>
                    <input type="date" id="f_date_from" class="form-control">
                </div>
                <div class="col-md-4 col-sm-6 mb-3">
                    <label class="form-label">Date To</label>
                    <input type="date" id="f_date_to" class="form-control">
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-danger mr-2" id="btnApplyFilter">
                    <i class="fas fa-search mr-1"></i> Apply Filters
                </button>
                <button class="btn btn-outline-secondary" id="btnResetFilter">
                    <i class="fas fa-undo mr-1"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Report Tabs -->
    <ul class="nav nav-tabs mb-0" id="reportTabs">
        <li class="nav-item">
            <a class="nav-link active" href="#tabConsumption" data-toggle="tab">
                <i class="fas fa-fire mr-1"></i> Consumption Report
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#tabPerformance" data-toggle="tab">
                <i class="fas fa-trophy mr-1"></i> Welder Performance
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Consumption Report Tab -->
        <div class="tab-pane fade show active" id="tabConsumption">
            <div class="card shadow-sm border-top-0 rounded-0 rounded-bottom">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="mb-0">Rod Consumption Details</h5>
                    <div class="mt-2 mt-md-0">
                        <a href="#" class="btn btn-sm btn-success mr-1" id="btnExportConsumptionExcel">
                            <i class="fas fa-file-excel mr-1"></i> Excel
                        </a>
                        <button class="btn btn-sm btn-danger" id="btnExportConsumptionPdf">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="consumptionReportTable" class="table table-striped table-hover mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Welder</th>
                                    <th>Date & Time</th>
                                    <th>Shift</th>
                                    <th>Heat No</th>
                                    <th>Rod Grade</th>
                                    <th>Machine</th>
                                    <th>KG</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr class="font-weight-bold bg-light">
                                    <td colspan="7" class="text-right">Page Total:</td>
                                    <td id="pageTotal" class="text-right">0.000 KG</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Tab -->
        <div class="tab-pane fade" id="tabPerformance">
            <div class="card shadow-sm border-top-0 rounded-0 rounded-bottom">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="mb-0">Welder Performance Summary</h5>
                    <div class="mt-2 mt-md-0">
                        <a href="#" class="btn btn-sm btn-success mr-1" id="btnExportPerfExcel">
                            <i class="fas fa-file-excel mr-1"></i> Excel
                        </a>
                        <button class="btn btn-sm btn-danger" id="btnExportPerfPdf">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="performanceTable" class="table table-striped table-hover mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Welder</th>
                                    <th>Code</th>
                                    <th>Total Jobs</th>
                                    <th>Total KG</th>
                                    <th>Avg KG/Job</th>
                                    <th>First Record</th>
                                    <th>Last Record</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    $('.select2-rpt').select2({ theme: 'bootstrap4', width: '100%' });

    function getFilters() {
        return {
            welder_id:    $('#f_welder').val(),
            shift_id:     $('#f_shift').val(),
            machine_id:   $('#f_machine').val(),
            rod_grade_id: $('#f_rod_grade').val(),
            date_from:    $('#f_date_from').val(),
            date_to:      $('#f_date_to').val(),
        };
    }

    // Consumption DataTable
    var consumptionTable = $('#consumptionReportTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: BASE_URL + 'reports/consumption_data',
            type: 'POST',
            data: function(d) { return $.extend(d, getFilters()); }
        },
        columns: [
            { data: 'id', width: '50px' },
            { data: 'welder_name' },
            { data: 'weld_datetime', render: function(d) {
                var m = moment(d, 'YYYY-MM-DD HH:mm:ss');
                return m.isValid() ? m.format('DD/MM/YYYY HH:mm') : d;
            }},
            { data: 'shift_name' },
            { data: 'heat_no' },
            { data: 'rod_grade' },
            { data: null, render: function(r) { return r.machine_name + '(' + r.machine_number + ')'; } },
            { data: 'rod_consumption_kg', className: 'text-right font-weight-bold',
              render: function(d) { return parseFloat(d).toFixed(3); } }
        ],
        order: [[2, 'desc']],
        pageLength: 25,
        dom: 'lrtip',
        language: { processing: '<i class="fas fa-spinner fa-spin"></i> Loading...' },
        drawCallback: function(settings) {
            var json = this.api().ajax.json();
            // Page total
            var pageData = this.api().rows({ page: 'current' }).data();
            var pageTotal = 0;
            pageData.each(function(r) { pageTotal += parseFloat(r.rod_consumption_kg || 0); });
            $('#pageTotal').text(pageTotal.toFixed(3) + ' KG');
        }
    });

    // Performance DataTable
    var perfTable = $('#performanceTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: BASE_URL + 'reports/performance_data',
            type: 'POST',
            data: function(d) { return $.extend(d, getFilters()); }
        },
        columns: [
            { data: 'welder_name' },
            { data: 'welder_code' },
            { data: 'total_jobs', className: 'text-center' },
            { data: 'total_kg', className: 'text-right',
              render: function(d) { return parseFloat(d).toFixed(3) + ' KG'; } },
            { data: 'avg_kg', className: 'text-right',
              render: function(d) { return parseFloat(d).toFixed(3) + ' KG'; } },
            { data: 'first_date', render: function(d) {
                var m = moment(d, 'YYYY-MM-DD HH:mm:ss');
                return m.isValid() ? m.format('DD/MM/YYYY') : d;
            }},
            { data: 'last_date', render: function(d) {
                var m = moment(d, 'YYYY-MM-DD HH:mm:ss');
                return m.isValid() ? m.format('DD/MM/YYYY') : d;
            }},
        ],
        order: [[3, 'desc']],
        pageLength: 25,
        dom: 'lrtip',
        language: { processing: '<i class="fas fa-spinner fa-spin"></i> Loading...' }
    });

    // Apply Filters
    $('#btnApplyFilter').on('click', function() {
        consumptionTable.ajax.reload();
        perfTable.ajax.reload();
    });

    $('#btnResetFilter').on('click', function() {
        $('#f_welder, #f_shift, #f_machine, #f_rod_grade').val('').trigger('change');
        $('#f_date_from, #f_date_to').val('');
        consumptionTable.ajax.reload();
        perfTable.ajax.reload();
    });

    // Excel Exports (server-side)
    $('#btnExportConsumptionExcel').on('click', function(e) {
        e.preventDefault();
        var f = getFilters();
        var params = $.param(f);
        window.location.href = BASE_URL + 'reports/export_consumption_excel?' + params;
    });

    $('#btnExportPerfExcel').on('click', function(e) {
        e.preventDefault();
        var f = getFilters();
        var params = $.param(f);
        window.location.href = BASE_URL + 'reports/export_performance_excel?' + params;
    });

    // PDF Export (client-side using DataTables PDF button via pdfmake)
    $('#btnExportConsumptionPdf').on('click', function() {
        exportTableToPdf('consumptionReportTable', 'Rod Consumption Report',
            ['#', 'Welder', 'Date & Time', 'Shift', 'Heat No', 'Rod Grade', 'Machine', 'KG (consumed)']);
    });

    $('#btnExportPerfPdf').on('click', function() {
        exportTableToPdf('performanceTable', 'Welder Performance Report',
            ['Welder', 'Code', 'Total Jobs', 'Total KG', 'Avg KG/Job', 'First Date', 'Last Date']);
    });

    function exportTableToPdf(tableId, title, headers) {
        var rows = [];
        $('#' + tableId + ' tbody tr').each(function() {
            var row = [];
            $(this).find('td').each(function() { row.push($(this).text().trim()); });
            if (row.length) rows.push(row);
        });

        var docDef = {
            pageOrientation: 'landscape',
            content: [
                { text: title, style: 'header' },
                { text: 'Generated: ' + moment().format('DD/MM/YYYY HH:mm'), style: 'subheader' },
                {
                    table: {
                        headerRows: 1,
                        widths: Array(headers.length).fill('*'),
                        body: [headers].concat(rows)
                    },
                    layout: 'lightHorizontalLines'
                }
            ],
            styles: {
                header: { fontSize: 16, bold: true, margin: [0, 0, 0, 4] },
                subheader: { fontSize: 10, color: '#666', margin: [0, 0, 0, 12] }
            },
            defaultStyle: { fontSize: 9 }
        };
        pdfMake.createPdf(docDef).download(title.replace(/\s+/g, '_') + '_' + moment().format('YYYYMMDD') + '.pdf');
    }
});
</script>
