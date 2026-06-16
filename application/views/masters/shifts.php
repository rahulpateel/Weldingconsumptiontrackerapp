<div class="container-fluid px-4 py-4">
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-clock mr-2 text-danger"></i>Shifts</h2>
            <p class="text-muted mb-0">Manage shift master records</p>
        </div>
        <button class="btn btn-danger" data-toggle="modal" data-target="#shiftModal" id="btnAdd">
            <i class="fas fa-plus mr-1"></i> Add Shift
        </button>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="shiftsTable" class="table table-striped table-hover mb-0">
                    <thead class="thead-dark">
                        <tr><th>#</th><th>Shift Name</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="shiftModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalTitle">Add Shift</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="shiftForm">
                <input type="hidden" id="shift_id" name="id">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="required-label">Shift Name</label>
                        <input type="text" name="name" id="shift_name" class="form-control" placeholder="e.g. Morning (6AM-2PM)" required>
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

<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                <p>Deactivate this shift?</p>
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
    var table = $('#shiftsTable').DataTable({
        processing: true, serverSide: true,
        ajax: { url: BASE_URL + 'masters/shifts_data', type: 'POST' },
        columns: [
            { data: 'id', width: '60px' },
            { data: 'name' },
            { data: 'is_active', render: function(d) { return d==1?'<span class="badge badge-success">Active</span>':'<span class="badge badge-secondary">Inactive</span>'; }},
            { data: 'id', orderable: false, className: 'text-center', render: function(id) {
                return '<button class="btn btn-sm btn-info btn-edit mr-1" data-id="'+id+'"><i class="fas fa-edit"></i></button>'+
                       '<button class="btn btn-sm btn-danger btn-delete" data-id="'+id+'"><i class="fas fa-trash"></i></button>';
            }}
        ], order: [[0,'desc']]
    });

    $('#btnAdd').on('click', function() { $('#shiftForm')[0].reset(); $('#shift_id').val(''); $('#modalTitle').text('Add Shift'); });
    $(document).on('click', '.btn-edit', function() {
        $.get(BASE_URL + 'masters/shift_get', { id: $(this).data('id') }, function(r) {
            $('#shift_id').val(r.id); $('#shift_name').val(r.name);
            $('#modalTitle').text('Edit Shift'); $('#shiftModal').modal('show');
        }, 'json');
    });
    $('#shiftForm').on('submit', function(e) {
        e.preventDefault();
        $.post(BASE_URL + 'masters/shift_save', $(this).serialize(), function(r) {
            if (r.status==='success') { $('#shiftModal').modal('hide'); showToast('Shift saved!','success'); table.ajax.reload(); }
            else showToast(r.message,'danger');
        }, 'json');
    });
    var delId = null;
    $(document).on('click', '.btn-delete', function() { delId = $(this).data('id'); $('#deleteModal').modal('show'); });
    $('#confirmDelete').on('click', function() {
        $.post(BASE_URL + 'masters/shift_delete', { id: delId }, function() { $('#deleteModal').modal('hide'); showToast('Shift deactivated.','success'); table.ajax.reload(); }, 'json');
    });
});
</script>
