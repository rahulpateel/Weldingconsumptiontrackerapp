<div class="container-fluid px-4 py-4">
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-user-hard-hat mr-2 text-danger"></i>Welders</h2>
            <p class="text-muted mb-0">Manage welder master records</p>
        </div>
        <button class="btn btn-danger" data-toggle="modal" data-target="#welderModal" id="btnAdd">
            <i class="fas fa-plus mr-1"></i> Add Welder
        </button>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="weldersTable" class="table table-striped table-hover mb-0">
                    <thead class="thead-dark">
                        <tr><th>#</th><th>Name</th><th>Code</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="welderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalTitle">Add Welder</h5>
                <button class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="welderForm">
                <input type="hidden" id="welder_id" name="id">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="required-label">Full Name</label>
                        <input type="text" name="name" id="welder_name" class="form-control" placeholder="Welder full name" required>
                    </div>
                    <div class="form-group">
                        <label class="required-label">Welder Code</label>
                        <input type="text" name="code" id="welder_code" class="form-control" placeholder="e.g. WLD001" required>
                        <small class="text-muted">Unique identifier code for this welder</small>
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
                <h5 class="modal-title">Confirm Deactivate</h5>
                <button class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-user-slash fa-3x text-danger mb-3"></i>
                <p>Deactivate this welder?</p>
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
    var table = $('#weldersTable').DataTable({
        processing: true, serverSide: true,
        ajax: { url: BASE_URL + 'masters/welders_data', type: 'POST' },
        columns: [
            { data: 'id', width: '60px' },
            { data: 'name' },
            { data: 'code', render: function(d) { return '<code>' + d + '</code>'; } },
            { data: 'is_active', render: function(d) { return d==1?'<span class="badge badge-success">Active</span>':'<span class="badge badge-secondary">Inactive</span>'; }},
            { data: 'id', orderable: false, className: 'text-center', render: function(id) {
                return '<button class="btn btn-sm btn-info btn-edit mr-1" data-id="'+id+'"><i class="fas fa-edit"></i></button>'+
                       '<button class="btn btn-sm btn-danger btn-delete" data-id="'+id+'"><i class="fas fa-trash"></i></button>';
            }}
        ], order: [[0,'desc']]
    });

    $('#btnAdd').on('click', function() { $('#welderForm')[0].reset(); $('#welder_id').val(''); $('#modalTitle').text('Add Welder'); });
    $(document).on('click', '.btn-edit', function() {
        $.get(BASE_URL + 'masters/welder_get', { id: $(this).data('id') }, function(r) {
            $('#welder_id').val(r.id); $('#welder_name').val(r.name); $('#welder_code').val(r.code);
            $('#modalTitle').text('Edit Welder'); $('#welderModal').modal('show');
        }, 'json');
    });
    $('#welderForm').on('submit', function(e) {
        e.preventDefault();
        $.post(BASE_URL + 'masters/welder_save', $(this).serialize(), function(r) {
            if (r.status==='success') { $('#welderModal').modal('hide'); showToast('Welder saved!','success'); table.ajax.reload(); }
            else showToast(r.message,'danger');
        }, 'json');
    });
    var delId = null;
    $(document).on('click', '.btn-delete', function() { delId = $(this).data('id'); $('#deleteModal').modal('show'); });
    $('#confirmDelete').on('click', function() {
        $.post(BASE_URL + 'masters/welder_delete', { id: delId }, function() { $('#deleteModal').modal('hide'); showToast('Welder deactivated.','success'); table.ajax.reload(); }, 'json');
    });
});
</script>
