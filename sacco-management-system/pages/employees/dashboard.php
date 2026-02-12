<?php
session_start();
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_type'] !== 'employee') {
    header("Location: ../../index.php");
    exit();
}
$full_name = $_SESSION['full_name'] ?? 'Employee';
$username = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Dashboard — Kiahuho SACCO</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  :root {
    --gold: #C9A84C; --gold-light: #E8C97A;
    --navy: #0D1B2A; --navy-mid: #1A2E44; --navy-soft: #243B55;
    --green: #2D6A4F; --green-light: #40916C;
    --white: #FFFFFF; --text-muted: #8A9BB0;
    --border: rgba(201,168,76,0.2); --danger: #D32F2F;
    --sidebar-w: 260px;
  }
  body { font-family: 'DM Sans', sans-serif; background: var(--navy); color: var(--white); display: flex; min-height: 100vh; overflow-x: hidden; }
  ::-webkit-scrollbar { width: 5px; } ::-webkit-scrollbar-track { background: var(--navy); } ::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }

  .sidebar {
    width: var(--sidebar-w); min-height: 100vh; background: var(--navy-mid);
    border-right: 1px solid var(--border); display: flex; flex-direction: column;
    position: fixed; top: 0; left: 0; z-index: 50;
  }
  .sidebar-logo { padding: 1.5rem 1.5rem 1rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 0.75rem; }
  .logo-badge { width: 40px; height: 40px; background: linear-gradient(135deg, var(--gold), var(--gold-light)); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; font-weight: 900; font-size: 1.1rem; color: var(--navy); flex-shrink: 0; }
  .logo-text { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1rem; color: var(--gold); line-height: 1.2; }
  .logo-sub { font-size: 0.62rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; }

  .sidebar-user { margin: 1rem 1rem 0.5rem; padding: 0.9rem 1rem; background: rgba(64,145,108,0.08); border: 1px solid rgba(64,145,108,0.2); border-radius: 12px; display: flex; align-items: center; gap: 0.75rem; }
  .user-avatar { width: 36px; height: 36px; background: linear-gradient(135deg, var(--green), var(--green-light)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 700; color: #fff; flex-shrink: 0; }
  .user-info-name { font-size: 0.82rem; font-weight: 600; color: var(--white); }
  .user-info-role { font-size: 0.68rem; color: var(--green-light); text-transform: uppercase; letter-spacing: 0.06em; }

  .sidebar-nav { flex: 1; padding: 1rem 0.75rem; overflow-y: auto; }
  .nav-section-label { font-size: 0.65rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em; padding: 0.5rem 0.75rem 0.3rem; font-weight: 600; }
  .nav-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.7rem 0.75rem; border-radius: 10px; margin-bottom: 0.15rem; cursor: pointer; transition: all 0.2s; text-decoration: none; color: var(--text-muted); font-size: 0.87rem; font-weight: 500; }
  .nav-item:hover { background: rgba(201,168,76,0.08); color: var(--white); }
  .nav-item.active { background: linear-gradient(135deg, rgba(64,145,108,0.18), rgba(64,145,108,0.08)); color: var(--green-light); border: 1px solid rgba(64,145,108,0.2); }
  .nav-item i { width: 18px; text-align: center; font-size: 0.9rem; }
  .nav-badge { margin-left: auto; font-size: 0.65rem; background: #ef5350; color: #fff; padding: 0.1rem 0.45rem; border-radius: 100px; font-weight: 700; }
  .sidebar-footer { padding: 1rem 0.75rem; border-top: 1px solid var(--border); }
  .logout-btn { display: flex; align-items: center; gap: 0.75rem; padding: 0.7rem 0.75rem; border-radius: 10px; cursor: pointer; transition: all 0.2s; color: var(--text-muted); font-size: 0.87rem; font-weight: 500; border: none; background: none; width: 100%; text-decoration: none; }
  .logout-btn:hover { background: rgba(211,47,47,0.1); color: #ef5350; }

  .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }
  .topbar { height: 64px; background: rgba(13,27,42,0.98); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 2rem; position: sticky; top: 0; z-index: 40; backdrop-filter: blur(20px); }
  .topbar-left { display: flex; align-items: center; gap: 1rem; }
  .page-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--white); }
  .page-breadcrumb { font-size: 0.78rem; color: var(--text-muted); }
  .topbar-right { display: flex; align-items: center; gap: 1rem; }
  .topbar-btn { width: 36px; height: 36px; border-radius: 8px; background: var(--navy-mid); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--text-muted); font-size: 0.9rem; transition: all 0.2s; position: relative; }
  .topbar-btn:hover { border-color: var(--gold); color: var(--gold); }
  .topbar-date { font-family: 'DM Mono', monospace; font-size: 0.78rem; color: var(--text-muted); }
  .content { padding: 2rem; flex: 1; }

  /* TASK BAR — employee specific */
  .task-bar {
    background: linear-gradient(135deg, var(--navy-mid), var(--navy-soft));
    border: 1px solid var(--border); border-radius: 14px;
    padding: 1.2rem 1.5rem; margin-bottom: 1.5rem;
    display: flex; align-items: center; justify-content: space-between;
    animation: fadeUp 0.4s ease both;
  }
  .task-bar-left { display: flex; align-items: center; gap: 1rem; }
  .task-greeting { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: var(--white); }
  .task-sub { font-size: 0.8rem; color: var(--text-muted); margin-top: 0.15rem; }
  .task-pill { display: flex; align-items: center; gap: 0.4rem; background: rgba(201,168,76,0.1); border: 1px solid var(--border); padding: 0.35rem 0.85rem; border-radius: 100px; font-size: 0.75rem; color: var(--gold); font-weight: 500; }

  /* KPI */
  .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.2rem; margin-bottom: 1.5rem; }
  .kpi-card { background: var(--navy-mid); border: 1px solid var(--border); border-radius: 16px; padding: 1.4rem; transition: all 0.3s; animation: fadeUp 0.5s ease both; }
  .kpi-card:hover { transform: translateY(-3px); border-color: rgba(201,168,76,0.4); }
  .kpi-card::before { content: ''; display: block; height: 2px; background: linear-gradient(90deg, transparent, var(--green-light), transparent); margin-bottom: 1rem; border-radius: 2px; }
  .kpi-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; }
  .kpi-icon { width: 38px; height: 38px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 1rem; }
  .kpi-value { font-family: 'Playfair Display', serif; font-size: 1.9rem; font-weight: 900; color: var(--white); margin-bottom: 0.2rem; }
  .kpi-label { font-size: 0.78rem; color: var(--text-muted); }
  .kpi-sub { font-size: 0.72rem; color: var(--green-light); margin-top: 0.3rem; }

  /* TWO COL */
  .grid-2 { display: grid; grid-template-columns: 1.4fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }
  .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
  .card { background: var(--navy-mid); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; animation: fadeUp 0.6s ease both; }
  .card-header { display: flex; align-items: center; justify-content: space-between; padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--border); }
  .card-title { font-weight: 700; font-size: 0.95rem; color: var(--white); }
  .card-sub { font-size: 0.75rem; color: var(--text-muted); }
  .card-action { font-size: 0.75rem; color: var(--gold); cursor: pointer; background: none; border: none; font-weight: 600; }
  .card-body { padding: 1.5rem; }

  /* TABLE */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; }
  thead th { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); padding: 0.7rem 1rem; border-bottom: 1px solid var(--border); text-align: left; font-weight: 600; }
  tbody td { padding: 0.85rem 1rem; border-bottom: 1px solid rgba(201,168,76,0.05); font-size: 0.85rem; }
  tbody tr:last-child td { border-bottom: none; }
  tbody tr:hover td { background: rgba(201,168,76,0.03); }
  .badge { font-size: 0.68rem; padding: 0.2rem 0.6rem; border-radius: 100px; font-weight: 600; }
  .badge.active { background: rgba(64,145,108,0.2); color: var(--green-light); }
  .badge.pending { background: rgba(201,168,76,0.15); color: var(--gold); }
  .badge.overdue { background: rgba(211,47,47,0.12); color: #ef5350; }
  .member-cell { display: flex; align-items: center; gap: 0.6rem; }
  .mini-avatar { width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, var(--gold), var(--gold-light)); display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 700; color: var(--navy); flex-shrink: 0; }

  /* REGISTRATION FORM */
  .quick-reg { }
  .form-group { margin-bottom: 1rem; }
  .form-label { font-size: 0.78rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.4rem; display: block; }
  .form-control { width: 100%; padding: 0.7rem 0.9rem; background: rgba(13,27,42,0.8); border: 1px solid var(--border); border-radius: 8px; color: var(--white); font-size: 0.87rem; transition: all 0.2s; }
  .form-control:focus { outline: none; border-color: var(--green-light); box-shadow: 0 0 0 3px rgba(64,145,108,0.1); }
  .form-control::placeholder { color: var(--text-muted); opacity: 0.5; }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
  .btn-green { width: 100%; padding: 0.75rem; background: linear-gradient(135deg, var(--green), var(--green-light)); color: #fff; border: none; border-radius: 9px; font-weight: 700; font-size: 0.87rem; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-top: 0.5rem; }
  .btn-green:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(64,145,108,0.3); }

  /* CONTRIBUTION ENTRY */
  .contrib-row { display: flex; align-items: center; gap: 0.75rem; padding: 0.6rem 0; border-bottom: 1px solid rgba(201,168,76,0.06); }
  .contrib-row:last-child { border-bottom: none; }
  .contrib-name { flex: 1; font-size: 0.83rem; color: var(--white); }
  .contrib-input { width: 110px; padding: 0.4rem 0.7rem; background: rgba(13,27,42,0.7); border: 1px solid var(--border); border-radius: 7px; color: var(--white); font-size: 0.82rem; font-family: 'DM Mono', monospace; }
  .contrib-input:focus { outline: none; border-color: var(--gold); }
  .contrib-check { width: 22px; height: 22px; border-radius: 6px; background: rgba(64,145,108,0.15); border: 1px solid rgba(64,145,108,0.3); display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--green-light); font-size: 0.75rem; transition: all 0.2s; }
  .contrib-check.done { background: var(--green-light); border-color: var(--green-light); color: #fff; }

  /* LOAN QUEUE */
  .loan-item { padding: 1rem; border: 1px solid var(--border); border-radius: 10px; margin-bottom: 0.75rem; background: rgba(13,27,42,0.5); transition: all 0.2s; }
  .loan-item:hover { border-color: rgba(201,168,76,0.35); }
  .loan-item:last-child { margin-bottom: 0; }
  .loan-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; }
  .loan-name { font-weight: 600; font-size: 0.87rem; }
  .loan-amount { font-family: 'DM Mono', monospace; font-size: 0.83rem; color: var(--gold); font-weight: 700; }
  .loan-meta { font-size: 0.75rem; color: var(--text-muted); }
  .loan-actions { display: flex; gap: 0.5rem; margin-top: 0.6rem; }
  .btn-sm { padding: 0.3rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; }
  .btn-approve { background: rgba(64,145,108,0.2); color: var(--green-light); }
  .btn-approve:hover { background: var(--green-light); color: #fff; }
  .btn-review { background: rgba(201,168,76,0.15); color: var(--gold); }
  .btn-review:hover { background: var(--gold); color: var(--navy); }
  .btn-reject { background: rgba(211,47,47,0.12); color: #ef5350; }
  .btn-reject:hover { background: #ef5350; color: #fff; }

  @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
  @media (max-width: 1100px) { .kpi-grid { grid-template-columns: repeat(2,1fr); } .grid-2 { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-badge">KS</div>
    <div><div class="logo-text">Kiahuho SACCO</div><div class="logo-sub">Management System</div></div>
  </div>
  <div class="sidebar-user">
    <div class="user-avatar"><?php echo strtoupper(substr($full_name, 0, 2)); ?></div>
    <div><div class="user-info-name"><?php echo htmlspecialchars($full_name); ?></div><div class="user-info-role">👔 Employee</div></div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Workspace</div>
    <a href="#" class="nav-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="#" class="nav-item"><i class="fas fa-users"></i> Members</a>
    <a href="#" class="nav-item"><i class="fas fa-user-plus"></i> Register Member</a>
    <div class="nav-section-label" style="margin-top:0.8rem">Transactions</div>
    <a href="#" class="nav-item"><i class="fas fa-piggy-bank"></i> Record Savings</a>
    <a href="#" class="nav-item"><i class="fas fa-hand-holding-usd"></i> Loan Applications <span class="nav-badge">3</span></a>
    <a href="#" class="nav-item"><i class="fas fa-redo"></i> Loan Repayments</a>
    <div class="nav-section-label" style="margin-top:0.8rem">Reports</div>
    <a href="#" class="nav-item"><i class="fas fa-chart-bar"></i> View Reports</a>
    <a href="#" class="nav-item"><i class="fas fa-print"></i> Print Records</a>
  </nav>
  <div class="sidebar-footer">
    <a href="../../index.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</aside>

<main class="main">
  <header class="topbar">
    <div class="topbar-left">
      <div><div class="page-title">Employee Dashboard</div><div class="page-breadcrumb">Home / Dashboard</div></div>
    </div>
    <div class="topbar-right">
      <div class="topbar-date" id="live-date"></div>
      <div class="topbar-btn"><i class="fas fa-bell"></i></div>
      <div class="topbar-btn"><i class="fas fa-search"></i></div>
    </div>
  </header>

  <div class="content">
    <!-- GREETING BAR -->
    <div class="task-bar">
      <div class="task-bar-left">
        <div>
          <div class="task-greeting">Good Morning, <?php echo htmlspecialchars(explode(' ', $full_name)[0]); ?>! 👋</div>
          <div class="task-sub">You have 3 pending loan reviews and 12 contributions to record today.</div>
        </div>
      </div>
      <div style="display:flex;gap:0.5rem">
        <div class="task-pill"><i class="fas fa-clock"></i> 3 Loan Reviews</div>
        <div class="task-pill"><i class="fas fa-coins"></i> 12 Contributions</div>
      </div>
    </div>

    <!-- KPI -->
    <div class="kpi-grid">
      <div class="kpi-card" style="animation-delay:0.05s">
        <div class="kpi-card::before"></div>
        <div class="kpi-header"><div class="kpi-icon" style="background:rgba(201,168,76,0.12)"><i class="fas fa-users" style="color:var(--gold)"></i></div></div>
        <div class="kpi-value">247</div>
        <div class="kpi-label">Active Members</div>
        <div class="kpi-sub">↑ 12 registered this month</div>
      </div>
      <div class="kpi-card" style="animation-delay:0.1s">
        <div class="kpi-header"><div class="kpi-icon" style="background:rgba(64,145,108,0.12)"><i class="fas fa-coins" style="color:var(--green-light)"></i></div></div>
        <div class="kpi-value" style="font-size:1.5rem">KES 87K</div>
        <div class="kpi-label">Contributions Today</div>
        <div class="kpi-sub">From 28 members so far</div>
      </div>
      <div class="kpi-card" style="animation-delay:0.15s">
        <div class="kpi-header"><div class="kpi-icon" style="background:rgba(91,141,238,0.12)"><i class="fas fa-file-alt" style="color:#5b8dee"></i></div></div>
        <div class="kpi-value">3</div>
        <div class="kpi-label">Pending Loan Reviews</div>
        <div class="kpi-sub">Awaiting your action</div>
      </div>
      <div class="kpi-card" style="animation-delay:0.2s">
        <div class="kpi-header"><div class="kpi-icon" style="background:rgba(201,168,76,0.12)"><i class="fas fa-check-circle" style="color:var(--gold)"></i></div></div>
        <div class="kpi-value">14</div>
        <div class="kpi-label">Tasks Completed Today</div>
        <div class="kpi-sub">Great progress! Keep going</div>
      </div>
    </div>

    <div class="grid-2">
      <!-- RECENT MEMBERS TABLE -->
      <div class="card">
        <div class="card-header">
          <div><div class="card-title">Recent Members</div><div class="card-sub">Last 5 registrations</div></div>
          <button class="card-action">All Members →</button>
        </div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Member</th><th>Reg. No.</th><th>Savings</th><th>Status</th></tr></thead>
            <tbody>
              <tr><td><div class="member-cell"><div class="mini-avatar">IM</div><span style="color:var(--white)">Irene Maina</span></div></td><td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)">SH-001</td><td style="color:var(--gold);font-family:'DM Mono',monospace">87,500</td><td><span class="badge active">Active</span></td></tr>
              <tr><td><div class="member-cell"><div class="mini-avatar" style="background:linear-gradient(135deg,var(--green),var(--green-light));color:#fff">MM</div><span style="color:var(--white)">Mangi Macharia</span></div></td><td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)">SH-002</td><td style="color:var(--gold);font-family:'DM Mono',monospace">62,000</td><td><span class="badge active">Active</span></td></tr>
              <tr><td><div class="member-cell"><div class="mini-avatar" style="background:rgba(91,141,238,0.3);color:#5b8dee">AN</div><span style="color:var(--white)">Antony Ndungu</span></div></td><td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)">SH-003</td><td style="color:var(--gold);font-family:'DM Mono',monospace">45,200</td><td><span class="badge pending">Pending</span></td></tr>
              <tr><td><div class="member-cell"><div class="mini-avatar" style="background:rgba(201,168,76,0.2)">GW</div><span style="color:var(--white)">Grace Wanjiru</span></div></td><td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)">SH-004</td><td style="color:var(--gold);font-family:'DM Mono',monospace">93,000</td><td><span class="badge active">Active</span></td></tr>
              <tr><td><div class="member-cell"><div class="mini-avatar" style="background:rgba(64,145,108,0.25);color:var(--green-light)">JK</div><span style="color:var(--white)">James Kamau</span></div></td><td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)">SH-005</td><td style="color:var(--gold);font-family:'DM Mono',monospace">28,500</td><td><span class="badge overdue">Overdue</span></td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- LOAN REVIEW QUEUE -->
      <div class="card">
        <div class="card-header">
          <div><div class="card-title">Loan Review Queue</div><div class="card-sub">Pending applications</div></div>
          <span style="background:rgba(211,47,47,0.15);color:#ef5350;font-size:0.68rem;padding:0.2rem 0.6rem;border-radius:100px;font-weight:700">3 Pending</span>
        </div>
        <div class="card-body" style="padding:1rem 1.2rem">
          <div class="loan-item">
            <div class="loan-header"><div class="loan-name">Grace Wanjiru</div><div class="loan-amount">KES 150,000</div></div>
            <div class="loan-meta">SH-004 · Applied 2 days ago · 12 months · 12% p.a.</div>
            <div class="loan-actions"><button class="btn-sm btn-approve" onclick="handleLoan(this,'approve')"><i class="fas fa-check"></i> Approve</button><button class="btn-sm btn-review"><i class="fas fa-eye"></i> Review</button><button class="btn-sm btn-reject" onclick="handleLoan(this,'reject')"><i class="fas fa-times"></i> Reject</button></div>
          </div>
          <div class="loan-item">
            <div class="loan-header"><div class="loan-name">Peter Njoroge</div><div class="loan-amount">KES 80,000</div></div>
            <div class="loan-meta">SH-012 · Applied today · 6 months · 12% p.a.</div>
            <div class="loan-actions"><button class="btn-sm btn-approve" onclick="handleLoan(this,'approve')"><i class="fas fa-check"></i> Approve</button><button class="btn-sm btn-review"><i class="fas fa-eye"></i> Review</button><button class="btn-sm btn-reject" onclick="handleLoan(this,'reject')"><i class="fas fa-times"></i> Reject</button></div>
          </div>
          <div class="loan-item">
            <div class="loan-header"><div class="loan-name">Mary Wangari</div><div class="loan-amount">KES 50,000</div></div>
            <div class="loan-meta">SH-031 · Applied 1 day ago · 3 months · 12% p.a.</div>
            <div class="loan-actions"><button class="btn-sm btn-approve" onclick="handleLoan(this,'approve')"><i class="fas fa-check"></i> Approve</button><button class="btn-sm btn-review"><i class="fas fa-eye"></i> Review</button><button class="btn-sm btn-reject" onclick="handleLoan(this,'reject')"><i class="fas fa-times"></i> Reject</button></div>
          </div>
        </div>
      </div>
    </div>

    <div class="grid-3">
      <!-- QUICK MEMBER REGISTRATION -->
      <div class="card">
        <div class="card-header"><div class="card-title">Quick Registration</div><div class="card-sub">Add new member</div></div>
        <div class="card-body">
          <div class="form-row">
            <div class="form-group"><label class="form-label">First Name</label><input type="text" class="form-control" placeholder="John"></div>
            <div class="form-group"><label class="form-label">Last Name</label><input type="text" class="form-control" placeholder="Doe"></div>
          </div>
          <div class="form-group"><label class="form-label">ID Number</label><input type="text" class="form-control" placeholder="12345678"></div>
          <div class="form-group"><label class="form-label">Phone</label><input type="text" class="form-control" placeholder="07XX XXX XXX"></div>
          <div class="form-group">
            <label class="form-label">County</label>
            <select class="form-control"><option value="">Select county</option><option>Nyandarua</option><option>Nyeri</option><option>Kiambu</option><option>Murang'a</option><option>Kirinyaga</option></select>
          </div>
          <button class="btn-green"><i class="fas fa-user-plus"></i> Register Member</button>
        </div>
      </div>

      <!-- RECORD CONTRIBUTIONS -->
      <div class="card">
        <div class="card-header"><div class="card-title">Record Contributions</div><div class="card-sub">Today's collection</div></div>
        <div class="card-body" style="padding:0.75rem 1.2rem">
          <div class="contrib-row">
            <div class="mini-avatar" style="width:26px;height:26px;font-size:0.6rem;flex-shrink:0">IM</div>
            <div class="contrib-name">Irene Maina</div>
            <input type="number" class="contrib-input" placeholder="0" value="5000">
            <div class="contrib-check done" onclick="toggleCheck(this)"><i class="fas fa-check"></i></div>
          </div>
          <div class="contrib-row">
            <div class="mini-avatar" style="width:26px;height:26px;font-size:0.6rem;flex-shrink:0;background:linear-gradient(135deg,var(--green),var(--green-light));color:#fff">MM</div>
            <div class="contrib-name">Mangi Macharia</div>
            <input type="number" class="contrib-input" placeholder="0">
            <div class="contrib-check" onclick="toggleCheck(this)"><i class="fas fa-check"></i></div>
          </div>
          <div class="contrib-row">
            <div class="mini-avatar" style="width:26px;height:26px;font-size:0.6rem;flex-shrink:0;background:rgba(91,141,238,0.3);color:#5b8dee">AN</div>
            <div class="contrib-name">Antony Ndungu</div>
            <input type="number" class="contrib-input" placeholder="0" value="5000">
            <div class="contrib-check done" onclick="toggleCheck(this)"><i class="fas fa-check"></i></div>
          </div>
          <div class="contrib-row">
            <div class="mini-avatar" style="width:26px;height:26px;font-size:0.6rem;flex-shrink:0">GW</div>
            <div class="contrib-name">Grace Wanjiru</div>
            <input type="number" class="contrib-input" placeholder="0">
            <div class="contrib-check" onclick="toggleCheck(this)"><i class="fas fa-check"></i></div>
          </div>
          <div class="contrib-row">
            <div class="mini-avatar" style="width:26px;height:26px;font-size:0.6rem;flex-shrink:0;background:rgba(64,145,108,0.25);color:var(--green-light)">JK</div>
            <div class="contrib-name">James Kamau</div>
            <input type="number" class="contrib-input" placeholder="0">
            <div class="contrib-check" onclick="toggleCheck(this)"><i class="fas fa-check"></i></div>
          </div>
          <button class="btn-green" style="margin-top:1rem"><i class="fas fa-save"></i> Save All Contributions</button>
        </div>
      </div>

      <!-- TODAY'S REPAYMENTS -->
      <div class="card">
        <div class="card-header"><div class="card-title">Loan Repayments</div><div class="card-sub">Due this week</div></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Member</th><th>Amount Due</th><th>Status</th></tr></thead>
            <tbody>
              <tr><td style="color:var(--white);font-size:0.82rem">Irene Maina</td><td style="color:var(--gold);font-family:'DM Mono',monospace;font-size:0.8rem">12,500</td><td><span class="badge active">Paid</span></td></tr>
              <tr><td style="color:var(--white);font-size:0.82rem">John Kariuki</td><td style="color:var(--gold);font-family:'DM Mono',monospace;font-size:0.8rem">8,200</td><td><span class="badge pending">Due Today</span></td></tr>
              <tr><td style="color:var(--white);font-size:0.82rem">Lucy Muthoni</td><td style="color:#ef5350;font-family:'DM Mono',monospace;font-size:0.8rem">6,500</td><td><span class="badge overdue">Overdue</span></td></tr>
              <tr><td style="color:var(--white);font-size:0.82rem">Peter Njoroge</td><td style="color:var(--gold);font-family:'DM Mono',monospace;font-size:0.8rem">15,000</td><td><span class="badge pending">Due Fri</span></td></tr>
              <tr><td style="color:var(--white);font-size:0.82rem">Mary Wangari</td><td style="color:var(--gold);font-family:'DM Mono',monospace;font-size:0.8rem">4,167</td><td><span class="badge active">Paid</span></td></tr>
            </tbody>
          </table>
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
  updateDate();

  function toggleCheck(el) {
    el.classList.toggle('done');
  }

  function handleLoan(btn, action) {
    const item = btn.closest('.loan-item');
    if(action === 'approve') { item.style.background = 'rgba(64,145,108,0.1)'; item.style.borderColor = 'rgba(64,145,108,0.3)'; }
    if(action === 'reject') { item.style.opacity = '0.4'; }
  }
</script>
</body>
</html>