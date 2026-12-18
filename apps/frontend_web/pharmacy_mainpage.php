<html lang="zh-Hant" data-style="a" data-theme="light"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--
    Smart Drop-Check 原型（眼藥水存量評估）· 靜態畫面
    畫面 44：藥物資料庫（藥劑部 · 藥物資料庫及換算表）
    編號與《操作流程圖》相同。由 2026 年 12 月版原型匯出，匯出日期 2026-12-13。
  
    這是靜態版面：只有 HTML 和 CSS，按鈕和連結不會有反應。
    畫面上的號碼（DEMO-001 至 DEMO-003）、相片、藥單和數字全部是示範資料，並非真實病人資料。
    樣式全部在同一個資料夾的 style.css，50 個畫面共用；這個檔要和 style.css 放在一起才有樣式。
    <html data-style="a"> 可改為 b（專業藍）或 c（毛玻璃），預覽另外兩套風格的配色和版面
    （瓶身示意圖和頂部「風格」字樣仍是經典綠的）；
    data-theme="light" 鎖定淺色，刪去後會跟隨系統的深淺色設定。
  -->
  <title>畫面 44：藥物資料庫｜Smart Drop-Check 原型（藥劑部）</title>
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
     <a class="hb" href="#home">入口</a>
     <button class="hb" data-a="lock">鎖定</button>
    </div>
    <nav aria-label="主要頁面">
     <a href="#assess" data-v="assess" class="">Ambassador 覆核</a>
     <a href="#doctor" data-v="doctor" class="">處方計算器</a>
     <a href="#drugs" data-v="drugs" class="on" aria-current="page">藥物資料庫</a>
     <a href="#report" data-v="report">醫院專用頁</a>
    </nav>
   </div>
  </header>
  <div class="notice">原型示範：只輸入示範號碼（例如 DEMO-001），不要輸入真實病人資料；相片和截圖不要影到姓名、身份證明文件或人臉。</div>
  <main id="app" class=" enter">
   <h1>藥物資料庫</h1>
   <p class="lead">以 generic name 為主，下面掛不同牌子或包裝。藥物轉樣時新增一個包裝並把舊的標為「舊包裝」，病人手上的舊藥都認得。下面的換算表供處方數量計算器使用。</p>
   <div class="row wrap tools">
    <input id="dq" class="grow" type="search" placeholder="搜尋藥名" value="" data-b="dq" aria-label="搜尋藥名" style="flex-basis: 220px;">
    <button class="btn" data-a="newDrug">新增藥物</button>
    <label class="btn ghost file">匯入 Excel／CSV<input type="file" accept=".xlsx,.csv,text/csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" data-c="csv" hidden="" style="">
    </label>
    <button class="btn ghost" data-a="csvTpl">下載 CSV</button>
   </div>
   <div class="chips">
    <button class="chip on" data-a="dcat" data-k="all">全部</button>
    <button class="chip " data-a="dcat" data-k="gl">青光眼</button>
    <button class="chip " data-a="dcat" data-k="lub">潤滑</button>
    <button class="chip " data-a="dcat" data-k="oth">其他</button>
   </div>
   <div id="dlist">
    <div class="groups">
     <div class="grp">
      <h3>
       <span class="cap" style="background:#17a39a"></span>Bimatoprost 0.01%<span class="meta">前列腺素類似物 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Lumigan 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#17a39a"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Lumigan</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Bimatoprost 0.01%</text><text x="20" y="86" font-size="8" fill="#4b5b55">3 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Lumigan 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#17a39a" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#17a39a"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#17a39a" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Lumigan</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.01%</text></svg>
       </div>
       <div><b>Lumigan</b><div class="meta">3 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="bim-lumigan">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#26437c"></span>Bimatoprost + Timolol 0.03% / 0.5%<span class="meta">複方 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Ganfort 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#26437c"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Ganfort</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Bimatoprost + Timolol 0.03% </text><text x="20" y="86" font-size="8" fill="#4b5b55"></text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Ganfort 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#26437c" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#26437c"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#26437c" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Ganfort</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.03% / 0.5%</text></svg>
       </div>
       <div><b>Ganfort</b><div class="meta">未填容量 · 成本暫用 11 元 · 換算表 GANF01</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="bimtim-ganfort">編輯</button>
      </div>
     </div>
     
       <div><b>Duotrav</b><div class="meta">2.5 mL · 成本暫用 11 元 · 換算表 DUOT01</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="tratim-duotrav">編輯</button>
      </div>
     </div>
    </div>
   </div>
   <p class="meta">病人每支收費 20 元。醫院成本價未有資料時暫用 11 元估算（會議數字），可直接匯入藥劑部的 Excel（.xlsx）或 CSV 更新，第一行欄名用 generic、strength、brand、volume、category、cost。相片未上載前顯示示意圖，瓶蓋顏色按藥物類別。</p>
   <div class="card" id="conv">
    <div class="row wrap" style="justify-content:space-between;align-items:center">
     <h2>換算表</h2>
     <div class="row wrap">
      <label class="btn ghost sm file">匯入換算表<input type="file" accept=".xlsx,.csv,text/csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" data-c="cvimp" hidden="" style="">
      </label>
      <button class="btn ghost sm" data-a="cvNew">新增一行</button>
      <button class="btn ghost sm" data-a="cvCsv">下載換算表</button>
     </div>
    </div>
    <p class="hint">處方數量計算器按這個表計算：每支滴數來自 Qty Conversion Table，每支日數來自 Duration Conversion Table。現時內置醫院文件的 14 項樣本。收到完整的 Eye drops conversion Excel 後可以直接匯入，按 Item code 更新。</p>
    <div class="scroll">
     <table class="stack cvt">
      <thead>
       <tr>
        <th>Item code</th>
        <th>藥物</th>
        <th class="n">每支滴數</th>
        <th class="n">每支日數</th>
        <th>特別計法</th>
        <th>已連結的藥物</th>
        <th></th>
       </tr>
      </thead>
      <tbody>
       <tr>
        <td data-l="Item code"><b>ARTE06</b></td>
        <td data-l="藥物">Artelac Rebalance</td>
        <td class="n" data-l="每支滴數"><span class="tag">未有</span></td>
        <td class="n" data-l="每支日數">56</td>
        <td data-l="特別計法">—</td>
        <td data-l="已連結的藥物">Artelac Rebalance</td>
        <td data-l=""><button class="btn ghost sm" data-a="cvEdit" data-id="ARTE06">編輯</button></td>
       </tr>
      </tbody>
     </table>
    </div>
   </div>
  </main>
<div id="dlg" role="dialog" aria-modal="true" aria-label="對話框" class=""></div>
<div id="toast" role="status" aria-live="polite" class=""></div>
<div id="tour" class=""></div>



</body></html>