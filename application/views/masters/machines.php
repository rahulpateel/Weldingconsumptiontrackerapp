<div class="container-fluid px-4 py-4">
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-cogs mr-2 text-danger"></i>Welding Machines</h2>
            <p class="text-muted mb-0">Manage welding machine master records</p>
        </div>
        <button class="btn btn-danger" data-toggle="modal" data-target="#machineModal" id="btnAdd">
            <i class="fas fa-plus mr-1"></i> Add Machine
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="machinesTable" class="table table-striped table-hover mb-0">
                    <thead class="thead-dark">
                        <tr><th>#</th><th>Machine Number</th><th>Machine Name</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="machineModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalTitle">Add Machine</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="machineForm">
                <input type="hidden" id="machine_id" name="id">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="required-label">Machine Number</label>
                        <input type="text" name="number" id="machine_number" class="form-control" placeholder="e.g. WM2121" required>
                    </div>
                    <div class="form-group">
                        <label class="required-label">Machine Name</label>
                        <input type="text" name="name" id="machine_name" class="form-control" placeholder="e.g. Welder Machine A" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-save mr-1"></i>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                <p>Deactivate this machine?</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDelete">Deactivate</button>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    var table = $('#machinesTable').DataTable({
        processing: true, serverSide: true,
        ajax: { url: BASE_URL + 'masters/machines_data', type: 'POST' },
        columns: [
            { data: 'id', width: '60px' },
            { data: 'number' },
            { data: 'name' },
            { data: 'is_active', render: function(d) {
                return d == 1 ? '<span class="badge badge-success">Active</span>'
                              : '<span class="badge badge-secondary">Inactive</span>';
            }},
            { data: 'id', orderable: false, className: 'text-center', render: function(id) {
                return '<button class="btn btn-sm btn-info btn-edit mr-1" data-id="'+id+'"><i class="fas fa-edit"></i></button>' +
                       '<button class="btn btn-sm btn-danger btn-delete" data-id="'+id+'"><i class="fas fa-trash"></i></button>';
            }}
        ],
        order: [[0, 'desc']]
    });

    $('#btnAdd').on('click', function() {
        $('#machineForm')[0].reset(); $('#machine_id').val('');
        $('#modalTitle').text('Add Machine');
    });

    $(document).on('click', '.btn-edit', function() {
        var id = $(this).data('id');
        $.get(BASE_URL + 'masters/machine_get', { id: id }, function(r) {
            $('#machine_id').val(r.id);
            $('#machine_number').val(r.number);
            $('#machine_name').val(r.name);
            $('#modalTitle').text('Edit Machine');
            $('#machineModal').modal('show');
        }, 'json');
    });

    $('#machineForm').on('submit', function(e) {
        e.preventDefault();
        $.post(BASE_URL + 'masters/machine_save', $(this).serialize(), function(r) {
            if (r.status === 'success') {
                $('#machineModal').modal('hide');
                showToast('Machine saved!', 'success');
                table.ajax.reload();
            } else { showToast(r.message, 'danger'); }
        }, 'json');
    });

    var delId = null;
    $(document).on('click', '.btn-delete', function() { delId = $(this).data('id'); $('#deleteModal').modal('show'); });
    $('#confirmDelete').on('click', function() {
        $.post(BASE_URL + 'masters/machine_delete', { id: delId }, function(r) {
            $('#deleteModal').modal('hide');
            showToast('Machine deactivated.', 'success');
            table.ajax.reload();
        }, 'json');
    });
});
</script>
