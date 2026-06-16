<div class="container-fluid px-4 py-4">
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-users mr-2 text-danger"></i>Users</h2>
            <p class="text-muted mb-0">Manage system user accounts</p>
        </div>
        <button class="btn btn-danger" data-toggle="modal" data-target="#userModal" id="btnAdd">
            <i class="fas fa-user-plus mr-1"></i> Add User
        </button>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="usersTable" class="table table-striped table-hover mb-0">
                    <thead class="thead-dark">
                        <tr><th>#</th><th>Username</th><th>Role</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalTitle">Add User</h5>
                <button class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="userForm">
                <input type="hidden" id="user_id" name="id">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="required-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="form-group">
                        <label id="pwdLabel" class="required-label">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Password (leave blank to keep current)">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" id="togglePwd">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <small class="text-muted" id="pwdHint" style="display:none">Leave blank to keep current password</small>
                    </div>
                    <div class="form-group">
                        <label class="required-label">Role</label>
                        <select name="role_id" id="role_id" class="form-control" required>
                            <option value="">-- Select Role --</option>
                            <?php foreach ($roles as $r): ?>
                            <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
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
                <h5 class="modal-title">Deactivate User</h5>
                <button class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-user-slash fa-3x text-danger mb-3"></i>
                <p>Deactivate this user account?</p>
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
    var table = $('#usersTable').DataTable({
        processing: true, serverSide: true,
        ajax: { url: BASE_URL + 'masters/users_data', type: 'POST' },
        columns: [
            { data: 'id', width: '60px' },
            { data: 'username', render: function(d) { return '<i class="fas fa-user mr-1 text-muted"></i>' + d; } },
            { data: 'role_name', render: function(d) { return '<span class="badge badge-info">' + d + '</span>'; } },
            { data: 'is_active', render: function(d) { return d==1?'<span class="badge badge-success">Active</span>':'<span class="badge badge-secondary">Inactive</span>'; }},
            { data: 'id', orderable: false, className: 'text-center', render: function(id) {
                return '<button class="btn btn-sm btn-info btn-edit mr-1" data-id="'+id+'"><i class="fas fa-edit"></i></button>'+
                       '<button class="btn btn-sm btn-danger btn-delete" data-id="'+id+'"><i class="fas fa-trash"></i></button>';
            }}
        ], order: [[0,'desc']]
    });

    $('#togglePwd').on('click', function() {
        var f = $('#password');
        f.attr('type', f.attr('type')==='password' ? 'text' : 'password');
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });

    $('#btnAdd').on('click', function() {
        $('#userForm')[0].reset(); $('#user_id').val('');
        $('#modalTitle').text('Add User');
        $('#pwdHint').hide(); $('#pwdLabel').addClass('required-label');
    });

    $(document).on('click', '.btn-edit', function() {
        $.get(BASE_URL + 'masters/user_get', { id: $(this).data('id') }, function(r) {
            $('#user_id').val(r.id); $('#username').val(r.username);
            $('#role_id').val(r.role_id); $('#password').val('');
            $('#modalTitle').text('Edit User');
            $('#pwdHint').show(); $('#pwdLabel').removeClass('required-label');
            $('#userModal').modal('show');
        }, 'json');
    });

    $('#userForm').on('submit', function(e) {
        e.preventDefault();
        $.post(BASE_URL + 'masters/user_save', $(this).serialize(), function(r) {
            if (r.status==='success') { $('#userModal').modal('hide'); showToast('User saved!','success'); table.ajax.reload(); }
            else showToast(r.message,'danger');
        }, 'json');
    });

    var delId = null;
    $(document).on('click', '.btn-delete', function() { delId = $(this).data('id'); $('#deleteModal').modal('show'); });
    $('#confirmDelete').on('click', function() {
        $.post(BASE_URL + 'masters/user_delete', { id: delId }, function() { $('#deleteModal').modal('hide'); showToast('User deactivated.','success'); table.ajax.reload(); }, 'json');
    });
});
</script>
