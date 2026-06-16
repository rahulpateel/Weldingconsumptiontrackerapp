<div class="container-fluid px-4 py-4">
    <div class="page-header mb-4 d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2><i class="fas fa-bolt mr-2 text-danger"></i>Welding Consumption Entry</h2>
            <p class="text-muted mb-0">Record welding rod consumption data</p>
        </div>
        <button class="btn btn-danger" id="btnNewEntry">
            <i class="fas fa-plus mr-1"></i> New Entry
        </button>
    </div>

    <!-- Entry Form Panel -->
    <div class="card shadow-sm mb-4" id="entryFormCard">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0" id="formTitle"><i class="fas fa-edit mr-2"></i>New Consumption Entry</h5>
            <button type="button" class="btn btn-sm btn-outline-light" id="btnCollapseForm">
                <i class="fas fa-chevron-up" id="collapseIcon"></i>
            </button>
        </div>
        <div class="card-body" id="formBody">
            <form id="consumptionForm" novalidate>
                <input type="hidden" id="record_id" name="id" value="">
                <div class="row">
                    <!-- Welder -->
                    <div class="col-md-6 col-lg-4 mb-3">
                        <label class="form-label required-label">Welder</label>
                        <select name="welder_id" id="welder_id" class="form-control select2-field" required>
                            <option value="">-- Select Welder --</option>
                            <?php foreach ($welders as $w): ?>
                            <option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?> (<?= htmlspecialchars($w['code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Date Time -->
                    <div class="col-md-6 col-lg-4 mb-3">
                        <label class="form-label required-label">Date & Time</label>
                        <div class="input-group date" id="datetimepicker1">
                            <input type="text" name="weld_datetime" id="weld_datetime" class="form-control"
                                   placeholder="DD/MM/YYYY HH:mm" autocomplete="off" required>
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                            </div>
                        </div>
                    </div>
                    <!-- Shift -->
                    <div class="col-md-6 col-lg-4 mb-3">
                        <label class="form-label required-label">Shift</label>
                        <select name="shift_id" id="shift_id" class="form-control select2-field" required>
                            <option value="">-- Select Shift --</option>
                            <?php foreach ($shifts as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Heat No -->
                    <div class="col-md-6 col-lg-4 mb-3">
                        <label class="form-label required-label">Heat No</label>
                        <input type="text" name="heat_no" id="heat_no" class="form-control"
                               placeholder="e.g. HT-2024-001" required>
                    </div>
                    <!-- Rod Grade -->
                    <div class="col-md-6 col-lg-4 mb-3">
                        <label class="form-label required-label">Welding Rod Grade</label>
                        <select name="rod_grade_id" id="rod_grade_id" class="form-control select2-field" required>
                            <option value="">-- Select Grade --</option>
                            <?php foreach ($rod_grades as $g): ?>
                            <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['grade']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Machine -->
                    <div class="col-md-6 col-lg-4 mb-3">
                        <label class="form-label required-label">Welding Machine</label>
                        <select name="machine_id" id="machine_id" class="form-control select2-field" required>
                            <option value="">-- Select Machine --</option>
                            <?php foreach ($machines as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?>(<?= htmlspecialchars($m['number']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Casting Description -->
                    <div class="col-md-8 mb-3">
                        <label class="form-label required-label">Casting Item Description</label>
                        <textarea name="casting_item_desc" id="casting_item_desc" class="form-control"
                                  rows="2" placeholder="Describe the casting item..." required></textarea>
                    </div>
                    <!-- Rod Consumption -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label required-label">Rod Consumption (KG)</label>
                        <div class="input-group">
                            <input type="number" name="rod_consumption_kg" id="rod_consumption_kg"
                                   class="form-control" step="0.001" min="0.001" placeholder="0.000" required>
                            <div class="input-group-append">
                                <span class="input-group-text">KG</span>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-secondary mr-2" id="btnReset">
                        <i class="fas fa-times mr-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-danger" id="btnSave">
                        <i class="fas fa-save mr-1"></i> Save Entry
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Records Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
            <h5 class="mb-0"><i class="fas fa-list mr-2 text-danger"></i>Consumption Records</h5>
            <div class="d-flex align-items-center mt-2 mt-md-0">
                <small class="text-muted mr-2">Filter:</small>
                <select id="filterWelder" class="form-control form-control-sm mr-2" style="min-width:130px">
                    <option value="">All Welders</option>
                    <?php foreach ($welders as $w): ?>
                    <option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="filterShift" class="form-control form-control-sm mr-2" style="min-width:130px">
                    <option value="">All Shifts</option>
                    <?php foreach ($shifts as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-outline-danger" id="btnApplyFilter">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="consumptionTable" class="table table-striped table-hover mb-0">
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                <p>Are you sure you want to delete this record?</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    // Datetime picker
    $('#datetimepicker1').datetimepicker({
        format: 'DD/MM/YYYY HH:mm',
        icons: { time: 'fas fa-clock', date: 'fas fa-calendar', up: 'fas fa-chevron-up', down: 'fas fa-chevron-down' }
    });

    // Select2
    $('.select2-field').select2({ theme: 'bootstrap4', width: '100%' });

    // DataTable
    var table = $('#consumptionTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: BASE_URL + 'welding/data',
            type: 'POST',
            data: function(d) {
                d.welder_id = $('#filterWelder').val();
                d.shift_id  = $('#filterShift').val();
            }
        },
        columns: [
            { data: 'id', width: '50px' },
            { data: 'welder_name' },
            { data: 'weld_datetime', render: function(d) {
                if (!d) return '-';
                var m = moment(d, 'YYYY-MM-DD HH:mm:ss');
                return m.isValid() ? m.format('DD/MM/YYYY HH:mm') : d;
            }},
            { data: 'shift_name' },
            { data: 'heat_no' },
            { data: 'rod_grade' },
            { data: null, render: function(r) { return r.machine_name + '(' + r.machine_number + ')'; } },
            { data: 'rod_consumption_kg', render: function(d) { return parseFloat(d).toFixed(3) + ' KG'; }, className: 'text-right' },
            { data: 'id', orderable: false, className: 'text-center', render: function(id) {
                return '<button class="btn btn-sm btn-info btn-edit mr-1" data-id="' + id + '" title="Edit"><i class="fas fa-edit"></i></button>' +
                       '<button class="btn btn-sm btn-danger btn-delete" data-id="' + id + '" title="Delete"><i class="fas fa-trash"></i></button>';
            }}
        ],
        order: [[2, 'desc']],
        pageLength: 25,
        language: { processing: '<i class="fas fa-spinner fa-spin"></i> Loading...' }
    });

    $('#btnApplyFilter').on('click', function() { table.ajax.reload(); });

    // Form collapse
    $('#btnCollapseForm').on('click', function() {
        $('#formBody').slideToggle(300);
        $('#collapseIcon').toggleClass('fa-chevron-up fa-chevron-down');
    });

    // New entry
    $('#btnNewEntry').on('click', function() {
        resetForm();
        $('#formBody').slideDown(300);
        $('#collapseIcon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    });

    function resetForm() {
        $('#consumptionForm')[0].reset();
        $('#record_id').val('');
        $('.select2-field').val('').trigger('change');
        $('#weld_datetime').val('');
        $('#formTitle').html('<i class="fas fa-edit mr-2"></i>New Consumption Entry');
        $('#btnSave').html('<i class="fas fa-save mr-1"></i> Save Entry');
    }

    $('#btnReset').on('click', function() { resetForm(); });

    // Submit form
    $('#consumptionForm').on('submit', function(e) {
        e.preventDefault();
        var btn = $('#btnSave');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Saving...');

        $.post(BASE_URL + 'welding/save', $(this).serialize(), function(res) {
            btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save Entry');
            if (res.status === 'success') {
                showToast(res.message || 'Saved successfully!', 'success');
                resetForm();
                table.ajax.reload();
            } else {
                showToast(res.message || 'Error saving record.', 'danger');
            }
        }, 'json').fail(function() {
            btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save Entry');
            showToast('Server error. Please try again.', 'danger');
        });
    });

    // Edit
    $(document).on('click', '.btn-edit', function() {
        var id = $(this).data('id');
        $.get(BASE_URL + 'welding/get_record', { id: id }, function(r) {
            if (!r || !r.id) { showToast('Could not load record.', 'danger'); return; }
            $('#record_id').val(r.id);
            $('#welder_id').val(r.welder_id).trigger('change');
            $('#weld_datetime').val(r.weld_datetime_display);
            $('#shift_id').val(r.shift_id).trigger('change');
            $('#heat_no').val(r.heat_no);
            $('#casting_item_desc').val(r.casting_item_desc);
            $('#rod_grade_id').val(r.rod_grade_id).trigger('change');
            $('#machine_id').val(r.machine_id).trigger('change');
            $('#rod_consumption_kg').val(r.rod_consumption_kg);
            $('#formTitle').html('<i class="fas fa-edit mr-2"></i>Edit Record #' + r.id);
            $('#btnSave').html('<i class="fas fa-save mr-1"></i> Update Entry');
            $('#formBody').slideDown(300);
            $('#collapseIcon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
            $('html, body').animate({ scrollTop: $('#entryFormCard').offset().top - 80 }, 400);
        }, 'json');
    });

    // Delete
    var deleteId = null;
    $(document).on('click', '.btn-delete', function() {
        deleteId = $(this).data('id');
        $('#deleteModal').modal('show');
    });
    $('#confirmDelete').on('click', function() {
        $.post(BASE_URL + 'welding/delete', { id: deleteId }, function(res) {
            $('#deleteModal').modal('hide');
            if (res.status === 'success') {
                showToast('Record deleted.', 'success');
                table.ajax.reload();
            } else {
                showToast('Delete failed.', 'danger');
            }
        }, 'json');
    });
});
</script>
