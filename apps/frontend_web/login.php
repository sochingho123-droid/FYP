<html lang="zh-Hant" data-style="a" data-theme="light"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--
    Smart Drop-Check 原型（眼藥水存量評估）· 靜態畫面
    畫面 1：入口頁（入口 · 入口：所有用家由這裏開始）
    編號與《操作流程圖》相同。由 2026 年 12 月版原型匯出，匯出日期 2026-12-13。
  
    這是靜態版面：只有 HTML 和 CSS，按鈕和連結不會有反應。
    畫面上的號碼（DEMO-001 至 DEMO-003）、相片、藥單和數字全部是示範資料，並非真實病人資料。
    樣式全部在同一個資料夾的 style.css，50 個畫面共用；這個檔要和 style.css 放在一起才有樣式。
    <html data-style="a"> 可改為 b（專業藍）或 c（毛玻璃），預覽另外兩套風格的配色和版面
    （瓶身示意圖和頂部「風格」字樣仍是經典綠的）；
    data-theme="light" 鎖定淺色，刪去後會跟隨系統的深淺色設定。
  -->
  <title>畫面 1：入口頁｜Smart Drop-Check 原型（入口）</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@400;500;700;900&amp;family=Schibsted+Grotesk:wght@500;700;800&amp;family=IBM+Plex+Sans:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
  <link rel="stylesheet" href="/apps/public/style.css">
 </head>
 <body>
  <header class="top">
   <div class="in">
    <a class="brand" href="#home">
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
    </div>
    <nav aria-label="主要頁面" hidden=""><a href="#assess" data-v="assess">Ambassador 覆核</a><a href="#doctor" data-v="doctor">處方計算器</a><a href="#drugs" data-v="drugs">藥物資料庫</a><a href="#report" data-v="report">醫院專用頁</a></nav>
   </div>
  </header>
  <div class="notice">原型示範：只輸入示範號碼（例如 DEMO-001），不要輸入真實病人資料；相片和截圖不要影到姓名、身份證明文件或人臉。</div>
  <main id="app" class=" enter">
   <div class="home">
    <h1>請揀你的入口</h1>
    <p class="lead">Smart Drop-Check 分兩部分：病人見醫生前點算家中的眼藥水，醫生再按存量計算要配多少。病人和職員用不同的入口，職員頁要輸入職員密碼。</p>
    <div class="sopts langrow" data-notr="">
     <div>
      <span class="k">語言 Language</span>
      <div class="seg" role="group" aria-label="語言 Language">
       <button type="button" class="on" data-a="lang" data-k="zh" lang="zh-Hant">中文</button>
       <button type="button" class="" data-a="lang" data-k="en" lang="en">English</button>
      </div>
     </div>
    </div>
    <div class="roles">
     <div class="role pt">
      <div class="ic">
       <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2.5"></rect><path d="M11 18h2"></path></svg>
      </div>
      <span class="who">病人</span>
      <h2>我是病人</h2>
      <p>在家影低眼藥水，或者用藥單截圖，核對後交出。用覆診紙上的號碼登入，不用密碼。</p>
      <a class="btn" href="#patient">進入病人 App</a>
     </div>
     <div class="role ph">
      <div class="ic">
       <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6v4H9z"></path><rect x="6" y="7" width="12" height="14" rx="3"></rect><path d="M12 11v6M9 14h6"></path></svg>
      </div>
      <span class="who">職員 · Ambassador</span>
      <h2>Ambassador 覆核</h2>
      <p>覆診當日核對病人的家中存量，確認後印標籤給醫生。</p>
      <a class="btn" href="#assess">進入覆核</a>
     </div>
     <div class="role dr">
      <div class="ic">
       <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3v6a4 4 0 0 0 8 0V3"></path><path d="M10 13v3a5 5 0 0 0 10 0v-2"></path><circle cx="20" cy="12" r="2"></circle></svg>
      </div>
      <span class="who">職員 · 醫生</span>
      <h2>處方數量計算器</h2>
      <p>輸入處方，系統按換算表計算配藥量，再扣除已覆核的家中存貨。</p>
      <a class="btn" href="#doctor">進入計算器</a>
     </div>
     <div class="role rx">
      <div class="ic">
       <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path></svg>
      </div>
      <span class="who">職員 · 藥劑部</span>
      <h2>藥劑部管理</h2>
      <p>管理藥物資料、換算表和成本價；查看個案數、節省金額和 AI 數據。</p>
      <div class="two-b">
       <a class="btn" href="#drugs">藥物資料庫</a>
       <a class="btn ghost" href="#report">醫院專用頁</a>
      </div>
     </div>
    </div>
    <div class="card rules">
     <h2>原型按這些限制設計</h2>
     <ul>
      <li>
       <b>Zero PII</b>
       <span>只用號碼，不儲存姓名、身份識別資料或人臉相片。藥單截圖讀完即棄；病人相片預設在覆核後刪除。</span>
      </li>
      <li>
       <b>不寫入 CMS 或 MOE</b>
       <span>計算結果只供醫生參考，由醫生自行在醫院系統輸入。</span>
      </li>
      <li>
       <b>Human in the loop</b>
       <span>病人或 AI 的結果，都要 Ambassador 覆核後才出標籤，醫生才會用來計算。</span>
      </li>
      <li>
       <b>AI 運行環境</b>
       <span>原型用 Claude 示範，只可以用示範資料。正式版須在醫管局認可的環境運行：HA-approved AI endpoint、Cluster IT Provisioned AI Sandbox 或 Local GPU Sandbox。</span>
      </li>
     </ul>
    </div>
    <p class="meta">原型的示範職員密碼是 1234。正式版會改用醫院職員登入，病人版和職員版分開安裝；右上角「？ 教學」可以隨時重看每一頁的教學。</p>
   </div>
  </main>
<div id="dlg" role="dialog" aria-modal="true" aria-label="對話框"></div>
<div id="toast" role="status" aria-live="polite"></div>
<div id="tour" class=""></div>



</body></html>