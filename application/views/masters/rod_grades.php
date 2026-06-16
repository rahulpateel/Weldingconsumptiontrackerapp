<div class="container-fluid px-4 py-4">
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-layer-group mr-2 text-danger"></i>Welding Rod Grades</h2>
            <p class="text-muted mb-0">Manage welding rod grade master records</p>
        </div>
        <button class="btn btn-danger" data-toggle="modal" data-target="#gradeModal" id="btnAdd">
            <i class="fas fa-plus mr-1"></i> Add Grade
        </button>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="gradesTable" class="table table-striped table-hover mb-0">
                    <thead class="thead-dark">
                        <tr><th>#</th><th>Grade</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="gradeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalTitle">Add Rod Grade</h5>
                <button class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="gradeForm">
                <input type="hidden" id="grade_id" name="id">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="required-label">Grade</label>
                        <input type="text" name="grade" id="grade_name" class="form-control" placeholder="e.g. E6013" required>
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
                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                <p>Deactivate this rod grade?</p>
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
    var table = $('#gradesTable').DataTable({
        processing: true, serverSide: true,
        ajax: { url: BASE_URL + 'masters/rod_grades_data', type: 'POST' },
        columns: [
            { data: 'id', width: '60px' },
            { data: 'grade', render: function(d) { return '<strong>' + d + '</strong>'; } },
            { data: 'is_active', render: function(d) { return d==1?'<span class="badge badge-success">Active</span>':'<span class="badge badge-secondary">Inactive</span>'; }},
            { data: 'id', orderable: false, className: 'text-center', render: function(id) {
                return '<button class="btn btn-sm btn-info btn-edit mr-1" data-id="'+id+'"><i class="fas fa-edit"></i></button>'+
                       '<button class="btn btn-sm btn-danger btn-delete" data-id="'+id+'"><i class="fas fa-trash"></i></button>';
            }}
        ], order: [[0,'desc']]
    });

    $('#btnAdd').on('click', function() { $('#gradeForm')[0].reset(); $('#grade_id').val(''); $('#modalTitle').text('Add Rod Grade'); });
    $(document).on('click', '.btn-edit', function() {
        $.get(BASE_URL + 'masters/rod_grade_get', { id: $(this).data('id') }, function(r) {
            $('#grade_id').val(r.id); $('#grade_name').val(r.grade);
            $('#modalTitle').text('Edit Rod Grade'); $('#gradeModal').modal('show');
        }, 'json');
    });
    $('#gradeForm').on('submit', function(e) {
        e.preventDefault();
        $.post(BASE_URL + 'masters/rod_grade_save', $(this).serialize(), function(r) {
            if (r.status==='success') { $('#gradeModal').modal('hide'); showToast('Grade saved!','success'); table.ajax.reload(); }
            else showToast(r.message,'danger');
        }, 'json');
    });
    var delId = null;
    $(document).on('click', '.btn-delete', function() { delId = $(this).data('id'); $('#deleteModal').modal('show'); });
    $('#confirmDelete').on('click', function() {
        $.post(BASE_URL + 'masters/rod_grade_delete', { id: delId }, function() { $('#deleteModal').modal('hide'); showToast('Grade deactivated.','success'); table.ajax.reload(); }, 'json');
    });
});
</script>
