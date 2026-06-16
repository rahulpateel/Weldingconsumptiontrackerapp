<div class="container-fluid px-4 py-4">
    <div class="page-header mb-4">
        <h2><i class="fas fa-tachometer-alt mr-2 text-danger"></i>Dashboard</h2>
        <p class="text-muted mb-0">Welcome back, <strong><?= htmlspecialchars($this->session->userdata('username')) ?></strong>. Here's your overview.</p>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-danger">
                <div class="stat-icon"><i class="fas fa-fire"></i></div>
                <div class="stat-body">
                    <div class="stat-value"><?= number_format((float)($stats['total_kg'] ?? 0), 2) ?> KG</div>
                    <div class="stat-label">Total Rod Consumed</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-blue">
                <div class="stat-icon"><i class="fas fa-calendar-month"></i></div>
                <div class="stat-body">
                    <div class="stat-value"><?= number_format((float)($stats['month_kg'] ?? 0), 2) ?> KG</div>
                    <div class="stat-label">This Month's Consumption</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-green">
                <div class="stat-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="stat-body">
                    <div class="stat-value"><?= number_format($stats['total_records'] ?? 0) ?></div>
                    <div class="stat-label">Total Records</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-orange">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-body">
                    <div class="stat-value"><?= $stats['total_welders'] ?? 0 ?></div>
                    <div class="stat-label">Active Welders</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-bolt mr-2 text-danger"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php if (in_array($this->session->userdata('role_id'), [1, 2])): ?>
                        <div class="col-sm-6 mb-3">
                            <a href="<?= base_url('welding') ?>" class="quick-action-btn">
                                <i class="fas fa-plus-circle"></i>
                                <span>New Welding Entry</span>
                            </a>
                        </div>
                        <?php endif; ?>
                        <div class="col-sm-6 mb-3">
                            <a href="<?= base_url('reports') ?>" class="quick-action-btn">
                                <i class="fas fa-chart-bar"></i>
                                <span>View Reports</span>
                            </a>
                        </div>
                        <?php if ($this->session->userdata('role_id') == 1): ?>
                        <div class="col-sm-6 mb-3">
                            <a href="<?= base_url('masters/welders') ?>" class="quick-action-btn">
                                <i class="fas fa-user-hard-hat"></i>
                                <span>Manage Welders</span>
                            </a>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <a href="<?= base_url('masters/machines') ?>" class="quick-action-btn">
                                <i class="fas fa-cogs"></i>
                                <span>Manage Machines</span>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle mr-2 text-primary"></i>System Info</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Active Machines
                            <span class="badge badge-primary badge-pill"><?= $stats['total_machines'] ?? 0 ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Active Welders
                            <span class="badge badge-success badge-pill"><?= $stats['total_welders'] ?? 0 ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Records
                            <span class="badge badge-info badge-pill"><?= $stats['total_records'] ?? 0 ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Your Role
                            <span class="badge badge-secondary badge-pill"><?= htmlspecialchars($this->session->userdata('role_name')) ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
