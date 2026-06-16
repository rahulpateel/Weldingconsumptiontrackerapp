<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — WeldTrack</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">
    <style>
        body { background: linear-gradient(135deg, #0d1b2a 0%, #1b2838 50%, #0a2540 100%); min-height: 100vh; display: flex; align-items: center; }
        .login-card { background: rgba(255,255,255,0.97); border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.4); }
        .login-brand { background: linear-gradient(135deg, #e63946 0%, #c1121f 100%); border-radius: 16px 16px 0 0; padding: 2rem; text-align: center; color: #fff; }
        .login-brand .logo-icon { font-size: 3rem; margin-bottom: 0.5rem; }
        .login-brand h2 { font-weight: 800; letter-spacing: 2px; margin: 0; }
        .login-brand small { opacity: 0.8; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">
            <div class="login-card">
                <div class="login-brand">
                    <div class="logo-icon"><i class="fas fa-fire-alt"></i></div>
                    <h2>WELDTRACK</h2>
                    <small>Welding Consumption Management</small>
                </div>
                <div class="p-4">
                    <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <?= $this->session->flashdata('error') ?>
                    </div>
                    <?php endif; ?>

                    <?= form_open('login', ['class' => 'needs-validation']) ?>
                        <div class="form-group">
                            <label class="font-weight-600 text-muted small text-uppercase">Username</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                                </div>
                                <input type="text" name="username" class="form-control form-control-lg <?= form_error('username') ? 'is-invalid' : '' ?>"
                                       placeholder="Enter username" value="<?= set_value('username') ?>" required autofocus>
                                <?php if (form_error('username')): ?>
                                <div class="invalid-feedback"><?= form_error('username') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-600 text-muted small text-uppercase">Password</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                </div>
                                <input type="password" name="password" id="passwordField" class="form-control form-control-lg"
                                       placeholder="Enter password" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePwd">
                                        <i class="fas fa-eye" id="eyeIcon"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger btn-lg btn-block font-weight-bold mt-3">
                            <i class="fas fa-sign-in-alt mr-2"></i> Sign In
                        </button>
                    <?= form_close() ?>

                    <p class="text-center text-muted small mt-3 mb-0">
                        Default: <code>admin / admin123</code>
                    </p>
                </div>
            </div>
            <p class="text-center text-white-50 small mt-3">
                &copy; <?= date('Y') ?> WeldTrack. All rights reserved.
            </p>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$('#togglePwd').on('click', function() {
    var t = $('#passwordField');
    var icon = $('#eyeIcon');
    if (t.attr('type') === 'password') {
        t.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
        t.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
});
</script>
</body>
</html>
