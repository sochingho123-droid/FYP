<html lang="zh-Hant" data-style="a" data-theme="light"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--
    Smart Drop-Check 原型（眼藥水存量評估）· 靜態畫面
    畫面 2：職員入口（入口 · 入口：所有用家由這裏開始）
    編號與《操作流程圖》相同。由 2026 年 12 月版原型匯出，匯出日期 2026-12-13。
  
    這是靜態版面：只有 HTML 和 CSS，按鈕和連結不會有反應。
    畫面上的號碼（DEMO-001 至 DEMO-003）、相片、藥單和數字全部是示範資料，並非真實病人資料。
    樣式全部在同一個資料夾的 style.css，50 個畫面共用；這個檔要和 style.css 放在一起才有樣式。
    <html data-style="a"> 可改為 b（專業藍）或 c（毛玻璃），預覽另外兩套風格的配色和版面
    （瓶身示意圖和頂部「風格」字樣仍是經典綠的）；
    data-theme="light" 鎖定淺色，刪去後會跟隨系統的深淺色設定。
  -->
  <title>職員入口 Smart Drop-Check 原型（入口）</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@400;500;700;900&amp;family=Schibsted+Grotesk:wght@500;700;800&amp;family=IBM+Plex+Sans:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
  <link rel="stylesheet" href="/apps/public/style.css">
 </head>
 <body>
  <header class="top">
   <div class="in">
    <a class="brand" href="/">
     <svg viewBox="0 0 18 30" aria-hidden="true"><rect x="5" y="0" width="8" height="8" rx="2" fill="currentColor"></rect><rect x="1" y="10" width="16" height="20" rx="5" fill="currentColor" opacity=".85"></rect></svg>
     <span>眼藥水存量評估</span>
     <small>原型</small>
    </a>
    <span class="conn" id="conn" data-m="db">已連接・即時同步</span>
    <div class="hx" id="hx">
     <button class="hb" data-a="pstyle" aria-label="轉換風格">
      <span class="hbp">風格：</span>經典綠</button>
     <button class="hb q" data-a="tourGo">？ 教學</button>
     <button class="hb lg" data-a="lang" data-notr="" aria-label="轉換語言 Switch language" lang="en">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18M12 3c2.8 3 2.8 15 0 18M12 3c-2.8 3-2.8 15 0 18"></path></svg>EN</button>
     <a class="hb" href="/">入口</a>
    </div>
    <nav aria-label="主要頁面" hidden=""><a href="#assess" data-v="assess" class="on" aria-current="page">Ambassador 覆核</a><a href="#doctor" data-v="doctor">處方計算器</a><a href="#drugs" data-v="drugs">藥物資料庫</a><a href="#report" data-v="report">醫院專用頁</a></nav>
   </div>
  </header>
  <div class="notice">原型示範：只輸入示範號碼（例如 DEMO-001），不要輸入真實病人資料；相片和截圖不要影到姓名、身份證明文件或人臉。</div>
  <main id="app" class=" enter">
   <div class="gate card">
    <h1>職員入口</h1>
    <p class="lead">只限職員使用，請輸入職員密碼。</p>
    <form data-f="gate" action="/pharmacy_login/endpoint" method="POST">
     <label class="fld">
      <span>職員用戶</span><input id="username" name="username" autocomplete="off" maxlength="12" required="" style=""></label>
      <span>職員密碼</span><input id="password" name="password" type="password" inputmode="numeric" autocomplete="off" maxlength="12" required="" style=""></label>
     <button class="btn">進入</button>
     <a class="btn ghost" href="/">返回入口</a>
    </form>
    <p class="meta">原型示範密碼：1234。這只是示範分流，並非真正的保安；正式版改用醫院職員登入。</p>
   </div>
  </main>
<div id="dlg" role="dialog" aria-modal="true" aria-label="對話框"></div>
<div id="toast" role="status" aria-live="polite"></div>
<div id="tour" class=""></div>



</body>
</html>