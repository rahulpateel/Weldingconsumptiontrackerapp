</div><!-- /#content -->
</div><!-- /.wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- Popper + Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
<!-- Moment.js (for datetime picker) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<!-- Tempus Dominus -->
<script src="https://cdn.jsdelivr.net/npm/tempusdominus-bootstrap-4@5.39.0/build/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
// CSRF token for all AJAX requests
var csrfToken = '<?= $this->security->get_csrf_hash() ?>';
var csrfName  = '<?= $this->security->get_csrf_token_name() ?>';
var BASE_URL  = '<?= base_url() ?>';

$.ajaxSetup({
    beforeSend: function(xhr, settings) {
        if (settings.type === 'POST') {
            if (typeof settings.data === 'string') {
                settings.data += '&' + csrfName + '=' + csrfToken;
            } else if (settings.data instanceof FormData) {
                settings.data.append(csrfName, csrfToken);
            }
        }
    },
    complete: function(xhr) {
        // Update CSRF token from response header if provided
        var newToken = xhr.getResponseHeader('X-CSRF-Token');
        if (newToken) csrfToken = newToken;
    }
});

// Sidebar toggle
$('#sidebarToggle').on('click', function() {
    $('#sidebar').toggleClass('active');
    $('#content').toggleClass('active');
});

// Auto-dismiss alerts
setTimeout(function() { $('.alert').alert('close'); }, 5000);

// Global toast
function showToast(message, type) {
    type = type || 'success';
    var icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
    var html = '<div class="toast-notification alert alert-' + type + ' alert-dismissible">' +
               '<i class="fas fa-' + icon + ' mr-1"></i>' + message +
               '<button type="button" class="close ml-3" onclick="$(this).parent().remove()">&times;</button>' +
               '</div>';
    $('#toast-container').append(html);
    setTimeout(function() { $('.toast-notification').first().fadeOut(400, function() { $(this).remove(); }); }, 4000);
}
</script>

<div id="toast-container"></div>
</body>
</html>
