<?php
$user_type = $_SESSION['user_type'] ?? '';
$full_name = $_SESSION['full_name'] ?? '';
$member_number = $_SESSION['member_number'] ?? '';
$user_id = $_SESSION['user_id'] ?? '';

// Get user initials for avatar
$name_parts = explode(' ', $full_name);
$initials = '';
if(count($name_parts) >= 2) {
    $initials = strtoupper(substr($name_parts[0], 0, 1) . substr($name_parts[1], 0, 1));
} else {
    $initials = strtoupper(substr($full_name, 0, 2));
}
?>

<div class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <div class="nav-logo-badge">KS</div>
            <span>Kiahuho<span style="color: var(--gold); margin-left: 4px;">SACCO</span></span>
        </div>
    </div>

    <div class="sidebar-user">
        <div class="sidebar-user-avatar">
            <?php echo $initials; ?>
        </div>
        <div class="sidebar-user-info">
            <div class="sidebar-user-name"><?php echo htmlspecialchars($full_name); ?></div>
            <div class="sidebar-user-role">
                <?php 
                if($user_type == 'admin') echo 'Administrator';
                elseif($user_type == 'employee') echo 'SACCO Employee';
                else echo 'Shareholder';
                ?>
            </div>
            <?php if($user_type == 'shareholder'): ?>
            <div style="font-size: 0.7rem; color: var(--text-muted); margin-top: 4px;">
                <?php echo $member_number; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="sidebar-menu">
        <?php if($user_type == 'admin'): ?>
            <!-- Admin Menu -->
            <a href="../pages/admin/dashboard.php" class="sidebar-menu-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-dashboard"></i>
                <span>Dashboard</span>
            </a>
            <a href="../pages/admin/manage_employees.php" class="sidebar-menu-item <?php echo $current_page == 'manage_employees.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i>
                <span>Manage Employees</span>
            </a>
            <a href="../pages/admin/manage_shareholders.php" class="sidebar-menu-item <?php echo strpos($current_page, 'shareholder') !== false ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Shareholders</span>
            </a>
            <a href="../pages/admin/manage_loans.php" class="sidebar-menu-item <?php echo $current_page == 'manage_loans.php' ? 'active' : ''; ?>">
                <i class="fas fa-coins"></i>
                <span>Loans</span>
            </a>
            <a href="../pages/admin/dividends.php" class="sidebar-menu-item <?php echo $current_page == 'dividends.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i>
                <span>Dividends</span>
            </a>
            <a href="../pages/admin/reports.php" class="sidebar-menu-item <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <i class="fas fa-file-invoice"></i>
                <span>Reports</span>
            </a>
            <a href="../pages/admin/settings.php" class="sidebar-menu-item <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>

        <?php elseif($user_type == 'employee'): ?>
            <!-- Employee Menu -->
            <a href="../pages/employee/dashboard.php" class="sidebar-menu-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-dashboard"></i>
                <span>Dashboard</span>
            </a>
            <a href="../pages/employee/register_shareholder.php" class="sidebar-menu-item <?php echo $current_page == 'register_shareholder.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-plus"></i>
                <span>Register Member</span>
            </a>
            <a href="../pages/employee/contributions.php" class="sidebar-menu-item <?php echo $current_page == 'contributions.php' ? 'active' : ''; ?>">
                <i class="fas fa-coins"></i>
                <span>Contributions</span>
            </a>
            <a href="../pages/employee/loan_applications.php" class="sidebar-menu-item <?php echo strpos($current_page, 'loan') !== false ? 'active' : ''; ?>">
                <i class="fas fa-hand-holding-usd"></i>
                <span>Loan Applications</span>
            </a>
            <a href="../pages/employee/loan_repayment.php" class="sidebar-menu-item <?php echo $current_page == 'loan_repayment.php' ? 'active' : ''; ?>">
                <i class="fas fa-money-bill-wave"></i>
                <span>Loan Repayment</span>
            </a>
            <a href="../pages/employee/view_members.php" class="sidebar-menu-item <?php echo $current_page == 'view_members.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>View Members</span>
            </a>

        <?php elseif($user_type == 'shareholder'): ?>
            <!-- Shareholder Menu -->
            <a href="../pages/shareholder/dashboard.php" class="sidebar-menu-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-dashboard"></i>
                <span>Dashboard</span>
            </a>
            <a href="../pages/shareholder/my_profile.php" class="sidebar-menu-item <?php echo $current_page == 'my_profile.php' ? 'active' : ''; ?>">
                <i class="fas fa-user"></i>
                <span>My Profile</span>
            </a>
            <a href="../pages/shareholder/my_savings.php" class="sidebar-menu-item <?php echo $current_page == 'my_savings.php' ? 'active' : ''; ?>">
                <i class="fas fa-piggy-bank"></i>
                <span>My Savings</span>
            </a>
            <a href="../pages/shareholder/loan_request.php" class="sidebar-menu-item <?php echo $current_page == 'loan_request.php' ? 'active' : ''; ?>">
                <i class="fas fa-hand-holding-usd"></i>
                <span>Apply for Loan</span>
            </a>
            <a href="../pages/shareholder/my_loans.php" class="sidebar-menu-item <?php echo $current_page == 'my_loans.php' ? 'active' : ''; ?>">
                <i class="fas fa-credit-card"></i>
                <span>My Loans</span>
            </a>
            <a href="../pages/shareholder/my_dividends.php" class="sidebar-menu-item <?php echo $current_page == 'my_dividends.php' ? 'active' : ''; ?>">
                <i class="fas fa-gift"></i>
                <span>Dividends</span>
            </a>
        <?php endif; ?>
    </div>

    <div class="sidebar-footer">
        <a href="../../logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<div class="main-content">
    <div class="top-bar">
        <h1 class="page-title"><?php echo $page_title ?? 'Dashboard'; ?></h1>
        <div class="date-time">
            <i class="fas fa-calendar-alt"></i>
            <?php echo date('l, F j, Y'); ?>
            <i class="fas fa-clock" style="margin-left: 12px;"></i>
            <?php echo date('h:i A'); ?>
        </div>
    </div>