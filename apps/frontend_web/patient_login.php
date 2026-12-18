<html lang="zh-Hant" data-style="a" data-theme="light"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--
    Smart Drop-Check 原型（眼藥水存量評估）· 靜態畫面
    畫面 4：登入（病人 · 方法 A：影藥樽）
    編號與《操作流程圖》相同。由 2026 年 12 月版原型匯出，匯出日期 2026-12-13。
  
    這是靜態版面：只有 HTML 和 CSS，按鈕和連結不會有反應。
    畫面上的號碼（DEMO-001 至 DEMO-003）、相片、藥單和數字全部是示範資料，並非真實病人資料。
    樣式全部在同一個資料夾的 style.css，50 個畫面共用；這個檔要和 style.css 放在一起才有樣式。
    <html data-style="a"> 可改為 b（專業藍）或 c（毛玻璃），預覽另外兩套風格的配色和版面
    （瓶身示意圖和頂部「風格」字樣仍是經典綠的）；
    data-theme="light" 鎖定淺色，刪去後會跟隨系統的深淺色設定。
  -->
  <title>登入Smart Drop-Check 原型（病人）</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@400;500;700;900&amp;family=Schibsted+Grotesk:wght@500;700;800&amp;family=IBM+Plex+Sans:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
  <link rel="stylesheet" href="style.css">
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
     <button class="hb" data-a="lock">鎖定</button>
    </div>
    <nav aria-label="主要頁面" hidden=""><a href="#assess" data-v="assess" class="">Ambassador 覆核</a><a href="#doctor" data-v="doctor">處方計算器</a><a href="#drugs" data-v="drugs">藥物資料庫</a><a href="#report" data-v="report">醫院專用頁</a></nav>
   </div>
  </header>
  <div class="notice">原型示範：只輸入示範號碼（例如 DEMO-001），不要輸入真實病人資料；相片和截圖不要影到姓名、身份證明文件或人臉。</div>
  <main id="app" class="pt enter">
   <section class="phone-wrap">
    <div class="phone">
     <div class="scr" id="scr" style="--fs:1">
      <div class="p-bar">
       <span class="grow"></span>
       <button class="p-ib" data-a="psay" aria-label="讀出這一頁的說明">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9z" fill="currentColor"></path><path d="M16 8.5a5 5 0 0 1 0 7M18.5 6a8.5 8.5 0 0 1 0 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path></svg>
        <span>讀出</span>
       </button>
       <button class="p-ib" data-a="pfs" aria-label="字體大小：標準，按一下轉">字 標準</button>
      </div>
      <div class="shelf" aria-hidden="true">
       <svg class="art" viewBox="0 0 60 100" role="img" aria-label="眼藥水 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#17a39a" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#17a39a"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#17a39a" stroke-width="1.6"></rect></svg>
       <svg class="art" viewBox="0 0 60 100" role="img" aria-label="眼藥水 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#f0bf2c" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#f0bf2c"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#f0bf2c" stroke-width="1.6"></rect></svg>
       <svg class="art" viewBox="0 0 60 100" role="img" aria-label="眼藥水 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#7a4fb5" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#7a4fb5"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#7a4fb5" stroke-width="1.6"></rect></svg>
       <svg class="art" viewBox="0 0 60 100" role="img" aria-label="眼藥水 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#ef8a22" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#ef8a22"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#ef8a22" stroke-width="1.6"></rect></svg>
       <svg class="art" viewBox="0 0 60 100" role="img" aria-label="眼藥水 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#26437c" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#26437c"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#26437c" stroke-width="1.6"></rect></svg>
       <svg class="art" viewBox="0 0 60 100" role="img" aria-label="眼藥水 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#8fc3e6" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#8fc3e6"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#8fc3e6" stroke-width="1.6"></rect></svg>
      </div>
      <h1 class="p-h">點算家中眼藥水</h1>
      <p class="p-lead">覆診前，先點算家中還有多少支眼藥水：可以影藥樽，也可以用藥單截圖。醫生會按你的存量計算要配多少。</p>
      <form ><label class="p-fld"><span>你的號碼</span><input id="pid" name="pid" placeholder="例如 DEMO-001" autocomplete="off" required="" value="DEMO-001" style=""></label>
    <label class="p-chk">
        <input type="checkbox" name="rem" style="">在這部手機記住我的號碼</label>
       <button class="p-btn">開始</button>
      </form>
      <p class="p-note">號碼印在覆診紙上，也可以問護士。不用輸入姓名。</p><button type="button" class="p-link lgk" data-a="lang" data-notr="" lang="en">
       <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18M12 3c2.8 3 2.8 15 0 18M12 3c-2.8 3-2.8 15 0 18"></path></svg>English</button></div>
    </div>
    <aside class="phone-note">
     <h1>病人手機 App</h1>
     <p class="lead">Program 1：病人見醫生前，先點算家中的眼藥水。結果要由 Ambassador 覆核，然後才印標籤和交給醫生的計算器。</p>
     <ul>
      <li><b>方法 A：影藥樽</b>：把藥樽放在框內影相，AI 認出藥名、容量、到期日、瓶身形狀和瓶蓋顏色，再數支數</li>
      <li><b>方法 B：藥單截圖</b>：系統讀出藥名，配對藥物資料庫，顯示眼藥水相片，病人填家中數量</li>
      <li><b>核對</b>：可改支數和到期日、加漏了的藥；過期和與資料庫不符的會標示</li>
      <li><b>Zero PII</b>：只用號碼；截圖讀完即棄；相片在覆核後刪除</li>
      <li><b>長者易用</b>：三級字體、讀出、步驟提示、記住號碼</li>
      <li><b>沒有 AI 時</b>：病人可以自己揀藥</li>
     </ul>
     <p class="meta">電腦上以 iPhone 18 Pro 的大小顯示，用手機開就是全螢幕。AI 現在用 Claude 示範，會用到試用者的 Claude 用量，第一次會先問；正式版須在醫管局認可的 AI 環境運行。</p>
    </aside>
   </section>
  </main>
<div id="dlg" role="dialog" aria-modal="true" aria-label="對話框"></div>
<div id="toast" role="status" aria-live="polite"></div>
<div id="tour" class=""></div>



</body></html>