<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!-- Navbar for Mobile (Hamburger Menu) -->
<nav class="navbar navbar-dark d-md-none fixed-top">
    <div class="container-fluid">
        <button class="navbar-toggler border-0 p-0" type="button" id="sidebar-toggle" data-bs-toggle="collapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h4 class="navbar-brand mb-0">Dashboard</h4>
    </div>
</nav>

<!-- Sidebar -->
<div class="sidebar bg-dark text-white" id="sidebar">
    <div class="p-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0 d-none d-md-block">Dashboard</h4>
            <button class="btn btn-close btn-close-white d-md-none" id="sidebar-close"></button>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fas fa-chart-line me-2"></i>Admissions
                </a>
            </li>
            <li class="nav-item">
                <a href="filter_data.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'filter_data.php' ? 'active' : '' ?>">
                    <i class="fas fa-filter me-2"></i>Filter Data
                </a>
            </li>
            <li class="nav-item">
                <a href="edit_data.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'edit_data.php' ? 'active' : '' ?>">
                    <i class="fas fa-edit me-2"></i>Edit Data
                </a>
            </li>
            <li class="nav-item">
                <a href="fees_notification.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'fees_notification.php' ? 'active' : '' ?>">
                    <i class="fas fa-bell me-2"></i>Fees Notification
                </a>
            </li>
              <li class="nav-item">
                <a href="index.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
                    <i class="fas fa-bell me-2"></i>Add New Lead
                </a>
            </li>
            <li class="nav-item">
                <a href="logout.php" class="nav-link text-white">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </li>
        </ul>
    </div>
</div>