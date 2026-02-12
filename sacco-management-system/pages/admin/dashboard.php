<?php
session_start();
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}
$full_name = $_SESSION['full_name'] ?? 'Administrator';
$username = $_SESSION['username'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — Kiahuho SACCO</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  :root {
    --gold: #C9A84C; --gold-light: #E8C97A; --gold-pale: #F5E8C0;
    --navy: #0D1B2A; --navy-mid: #1A2E44; --navy-soft: #243B55;
    --green: #2D6A4F; --green-light: #40916C;
    --white: #FFFFFF; --text-muted: #8A9BB0;
    --border: rgba(201,168,76,0.2); --danger: #D32F2F;
    --sidebar-w: 260px;
  }
  body { font-family: 'DM Sans', sans-serif; background: var(--navy); color: var(--white); display: flex; min-height: 100vh; overflow-x: hidden; }
  ::-webkit-scrollbar { width: 5px; } ::-webkit-scrollbar-track { background: var(--navy); } ::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }

  /* SIDEBAR */
  .sidebar {
    width: var(--sidebar-w); min-height: 100vh; background: var(--navy-mid);
    border-right: 1px solid var(--border); display: flex; flex-direction: column;
    position: fixed; top: 0; left: 0; z-index: 50;
    transition: transform 0.3s ease;
  }
  .sidebar-logo {
    padding: 1.5rem 1.5rem 1rem;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 0.75rem;
  }
  .logo-badge {
    width: 40px; height: 40px;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border-radius: 10px; display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif; font-weight: 900; font-size: 1.1rem; color: var(--navy);
    flex-shrink: 0;
  }
  .logo-text { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1rem; color: var(--gold); line-height: 1.2; }
  .logo-sub { font-size: 0.62rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; }

  .sidebar-user {
    margin: 1rem 1rem 0.5rem;
    padding: 0.9rem 1rem;
    background: rgba(201,168,76,0.07); border: 1px solid var(--border); border-radius: 12px;
    display: flex; align-items: center; gap: 0.75rem;
  }
  .user-avatar {
    width: 36px; height: 36px;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 0.8rem; font-weight: 700; color: var(--navy); flex-shrink: 0;
  }
  .user-info-name { font-size: 0.82rem; font-weight: 600; color: var(--white); }
  .user-info-role { font-size: 0.68rem; color: var(--gold); text-transform: uppercase; letter-spacing: 0.06em; }

  .sidebar-nav { flex: 1; padding: 1rem 0.75rem; overflow-y: auto; }
  .nav-section-label { font-size: 0.65rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em; padding: 0.5rem 0.75rem 0.3rem; font-weight: 600; }
  .nav-item {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.7rem 0.75rem; border-radius: 10px; margin-bottom: 0.15rem;
    cursor: pointer; transition: all 0.2s; text-decoration: none; color: var(--text-muted);
    font-size: 0.87rem; font-weight: 500;
  }
  .nav-item:hover { background: rgba(201,168,76,0.08); color: var(--white); }
  .nav-item.active { background: linear-gradient(135deg, rgba(201,168,76,0.18), rgba(201,168,76,0.08)); color: var(--gold); border: 1px solid var(--border); }
  .nav-item i { width: 18px; text-align: center; font-size: 0.9rem; }
  .nav-badge { margin-left: auto; font-size: 0.65rem; background: var(--gold); color: var(--navy); padding: 0.1rem 0.45rem; border-radius: 100px; font-weight: 700; }

  .sidebar-footer { padding: 1rem 0.75rem; border-top: 1px solid var(--border); }
  .logout-btn {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.7rem 0.75rem; border-radius: 10px;
    cursor: pointer; transition: all 0.2s; color: var(--text-muted);
    font-size: 0.87rem; font-weight: 500; border: none; background: none; width: 100%; text-decoration: none;
  }
  .logout-btn:hover { background: rgba(211,47,47,0.1); color: #ef5350; }

  /* MAIN */
  .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }

  /* TOPBAR */
  .topbar {
    height: 64px; background: rgba(13,27,42,0.98); border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 2rem; position: sticky; top: 0; z-index: 40;
    backdrop-filter: blur(20px);
  }
  .topbar-left { display: flex; align-items: center; gap: 1rem; }
  .page-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--white); }
  .page-breadcrumb { font-size: 0.78rem; color: var(--text-muted); }
  .topbar-right { display: flex; align-items: center; gap: 1rem; }
  .topbar-btn {
    width: 36px; height: 36px; border-radius: 8px;
    background: var(--navy-mid); border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; color: var(--text-muted); font-size: 0.9rem; transition: all 0.2s; position: relative;
  }
  .topbar-btn:hover { border-color: var(--gold); color: var(--gold); }
  .notif-dot { position: absolute; top: 6px; right: 6px; width: 7px; height: 7px; background: var(--gold); border-radius: 50%; border: 2px solid var(--navy); }
  .topbar-date { font-family: 'DM Mono', monospace; font-size: 0.78rem; color: var(--text-muted); }

  /* CONTENT */
  .content { padding: 2rem; flex: 1; }

  /* KPI CARDS */
  .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.2rem; margin-bottom: 2rem; }
  .kpi-card {
    background: var(--navy-mid); border: 1px solid var(--border); border-radius: 16px;
    padding: 1.4rem; position: relative; overflow: hidden; transition: all 0.3s;
    animation: fadeUp 0.5s ease both;
  }
  .kpi-card:hover { transform: translateY(-3px); border-color: rgba(201,168,76,0.4); }
  .kpi-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
  }
  .kpi-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; }
  .kpi-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
  .kpi-icon.gold { background: rgba(201,168,76,0.15); }
  .kpi-icon.green { background: rgba(64,145,108,0.15); }
  .kpi-icon.blue { background: rgba(30,100,200,0.15); }
  .kpi-icon.red { background: rgba(211,47,47,0.15); }
  .kpi-trend { font-size: 0.72rem; padding: 0.2rem 0.5rem; border-radius: 100px; font-weight: 600; }
  .kpi-trend.up { background: rgba(64,145,108,0.15); color: var(--green-light); }
  .kpi-trend.down { background: rgba(211,47,47,0.15); color: #ef5350; }
  .kpi-value { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--white); margin-bottom: 0.25rem; }
  .kpi-label { font-size: 0.78rem; color: var(--text-muted); }

  /* GRID LAYOUT */
  .grid-2 { display: grid; grid-template-columns: 1.6fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }
  .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
  .card {
    background: var(--navy-mid); border: 1px solid var(--border); border-radius: 16px;
    overflow: hidden; animation: fadeUp 0.6s ease both;
  }
  .card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--border);
  }
  .card-title { font-weight: 700; font-size: 0.95rem; color: var(--white); }
  .card-sub { font-size: 0.75rem; color: var(--text-muted); }
  .card-action {
    font-size: 0.75rem; color: var(--gold); cursor: pointer; transition: color 0.2s;
    background: none; border: none; font-weight: 600;
  }
  .card-action:hover { color: var(--gold-light); }
  .card-body { padding: 1.5rem; }

  /* CHART */
  .chart-area { height: 180px; display: flex; align-items: flex-end; gap: 8px; padding: 0 0 0.5rem; }
  .bar-group { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; }
  .bar-wrap { width: 100%; display: flex; gap: 3px; align-items: flex-end; height: 150px; }
  .bar {
    flex: 1; border-radius: 4px 4px 0 0; min-height: 4px;
    transition: opacity 0.2s;
  }
  .bar:hover { opacity: 0.8; }
  .bar.savings { background: linear-gradient(180deg, var(--gold), rgba(201,168,76,0.4)); }
  .bar.loans { background: linear-gradient(180deg, var(--green-light), rgba(64,145,108,0.3)); }
  .bar-label { font-size: 0.62rem; color: var(--text-muted); font-family: 'DM Mono', monospace; }
  .chart-legend { display: flex; gap: 1rem; margin-top: 0.5rem; }
  .legend-item { display: flex; align-items: center; gap: 0.4rem; font-size: 0.72rem; color: var(--text-muted); }
  .legend-dot { width: 8px; height: 8px; border-radius: 50%; }

  /* MEMBERS TABLE */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; }
  thead th { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); padding: 0.7rem 1rem; border-bottom: 1px solid var(--border); text-align: left; font-weight: 600; }
  tbody td { padding: 0.85rem 1rem; border-bottom: 1px solid rgba(201,168,76,0.05); font-size: 0.85rem; color: var(--white); }
  tbody tr:last-child td { border-bottom: none; }
  tbody tr:hover td { background: rgba(201,168,76,0.03); }
  .badge { font-size: 0.68rem; padding: 0.2rem 0.6rem; border-radius: 100px; font-weight: 600; }
  .badge.active { background: rgba(64,145,108,0.2); color: var(--green-light); }
  .badge.pending { background: rgba(201,168,76,0.15); color: var(--gold); }
  .badge.inactive { background: rgba(211,47,47,0.12); color: #ef5350; }
  .member-cell { display: flex; align-items: center; gap: 0.6rem; }
  .mini-avatar { width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, var(--gold), var(--gold-light)); display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 700; color: var(--navy); flex-shrink: 0; }

  /* ACTIVITY FEED */
  .activity-list { display: flex; flex-direction: column; gap: 0; }
  .activity-item { display: flex; gap: 0.75rem; align-items: flex-start; padding: 0.9rem 0; border-bottom: 1px solid rgba(201,168,76,0.06); }
  .activity-item:last-child { border-bottom: none; }
  .activity-dot { width: 8px; height: 8px; border-radius: 50%; margin-top: 5px; flex-shrink: 0; }
  .activity-text { font-size: 0.82rem; color: var(--white); line-height: 1.5; }
  .activity-meta { font-size: 0.72rem; color: var(--text-muted); margin-top: 0.15rem; }

  /* LOAN BREAKDOWN */
  .donut-wrap { display: flex; align-items: center; gap: 1.5rem; }
  .donut { position: relative; width: 110px; height: 110px; flex-shrink: 0; }
  .donut svg { transform: rotate(-90deg); }
  .donut-center { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; }
  .donut-pct { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 900; color: var(--white); }
  .donut-lbl { font-size: 0.6rem; color: var(--text-muted); }
  .donut-legend { flex: 1; }
  .donut-row { display: flex; align-items: center; justify-content: space-between; padding: 0.4rem 0; border-bottom: 1px solid rgba(201,168,76,0.06); }
  .donut-row:last-child { border-bottom: none; }
  .donut-key { display: flex; align-items: center; gap: 0.5rem; font-size: 0.78rem; color: var(--text-muted); }
  .donut-val { font-size: 0.78rem; font-weight: 700; color: var(--white); font-family: 'DM Mono', monospace; }

  /* QUICK ACTIONS */
  .quick-actions { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
  .qa-btn {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.9rem 1rem; border-radius: 10px;
    background: rgba(13,27,42,0.7); border: 1px solid var(--border);
    cursor: pointer; transition: all 0.2s; color: var(--white);
    font-size: 0.83rem; font-weight: 500; text-decoration: none;
  }
  .qa-btn:hover { border-color: var(--gold); background: rgba(201,168,76,0.07); color: var(--gold); }
  .qa-btn i { font-size: 1rem; color: var(--gold); width: 20px; text-align: center; }

  /* MINI STATS ROW */
  .mini-stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 0.75rem; margin-bottom: 1.5rem; }
  .mini-stat { background: var(--navy-mid); border: 1px solid var(--border); border-radius: 12px; padding: 1rem; text-align: center; }
  .mini-stat-val { font-family: 'DM Mono', monospace; font-size: 1.1rem; font-weight: 700; color: var(--gold); }
  .mini-stat-lbl { font-size: 0.7rem; color: var(--text-muted); margin-top: 0.2rem; }

  @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

  @media (max-width: 1200px) { .kpi-grid { grid-template-columns: repeat(2,1fr); } .grid-2 { grid-template-columns: 1fr; } }
  @media (max-width: 900px) { .sidebar { transform: translateX(-100%); } .main { margin-left: 0; } }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-badge">KS</div>
    <div>
      <div class="logo-text">Kiahuho SACCO</div>
      <div class="logo-sub">Management System</div>
    </div>
  </div>

  <div class="sidebar-user">
    <div class="user-avatar"><?php echo strtoupper(substr($full_name, 0, 2)); ?></div>
    <div>
      <div class="user-info-name"><?php echo htmlspecialchars($full_name); ?></div>
      <div class="user-info-role">👑 System Admin</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="#" class="nav-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="#" class="nav-item"><i class="fas fa-users"></i> Members <span class="nav-badge">247</span></a>
    <a href="#" class="nav-item"><i class="fas fa-user-tie"></i> Employees</a>

    <div class="nav-section-label" style="margin-top:0.8rem">Finance</div>
    <a href="#" class="nav-item"><i class="fas fa-piggy-bank"></i> Savings</a>
    <a href="#" class="nav-item"><i class="fas fa-hand-holding-usd"></i> Loans <span class="nav-badge">5</span></a>
    <a href="#" class="nav-item"><i class="fas fa-percentage"></i> Dividends</a>
    <a href="#" class="nav-item"><i class="fas fa-file-invoice"></i> Reports</a>

    <div class="nav-section-label" style="margin-top:0.8rem">System</div>
    <a href="#" class="nav-item"><i class="fas fa-shield-alt"></i> Audit Log</a>
    <a href="#" class="nav-item"><i class="fas fa-database"></i> Backup</a>
    <a href="#" class="nav-item"><i class="fas fa-cog"></i> Settings</a>
  </nav>

  <div class="sidebar-footer">
    <a href="../../index.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</aside>

<!-- MAIN CONTENT -->
<main class="main">
  <!-- TOPBAR -->
  <header class="topbar">
    <div class="topbar-left">
      <div>
        <div class="page-title">Admin Dashboard</div>
        <div class="page-breadcrumb">Home / Dashboard</div>
      </div>
    </div>
    <div class="topbar-right">
      <div class="topbar-date" id="live-date"></div>
      <div class="topbar-btn">
        <i class="fas fa-bell"></i>
        <span class="notif-dot"></span>
      </div>
      <div class="topbar-btn"><i class="fas fa-search"></i></div>
      <div class="topbar-btn"><i class="fas fa-user-cog"></i></div>
    </div>
  </header>

  <div class="content">
    <!-- KPI CARDS -->
    <div class="kpi-grid">
      <div class="kpi-card" style="animation-delay:0.05s">
        <div class="kpi-header">
          <div class="kpi-icon gold"><i class="fas fa-users" style="color:var(--gold)"></i></div>
          <span class="kpi-trend up">↑ +12</span>
        </div>
        <div class="kpi-value">247</div>
        <div class="kpi-label">Total Members</div>
      </div>
      <div class="kpi-card" style="animation-delay:0.1s">
        <div class="kpi-header">
          <div class="kpi-icon green"><i class="fas fa-piggy-bank" style="color:var(--green-light)"></i></div>
          <span class="kpi-trend up">↑ 8.2%</span>
        </div>
        <div class="kpi-value" style="font-size:1.6rem">KES 2.1M</div>
        <div class="kpi-label">Total Savings Pool</div>
      </div>
      <div class="kpi-card" style="animation-delay:0.15s">
        <div class="kpi-header">
          <div class="kpi-icon blue"><i class="fas fa-hand-holding-usd" style="color:#5b8dee"></i></div>
          <span class="kpi-trend up">↑ 3</span>
        </div>
        <div class="kpi-value">29</div>
        <div class="kpi-label">Active Loans</div>
      </div>
      <div class="kpi-card" style="animation-delay:0.2s">
        <div class="kpi-header">
          <div class="kpi-icon red"><i class="fas fa-exclamation-triangle" style="color:#ef5350"></i></div>
          <span class="kpi-trend down">↑ 2</span>
        </div>
        <div class="kpi-value">5</div>
        <div class="kpi-label">Overdue Loans</div>
      </div>
    </div>

    <!-- CHARTS ROW -->
    <div class="grid-2">
      <!-- BAR CHART -->
      <div class="card">
        <div class="card-header">
          <div><div class="card-title">Monthly Overview</div><div class="card-sub">Savings vs Loan Disbursements (KES '000)</div></div>
          <button class="card-action">View All</button>
        </div>
        <div class="card-body">
          <div class="chart-area">
            <div class="bar-group"><div class="bar-wrap"><div class="bar savings" style="height:55%"></div><div class="bar loans" style="height:35%"></div></div><div class="bar-label">Jul</div></div>
            <div class="bar-group"><div class="bar-wrap"><div class="bar savings" style="height:62%"></div><div class="bar loans" style="height:42%"></div></div><div class="bar-label">Aug</div></div>
            <div class="bar-group"><div class="bar-wrap"><div class="bar savings" style="height:48%"></div><div class="bar loans" style="height:55%"></div></div><div class="bar-label">Sep</div></div>
            <div class="bar-group"><div class="bar-wrap"><div class="bar savings" style="height:70%"></div><div class="bar loans" style="height:40%"></div></div><div class="bar-label">Oct</div></div>
            <div class="bar-group"><div class="bar-wrap"><div class="bar savings" style="height:85%"></div><div class="bar loans" style="height:60%"></div></div><div class="bar-label">Nov</div></div>
            <div class="bar-group"><div class="bar-wrap"><div class="bar savings" style="height:100%"></div><div class="bar loans" style="height:72%"></div></div><div class="bar-label">Dec</div></div>
          </div>
          <div class="chart-legend">
            <div class="legend-item"><div class="legend-dot" style="background:var(--gold)"></div> Savings</div>
            <div class="legend-item"><div class="legend-dot" style="background:var(--green-light)"></div> Loans</div>
          </div>
        </div>
      </div>

      <!-- LOAN BREAKDOWN -->
      <div class="card">
        <div class="card-header">
          <div><div class="card-title">Loan Portfolio</div><div class="card-sub">By repayment status</div></div>
        </div>
        <div class="card-body">
          <div class="donut-wrap">
            <div class="donut">
              <svg width="110" height="110" viewBox="0 0 110 110">
                <circle cx="55" cy="55" r="42" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="16"/>
                <circle cx="55" cy="55" r="42" fill="none" stroke="#40916C" stroke-width="16" stroke-dasharray="165 99" stroke-linecap="round"/>
                <circle cx="55" cy="55" r="42" fill="none" stroke="var(--gold)" stroke-width="16" stroke-dasharray="62 202" stroke-dashoffset="-165" stroke-linecap="round"/>
                <circle cx="55" cy="55" r="42" fill="none" stroke="#ef5350" stroke-width="16" stroke-dasharray="37 227" stroke-dashoffset="-227" stroke-linecap="round"/>
              </svg>
              <div class="donut-center"><div class="donut-pct">29</div><div class="donut-lbl">Active</div></div>
            </div>
            <div class="donut-legend">
              <div class="donut-row"><div class="donut-key"><div style="width:8px;height:8px;border-radius:50%;background:#40916C"></div>On Track</div><div class="donut-val">16</div></div>
              <div class="donut-row"><div class="donut-key"><div style="width:8px;height:8px;border-radius:50%;background:var(--gold)"></div>Due Soon</div><div class="donut-val">8</div></div>
              <div class="donut-row"><div class="donut-key"><div style="width:8px;height:8px;border-radius:50%;background:#ef5350"></div>Overdue</div><div class="donut-val">5</div></div>
            </div>
          </div>
          <div class="mini-stats" style="margin-top:1.2rem;margin-bottom:0">
            <div class="mini-stat"><div class="mini-stat-val">KES 680K</div><div class="mini-stat-lbl">Total Disbursed</div></div>
            <div class="mini-stat"><div class="mini-stat-val">KES 420K</div><div class="mini-stat-lbl">Outstanding</div></div>
            <div class="mini-stat"><div class="mini-stat-val">12%</div><div class="mini-stat-lbl">Avg Rate</div></div>
          </div>
        </div>
      </div>
    </div>

    <!-- MEMBERS TABLE + ACTIVITY + QUICK ACTIONS -->
    <div class="grid-3">
      <!-- MEMBERS TABLE (spans 2) -->
      <div class="card" style="grid-column: span 2">
        <div class="card-header">
          <div><div class="card-title">Recent Members</div><div class="card-sub">Latest registrations</div></div>
          <button class="card-action">View All Members →</button>
        </div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Member</th><th>Member No.</th><th>County</th><th>Savings</th><th>Status</th></tr></thead>
            <tbody>
              <tr><td><div class="member-cell"><div class="mini-avatar">IM</div>Irene Maina</div></td><td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)">SH-2021-001</td><td>Nyandarua</td><td style="color:var(--gold);font-family:'DM Mono',monospace">KES 87,500</td><td><span class="badge active">Active</span></td></tr>
              <tr><td><div class="member-cell"><div class="mini-avatar" style="background:linear-gradient(135deg,var(--green),var(--green-light));color:#fff">MM</div>Mangi Macharia</div></td><td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)">SH-2021-002</td><td>Nyeri</td><td style="color:var(--gold);font-family:'DM Mono',monospace">KES 62,000</td><td><span class="badge active">Active</span></td></tr>
              <tr><td><div class="member-cell"><div class="mini-avatar" style="background:rgba(91,141,238,0.3);color:#5b8dee">AN</div>Antony Ndungu</div></td><td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)">SH-2021-003</td><td>Kiambu</td><td style="color:var(--gold);font-family:'DM Mono',monospace">KES 45,200</td><td><span class="badge pending">Pending</span></td></tr>
              <tr><td><div class="member-cell"><div class="mini-avatar" style="background:rgba(201,168,76,0.2)">GW</div>Grace Wanjiru</div></td><td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)">SH-2021-004</td><td>Murang'a</td><td style="color:var(--gold);font-family:'DM Mono',monospace">KES 93,000</td><td><span class="badge active">Active</span></td></tr>
              <tr><td><div class="member-cell"><div class="mini-avatar" style="background:rgba(64,145,108,0.25);color:var(--green-light)">JK</div>James Kamau</div></td><td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)">SH-2021-005</td><td>Kirinyaga</td><td style="color:var(--gold);font-family:'DM Mono',monospace">KES 28,500</td><td><span class="badge inactive">Inactive</span></td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- SIDEBAR COLUMN -->
      <div style="display:flex;flex-direction:column;gap:1.2rem">
        <!-- QUICK ACTIONS -->
        <div class="card">
          <div class="card-header"><div class="card-title">Quick Actions</div></div>
          <div class="card-body" style="padding:1rem">
            <div class="quick-actions">
              <a href="#" class="qa-btn"><i class="fas fa-user-plus"></i> Add Member</a>
              <a href="#" class="qa-btn"><i class="fas fa-user-tie"></i> Add Employee</a>
              <a href="#" class="qa-btn"><i class="fas fa-hand-holding-usd"></i> New Loan</a>
              <a href="#" class="qa-btn"><i class="fas fa-chart-bar"></i> Reports</a>
              <a href="#" class="qa-btn"><i class="fas fa-calculator"></i> Dividends</a>
              <a href="#" class="qa-btn"><i class="fas fa-database"></i> Backup DB</a>
            </div>
          </div>
        </div>

        <!-- ACTIVITY FEED -->
        <div class="card" style="flex:1">
          <div class="card-header"><div class="card-title">Recent Activity</div></div>
          <div class="card-body" style="padding:0.5rem 1.5rem 1rem">
            <div class="activity-list">
              <div class="activity-item"><div class="activity-dot" style="background:var(--green-light)"></div><div><div class="activity-text">New member <strong>Grace Wanjiru</strong> registered</div><div class="activity-meta">2 mins ago</div></div></div>
              <div class="activity-item"><div class="activity-dot" style="background:var(--gold)"></div><div><div class="activity-text">Loan application from <strong>SH-2021-012</strong> submitted</div><div class="activity-meta">18 mins ago</div></div></div>
              <div class="activity-item"><div class="activity-dot" style="background:#5b8dee"></div><div><div class="activity-text">Monthly contribution recorded for <strong>47 members</strong></div><div class="activity-meta">1 hr ago</div></div></div>
              <div class="activity-item"><div class="activity-dot" style="background:#ef5350"></div><div><div class="activity-text">Overdue alert: <strong>SH-2021-019</strong> (3 months)</div><div class="activity-meta">3 hrs ago</div></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  function updateDate() {
    const now = new Date();
    document.getElementById('live-date').textContent = now.toLocaleDateString('en-KE', { weekday:'short', day:'2-digit', month:'short', year:'numeric' });
  }
  updateDate(); setInterval(updateDate, 60000);

  // Animate bars on load
  document.querySelectorAll('.bar').forEach((b,i) => {
    const h = b.style.height; b.style.height = '0';
    setTimeout(() => { b.style.transition = 'height 0.6s ease'; b.style.height = h; }, 100 + i * 40);
  });
</script>
</body>
</html>