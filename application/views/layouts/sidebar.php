<?php
$role_id = $this->session->userdata('role_id');
$seg1    = $this->uri->segment(1);
$seg2    = $this->uri->segment(2);
?>
<!-- Sidebar -->
<nav id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <i class="fas fa-fire-alt"></i> WeldTrack
        </div>
    </div>
    <ul class="list-unstyled sidebar-menu">
        <li class="<?= ($seg1 == 'dashboard') ? 'active' : '' ?>">
            <a href="<?= base_url('dashboard') ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>

        <?php if (in_array($role_id, [1, 2])): ?>
        <li class="<?= ($seg1 == 'welding') ? 'active' : '' ?>">
            <a href="<?= base_url('welding') ?>">
                <i class="fas fa-bolt"></i> Welding Entry
            </a>
        </li>
        <?php endif; ?>

        <li class="<?= ($seg1 == 'reports') ? 'active' : '' ?>">
            <a href="<?= base_url('reports') ?>">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
        </li>

        <?php if ($role_id == 1): ?>
        <li class="menu-header">Masters</li>
        <li class="<?= ($seg2 == 'machines') ? 'active' : '' ?>">
            <a href="<?= base_url('masters/machines') ?>">
                <i class="fas fa-cogs"></i> Machines
            </a>
        </li>
        <li class="<?= ($seg2 == 'shifts') ? 'active' : '' ?>">
            <a href="<?= base_url('masters/shifts') ?>">
                <i class="fas fa-clock"></i> Shifts
            </a>
        </li>
        <li class="<?= ($seg2 == 'welders') ? 'active' : '' ?>">
            <a href="<?= base_url('masters/welders') ?>">
                <i class="fas fa-user-hard-hat"></i> Welders
            </a>
        </li>
        <li class="<?= ($seg2 == 'rod_grades') ? 'active' : '' ?>">
            <a href="<?= base_url('masters/rod_grades') ?>">
                <i class="fas fa-layer-group"></i> Rod Grades
            </a>
        </li>
        <li class="<?= ($seg2 == 'roles') ? 'active' : '' ?>">
            <a href="<?= base_url('masters/roles') ?>">
                <i class="fas fa-shield-alt"></i> Roles
            </a>
        </li>
        <li class="<?= ($seg2 == 'users') ? 'active' : '' ?>">
            <a href="<?= base_url('masters/users') ?>">
                <i class="fas fa-users"></i> Users
            </a>
        </li>
        <?php endif; ?>
    </ul>
</nav>

<!-- Page Content -->
<div id="content">
    <!-- Flash messages -->
    <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
        <i class="fas fa-check-circle mr-1"></i> <?= $this->session->flashdata('success') ?>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
        <i class="fas fa-exclamation-circle mr-1"></i> <?= $this->session->flashdata('error') ?>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
    <?php endif; ?>
