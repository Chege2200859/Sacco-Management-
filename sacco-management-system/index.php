<?php
session_start();
require_once 'config/database.php';

// Check if there are any session messages
$login_error = $_SESSION['login_error'] ?? '';
$register_success = $_SESSION['register_success'] ?? '';
$register_error = $_SESSION['register_error'] ?? '';
$register_data = $_SESSION['register_data'] ?? [];

// Clear session messages after retrieving
unset($_SESSION['login_error']);
unset($_SESSION['register_success']);
unset($_SESSION['register_error']);
unset($_SESSION['register_data']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kiahuho SACCO Management System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
  /* Your existing CSS remains exactly the same */
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

  :root {
    --gold: #C9A84C;
    --gold-light: #E8C97A;
    --gold-pale: #F5E8C0;
    --navy: #0D1B2A;
    --navy-mid: #1A2E44;
    --navy-soft: #243B55;
    --cream: #FAF7F0;
    --green: #2D6A4F;
    --green-light: #40916C;
    --white: #FFFFFF;
    --text-muted: #8A9BB0;
    --border: rgba(201,168,76,0.2);
    --danger: #D32F2F;
    --danger-light: rgba(211,47,47,0.1);
    --success: #2D6A4F;
    --success-light: rgba(45,106,79,0.1);
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--navy);
    color: var(--white);
    overflow-x: hidden;
  }

  /* SCROLLBAR */
  ::-webkit-scrollbar { width: 6px; }
  ::-webkit-scrollbar-track { background: var(--navy); }
  ::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }

  /* NAV */
  nav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.2rem 4rem;
    background: rgba(13,27,42,0.92);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--border);
    animation: slideDown 0.8s ease forwards;
  }

  @keyframes slideDown { from { transform: translateY(-100%); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

  .nav-logo {
    display: flex; align-items: center; gap: 0.75rem;
  }
  .nav-logo-badge {
    width: 42px; height: 42px;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-weight: 900; font-size: 1.2rem; color: var(--navy);
  }
  .nav-logo-text {
    font-family: 'Playfair Display', serif;
    font-weight: 700; font-size: 1.1rem;
    color: var(--gold);
  }
  .nav-logo-sub { font-size: 0.65rem; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase; }

  .nav-links { display: flex; gap: 2.5rem; list-style: none; }
  .nav-links a {
    text-decoration: none; color: var(--text-muted);
    font-size: 0.9rem; font-weight: 500; letter-spacing: 0.02em;
    transition: color 0.3s;
  }
  .nav-links a:hover { color: var(--gold); }

  .nav-cta {
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    color: var(--navy);
    font-weight: 600; font-size: 0.85rem;
    padding: 0.6rem 1.4rem;
    border-radius: 8px; text-decoration: none;
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
    cursor: pointer;
  }
  .nav-cta:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(201,168,76,0.4); }

  /* HERO */
  .hero {
    min-height: 100vh;
    position: relative;
    display: flex; align-items: center;
    padding: 0 4rem;
    overflow: hidden;
  }

  .hero-bg {
    position: absolute; inset: 0;
    background:
      radial-gradient(ellipse 80% 60% at 70% 50%, rgba(201,168,76,0.08) 0%, transparent 60%),
      radial-gradient(ellipse 40% 40% at 20% 80%, rgba(45,106,79,0.12) 0%, transparent 50%),
      linear-gradient(180deg, var(--navy) 0%, #0A1520 100%);
  }

  .hero-grid {
    position: absolute; inset: 0;
    background-image:
      linear-gradient(rgba(201,168,76,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(201,168,76,0.04) 1px, transparent 1px);
    background-size: 60px 60px;
  }

  .hero-content {
    position: relative; z-index: 2;
    max-width: 620px;
    animation: fadeUp 1s ease 0.3s both;
  }

  @keyframes fadeUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }

  .hero-badge {
    display: inline-flex; align-items: center; gap: 0.5rem;
    background: rgba(201,168,76,0.12);
    border: 1px solid var(--border);
    padding: 0.4rem 1rem; border-radius: 100px;
    font-size: 0.78rem; font-weight: 500; letter-spacing: 0.08em;
    text-transform: uppercase; color: var(--gold);
    margin-bottom: 1.5rem;
  }

  .hero-badge-dot { width: 6px; height: 6px; background: var(--green-light); border-radius: 50%; animation: pulse 2s infinite; }
  @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.3; } }

  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.8rem, 5vw, 4.5rem);
    font-weight: 900; line-height: 1.1;
    margin-bottom: 1.5rem;
    color: var(--white);
  }

  .hero h1 em {
    font-style: italic; color: var(--gold);
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .hero p {
    font-size: 1.05rem; color: var(--text-muted); line-height: 1.8;
    max-width: 500px; margin-bottom: 2.5rem;
  }

  .hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; }

  .btn-primary {
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    color: var(--navy); font-weight: 700; font-size: 0.95rem;
    padding: 0.9rem 2rem; border-radius: 10px;
    text-decoration: none; border: none; cursor: pointer;
    transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem;
  }
  .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(201,168,76,0.4); }

  .btn-outline {
    background: transparent;
    border: 1px solid var(--border);
    color: var(--white); font-size: 0.95rem;
    padding: 0.9rem 2rem; border-radius: 10px;
    text-decoration: none; cursor: pointer;
    transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem;
    font-weight: 500;
  }
  .btn-outline:hover { border-color: var(--gold); color: var(--gold); }

  .hero-visual {
    position: absolute; right: 0; top: 0; bottom: 0;
    width: 50%; display: flex; align-items: center; justify-content: center;
    z-index: 1;
    animation: fadeIn 1.2s ease 0.6s both;
  }
  @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

  .hero-dashboard {
    width: 85%; max-width: 560px;
    background: rgba(26,46,68,0.8);
    border: 1px solid var(--border);
    border-radius: 20px; padding: 2rem;
    backdrop-filter: blur(20px);
    box-shadow: 0 40px 80px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05);
  }

  .dashboard-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 1.5rem;
  }
  .dashboard-title { font-weight: 600; font-size: 1rem; color: var(--white); }
  .dashboard-date { font-size: 0.75rem; color: var(--text-muted); font-family: 'DM Mono', monospace; }

  .dashboard-stats {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;
    margin-bottom: 1.5rem;
  }
  .stat-card {
    background: rgba(13,27,42,0.6);
    border: 1px solid var(--border);
    border-radius: 12px; padding: 1rem;
  }
  .stat-label { font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 0.4rem; }
  .stat-value { font-size: 1.4rem; font-weight: 700; color: var(--white); font-family: 'DM Mono', monospace; }
  .stat-value.gold { color: var(--gold); }
  .stat-value.green { color: var(--green-light); }
  .stat-change { font-size: 0.7rem; color: var(--green-light); margin-top: 0.2rem; }

  .dashboard-chart {
    background: rgba(13,27,42,0.6);
    border: 1px solid var(--border);
    border-radius: 12px; padding: 1rem;
    margin-bottom: 1rem;
  }
  .chart-title { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.8rem; }
  .chart-bars {
    display: flex; align-items: flex-end; gap: 6px; height: 70px;
  }
  .chart-bar {
    flex: 1; border-radius: 4px 4px 0 0;
    background: linear-gradient(180deg, var(--gold) 0%, rgba(201,168,76,0.3) 100%);
    animation: growBar 1s ease forwards;
    transform-origin: bottom;
  }
  @keyframes growBar { from { transform: scaleY(0); } to { transform: scaleY(1); } }

  .members-list {
    background: rgba(13,27,42,0.6);
    border: 1px solid var(--border);
    border-radius: 12px; padding: 1rem;
  }
  .members-title { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.8rem; }
  .member-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(201,168,76,0.05);
  }
  .member-row:last-child { border-bottom: none; }
  .member-info { display: flex; align-items: center; gap: 0.6rem; }
  .member-avatar {
    width: 28px; height: 28px;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border-radius: 50%; display: flex; align-items: center;
    justify-content: center; font-size: 0.65rem; font-weight: 700; color: var(--navy);
  }
  .member-name { font-size: 0.8rem; color: var(--white); }
  .member-amount { font-size: 0.78rem; color: var(--gold); font-family: 'DM Mono', monospace; font-weight: 500; }
  .member-status {
    font-size: 0.65rem; padding: 0.2rem 0.5rem; border-radius: 100px;
    background: rgba(64,145,108,0.2); color: var(--green-light);
  }

  /* STATS BAR */
  .stats-bar {
    padding: 3rem 4rem;
    background: var(--navy-mid);
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
  }
  .stats-bar-inner {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
  }
  .stats-item { text-align: center; padding: 1.5rem; }
  .stats-number {
    font-family: 'Playfair Display', serif;
    font-size: 2.8rem; font-weight: 900;
    color: var(--gold); line-height: 1;
    margin-bottom: 0.4rem;
  }
  .stats-label { font-size: 0.85rem; color: var(--text-muted); }

  /* SECTION BASE */
  section { padding: 6rem 4rem; }

  .section-tag {
    display: inline-block;
    font-size: 0.75rem; font-weight: 600;
    letter-spacing: 0.12em; text-transform: uppercase;
    color: var(--gold); margin-bottom: 0.8rem;
  }
  h2.section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 3.5vw, 3rem);
    font-weight: 900; line-height: 1.2;
    color: var(--white); margin-bottom: 1rem;
  }
  h2.section-title em { font-style: italic; color: var(--gold); }
  .section-desc { font-size: 1rem; color: var(--text-muted); line-height: 1.8; max-width: 540px; }

  /* MODAL - LOGIN/REGISTER INTERFACE */
  .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(13,27,42,0.95);
    backdrop-filter: blur(12px);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    animation: modalFadeIn 0.3s ease;
  }

  @keyframes modalFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

  .modal-content {
    background: var(--navy-mid);
    border: 1px solid var(--border);
    border-radius: 24px;
    width: 100%;
    max-width: 500px;
    padding: 2.5rem;
    position: relative;
    box-shadow: 0 25px 50px rgba(0,0,0,0.5);
    animation: modalSlideUp 0.4s ease;
  }

  @keyframes modalSlideUp {
    from { transform: translateY(30px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
  }

  .modal-close {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    background: none;
    border: none;
    color: var(--text-muted);
    font-size: 1.8rem;
    cursor: pointer;
    transition: color 0.3s;
    line-height: 1;
  }
  .modal-close:hover { color: var(--gold); }

  .modal-header {
    text-align: center;
    margin-bottom: 2rem;
  }

  .modal-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
  }

  .modal-logo-badge {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Playfair Display', serif;
    font-weight: 900;
    font-size: 1.4rem;
    color: var(--navy);
  }

  .modal-logo-text {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    font-size: 1.3rem;
    color: var(--white);
  }
  .modal-logo-text span { color: var(--gold); margin-left: 4px; }

  .modal-tabs {
    display: flex;
    gap: 0.5rem;
    background: rgba(13,27,42,0.6);
    padding: 0.5rem;
    border-radius: 12px;
    margin-bottom: 2rem;
  }

  .modal-tab {
    flex: 1;
    padding: 0.9rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s;
    background: transparent;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
  }

  .modal-tab.active {
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    color: var(--navy);
  }

  .modal-tab i { font-size: 1rem; }

  .modal-form {
    display: none;
  }

  .modal-form.active {
    display: block;
    animation: fadeIn 0.5s ease;
  }

  .form-group {
    margin-bottom: 1.5rem;
  }

  .form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-muted);
    letter-spacing: 0.02em;
  }

  .form-group label i {
    color: var(--gold);
    margin-right: 0.5rem;
  }

  .form-control {
    width: 100%;
    padding: 0.9rem 1.2rem;
    background: rgba(13,27,42,0.8);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--white);
    font-size: 0.95rem;
    transition: all 0.3s;
  }

  .form-control:focus {
    outline: none;
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.1);
  }

  .form-control::placeholder {
    color: var(--text-muted);
    opacity: 0.6;
  }

  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }

  .form-check {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
  }

  .form-check input {
    width: 16px;
    height: 16px;
    accent-color: var(--gold);
  }

  .form-check label {
    font-size: 0.85rem;
    color: var(--text-muted);
  }

  .btn-modal {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    color: var(--navy);
    border: none;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    cursor: pointer;
    transition: all 0.3s;
    margin-bottom: 1.5rem;
  }

  .btn-modal:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(201,168,76,0.3);
  }

  .modal-footer {
    text-align: center;
    color: var(--text-muted);
    font-size: 0.85rem;
  }

  .modal-footer a {
    color: var(--gold);
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s;
  }

  .modal-footer a:hover {
    color: var(--gold-light);
    text-decoration: underline;
  }

  .divider {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin: 1.5rem 0;
    color: var(--text-muted);
    font-size: 0.8rem;
  }

  .divider::before,
  .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
  }

  .social-login {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }

  .social-btn {
    padding: 0.8rem;
    background: rgba(13,27,42,0.8);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--white);
    font-size: 0.85rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: all 0.3s;
  }

  .social-btn:hover {
    border-color: var(--gold);
    color: var(--gold);
  }

  .security-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 1.5rem;
    font-size: 0.75rem;
    color: var(--text-muted);
  }

  .security-note i {
    color: var(--gold);
  }

  /* ABOUT */
  .about { background: var(--navy); }
  .about-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: center;
  }
  .about-visual {
    position: relative;
  }
  .about-img-main {
    width: 100%; height: 420px;
    border-radius: 20px; overflow: hidden;
    position: relative;
    border: 1px solid var(--border);
  }
  .about-img-main img {
    width: 100%; height: 100%; object-fit: cover;
    filter: saturate(0.8) brightness(0.9);
  }
  .about-img-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(13,27,42,0.4), rgba(201,168,76,0.1));
  }
  .about-card-float {
    position: absolute; bottom: -1.5rem; right: -1.5rem;
    background: var(--navy-mid); border: 1px solid var(--border);
    border-radius: 16px; padding: 1.2rem 1.5rem;
    backdrop-filter: blur(20px);
    min-width: 200px;
  }
  .about-card-year { font-size: 0.7rem; color: var(--text-muted); margin-bottom: 0.2rem; text-transform: uppercase; letter-spacing: 0.08em; }
  .about-card-title { font-weight: 700; color: var(--white); margin-bottom: 0.5rem; }
  .about-card-bar { height: 4px; background: rgba(255,255,255,0.1); border-radius: 2px; overflow: hidden; }
  .about-card-fill { height: 100%; background: linear-gradient(90deg, var(--gold), var(--gold-light)); width: 60%; border-radius: 2px; }

  .about-list { margin-top: 2rem; display: flex; flex-direction: column; gap: 1rem; }
  .about-item {
    display: flex; gap: 1rem; align-items: flex-start;
    padding: 1rem 1.2rem;
    background: rgba(201,168,76,0.04);
    border: 1px solid var(--border);
    border-radius: 12px;
    transition: border-color 0.3s;
  }
  .about-item:hover { border-color: rgba(201,168,76,0.4); }
  .about-icon {
    width: 36px; height: 36px; flex-shrink: 0;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border-radius: 8px; display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
  }
  .about-item-title { font-weight: 600; font-size: 0.9rem; color: var(--white); margin-bottom: 0.2rem; }
  .about-item-desc { font-size: 0.82rem; color: var(--text-muted); line-height: 1.6; }

  /* PROBLEM → SOLUTION */
  .problem {
    background: var(--navy-mid);
    position: relative; overflow: hidden;
  }
  .problem::before {
    content: '';
    position: absolute; top: 0; right: 0; bottom: 0;
    width: 40%;
    background: linear-gradient(135deg, transparent, rgba(201,168,76,0.04));
    clip-path: polygon(30% 0, 100% 0, 100% 100%, 0 100%);
  }
  .problem-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; }

  .problem-cards { display: flex; flex-direction: column; gap: 1rem; margin-top: 2rem; }
  .problem-card {
    display: flex; gap: 1rem;
    padding: 1.2rem; border-radius: 12px;
    background: rgba(13,27,42,0.6);
    border: 1px solid rgba(255,100,100,0.15);
    border-left: 3px solid rgba(255,100,100,0.4);
    transition: all 0.3s;
  }
  .problem-card:hover { border-left-color: rgba(255,100,100,0.8); }
  .problem-icon { font-size: 1.4rem; flex-shrink: 0; }
  .problem-card-title { font-weight: 600; font-size: 0.9rem; color: var(--white); margin-bottom: 0.25rem; }
  .problem-card-desc { font-size: 0.82rem; color: var(--text-muted); line-height: 1.6; }

  .solution-cards { display: flex; flex-direction: column; gap: 1rem; margin-top: 2rem; }
  .solution-card {
    display: flex; gap: 1rem;
    padding: 1.2rem; border-radius: 12px;
    background: rgba(13,27,42,0.6);
    border: 1px solid rgba(201,168,76,0.12);
    border-left: 3px solid var(--gold);
    transition: all 0.3s;
  }
  .solution-card:hover { border-color: rgba(201,168,76,0.4); border-left-color: var(--gold); }
  .solution-icon { font-size: 1.4rem; flex-shrink: 0; }
  .solution-card-title { font-weight: 600; font-size: 0.9rem; color: var(--white); margin-bottom: 0.25rem; }
  .solution-card-desc { font-size: 0.82rem; color: var(--text-muted); line-height: 1.6; }

  /* FEATURES */
  .features { background: var(--navy); }
  .features-header { text-align: center; margin-bottom: 4rem; }
  .features-header .section-desc { margin: 0 auto; text-align: center; }

  .features-grid {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;
  }
  .feature-card {
    background: var(--navy-mid);
    border: 1px solid var(--border);
    border-radius: 16px; padding: 2rem;
    position: relative; overflow: hidden;
    transition: all 0.3s; cursor: default;
  }
  .feature-card::before {
    content: ''; position: absolute;
    top: 0; left: 0; right: 0; height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    transform: scaleX(0); transition: transform 0.4s;
  }
  .feature-card:hover { transform: translateY(-4px); border-color: rgba(201,168,76,0.3); }
  .feature-card:hover::before { transform: scaleX(1); }

  .feature-icon {
    width: 48px; height: 48px;
    background: linear-gradient(135deg, rgba(201,168,76,0.15), rgba(201,168,76,0.05));
    border: 1px solid var(--border);
    border-radius: 12px; display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; margin-bottom: 1.2rem;
  }
  .feature-title { font-weight: 700; font-size: 1rem; color: var(--white); margin-bottom: 0.6rem; }
  .feature-desc { font-size: 0.85rem; color: var(--text-muted); line-height: 1.7; }
  .feature-tag {
    display: inline-block; margin-top: 1rem;
    font-size: 0.7rem; color: var(--gold);
    background: rgba(201,168,76,0.1);
    padding: 0.25rem 0.6rem; border-radius: 100px;
    font-weight: 500;
  }

  /* USERS */
  .users { background: var(--navy-mid); }
  .users-header { text-align: center; margin-bottom: 3.5rem; }
  .users-header .section-desc { margin: 0 auto; text-align: center; }

  .users-tabs {
    display: flex; justify-content: center; gap: 0.75rem;
    margin-bottom: 3rem; flex-wrap: wrap;
  }
  .user-tab {
    padding: 0.6rem 1.4rem; border-radius: 100px;
    background: rgba(201,168,76,0.08); border: 1px solid var(--border);
    color: var(--text-muted); font-size: 0.85rem; font-weight: 500;
    cursor: pointer; transition: all 0.3s;
  }
  .user-tab.active, .user-tab:hover { background: var(--gold); color: var(--navy); border-color: var(--gold); }

  .users-content {
    display: grid; grid-template-columns: 1fr 1.2fr; gap: 4rem; align-items: center;
  }
  .users-panel { display: none; }
  .users-panel.active { display: contents; }

  .user-illustration {
    background: rgba(13,27,42,0.8);
    border: 1px solid var(--border);
    border-radius: 20px; padding: 2rem;
    text-align: center;
  }
  .user-emoji { font-size: 5rem; display: block; margin-bottom: 1rem; }
  .user-role { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: var(--gold); margin-bottom: 0.5rem; }
  .user-role-desc { font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; }

  .user-permissions { margin-top: 1.5rem; }
  .user-permission {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.7rem 0; border-bottom: 1px solid var(--border);
  }
  .user-permission:last-child { border-bottom: none; }
  .perm-icon { font-size: 1rem; width: 24px; text-align: center; }
  .perm-text { font-size: 0.85rem; color: var(--white); }
  .perm-badge {
    margin-left: auto; font-size: 0.65rem; padding: 0.15rem 0.5rem;
    border-radius: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;
  }
  .perm-badge.full { background: rgba(64,145,108,0.2); color: var(--green-light); }
  .perm-badge.read { background: rgba(201,168,76,0.15); color: var(--gold); }

  /* TECH STACK */
  .tech { background: var(--navy); padding: 4rem; }
  .tech-inner { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 2rem; }
  .tech-label { font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em; }
  .tech-pills { display: flex; gap: 1rem; flex-wrap: wrap; }
  .tech-pill {
    display: flex; align-items: center; gap: 0.5rem;
    background: var(--navy-mid); border: 1px solid var(--border);
    padding: 0.5rem 1rem; border-radius: 8px;
    font-size: 0.85rem; color: var(--white); font-weight: 500;
    transition: all 0.3s;
  }
  .tech-pill:hover { border-color: var(--gold); color: var(--gold); }
  .tech-dot { width: 6px; height: 6px; border-radius: 50%; }

  /* ARCHITECTURE */
  .architecture { background: var(--navy); }
  .arch-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; }
  .arch-diagram {
    display: flex; flex-direction: column; align-items: center; gap: 0;
  }
  .arch-layer {
    width: 100%; max-width: 360px;
    padding: 1.2rem 2rem;
    border-radius: 12px; text-align: center;
    position: relative;
    transition: all 0.3s;
  }
  .arch-layer:hover { transform: scale(1.02); }
  .arch-layer.users { background: linear-gradient(135deg, var(--gold), var(--gold-light)); color: var(--navy); }
  .arch-layer.server { background: var(--navy-soft); border: 1px solid var(--border); color: var(--white); }
  .arch-layer.db { background: linear-gradient(135deg, var(--green), var(--green-light)); color: var(--white); }
  .arch-layer-label { font-weight: 700; font-size: 1rem; }
  .arch-layer-sub { font-size: 0.75rem; opacity: 0.8; margin-top: 0.2rem; }
  .arch-arrow {
    width: 2px; height: 40px; background: var(--border);
    position: relative; display: flex; align-items: center; justify-content: center;
  }
  .arch-arrow::after {
    content: '▼'; position: absolute; bottom: -2px;
    color: var(--gold); font-size: 0.6rem;
  }

  /* SECURITY */
  .security { background: var(--navy-mid); }
  .security-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
  .security-card {
    padding: 1.8rem; border-radius: 14px;
    background: rgba(13,27,42,0.7);
    border: 1px solid var(--border); text-align: center;
    transition: all 0.3s;
  }
  .security-card:hover { border-color: rgba(201,168,76,0.3); transform: translateY(-3px); }
  .security-card-icon { font-size: 2.5rem; display: block; margin-bottom: 0.8rem; }
  .security-card-title { font-weight: 700; color: var(--white); margin-bottom: 0.4rem; }
  .security-card-desc { font-size: 0.82rem; color: var(--text-muted); line-height: 1.6; }

  /* METHODOLOGY */
  .methodology { background: var(--navy-mid); }
  .methodology-header { text-align: center; margin-bottom: 4rem; }
  .methodology-header .section-desc { margin: 0 auto; }

  .spiral-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
  .spiral-card {
    padding: 2rem; border-radius: 16px;
    border: 1px solid var(--border);
    background: rgba(13,27,42,0.6);
    position: relative; overflow: hidden;
    transition: all 0.3s;
  }
  .spiral-card:hover { border-color: rgba(201,168,76,0.4); transform: translateY(-3px); }
  .spiral-number {
    font-family: 'Playfair Display', serif;
    font-size: 5rem; font-weight: 900;
    position: absolute; top: -0.5rem; right: 1rem;
    opacity: 0.06; line-height: 1;
    color: var(--gold);
  }
  .spiral-phase { font-size: 0.7rem; color: var(--gold); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem; }
  .spiral-title { font-weight: 700; font-size: 1.1rem; color: var(--white); margin-bottom: 0.6rem; }
  .spiral-desc { font-size: 0.85rem; color: var(--text-muted); line-height: 1.7; }

  /* TIMELINE */
  .timeline { background: var(--navy); }
  .timeline-header { text-align: center; margin-bottom: 4rem; }
  .timeline-track {
    position: relative; max-width: 800px; margin: 0 auto;
  }
  .timeline-line {
    position: absolute; left: 50%; top: 0; bottom: 0;
    width: 2px; background: var(--border); transform: translateX(-50%);
  }
  .timeline-item {
    display: grid; grid-template-columns: 1fr auto 1fr; gap: 2rem;
    margin-bottom: 2.5rem; align-items: start;
  }
  .timeline-item:nth-child(odd) .timeline-content-left { grid-column: 1; }
  .timeline-item:nth-child(odd) .timeline-spacer { grid-column: 2; }
  .timeline-item:nth-child(odd) .timeline-content-right { grid-column: 3; visibility: hidden; }

  .timeline-item:nth-child(even) .timeline-content-left { grid-column: 1; visibility: hidden; }
  .timeline-item:nth-child(even) .timeline-content-right { grid-column: 3; }

  .timeline-dot {
    width: 16px; height: 16px;
    background: var(--gold); border-radius: 50%;
    border: 3px solid var(--navy);
    box-shadow: 0 0 0 3px var(--gold);
    align-self: center; justify-self: center;
    grid-column: 2;
  }
  .timeline-card {
    padding: 1.2rem 1.5rem;
    background: var(--navy-mid); border: 1px solid var(--border);
    border-radius: 12px;
  }
  .timeline-card-phase { font-size: 0.7rem; color: var(--gold); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.25rem; font-weight: 600; }
  .timeline-card-title { font-weight: 700; color: var(--white); font-size: 0.95rem; margin-bottom: 0.25rem; }
  .timeline-card-date { font-size: 0.75rem; color: var(--text-muted); font-family: 'DM Mono', monospace; }

  /* CONTACT / CTA */
  .cta-section {
    background: var(--navy-mid);
    text-align: center; padding: 7rem 4rem;
    position: relative; overflow: hidden;
  }
  .cta-section::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 60% 60% at 50% 50%, rgba(201,168,76,0.06), transparent);
  }
  .cta-section .section-tag { display: block; margin-bottom: 0.8rem; }
  .cta-section h2.section-title { margin: 0 auto 1rem; }
  .cta-section .section-desc { margin: 0 auto 2.5rem; text-align: center; }
  .cta-actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }

  .contact-card {
    display: inline-flex; align-items: center; gap: 0.75rem;
    background: var(--navy); border: 1px solid var(--border);
    padding: 0.8rem 1.5rem; border-radius: 10px;
    color: var(--white); text-decoration: none; font-size: 0.9rem;
    transition: all 0.3s;
  }
  .contact-card:hover { border-color: var(--gold); color: var(--gold); }

  /* FOOTER */
  footer {
    background: var(--navy);
    border-top: 1px solid var(--border);
    padding: 3rem 4rem 2rem;
  }
  .footer-top { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem; }
  .footer-brand-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem; font-weight: 700; color: var(--gold); margin-bottom: 0.6rem;
  }
  .footer-brand-desc { font-size: 0.85rem; color: var(--text-muted); line-height: 1.7; }
  .footer-col-title { font-weight: 600; font-size: 0.85rem; color: var(--white); margin-bottom: 1rem; }
  .footer-links { list-style: none; display: flex; flex-direction: column; gap: 0.5rem; }
  .footer-links a { text-decoration: none; font-size: 0.83rem; color: var(--text-muted); transition: color 0.3s; }
  .footer-links a:hover { color: var(--gold); }
  .footer-bottom {
    border-top: 1px solid var(--border);
    padding-top: 1.5rem;
    display: flex; justify-content: space-between; align-items: center;
    flex-wrap: wrap; gap: 1rem;
  }
  .footer-copy { font-size: 0.8rem; color: var(--text-muted); }
  .footer-kca { display: flex; align-items: center; gap: 0.4rem; font-size: 0.8rem; color: var(--text-muted); }

  /* SCROLL REVEAL */
  .reveal {
    opacity: 0; transform: translateY(30px);
    transition: opacity 0.7s ease, transform 0.7s ease;
  }
  .reveal.visible { opacity: 1; transform: translateY(0); }

  /* RESPONSIVE */
  @media (max-width: 1024px) {
    nav { padding: 1rem 2rem; }
    .nav-links { display: none; }
    section, .stats-bar, .tech, footer { padding-left: 2rem; padding-right: 2rem; }
    .hero { padding: 8rem 2rem 4rem; }
    .hero-visual { display: none; }
    .about-grid, .problem-grid, .users-content, .arch-grid, .footer-top { grid-template-columns: 1fr; gap: 2rem; }
    .features-grid { grid-template-columns: 1fr 1fr; }
    .security-grid { grid-template-columns: 1fr 1fr; }
    .spiral-grid { grid-template-columns: 1fr; }
    .stats-bar-inner { grid-template-columns: repeat(2, 1fr); }
    .footer-top { grid-template-columns: 1fr 1fr; }
    .modal-content { margin: 1.5rem; padding: 2rem; }
  }
  @media (max-width: 640px) {
    .features-grid, .security-grid, .spiral-grid { grid-template-columns: 1fr; }
    .stats-bar-inner { grid-template-columns: 1fr 1fr; }
    .hero h1 { font-size: 2.4rem; }
    .hero-actions { flex-direction: column; }
    .users-tabs { gap: 0.5rem; }
    .footer-top { grid-template-columns: 1fr; }
    .form-row { grid-template-columns: 1fr; }
    .social-login { grid-template-columns: 1fr; }
  }

  /* Alert Messages */
  .alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }
  .alert-success {
    background: var(--success-light);
    border: 1px solid var(--success);
    color: var(--green-light);
  }
  .alert-danger {
    background: var(--danger-light);
    border: 1px solid var(--danger);
    color: var(--danger);
  }
</style>
</head>
<body>

<!-- NAVIGATION -->
<nav>
  <div class="nav-logo">
    <div class="nav-logo-badge">KS</div>
    <div>
      <div class="nav-logo-text">Kiahuho SACCO</div>
      <div class="nav-logo-sub">Management System</div>
    </div>
  </div>
  <ul class="nav-links">
    <li><a href="#about">About</a></li>
    <li><a href="#features">Features</a></li>
    <li><a href="#users">Users</a></li>
    <li><a href="#architecture">Architecture</a></li>
    <li><a href="#methodology">Methodology</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
  <button class="nav-cta" onclick="openLoginModal()">Login / Register →</button>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>

  <div class="hero-content">
    <div class="hero-badge">
      <span class="hero-badge-dot"></span>
      KCA University · BBIT Final Project
    </div>
    <h1>
      Powering <em>Financial</em><br>
      Communities<br>
      Forward.
    </h1>
    <p>
      An automated SACCO Management System built for Kiahuho SACCO — 
      replacing manual bookkeeping with a secure, real-time platform for 
      members, employees, and administrators.
    </p>
    <div class="hero-actions">
      <a href="#features" class="btn-primary">
        Explore Features
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
      <a href="#architecture" class="btn-outline">
        View Architecture
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
      </a>
    </div>
  </div>

  <!-- Dashboard Mockup -->
  <div class="hero-visual">
    <div class="hero-dashboard">
      <div class="dashboard-header">
        <span class="dashboard-title">🏦 Kiahuho SACCO Dashboard</span>
        <span class="dashboard-date">Tue, 11.2021</span>
      </div>
      <div class="dashboard-stats">
        <div class="stat-card">
          <div class="stat-label">Members</div>
          <div class="stat-value gold">247</div>
          <div class="stat-change">↑ +12 this month</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Total Savings</div>
          <div class="stat-value">350K</div>
          <div class="stat-change">↑ KES 350,000</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Loans Active</div>
          <div class="stat-value green">29</div>
          <div class="stat-change">↑ 2 approved</div>
        </div>
      </div>
      <div class="dashboard-chart">
        <div class="chart-title">Monthly Contributions (KES)</div>
        <div class="chart-bars">
          <div class="chart-bar" style="height:45%;animation-delay:0.1s"></div>
          <div class="chart-bar" style="height:60%;animation-delay:0.15s"></div>
          <div class="chart-bar" style="height:40%;animation-delay:0.2s"></div>
          <div class="chart-bar" style="height:80%;animation-delay:0.25s"></div>
          <div class="chart-bar" style="height:55%;animation-delay:0.3s"></div>
          <div class="chart-bar" style="height:70%;animation-delay:0.35s"></div>
          <div class="chart-bar" style="height:90%;animation-delay:0.4s"></div>
          <div class="chart-bar" style="height:65%;animation-delay:0.45s"></div>
          <div class="chart-bar" style="height:75%;animation-delay:0.5s"></div>
          <div class="chart-bar" style="height:85%;animation-delay:0.55s"></div>
          <div class="chart-bar" style="height:100%;animation-delay:0.6s;background:linear-gradient(180deg,var(--gold-light),var(--gold))"></div>
          <div class="chart-bar" style="height:72%;animation-delay:0.65s"></div>
        </div>
      </div>
      <div class="members-list">
        <div class="members-title">Recent Members</div>
        <div class="member-row">
          <div class="member-info">
            <div class="member-avatar">IM</div>
            <span class="member-name">Irene Maina</span>
          </div>
          <span class="member-status">Active</span>
          <span class="member-amount">KES 87,500</span>
        </div>
        <div class="member-row">
          <div class="member-info">
            <div class="member-avatar" style="background:linear-gradient(135deg,var(--green),var(--green-light));color:#fff">MM</div>
            <span class="member-name">Mangi Macharia</span>
          </div>
          <span class="member-status">Active</span>
          <span class="member-amount">KES 87,500</span>
        </div>
        <div class="member-row">
          <div class="member-info">
            <div class="member-avatar" style="background:rgba(255,255,255,0.1)">AN</div>
            <span class="member-name">Antony Ndungu</span>
          </div>
          <span class="member-status">Active</span>
          <span class="member-amount">KES 87,500</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS BAR -->
<div class="stats-bar">
  <div class="stats-bar-inner">
    <div class="stats-item reveal">
      <div class="stats-number">6+</div>
      <div class="stats-label">Years of SACCO Operation</div>
    </div>
    <div class="stats-item reveal">
      <div class="stats-number">247</div>
      <div class="stats-label">Registered Members</div>
    </div>
    <div class="stats-item reveal">
      <div class="stats-number">3</div>
      <div class="stats-label">User Access Levels</div>
    </div>
    <div class="stats-item reveal">
      <div class="stats-number">60:40</div>
      <div class="stats-label">Dividend to SACCO Ratio</div>
    </div>
  </div>
</div>

<!-- PREMIUM LOGIN/REGISTER MODAL - WITH FULL INTEGRATION -->
<div id="loginModal" class="modal">
  <div class="modal-content">
    <button class="modal-close" onclick="closeLoginModal()">&times;</button>
    
    <div class="modal-header">
      <div class="modal-logo">
        <div class="modal-logo-badge">KS</div>
        <div class="modal-logo-text">Kiahuho<span>SACCO</span></div>
      </div>
      <p style="color: var(--text-muted); font-size: 0.9rem;">Welcome back! Please login to your account</p>
    </div>

    <!-- Login Error Message -->
    <?php if($login_error): ?>
    <div class="alert alert-danger">
      <i class="fas fa-exclamation-circle"></i>
      <?php echo htmlspecialchars($login_error); ?>
    </div>
    <?php endif; ?>

    <!-- Registration Success Message -->
    <?php if($register_success): ?>
    <div class="alert alert-success">
      <i class="fas fa-check-circle"></i>
      <?php echo htmlspecialchars($register_success); ?>
    </div>
    <?php endif; ?>

    <!-- Registration Error Message -->
    <?php if($register_error): ?>
    <div class="alert alert-danger">
      <i class="fas fa-exclamation-circle"></i>
      <?php echo htmlspecialchars($register_error); ?>
    </div>
    <?php endif; ?>

    <div class="modal-tabs">
      <button class="modal-tab active" onclick="switchModalTab('login')">
        <i class="fas fa-sign-in-alt"></i> Login
      </button>
      <button class="modal-tab" onclick="switchModalTab('register')">
        <i class="fas fa-user-plus"></i> Register
      </button>
    </div>

    <!-- LOGIN FORM - Submits to login.php -->
    <div id="loginForm" class="modal-form active">
      <form method="POST" action="login.php">
        <div class="modal-tabs" style="margin-bottom: 1.5rem; background: rgba(13,27,42,0.8);">
          <button type="button" class="modal-tab active" onclick="switchUserType('admin', event)">👑 Admin</button>
          <button type="button" class="modal-tab" onclick="switchUserType('employee', event)">👔 Employee</button>
          <button type="button" class="modal-tab" onclick="switchUserType('member', event)">🌾 Member</button>
        </div>

        <input type="hidden" name="user_type" id="user_type" value="admin">

        <!-- Admin Login -->
        <div id="adminLoginFields">
          <div class="form-group">
            <label><i class="fas fa-envelope"></i> Admin Email</label>
            <input type="text" name="username" class="form-control" placeholder="admin@kiahuho.co.ke" value="admin@kiahuho.co.ke" required>
          </div>
          <div class="form-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" value="password" required>
          </div>
        </div>

        <!-- Employee Login -->
        <div id="employeeLoginFields" style="display: none;">
          <div class="form-group">
            <label><i class="fas fa-id-card"></i> Employee ID</label>
            <input type="text" name="username" class="form-control" placeholder="EMP-2024-001" value="EMP-2024-001" required>
          </div>
          <div class="form-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" value="password" required>
          </div>
        </div>

        <!-- Member Login -->
        <div id="memberLoginFields" style="display: none;">
          <div class="form-group">
            <label><i class="fas fa-id-card"></i> Member Number</label>
            <input type="text" name="username" class="form-control" placeholder="SH-2024-001" value="SH-2024-001" required>
          </div>
          <div class="form-group">
            <label><i class="fas fa-lock"></i> PIN</label>
            <input type="password" name="password" class="form-control" placeholder="••••" maxlength="4" value="1234" required>
          </div>
        </div>

        <div class="form-check">
          <input type="checkbox" id="remember" name="remember">
          <label for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn-modal">
          <i class="fas fa-sign-in-alt"></i> Login to Dashboard
        </button>

        <div class="modal-footer">
          <a href="#">Forgot password?</a>
        </div>

        <div class="divider">OR</div>

        <div class="social-login">
          <button type="button" class="social-btn"><i class="fab fa-google"></i> Google</button>
          <button type="button" class="social-btn"><i class="fab fa-microsoft"></i> Microsoft</button>
        </div>

        <div class="security-note">
          <i class="fas fa-shield-alt"></i>
          <span>Secure 256-bit SSL encrypted connection</span>
        </div>
      </form>
    </div>

    <!-- REGISTER FORM - Submits to register.php with data persistence -->
    <div id="registerForm" class="modal-form">
      <form method="POST" action="register.php">
        <div class="form-row">
          <div class="form-group">
            <label><i class="fas fa-user"></i> First Name</label>
            <input type="text" name="firstname" class="form-control" placeholder="John" 
                   value="<?php echo isset($register_data['firstname']) ? htmlspecialchars($register_data['firstname']) : ''; ?>" required>
          </div>
          <div class="form-group">
            <label><i class="fas fa-user"></i> Last Name</label>
            <input type="text" name="lastname" class="form-control" placeholder="Doe"
                   value="<?php echo isset($register_data['lastname']) ? htmlspecialchars($register_data['lastname']) : ''; ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label><i class="fas fa-envelope"></i> Email Address</label>
          <input type="email" name="email" class="form-control" placeholder="john.doe@example.com"
                 value="<?php echo isset($register_data['email']) ? htmlspecialchars($register_data['email']) : ''; ?>" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label><i class="fas fa-phone"></i> Phone Number</label>
            <input type="tel" name="phone" class="form-control" placeholder="07XX XXX XXX"
                   value="<?php echo isset($register_data['phone']) ? htmlspecialchars($register_data['phone']) : ''; ?>" required>
          </div>
          <div class="form-group">
            <label><i class="fas fa-id-card"></i> ID Number</label>
            <input type="text" name="id_number" class="form-control" placeholder="12345678"
                   value="<?php echo isset($register_data['id_number']) ? htmlspecialchars($register_data['id_number']) : ''; ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label><i class="fas fa-map-marker-alt"></i> County</label>
          <select name="county" class="form-control" required>
            <option value="">Select your county</option>
            <?php
            $counties = ['Nyandarua', 'Nyeri', 'Kiambu', 'Murang\'a', 'Kirinyaga', 'Nakuru', 'Laikipia', 'Meru', 'Embu', 'Machakos'];
            $selected_county = $register_data['county'] ?? '';
            foreach($counties as $county) {
                $selected = ($selected_county == $county) ? 'selected' : '';
                echo "<option value=\"$county\" $selected>$county</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label><i class="fas fa-tractor"></i> Occupation</label>
          <input type="text" name="occupation" class="form-control" placeholder="Farmer / Business"
                 value="<?php echo isset($register_data['occupation']) ? htmlspecialchars($register_data['occupation']) : ''; ?>" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label><i class="fas fa-lock"></i> PIN (4 digits)</label>
            <input type="password" name="pin" class="form-control" placeholder="••••" maxlength="4" pattern="\d{4}" required>
          </div>
          <div class="form-group">
            <label><i class="fas fa-lock"></i> Confirm PIN</label>
            <input type="password" name="confirm_pin" class="form-control" placeholder="••••" maxlength="4" pattern="\d{4}" required>
          </div>
        </div>

        <div class="form-check">
          <input type="checkbox" id="terms" name="terms" <?php echo isset($register_data['terms']) ? 'checked' : ''; ?> required>
          <label for="terms">I agree to the <a href="#" style="color: var(--gold);">Terms of Service</a> and <a href="#" style="color: var(--gold);">Privacy Policy</a></label>
        </div>

        <button type="submit" class="btn-modal">
          <i class="fas fa-user-plus"></i> Create Account
        </button>

        <div class="modal-footer">
          Already have an account? <a href="#" onclick="switchModalTab('login'); return false;">Login here</a>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ABOUT SECTION -->
<section class="about" id="about">
  <div class="about-grid">
    <div class="about-visual reveal">
      <div class="about-img-main">
        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&q=80" alt="SACCO members meeting" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,var(--navy-soft),var(--navy-mid))'">
        <div class="about-img-overlay"></div>
      </div>
      <div class="about-card-float">
        <div class="about-card-year">Est. 2015 · Ndunyu Chege</div>
        <div class="about-card-title">Kiahuho SACCO Society</div>
        <div class="about-card-bar"><div class="about-card-fill"></div></div>
      </div>
    </div>
    <div class="reveal">
      <span class="section-tag">About the Project</span>
      <h2 class="section-title">A SACCO Built by<br><em>Farmers, for Farmers</em></h2>
      <p class="section-desc">
        Kiahuho SACCO Society has been serving farmers from Ndunyu Chege for over 6 years — 
        providing affordable financial credits and investment advisory services. This system modernises 
        their operations end-to-end.
      </p>
      <div class="about-list">
        <div class="about-item">
          <div class="about-icon">🌾</div>
          <div>
            <div class="about-item-title">Farmer-Owned Institution</div>
            <div class="about-item-desc">Members are farmers who pool resources to support each other's agricultural and business ambitions.</div>
          </div>
        </div>
        <div class="about-item">
          <div class="about-icon">💰</div>
          <div>
            <div class="about-item-title">60/40 Profit Sharing</div>
            <div class="about-item-desc">60% of accumulated profits are returned to shareholders as dividends; 40% is reinvested into the SACCO.</div>
          </div>
        </div>
        <div class="about-item">
          <div class="about-icon">🏦</div>
          <div>
            <div class="about-item-title">Monthly Contributions</div>
            <div class="about-item-desc">Members contribute monthly; dividends are distributed proportionally based on individual contribution ratios.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROBLEM → SOLUTION -->
<section class="problem" id="problem">
  <div class="problem-grid">
    <div class="reveal">
      <span class="section-tag">The Challenge</span>
      <h2 class="section-title">Problems with<br><em>Manual Systems</em></h2>
      <p class="section-desc">Traditional bookkeeping created critical operational gaps that threatened financial stability.</p>
      <div class="problem-cards">
        <div class="problem-card">
          <div class="problem-icon">📁</div>
          <div>
            <div class="problem-card-title">Overstocked File Cabinets</div>
            <div class="problem-card-desc">Registering and tracing member records was slow, error-prone and time-consuming for employees.</div>
          </div>
        </div>
        <div class="problem-card">
          <div class="problem-icon">🔍</div>
          <div>
            <div class="problem-card-title">No Credit Profiling</div>
            <div class="problem-card-desc">Determining loan viability, repayment status, interest, and penalties required manual calculation — leading to financial losses.</div>
          </div>
        </div>
        <div class="problem-card">
          <div class="problem-icon">⏳</div>
          <div>
            <div class="problem-card-title">No Real-Time Processing</div>
            <div class="problem-card-desc">Data analysis delays hampered decision-making; members couldn't access their financial information on demand.</div>
          </div>
        </div>
        <div class="problem-card">
          <div class="problem-icon">⚠️</div>
          <div>
            <div class="problem-card-title">Financial Malpractice Risk</div>
            <div class="problem-card-desc">Paper-based records could be manipulated, eroding member trust and causing financial inconsistencies.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="reveal">
      <span class="section-tag">The Solution</span>
      <h2 class="section-title">An Automated<br><em>Digital Platform</em></h2>
      <p class="section-desc">The Kiahuho SACCO Management System eliminates every pain point with a secure, web-based application.</p>
      <div class="solution-cards">
        <div class="solution-card">
          <div class="solution-icon">⚡</div>
          <div>
            <div class="solution-card-title">Instant Member Registration</div>
            <div class="solution-card-desc">Digital onboarding with profile storage, searchable records, and zero paperwork required.</div>
          </div>
        </div>
        <div class="solution-card">
          <div class="solution-icon">📊</div>
          <div>
            <div class="solution-card-title">Automated Loan Assessment</div>
            <div class="solution-card-desc">The system calculates loan viability, due dates, interest, and penalties automatically in real-time.</div>
          </div>
        </div>
        <div class="solution-card">
          <div class="solution-icon">🔄</div>
          <div>
            <div class="solution-card-title">Real-Time Financial Reports</div>
            <div class="solution-card-desc">Management gets instant dashboards; members can view their savings, dividends and loan status anytime.</div>
          </div>
        </div>
        <div class="solution-card">
          <div class="solution-icon">🔐</div>
          <div>
            <div class="solution-card-title">Role-Based Access Control</div>
            <div class="solution-card-desc">Every action is logged and authenticated, eliminating manipulation and ensuring full transaction transparency.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="features" id="features">
  <div class="features-header reveal">
    <span class="section-tag">System Features</span>
    <h2 class="section-title">Everything the SACCO<br><em>Needs in One Place</em></h2>
    <p class="section-desc">From member onboarding to dividend calculation — the system covers the full lifecycle of SACCO operations.</p>
  </div>

  <div class="features-grid">
    <div class="feature-card reveal">
      <div class="feature-icon">🧑‍💼</div>
      <div class="feature-title">Member Registration</div>
      <div class="feature-desc">Register new shareholders with full profile data including name, ID, contact, occupation, marital status, and county. Searchable and instantly retrievable.</div>
      <span class="feature-tag">Admin + Employee</span>
    </div>
    <div class="feature-card reveal">
      <div class="feature-icon">💳</div>
      <div class="feature-title">Loan Management</div>
      <div class="feature-desc">Create loan products, process applications, track repayment schedules, calculate interest, and flag overdue accounts with automatic penalties.</div>
      <span class="feature-tag">Employee + Admin</span>
    </div>
    <div class="feature-card reveal">
      <div class="feature-icon">💵</div>
      <div class="feature-title">Savings Tracking</div>
      <div class="feature-desc">Record and track each member's monthly contributions. Running totals are always visible. Supports the dividend calculation engine.</div>
      <span class="feature-tag">Employee</span>
    </div>
    <div class="feature-card reveal">
      <div class="feature-icon">📈</div>
      <div class="feature-title">Dividend Calculator</div>
      <div class="feature-desc">Automatically computes dividend entitlements based on each shareholder's contribution ratio against total SACCO savings.</div>
      <span class="feature-tag">Admin + Employee</span>
    </div>
    <div class="feature-card reveal">
      <div class="feature-icon">📋</div>
      <div class="feature-title">Financial Reports</div>
      <div class="feature-desc">Generate and print detailed reports on all Sacco operations, member transactions, loan portfolios, and contribution history.</div>
      <span class="feature-tag">Admin</span>
    </div>
    <div class="feature-card reveal">
      <div class="feature-icon">🔒</div>
      <div class="feature-title">Secure Authentication</div>
      <div class="feature-desc">Username + password login with role-based permissions. Wrong credentials are rejected, sessions logged, and accounts managed by admin.</div>
      <span class="feature-tag">All Users</span>
    </div>
  </div>
</section>

<!-- USERS -->
<section class="users" id="users">
  <div class="users-header reveal">
    <span class="section-tag">User Roles</span>
    <h2 class="section-title">Three Distinct<br><em>User Experiences</em></h2>
    <p class="section-desc">Every role in the SACCO ecosystem has a tailored interface with the exact permissions they need — nothing more, nothing less.</p>
  </div>

  <div class="users-tabs">
    <div class="user-tab active" onclick="switchTab('admin')">🛡️ Administrator</div>
    <div class="user-tab" onclick="switchTab('employee')">👨‍💻 Employee</div>
    <div class="user-tab" onclick="switchTab('shareholder')">🌾 Shareholder</div>
  </div>

  <div class="users-content" id="users-display">
    <div class="user-illustration reveal">
      <span class="user-emoji" id="tab-emoji">🛡️</span>
      <div class="user-role" id="tab-role">System Administrator</div>
      <div class="user-role-desc" id="tab-desc">
        The highest-privilege user. Sets up the system, manages employee accounts, views all financial data, and maintains system integrity.
      </div>
    </div>

    <div class="reveal">
      <div class="user-permissions" id="tab-permissions">
        <div class="user-permission">
          <span class="perm-icon">🔑</span>
          <span class="perm-text">Login & secure authentication</span>
          <span class="perm-badge full">Full Access</span>
        </div>
        <div class="user-permission">
          <span class="perm-icon">👥</span>
          <span class="perm-text">Register & deregister employees</span>
          <span class="perm-badge full">Full Access</span>
        </div>
        <div class="user-permission">
          <span class="perm-icon">📂</span>
          <span class="perm-text">View all shareholder records</span>
          <span class="perm-badge full">Full Access</span>
        </div>
        <div class="user-permission">
          <span class="perm-icon">📊</span>
          <span class="perm-text">Generate & view financial reports</span>
          <span class="perm-badge full">Full Access</span>
        </div>
        <div class="user-permission">
          <span class="perm-icon">🏦</span>
          <span class="perm-text">Manage loan products & approvals</span>
          <span class="perm-badge full">Full Access</span>
        </div>
        <div class="user-permission">
          <span class="perm-icon">🗄️</span>
          <span class="perm-text">Database backup & system config</span>
          <span class="perm-badge full">Full Access</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TECH STACK -->
<div class="tech">
  <div class="tech-inner">
    <div>
      <div class="tech-label">Technology Stack</div>
    </div>
    <div class="tech-pills">
      <div class="tech-pill"><div class="tech-dot" style="background:#f7a41d"></div> PHP</div>
      <div class="tech-pill"><div class="tech-dot" style="background:#4479a1"></div> MySQL / SQL</div>
      <div class="tech-pill"><div class="tech-dot" style="background:#e34c26"></div> HTML5</div>
      <div class="tech-pill"><div class="tech-dot" style="background:#1572b6"></div> CSS3</div>
      <div class="tech-pill"><div class="tech-dot" style="background:#5c8db8"></div> WAMP Server</div>
      <div class="tech-pill"><div class="tech-dot" style="background:#ff6600"></div> Apache</div>
      <div class="tech-pill"><div class="tech-dot" style="background:#00a651"></div> Windows OS</div>
    </div>
  </div>
</div>

<!-- ARCHITECTURE -->
<section class="architecture" id="architecture">
  <div class="arch-grid">
    <div class="reveal">
      <span class="section-tag">System Architecture</span>
      <h2 class="section-title">3-Tier<br><em>Architecture</em></h2>
      <p class="section-desc">
        The system uses a classic 3-tier model: a web-based presentation layer, application server logic, and a MySQL database backend — all connected via the Sacco's Local Area Network.
      </p>
      <div style="margin-top:2rem;display:flex;flex-direction:column;gap:1rem;">
        <div class="about-item">
          <div class="about-icon">🌐</div>
          <div>
            <div class="about-item-title">LAN-Only Access</div>
            <div class="about-item-desc">The system is only accessible within the Kiahuho SACCO Local Area Network, preventing unauthorised external access.</div>
          </div>
        </div>
        <div class="about-item">
          <div class="about-icon">⚙️</div>
          <div>
            <div class="about-item-title">WAMP/XAMP Server</div>
            <div class="about-item-desc">Apache web server running PHP serves application logic. All requests are handled on the local server before interacting with the database.</div>
          </div>
        </div>
        <div class="about-item">
          <div class="about-icon">🗄️</div>
          <div>
            <div class="about-item-title">MySQL Database</div>
            <div class="about-item-desc">Normalised to 3NF with entities for Admin, Employees, Shareholders, Contributions, and Loans. Foreign key relationships enforce data integrity.</div>
          </div>
        </div>
      </div>
    </div>
    <div class="arch-diagram reveal">
      <div class="arch-layer users">
        <div class="arch-layer-label">👤 Users</div>
        <div class="arch-layer-sub">Admin · Employee · Shareholder</div>
      </div>
      <div class="arch-arrow"></div>
      <div class="arch-layer server">
        <div class="arch-layer-label">⚙️ Application Server</div>
        <div class="arch-layer-sub">Apache + PHP (WAMP/XAMP)</div>
      </div>
      <div class="arch-arrow"></div>
      <div class="arch-layer db">
        <div class="arch-layer-label">🗄️ Database</div>
        <div class="arch-layer-sub">MySQL (3NF Normalised)</div>
      </div>
    </div>
  </div>
</section>

<!-- SECURITY -->
<section class="security" id="security">
  <div class="features-header reveal">
    <span class="section-tag">Security & Quality</span>
    <h2 class="section-title">Built to Be<br><em>Trusted</em></h2>
    <p class="section-desc">Security isn't an afterthought. The system is designed from the ground up with data protection, reliability, and scalability in mind.</p>
  </div>
  <div class="security-grid" style="margin-top:3rem">
    <div class="security-card reveal">
      <span class="security-card-icon">🔐</span>
      <div class="security-card-title">Authentication</div>
      <div class="security-card-desc">Username/password credentials for every user. Wrong credentials block access. Session management prevents unauthorised use.</div>
    </div>
    <div class="security-card reveal">
      <span class="security-card-icon">🛡️</span>
      <div class="security-card-title">Confidentiality</div>
      <div class="security-card-desc">Member data is protected in accordance with Kenyan data privacy policies. Only authorised roles can access specific records.</div>
    </div>
    <div class="security-card reveal">
      <span class="security-card-icon">✅</span>
      <div class="security-card-title">Data Integrity</div>
      <div class="security-card-desc">Validation rules enforce correct data entry. Foreign key constraints maintain relational consistency across all entities.</div>
    </div>
    <div class="security-card reveal">
      <span class="security-card-icon">📡</span>
      <div class="security-card-title">Availability</div>
      <div class="security-card-desc">System designed for high uptime with recovery mechanisms. Auto-reboot on failure detection; regular database backups by admin.</div>
    </div>
    <div class="security-card reveal">
      <span class="security-card-icon">📏</span>
      <div class="security-card-title">Scalability</div>
      <div class="security-card-desc">Architected to accommodate a growing member base and transaction volume without requiring a full system redesign.</div>
    </div>
    <div class="security-card reveal">
      <span class="security-card-icon">🔧</span>
      <div class="security-card-title">Maintainability</div>
      <div class="security-card-desc">Modular codebase with separated concerns and clean code principles ensures the system is easy to update and extend.</div>
    </div>
  </div>
</section>

<!-- METHODOLOGY -->
<section class="methodology" id="methodology">
  <div class="methodology-header reveal">
    <span class="section-tag">Development Methodology</span>
    <h2 class="section-title">Built Using the<br><em>Spiral Model</em></h2>
    <p class="section-desc">The Spiral Life Cycle model was chosen for its iterative approach — ideal for complex, risk-sensitive financial systems where requirements evolve.</p>
  </div>
  <div class="spiral-grid">
    <div class="spiral-card reveal">
      <div class="spiral-number">1</div>
      <div class="spiral-phase">Phase 1</div>
      <div class="spiral-title">Planning</div>
      <div class="spiral-desc">Objectives, alternatives, and constraints were documented. Interviews with Sacco employees and shareholder questionnaires defined the full system scope and user requirements.</div>
    </div>
    <div class="spiral-card reveal">
      <div class="spiral-number">2</div>
      <div class="spiral-phase">Phase 2</div>
      <div class="spiral-title">Risk Analysis</div>
      <div class="spiral-desc">All development alternatives were evaluated for cost-effectiveness. Risks around data migration, system downtime, and user adoption were identified and mitigated.</div>
    </div>
    <div class="spiral-card reveal">
      <div class="spiral-number">3</div>
      <div class="spiral-phase">Phase 3</div>
      <div class="spiral-title">System Construction</div>
      <div class="spiral-desc">Actual development of PHP/MySQL application. Modules built iteratively: authentication, member management, savings, loans, reports. Each module tested before integration.</div>
    </div>
    <div class="spiral-card reveal">
      <div class="spiral-number">4</div>
      <div class="spiral-phase">Phase 4</div>
      <div class="spiral-title">Testing & Evaluation</div>
      <div class="spiral-desc">Unit, integration, validation, performance, alpha, and beta testing phases. End users reviewed the system and identified improvements before final deployment.</div>
    </div>
  </div>
</section>

<!-- IMPLEMENTATION TIMELINE -->
<section class="timeline" id="timeline">
  <div class="timeline-header reveal">
    <span class="section-tag">Project Timeline</span>
    <h2 class="section-title">From Idea to<br><em>Working System</em></h2>
  </div>
  <div class="timeline-track">
    <div class="timeline-line"></div>

    <div class="timeline-item">
      <div class="timeline-card">
        <div class="timeline-card-phase">Phase 1</div>
        <div class="timeline-card-title">Project Idea & Proposal</div>
        <div class="timeline-card-date">24 May – 02 Jun 2021</div>
      </div>
      <div class="timeline-dot"></div>
      <div></div>
    </div>

    <div class="timeline-item">
      <div></div>
      <div class="timeline-dot"></div>
      <div class="timeline-card">
        <div class="timeline-card-phase">Phase 2</div>
        <div class="timeline-card-title">System Analysis & SRS</div>
        <div class="timeline-card-date">03 Jun – 02 Jul 2021</div>
      </div>
    </div>

    <div class="timeline-item">
      <div class="timeline-card">
        <div class="timeline-card-phase">Phase 3</div>
        <div class="timeline-card-title">System Design</div>
        <div class="timeline-card-date">05 Jun – 19 Sep 2021</div>
      </div>
      <div class="timeline-dot"></div>
      <div></div>
    </div>

    <div class="timeline-item">
      <div></div>
      <div class="timeline-dot"></div>
      <div class="timeline-card">
        <div class="timeline-card-phase">Phase 4</div>
        <div class="timeline-card-title">Implementation & Testing</div>
        <div class="timeline-card-date">13 Jul – 20 Oct 2021</div>
      </div>
    </div>

    <div class="timeline-item">
      <div class="timeline-card">
        <div class="timeline-card-phase">Phase 5</div>
        <div class="timeline-card-title">Documentation & Presentation</div>
        <div class="timeline-card-date">03 Nov – 17 Nov 2021</div>
      </div>
      <div class="timeline-dot"></div>
      <div></div>
    </div>
  </div>
</section>

<!-- CTA / CONTACT -->
<section class="cta-section" id="contact">
  <div style="position:relative;z-index:2">
    <span class="section-tag">Contact the Developer</span>
    <h2 class="section-title" style="margin:0 auto 1rem">Ready to Transform<br>Your <em>SACCO?</em></h2>
    <p class="section-desc">For inquiries, system access, or support — reach out to the project developer directly.</p>
    <div class="cta-actions">
      <a href="tel:+254719458548" class="contact-card">
        📞 +254 719 458 548
      </a>
      <a href="mailto:antonynjihia2018@gmail.com" class="contact-card">
        ✉️ antonynjihia2018@gmail.com
      </a>
      <a href="#features" class="btn-primary">
        Explore the System
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-top">
    <div>
      <div class="footer-brand-name">Kiahuho SACCO Management System</div>
      <div class="footer-brand-desc">
        A final year project for the Bachelor of Business Information Technology programme at KCA University. Supervised by Ms. Winnie Okong'o.
      </div>
    </div>
    <div>
      <div class="footer-col-title">Navigation</div>
      <ul class="footer-links">
        <li><a href="#about">About</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#users">User Roles</a></li>
        <li><a href="#architecture">Architecture</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Project</div>
      <ul class="footer-links">
        <li><a href="#methodology">Methodology</a></li>
        <li><a href="#timeline">Timeline</a></li>
        <li><a href="#security">Security</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Tech Stack</div>
      <ul class="footer-links">
        <li><a href="#">PHP + MySQL</a></li>
        <li><a href="#">HTML + CSS</a></li>
        <li><a href="#">WAMP Server</a></li>
        <li><a href="#">Apache</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="footer-copy">© 2021 Ndungu Antony Njihia · Reg No: 18/02785 · KCA University</div>
    <div class="footer-kca">
      <span>🎓</span>
      <span>Faculty of Computing and Information Management · BBIT</span>
    </div>
  </div>
</footer>

<script>
  // ===== MODAL FUNCTIONS =====
  function openLoginModal() {
    document.getElementById('loginModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }

  function closeLoginModal() {
    document.getElementById('loginModal').style.display = 'none';
    document.body.style.overflow = 'auto';
  }

  // Switch between Login/Register tabs
  function switchModalTab(tab) {
    const tabs = document.querySelectorAll('.modal-tab');
    const forms = document.querySelectorAll('.modal-form');
    
    tabs.forEach(t => {
      t.classList.remove('active');
    });
    
    forms.forEach(f => {
      f.classList.remove('active');
    });
    
    if (tab === 'login') {
      tabs[0].classList.add('active');
      document.getElementById('loginForm').classList.add('active');
    } else {
      tabs[1].classList.add('active');
      document.getElementById('registerForm').classList.add('active');
    }
  }

  // Switch user type in login form
  function switchUserType(type, event) {
    event.preventDefault();
    
    const tabs = event.target.parentElement.querySelectorAll('.modal-tab');
    tabs.forEach(t => t.classList.remove('active'));
    event.target.classList.add('active');
    
    document.getElementById('user_type').value = type;
    
    document.getElementById('adminLoginFields').style.display = 'none';
    document.getElementById('employeeLoginFields').style.display = 'none';
    document.getElementById('memberLoginFields').style.display = 'none';
    
    if (type === 'admin') {
      document.getElementById('adminLoginFields').style.display = 'block';
    } else if (type === 'employee') {
      document.getElementById('employeeLoginFields').style.display = 'block';
    } else if (type === 'member') {
      document.getElementById('memberLoginFields').style.display = 'block';
    }
  }

  // Close modal when clicking outside
  window.addEventListener('click', function(e) {
    const modal = document.getElementById('loginModal');
    if (e.target === modal) {
      closeLoginModal();
    }
  });

  // Close modal with ESC key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeLoginModal();
    }
  });

  // Set default user type on page load
  document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('user_type').value = 'admin';
    
    // Auto-open modal if there are errors/success messages
    <?php if($login_error || $register_success || $register_error): ?>
    openLoginModal();
    <?php endif; ?>
  });

  // USER TABS
  const tabData = {
    admin: {
      emoji: '🛡️',
      role: 'System Administrator',
      desc: 'The highest-privilege user. Sets up the system, manages employee accounts, views all financial data, and maintains system integrity.',
      perms: [
        ['🔑', 'Login & secure authentication', 'full', 'Full Access'],
        ['👥', 'Register & deregister employees', 'full', 'Full Access'],
        ['📂', 'View all shareholder & employee records', 'full', 'Full Access'],
        ['📊', 'Generate & view all financial reports', 'full', 'Full Access'],
        ['🏦', 'Manage loan products & approvals', 'full', 'Full Access'],
        ['🗄️', 'Database backup & system configuration', 'full', 'Full Access'],
      ]
    },
    employee: {
      emoji: '👨‍💻',
      role: 'SACCO Employee',
      desc: 'The operational user. Handles day-to-day member management, processes loan applications and repayments, and records savings.',
      perms: [
        ['🔑', 'Login with registered credentials', 'full', 'Full Access'],
        ['🧑‍💼', 'Register new shareholders', 'full', 'Full Access'],
        ['💵', 'Record monthly member contributions', 'full', 'Full Access'],
        ['💳', 'Process loan applications & repayments', 'full', 'Full Access'],
        ['📊', 'View & print financial reports', 'read', 'Read + Print'],
        ['👥', 'View employee details (not edit)', 'read', 'Read Only'],
      ]
    },
    shareholder: {
      emoji: '🌾',
      role: 'Shareholder / Member',
      desc: 'The end-member of the SACCO. Can log in to view their personal financial records, contributions, loan status, and request a loan.',
      perms: [
        ['🔑', 'Login with personal credentials', 'full', 'Full Access'],
        ['📋', 'View personal contribution history', 'read', 'Own Records'],
        ['💰', 'View savings & dividend amounts', 'read', 'Own Records'],
        ['📄', 'View loan status & due dates', 'read', 'Own Records'],
        ['🙋', 'Submit loan request application', 'full', 'Submit Only'],
        ['🚪', 'Log out securely', 'full', 'Full Access'],
      ]
    }
  };

  function switchTab(tab) {
    document.querySelectorAll('.user-tab').forEach((t, i) => {
      const keys = ['admin','employee','shareholder'];
      t.classList.toggle('active', keys[i] === tab);
    });
    const d = tabData[tab];
    document.getElementById('tab-emoji').textContent = d.emoji;
    document.getElementById('tab-role').textContent = d.role;
    document.getElementById('tab-desc').textContent = d.desc;
    const permsEl = document.getElementById('tab-permissions');
    permsEl.innerHTML = d.perms.map(([icon, text, type, label]) => `
      <div class="user-permission">
        <span class="perm-icon">${icon}</span>
        <span class="perm-text">${text}</span>
        <span class="perm-badge ${type}">${label}</span>
      </div>
    `).join('');
  }

  // COUNTER ANIMATION
  function animateCounter(el, target, suffix='') {
    let current = 0; const duration = 2000; const start = performance.now();
    const update = (time) => {
      const progress = Math.min((time - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      current = Math.round(eased * target);
      el.textContent = current + suffix;
      if (progress < 1) requestAnimationFrame(update);
    };
    requestAnimationFrame(update);
  }
  
  const statsObs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        const nums = [['6+', 6, '+'], ['247', 247, ''], ['3', 3, ''], ['60:40', 60, ':40']];
        document.querySelectorAll('.stats-number').forEach((el, i) => {
          const [,target,suffix] = nums[i];
          animateCounter(el, target, suffix);
        });
        statsObs.disconnect();
      }
    });
  }, { threshold: 0.3 });
  
  if(document.querySelector('.stats-bar')) {
    statsObs.observe(document.querySelector('.stats-bar'));
  }

  // SMOOTH SCROLL
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      e.preventDefault();
      const target = document.querySelector(a.getAttribute('href'));
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // NAV SCROLL EFFECT
  window.addEventListener('scroll', () => {
    const nav = document.querySelector('nav');
    if(nav) {
      nav.style.background = window.scrollY > 50 ? 'rgba(13,27,42,0.98)' : 'rgba(13,27,42,0.92)';
    }
  });

  // SCROLL REVEAL
  const reveals = document.querySelectorAll('.reveal');
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
  reveals.forEach(r => obs.observe(r));

  // STAGGER REVEAL
  document.querySelectorAll('.features-grid .feature-card, .security-grid .security-card, .spiral-grid .spiral-card').forEach((el, i) => {
    el.style.transitionDelay = `${i * 0.08}s`;
  });
</script>

<!-- Font Awesome -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>