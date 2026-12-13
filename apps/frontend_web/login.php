<?php 
    session_start();

    session_destroy();
    session_unset();
?>
<!DOCTYPE html>
<html lang="zh-HK">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>眼藥水存量評估 - 原型</title>
  <style>
    :root {
      --primary-green: #006b4f;
      --primary-green-hover: #00553e;
      --primary-green-light: #e6f2ef;
      --primary-green-border: #8ec5b5;
      --bg-color: #f8faf9;
      --card-bg: #ffffff;
      --text-main: #1a2421;
      --text-muted: #5a6864;
      --border-light: #e2e8e6;
      --amber-bg: #fff8e6;
      --amber-border: #f5d68a;
      --amber-text: #8c6200;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, "PingFang HK", "Microsoft JhengHei", "Segoe UI", Roboto, sans-serif;
      background-color: var(--bg-color);
      color: var(--text-main);
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    /* Top Navigation Bar */
    header {
      background-color: var(--card-bg);
      border-bottom: 1px solid var(--border-light);
      padding: 12px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 700;
      font-size: 16px;
      color: var(--primary-green);
    }

    .brand-icon {
      width: 24px;
      height: 24px;
      background-color: var(--primary-green);
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: white;
    }

    .badge-prototype {
      background-color: var(--primary-green-light);
      color: var(--primary-green);
      font-size: 12px;
      font-weight: 600;
      padding: 2px 8px;
      border-radius: 4px;
      border: 1px solid var(--primary-green-border);
    }

    .header-controls {
      display: flex;
      align-items: center;
      gap: 16px;
      font-size: 13px;
      color: var(--text-muted);
    }

    .local-status {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .status-dot {
      width: 8px;
      height: 8px;
      background-color: #e69d00;
      border-radius: 50%;
    }

    .style-selector {
      padding: 4px 10px;
      border: 1px solid var(--border-light);
      border-radius: 6px;
      background: #fff;
      font-size: 13px;
      color: var(--text-main);
    }

    .btn-help {
      background-color: #fff;
      border: 1px solid var(--border-light);
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 13px;
      cursor: pointer;
      color: var(--text-main);
      font-weight: 500;
    }

    .btn-help:hover {
      background-color: #f1f5f4;
    }

    .lang-mini {
      display: flex;
      align-items: center;
      gap: 4px;
      cursor: pointer;
      font-weight: 600;
      color: var(--text-main);
    }

    /* Sub-header Disclaimer */
    .sub-disclaimer {
      background-color: #ffffff;
      border-bottom: 1px solid var(--border-light);
      text-align: center;
      padding: 8px 16px;
      font-size: 12px;
      color: var(--text-muted);
    }

    /* Main Content Container */
    .container {
      max-width: 1120px;
      margin: 0 auto;
      padding: 24px 20px 48px;
    }

    /* Amber Alert Banner */
    .alert-banner {
      background-color: var(--amber-bg);
      border: 1px solid var(--amber-border);
      color: var(--amber-text);
      padding: 10px 16px;
      border-radius: 6px;
      font-size: 13px;
      margin-bottom: 24px;
    }

    /* Hero Section */
    .hero {
      margin-bottom: 28px;
    }

    .hero h1 {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 8px;
      color: var(--text-main);
    }

    .hero p {
      font-size: 14px;
      color: var(--text-muted);
      max-width: 680px;
      margin-bottom: 20px;
    }

    .language-switcher {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13px;
      color: var(--text-muted);
    }

    .lang-btn {
      padding: 6px 14px;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      border: 1px solid var(--border-light);
      background-color: #fff;
      color: var(--text-main);
      transition: all 0.15s ease;
    }

    .lang-btn.active {
      background-color: var(--primary-green);
      color: #fff;
      border-color: var(--primary-green);
    }

    /* 4 Role Cards Grid */
    .cards-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 28px;
    }

    @media (max-width: 960px) {
      .cards-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 560px) {
      .cards-grid {
        grid-template-columns: 1fr;
      }
    }

    .role-card {
      background-color: var(--card-bg);
      border: 1px solid var(--border-light);
      border-radius: 10px;
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .role-card:hover {
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
    }

    .role-card.featured {
      border: 1.5px solid var(--primary-green);
    }

    .card-icon {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 14px;
      background-color: var(--primary-green-light);
      color: var(--primary-green);
    }

    .role-card.featured .card-icon {
      background-color: var(--primary-green);
      color: #fff;
    }

    .role-tag {
      font-size: 12px;
      font-weight: 600;
      color: var(--primary-green);
      margin-bottom: 4px;
    }

    .role-card h2 {
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 10px;
      color: var(--text-main);
    }

    .role-card p {
      font-size: 13px;
      color: var(--text-muted);
      margin-bottom: 24px;
      line-height: 1.6;
    }

    .card-actions {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-top: auto;
    }

    .btn-primary {
      width: 100%;
      padding: 10px 14px;
      background-color: var(--primary-green);
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      text-align: center;
      transition: background-color 0.15s ease;
    }

    .btn-primary:hover {
      background-color: var(--primary-green-hover);
    }

    .btn-outline {
      width: 100%;
      padding: 9px 14px;
      background-color: #fff;
      color: var(--text-main);
      border: 1px solid var(--border-light);
      border-radius: 6px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      text-align: center;
      transition: background-color 0.15s ease;
    }

    .btn-outline:hover {
      background-color: #f4f7f6;
    }

    /* Design Constraints Panel */
    .constraints-box {
      background-color: var(--card-bg);
      border: 1px solid var(--border-light);
      border-radius: 10px;
      padding: 22px 24px;
      margin-bottom: 24px;
    }

    .constraints-box h3 {
      font-size: 15px;
      font-weight: 700;
      margin-bottom: 16px;
      color: var(--text-main);
    }

    .constraints-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }

    @media (max-width: 960px) {
      .constraints-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 560px) {
      .constraints-grid {
        grid-template-columns: 1fr;
      }
    }

    .constraint-item h4 {
      font-size: 13px;
      font-weight: 700;
      margin-bottom: 6px;
      color: var(--text-main);
    }

    .constraint-item p {
      font-size: 12px;
      color: var(--text-muted);
      line-height: 1.55;
    }

    /* Footer Note */
    footer {
      text-align: center;
      font-size: 12px;
      color: var(--text-muted);
    }
  </style>
</head>
<body>

  <!-- Top Header -->
  <header>
    <div class="brand">
      <span class="brand-icon">
        <!-- Eye Drop SVG -->
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
        </svg>
      </span>
      <span>眼藥水存量評估</span>
      <span class="badge-prototype">原型</span>
    </div>

    <div class="header-controls">
      <div class="local-status">
        <span class="status-dot"></span>
        <span>本機示範，不會儲存</span>
      </div>
      <div>
        <span>風格：</span>
        <select class="style-selector" aria-label="風格選擇">
          <option value="classic">經典綠</option>
          <option value="high-contrast">高對比</option>
        </select>
      </div>
      <button class="btn-help" onclick="alert('教學說明：請先選擇對應的角色入口進行示範操作。')">? 教學</button>
      <div class="lang-mini" onclick="toggleLang()">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="2" y1="12" x2="22" y2="12"></line>
          <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
        </svg>
        <span id="header-lang-label">EN</span>
      </div>
    </div>
  </header>

  <!-- Sub-header Notice -->
  <div class="sub-disclaimer">
    原型示範：只輸入示範號碼（例如 DEMO-001），不要輸入真實病人資料；相片和截圖不要影到姓名、身份證明文件或人臉。
  </div>

  <!-- Main Content -->
  <main class="container">
    <!-- Warning Banner -->
    <div class="alert-banner">
      未連接共用資料庫：現在是本機示範，資料不會儲存。
    </div>

    <!-- Hero Title & Language Toggle -->
    <section class="hero">
      <h1>請揀你的入口</h1>