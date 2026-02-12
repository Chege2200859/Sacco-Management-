<?php
session_start();
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_type'] !== 'member') {
    header("Location: ../../index.php");
    exit();
}
$full_name = $_SESSION['full_name'] ?? 'Member';
$member_number = $_SESSION['member_number'] ?? 'SH-0000';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Account — Kiahuho SACCO</title>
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
    --border: rgba(201,168,76,0.2);
    --sidebar-w: 260px;
  }
  body { font-family: 'DM Sans', sans-serif; background: var(--navy); color: var(--white); display: flex; min-height: 100vh; }
  ::-webkit-scrollbar { width: 5px; } ::-webkit-scrollbar-track { background: var(--navy); } ::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }

  /* SIDEBAR */
  .sidebar { width: var(--sidebar-w); min-height: 100vh; background: var(--navy-mid); border-right: 1px solid var(--border); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; z-index: 50; }
  .sidebar-logo { padding: 1.5rem 1.5rem 1rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 0.75rem; }
  .logo-badge { width: 40px; height: 40px; background: linear-gradient(135deg, var(--gold), var(--gold-light)); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; font-weight: 900; font-size: 1.1rem; color: var(--navy); flex-shrink: 0; }
  .logo-text { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1rem; color: var(--gold); line-height: 1.2; }
  .logo-sub { font-size: 0.62rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; }

  /* MEMBER CARD */
  .member-card {
    margin: 1rem;
    padding: 1.2rem;
    background: linear-gradient(135deg, rgba(201,168,76,0.12), rgba(201,168,76,0.04));
    border: 1px solid var(--border); border-radius: 14px;
    position: relative; overflow: hidden;
  }
  .member-card::after { content: ''; position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(201,168,76,0.08); border-radius: 50%; }
  .member-card-top { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem; }
  .member-big-avatar { width: 44px; height: 44px; background: linear-gradient(135deg, var(--gold), var(--gold-light)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; font-weight: 900; font-size: 1rem; color: var(--navy); flex-shrink: 0; }
  .member-card-name { font-weight: 700; font-size: 0.9rem; color: var(--white); }
  .member-card-num { font-family: 'DM Mono', monospace; font-size: 0.72rem; color: var(--gold); margin-top: 0.1rem; }
  .member-card-divider { height: 1px; background: var(--border); margin: 0.75rem 0; }
  .member-card-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; }
  .mcs-item { text-align: center; }
  .mcs-val { font-family: 'DM Mono', monospace; font-size: 0.85rem; font-weight: 700; color: var(--gold); }
  .mcs-lbl { font-size: 0.62rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-top: 0.1rem; }

  .sidebar-nav { flex: 1; padding: 0.75rem; overflow-y: auto; }
  .nav-section-label { font-size: 0.65rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em; padding: 0.5rem 0.75rem 0.3rem; font-weight: 600; }
  .nav-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.7rem 0.75rem; border-radius: 10px; margin-bottom: 0.15rem; cursor: pointer; transition: all 0.2s; text-decoration: none; color: var(--text-muted); font-size: 0.87rem; font-weight: 500; }
  .nav-item:hover { background: rgba(201,168,76,0.08); color: var(--white); }
  .nav-item.active { background: linear-gradient(135deg, rgba(201,168,76,0.18), rgba(201,168,76,0.06)); color: var(--gold); border: 1px solid var(--border); }
  .nav-item i { width: 18px; text-align: center; font-size: 0.9rem; }
  .sidebar-footer { padding: 1rem 0.75rem; border-top: 1px solid var(--border); }
  .logout-btn { display: flex; align-items: center; gap: 0.75rem; padding: 0.7rem 0.75rem; border-radius: 10px; cursor: pointer; transition: all 0.2s; color: var(--text-muted); font-size: 0.87rem; font-weight: 500; border: none; background: none; width: 100%; text-decoration: none; }
  .logout-btn:hover { background: rgba(211,47,47,0.1); color: #ef5350; }

  /* MAIN */
  .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }
  .topbar { height: 64px; background: rgba(13,27,42,0.98); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 2rem; position: sticky; top: 0; z-index: 40; backdrop-filter: blur(20px); }
  .page-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--white); }
  .page-breadcrumb { font-size: 0.78rem; color: var(--text-muted); }
  .topbar-right { display: flex; align-items: center; gap: 1rem; }
  .topbar-btn { width: 36px; height: 36px; border-radius: 8px; background: var(--navy-mid); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--text-muted); font-size: 0.9rem; transition: all 0.2s; }
  .topbar-btn:hover { border-color: var(--gold); color: var(--gold); }
  .content { padding: 2rem; flex: 1; }

  /* HERO BALANCE CARD */
  .balance-hero {
    background: linear-gradient(135deg, var(--navy-soft) 0%, var(--navy-mid) 100%);
    border: 1px solid var(--border); border-radius: 20px; padding: 2rem;
    margin-bottom: 1.5rem; position: relative; overflow: hidden;
    animation: fadeUp 0.4s ease both;
  }
  .balance-hero::before { content: ''; position: absolute; top: -30px; right: -30px; width: 180px; height: 180px; background: radial-gradient(circle, rgba(201,168,76,0.1), transparent); }
  .balance-hero::after { content: ''; position: absolute; bottom: -40px; left: 30%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(45,106,79,0.08), transparent); }
  .bh-row { display: flex; align-items: flex-start; justify-content: space-between; position: relative; z-index: 2; }
  .bh-main { }
  .bh-label { font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.5rem; }
  .bh-value { font-family: 'Playfair Display', serif; font-size: 3rem; font-weight: 900; color: var(--white); line-height: 1; }
  .bh-value span { color: var(--gold); }
  .bh-sub { font-size: 0.82rem; color: var(--text-muted); margin-top: 0.5rem; }
  .bh-actions { display: flex; gap: 0.75rem; margin-top: 1.5rem; position: relative; z-index: 2; }
  .bh-btn { display: flex; align-items: center; gap: 0.5rem; padding: 0.65rem 1.3rem; border-radius: 9px; font-size: 0.83rem; font-weight: 600; cursor: pointer; transition: all 0.2s; border: none; }
  .bh-btn.primary { background: linear-gradient(135deg, var(--gold), var(--gold-light)); color: var(--navy); }
  .bh-btn.primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(201,168,76,0.3); }
  .bh-btn.outline { background: transparent; border: 1px solid var(--border); color: var(--white); }
  .bh-btn.outline:hover { border-color: var(--gold); color: var(--gold); }
  .bh-stat-row { display: flex; gap: 1rem; margin-top: 1.5rem; position: relative; z-index: 2; }
  .bh-stat { flex: 1; background: rgba(13,27,42,0.5); border: 1px solid rgba(201,168,76,0.1); border-radius: 10px; padding: 0.8rem 1rem; }
  .bh-stat-val { font-family: 'DM Mono', monospace; font-size: 1rem; font-weight: 700; color: var(--white); }
  .bh-stat-lbl { font-size: 0.68rem; color: var(--text-muted); margin-top: 0.2rem; }

  /* GRID */
  .grid-2 { display: grid; grid-template-columns: 1.3fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }
  .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
  .card { background: var(--navy-mid); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; animation: fadeUp 0.6s ease both; }
  .card-header { display: flex; align-items: center; justify-content: space-between; padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--border); }
  .card-title { font-weight: 700; font-size: 0.95rem; color: var(--white); }
  .card-sub { font-size: 0.75rem; color: var(--text-muted); }
  .card-body { padding: 1.5rem; }

  /* CONTRIBUTION HISTORY */
  .contrib-history { display: flex; flex-direction: column; gap: 0; }
  .ch-row { display: flex; align-items: center; gap: 1rem; padding: 0.85rem 0; border-bottom: 1px solid rgba(201,168,76,0.06); }
  .ch-row:last-child { border-bottom: none; }
  .ch-icon { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0; }
  .ch-icon.credit { background: rgba(64,145,108,0.15); color: var(--green-light); }
  .ch-info { flex: 1; }
  .ch-desc { font-size: 0.83rem; color: var(--white); font-weight: 500; }
  .ch-date { font-size: 0.72rem; color: var(--text-muted); margin-top: 0.1rem; font-family: 'DM Mono', monospace; }
  .ch-amount { font-family: 'DM Mono', monospace; font-size: 0.87rem; font-weight: 700; }
  .ch-amount.credit { color: var(--green-light); }

  /* LOAN STATUS */
  .loan-status-card { padding: 1.2rem; border: 1px solid var(--border); border-radius: 12px; background: rgba(13,27,42,0.6); margin-bottom: 1rem; transition: all 0.2s; }
  .loan-status-card:hover { border-color: rgba(201,168,76,0.3); }
  .loan-status-card:last-child { margin-bottom: 0; }
  .ls-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem; }
  .ls-type { font-weight: 700; font-size: 0.87rem; color: var(--white); }
  .ls-amount { font-family: 'DM Mono', monospace; font-size: 0.87rem; color: var(--gold); font-weight: 700; }
  .ls-progress { height: 6px; background: rgba(255,255,255,0.07); border-radius: 3px; margin-bottom: 0.6rem; overflow: hidden; }
  .ls-fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg, var(--green), var(--green-light)); }
  .ls-meta { display: flex; justify-content: space-between; font-size: 0.72rem; color: var(--text-muted); }

  /* LOAN REQUEST FORM */
  .form-group { margin-bottom: 1rem; }
  .form-label { font-size: 0.78rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.4rem; display: block; }
  .form-control { width: 100%; padding: 0.7rem 0.9rem; background: rgba(13,27,42,0.8); border: 1px solid var(--border); border-radius: 8px; color: var(--white); font-size: 0.87rem; transition: all 0.2s; }
  .form-control:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,168,76,0.1); }
  .form-control::placeholder { color: var(--text-muted); opacity: 0.5; }
  .btn-gold { width: 100%; padding: 0.8rem; background: linear-gradient(135deg, var(--gold), var(--gold-light)); color: var(--navy); border: none; border-radius: 9px; font-weight: 700; font-size: 0.87rem; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-top: 0.25rem; }
  .btn-gold:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(201,168,76,0.3); }

  /* DIVIDEND METER */
  .dividend-ring { text-align: center; padding: 1rem 0; }
  .ring-svg { display: block; margin: 0 auto 0.75rem; }
  .ring-val { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 900; color: var(--gold); }
  .ring-lbl { font-size: 0.75rem; color: var(--text-muted); }
  .div-breakdown { margin-top: 1rem; display: flex; flex-direction: column; gap: 0; }
  .div-row { display: flex; justify-content: space-between; align-items: center; padding: 0.6rem 0; border-bottom: 1px solid rgba(201,168,76,0.07); }
  .div-row:last-child { border-bottom: none; }
  .div-key { font-size: 0.78rem; color: var(--text-muted); }
  .div-val { font-size: 0.82rem; font-weight: 700; color: var(--white); font-family: 'DM Mono', monospace; }
  .div-val.highlight { color: var(--gold); }

  /* NOTICES */
  .notice { display: flex; gap: 0.75rem; padding: 0.85rem 1rem; border-radius: 10px; margin-bottom: 0.75rem; align-items: flex-start; }
  .notice:last-child { margin-bottom: 0; }
  .notice.info { background: rgba(91,141,238,0.1); border: 1px solid rgba(91,141,238,0.2); }
  .notice.warn { background: rgba(201,168,76,0.1); border: 1px solid rgba(201,168,76,0.2); }
  .notice.success { background: rgba(64,145,108,0.1); border: 1px solid rgba(64,145,108,0.2); }
  .notice-icon { font-size: 1rem; margin-top: 0.1rem; flex-shrink: 0; }
  .notice-text { font-size: 0.82rem; color: var(--white); line-height: 1.5; }
  .notice-meta { font-size: 0.7rem; color: var(--text-muted); margin-top: 0.2rem; }

  @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
  @media (max-width: 1100px) { .grid-2 { grid-template-columns: 1fr; } .grid-3 { grid-template-columns: 1fr 1fr; } }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-badge">KS</div>
    <div><div class="logo-text">Kiahuho SACCO</div><div class="logo-sub">Member Portal</div></div>
  </div>

  <!-- MEMBER CARD -->
  <div class="member-card">
    <div class="member-card-top">
      <div class="member-big-avatar"><?php echo strtoupper(substr($full_name, 0, 2)); ?></div>
      <div>
        <div class="member-card-name"><?php echo htmlspecialchars($full_name); ?></div>
        <div class="member-card-num"><?php echo htmlspecialchars($member_number); ?></div>
      </div>
    </div>
    <div class="member-card-divider"></div>
    <div class="member-card-stats">
      <div class="mcs-item"><div class="mcs-val">87,500</div><div class="mcs-lbl">Savings (KES)</div></div>
      <div class="mcs-item"><div class="mcs-val">Active</div><div class="mcs-lbl">Status</div></div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">My Account</div>
    <a href="#" class="nav-item active"><i class="fas fa-home"></i> Overview</a>
    <a href="#" class="nav-item"><i class="fas fa-piggy-bank"></i> My Savings</a>
    <a href="#" class="nav-item"><i class="fas fa-history"></i> Contribution History</a>
    <a href="#" class="nav-item"><i class="fas fa-percentage"></i> My Dividends</a>
    <div class="nav-section-label" style="margin-top:0.8rem">Loans</div>
    <a href="#" class="nav-item"><i class="fas fa-hand-holding-usd"></i> My Loans</a>
    <a href="#" class="nav-item"><i class="fas fa-plus-circle"></i> Apply for Loan</a>
  </nav>
  <div class="sidebar-footer">
    <a href="../../index.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</aside>

<!-- MAIN -->
<main class="main">
  <header class="topbar">
    <div>
      <div class="page-title">My Dashboard</div>
      <div class="page-breadcrumb">Member Portal / Overview</div>
    </div>
    <div class="topbar-right">
      <div style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted)" id="live-date"></div>
      <div class="topbar-btn"><i class="fas fa-bell"></i></div>
    </div>
  </header>

  <div class="content">
    <!-- BALANCE HERO -->
    <div class="balance-hero">
      <div class="bh-row">
        <div class="bh-main">
          <div class="bh-label">Total Savings Balance</div>
          <div class="bh-value"><span>KES</span> 87,500</div>
          <div class="bh-sub">Member since January 2019 · <?php echo htmlspecialchars($member_number); ?></div>
        </div>
        <div style="text-align:right;position:relative;z-index:2">
          <div style="font-size:0.72rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.3rem">This Year's Dividend</div>
          <div style="font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:900;color:var(--gold)">KES 5,250</div>
          <div style="font-size:0.72rem;color:var(--green-light)">↑ 60% of profits distributed</div>
        </div>
      </div>
      <div class="bh-stat-row">
        <div class="bh-stat"><div class="bh-stat-val">KES 5,000</div><div class="bh-stat-lbl">Monthly Contribution</div></div>
        <div class="bh-stat"><div class="bh-stat-val" style="color:var(--gold)">4.17%</div><div class="bh-stat-lbl">My Share of Pool</div></div>
        <div class="bh-stat"><div class="bh-stat-val">0</div><div class="bh-stat-lbl">Active Loans</div></div>
        <div class="bh-stat"><div class="bh-stat-val" style="color:var(--green-light)">6 Yrs</div><div class="bh-stat-lbl">Membership</div></div>
      </div>
      <div class="bh-actions">
        <button class="bh-btn primary" onclick="document.getElementById('loanModal').style.display='flex'"><i class="fas fa-hand-holding-usd"></i> Apply for Loan</button>
        <button class="bh-btn outline"><i class="fas fa-download"></i> Download Statement</button>
        <button class="bh-btn outline"><i class="fas fa-print"></i> Print</button>
      </div>
    </div>

    <div class="grid-2">
      <!-- CONTRIBUTION HISTORY -->
      <div class="card">
        <div class="card-header">
          <div><div class="card-title">Contribution History</div><div class="card-sub">Last 12 months</div></div>
          <button style="font-size:0.75rem;color:var(--gold);background:none;border:none;cursor:pointer;font-weight:600">View All</button>
        </div>
        <div class="card-body" style="padding:0.5rem 1.5rem 1.2rem">
          <div class="contrib-history">
            <div class="ch-row"><div class="ch-icon credit"><i class="fas fa-arrow-down"></i></div><div class="ch-info"><div class="ch-desc">Monthly Contribution</div><div class="ch-date">Nov 2021</div></div><div class="ch-amount credit">+ KES 5,000</div></div>
            <div class="ch-row"><div class="ch-icon credit"><i class="fas fa-arrow-down"></i></div><div class="ch-info"><div class="ch-desc">Monthly Contribution</div><div class="ch-date">Oct 2021</div></div><div class="ch-amount credit">+ KES 5,000</div></div>
            <div class="ch-row"><div class="ch-icon credit"><i class="fas fa-arrow-down"></i></div><div class="ch-info"><div class="ch-desc">Monthly Contribution</div><div class="ch-date">Sep 2021</div></div><div class="ch-amount credit">+ KES 5,000</div></div>
            <div class="ch-row"><div class="ch-icon credit"><i class="fas fa-arrow-down"></i></div><div class="ch-info"><div class="ch-desc">Monthly Contribution</div><div class="ch-date">Aug 2021</div></div><div class="ch-amount credit">+ KES 5,000</div></div>
            <div class="ch-row"><div class="ch-icon credit"><i class="fas fa-arrow-down"></i></div><div class="ch-info"><div class="ch-desc">Monthly Contribution</div><div class="ch-date">Jul 2021</div></div><div class="ch-amount credit">+ KES 5,000</div></div>
            <div class="ch-row" style="background:rgba(201,168,76,0.05);border-radius:8px;padding:0.85rem 0.5rem"><div class="ch-icon" style="background:rgba(201,168,76,0.15)"><i class="fas fa-star" style="color:var(--gold)"></i></div><div class="ch-info"><div class="ch-desc" style="color:var(--gold)">Annual Dividend Payout</div><div class="ch-date">Dec 2020</div></div><div class="ch-amount" style="color:var(--gold)">+ KES 5,250</div></div>
          </div>
        </div>
      </div>

      <!-- RIGHT COLUMN -->
      <div style="display:flex;flex-direction:column;gap:1.2rem">
        <!-- DIVIDEND BREAKDOWN -->
        <div class="card">
          <div class="card-header"><div><div class="card-title">Dividend Breakdown</div><div class="card-sub">2021 fiscal year</div></div></div>
          <div class="card-body">
            <div class="dividend-ring">
              <svg class="ring-svg" width="120" height="120" viewBox="0 0 120 120">
                <circle cx="60" cy="60" r="48" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="12"/>
                <circle cx="60" cy="60" r="48" fill="none" stroke="var(--gold)" stroke-width="12" stroke-dasharray="126 175" stroke-dashoffset="75" stroke-linecap="round" transform="rotate(-90 60 60)"/>
              </svg>
              <div class="ring-val">KES 5,250</div>
              <div class="ring-lbl">Your 2021 dividend</div>
            </div>
            <div class="div-breakdown">
              <div class="div-row"><div class="div-key">Total SACCO Profit</div><div class="div-val">KES 315,000</div></div>
              <div class="div-row"><div class="div-key">Shareholder Pool (60%)</div><div class="div-val">KES 189,000</div></div>
              <div class="div-row"><div class="div-key">Your Contribution Share</div><div class="div-val">4.17%</div></div>
              <div class="div-row"><div class="div-key">Your Dividend</div><div class="div-val highlight">KES 5,250</div></div>
            </div>
          </div>
        </div>

        <!-- NOTICES -->
        <div class="card">
          <div class="card-header"><div class="card-title">Notices</div></div>
          <div class="card-body" style="padding:1rem 1.2rem">
            <div class="notice success"><div class="notice-icon" style="color:var(--green-light)"><i class="fas fa-check-circle"></i></div><div><div class="notice-text">Your November contribution has been recorded.</div><div class="notice-meta">Today, 09:45 AM</div></div></div>
            <div class="notice warn"><div class="notice-icon" style="color:var(--gold)"><i class="fas fa-calendar"></i></div><div><div class="notice-text">AGM scheduled for December 15, 2021. All members are encouraged to attend.</div><div class="notice-meta">3 days ago</div></div></div>
            <div class="notice info"><div class="notice-icon" style="color:#5b8dee"><i class="fas fa-info-circle"></i></div><div><div class="notice-text">Loan interest rate updated to 12% p.a. effective January 2022.</div><div class="notice-meta">1 week ago</div></div></div>
          </div>
        </div>
      </div>
    </div>

    <!-- LOAN STATUS + APPLY -->
    <div class="grid-3">
      <!-- MY LOANS -->
      <div class="card" style="grid-column:span 2">
        <div class="card-header">
          <div><div class="card-title">My Loan History</div><div class="card-sub">All loan records</div></div>
          <span style="font-size:0.72rem;background:rgba(64,145,108,0.15);color:var(--green-light);padding:0.2rem 0.6rem;border-radius:100px;font-weight:600">No Active Loans</span>
        </div>
        <div class="card-body">
          <!-- Previous loan example -->
          <div class="loan-status-card" style="opacity:0.7">
            <div class="ls-header">
              <div><div class="ls-type">Personal Loan — Cleared ✓</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Disbursed: Jan 2021 · Cleared: Aug 2021</div></div>
              <div class="ls-amount">KES 50,000</div>
            </div>
            <div class="ls-progress"><div class="ls-fill" style="width:100%;background:linear-gradient(90deg,var(--green),var(--green-light))"></div></div>
            <div class="ls-meta"><span>100% repaid</span><span style="color:var(--green-light)">Fully Cleared</span></div>
          </div>
          <div style="text-align:center;padding:2rem;color:var(--text-muted);font-size:0.85rem">
            <i class="fas fa-check-circle" style="font-size:2rem;color:var(--green-light);margin-bottom:0.5rem;display:block"></i>
            You have no active loans. You are eligible to apply.
          </div>
        </div>
      </div>

      <!-- APPLY LOAN -->
      <div class="card">
        <div class="card-header"><div><div class="card-title">Apply for Loan</div><div class="card-sub">Quick application</div></div></div>
        <div class="card-body">
          <div class="form-group">
            <label class="form-label">Loan Amount (KES)</label>
            <input type="number" class="form-control" placeholder="e.g. 100000">
          </div>
          <div class="form-group">
            <label class="form-label">Duration</label>
            <select class="form-control">
              <option>3 months</option>
              <option>6 months</option>
              <option selected>12 months</option>
              <option>24 months</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Purpose</label>
            <select class="form-control">
              <option>Agricultural</option>
              <option>Business</option>
              <option>Emergency</option>
              <option>Education</option>
              <option>Other</option>
            </select>
          </div>
          <div style="background:rgba(201,168,76,0.07);border:1px solid var(--border);border-radius:8px;padding:0.75rem;margin-bottom:1rem;font-size:0.78rem;color:var(--text-muted)">
            <div style="display:flex;justify-content:space-between"><span>Interest Rate</span><span style="color:var(--gold);font-family:'DM Mono',monospace">12% p.a.</span></div>
            <div style="display:flex;justify-content:space-between;margin-top:0.35rem"><span>Max Eligible</span><span style="color:var(--gold);font-family:'DM Mono',monospace">KES 262,500</span></div>
          </div>
          <button class="btn-gold"><i class="fas fa-paper-plane"></i> Submit Application</button>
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
</script>
</body>
</html>
