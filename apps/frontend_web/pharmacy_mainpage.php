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
     <div class="grp">
      <h3>
       <span class="cap" style="background:#7a4fb5"></span>Brimonidine 0.15%<span class="meta">α2 促效劑 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Alphagan P 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#7a4fb5"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Alphagan P</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Brimonidine 0.15%</text><text x="20" y="86" font-size="8" fill="#4b5b55">5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Alphagan P 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#7a4fb5" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#7a4fb5"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#7a4fb5" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Alphagan P</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.15%</text></svg>
       </div>
       <div><b>Alphagan P</b><div class="meta">5 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="bri-alphaganp">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#26437c"></span>Brimonidine + Timolol 0.2% / 0.5%<span class="meta">複方 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Combigan 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#26437c"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Combigan</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Brimonidine + Timolol 0.2% /</text><text x="20" y="86" font-size="8" fill="#4b5b55">5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Combigan 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#26437c" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#26437c"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#26437c" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Combigan</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.2% / 0.5%</text></svg>
       </div>
       <div><b>Combigan</b><div class="meta">5 mL · 成本暫用 11 元 · 換算表 COMB07</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="britim-combigan">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#ef8a22"></span>Brinzolamide 1%<span class="meta">碳酸酐酶抑制劑 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Azopt 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#ef8a22"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Azopt</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Brinzolamide 1%</text><text x="20" y="86" font-size="8" fill="#4b5b55">5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Azopt 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#ef8a22" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#ef8a22"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#ef8a22" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Azopt</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">1%</text></svg>
       </div>
       <div><b>Azopt</b><div class="meta">5 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="brz-azopt">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#26437c"></span>Brinzolamide + Timolol 1% / 0.5%<span class="meta">複方 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Azarga 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#26437c"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Azarga</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Brinzolamide + Timolol 1% / </text><text x="20" y="86" font-size="8" fill="#4b5b55">5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Azarga 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#26437c" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#26437c"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#26437c" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Azarga</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">1% / 0.5%</text></svg>
       </div>
       <div><b>Azarga</b><div class="meta">5 mL · 成本暫用 11 元 · 換算表 AZAR01</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="brztim-azarga">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#8fc3e6"></span>Carboxymethylcellulose Na <span class="meta">潤滑眼藥水 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Carboxymethylcellulose PF（獨立小支） 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#8fc3e6"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Carboxymethylc</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Carboxymethylcellulose Na </text><text x="20" y="86" font-size="8" fill="#4b5b55">0.4 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Carboxymethylcellulose PF（獨立小支） 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#8fc3e6" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#8fc3e6"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#8fc3e6" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Carboxymeth</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55"></text></svg>
       </div>
       <div><b>Carboxymethylcellulose PF（獨立小支）</b><div class="meta">0.4 mL · 成本暫用 11 元 · 換算表 CARB1F</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="cmc-pf">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#8fc3e6"></span>Carmellose 0.5%<span class="meta">潤滑眼藥水 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Refresh Tears 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#8fc3e6"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Refresh Tears</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Carmellose 0.5%</text><text x="20" y="86" font-size="8" fill="#4b5b55">15 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Refresh Tears 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#8fc3e6" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#8fc3e6"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#8fc3e6" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Refresh Tea</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.5%</text></svg>
       </div>
       <div><b>Refresh Tears</b><div class="meta">15 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="cmc-refresh">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#8fc3e6"></span>Carmellose + Glycerin <span class="meta">潤滑眼藥水 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Optive Advanced 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#8fc3e6"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Optive Advance</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Carmellose + Glycerin </text><text x="20" y="86" font-size="8" fill="#4b5b55">15 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Optive Advanced 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#8fc3e6" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#8fc3e6"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#8fc3e6" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Optive Adva</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55"></text></svg>
       </div>
       <div><b>Optive Advanced</b><div class="meta">15 mL · 成本暫用 11 元 · 換算表 OPTI04</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="cmc-optive">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#c49f76"></span>Chloramphenicol 0.5%<span class="meta">抗生素 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Chloramphenicol（非專利） 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#c49f76"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Chloramphenico</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Chloramphenicol 0.5%</text><text x="20" y="86" font-size="8" fill="#4b5b55">10 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Chloramphenicol（非專利） 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#c49f76" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#c49f76"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#c49f76" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Chloramphen</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.5%</text></svg>
       </div>
       <div><b>Chloramphenicol（非專利）</b><div class="meta">10 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="chl-generic">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#ef8a22"></span>Dorzolamide 2%<span class="meta">碳酸酐酶抑制劑 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Trusopt 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#ef8a22"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Trusopt</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Dorzolamide 2%</text><text x="20" y="86" font-size="8" fill="#4b5b55">5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Trusopt 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#ef8a22" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#ef8a22"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#ef8a22" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Trusopt</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">2%</text></svg>
       </div>
       <div><b>Trusopt</b><div class="meta">5 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="dor-trusopt">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#26437c"></span>Dorzolamide + Timolol 2% / 0.5%<span class="meta">複方 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Cosopt 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#26437c"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Cosopt</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Dorzolamide + Timolol 2% / 0</text><text x="20" y="86" font-size="8" fill="#4b5b55">5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Cosopt 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#26437c" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#26437c"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#26437c" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Cosopt</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">2% / 0.5%</text></svg>
       </div>
       <div><b>Cosopt</b><div class="meta">5 mL · 成本暫用 11 元 · 換算表 COSO01</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="dortim-cosopt">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#8b959b"></span>Ededay <span class="meta">其他 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Ededay 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#8b959b"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Ededay</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Ededay </text><text x="20" y="86" font-size="8" fill="#4b5b55"></text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Ededay 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#8b959b" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#8b959b"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#8b959b" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Ededay</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55"></text></svg>
       </div>
       <div><b>Ededay</b><div class="meta">未填容量 · 成本暫用 11 元 · 換算表 EDED01</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="ededay">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#8fc3e6"></span>Hypromellose <span class="meta">潤滑眼藥水 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Hypromellose（非專利） 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#8fc3e6"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Hypromellose（非</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Hypromellose </text><text x="20" y="86" font-size="8" fill="#4b5b55">10 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Hypromellose（非專利） 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#8fc3e6" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#8fc3e6"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#8fc3e6" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Hypromellos</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55"></text></svg>
       </div>
       <div><b>Hypromellose（非專利）</b><div class="meta">10 mL · 成本暫用 11 元 · 換算表 HYPR01</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="hpmc-generic">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#17a39a"></span>Latanoprost 0.005%<span class="meta">前列腺素類似物 · 2 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Xalatan 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#17a39a"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Xalatan</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Latanoprost 0.005%</text><text x="20" y="86" font-size="8" fill="#4b5b55">2.5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Xalatan 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#17a39a" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#17a39a"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#17a39a" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Xalatan</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.005%</text></svg>
       </div>
       <div><b>Xalatan</b><div class="meta">2.5 mL · 成本暫用 11 元 · 1 個批次 · 換算表 LATA01</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="lat-xalatan">編輯</button>
      </div>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Xalatan（舊包裝） 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#17a39a"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Xalatan（舊包裝）</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Latanoprost 0.005%</text><text x="20" y="86" font-size="8" fill="#4b5b55">2.5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Xalatan（舊包裝） 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#17a39a" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#17a39a"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#17a39a" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Xalatan（舊包裝</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.005%</text></svg>
       </div>
       <div><b>Xalatan（舊包裝）</b> <span class="tag">舊包裝</span><div class="meta">2.5 mL · 成本暫用 11 元 · 換算表 LATA01</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="lat-xalatan-old">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#26437c"></span>Latanoprost + Timolol 0.005% / 0.5%<span class="meta">複方 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Xalacom 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#26437c"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Xalacom</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Latanoprost + Timolol 0.005%</text><text x="20" y="86" font-size="8" fill="#4b5b55">2.5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Xalacom 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#26437c" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#26437c"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#26437c" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Xalacom</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.005% / 0.5%</text></svg>
       </div>
       <div><b>Xalacom</b><div class="meta">2.5 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="lattim-xalacom">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#c49f76"></span>Levofloxacin 0.5%<span class="meta">抗生素 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Cravit 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#c49f76"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Cravit</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Levofloxacin 0.5%</text><text x="20" y="86" font-size="8" fill="#4b5b55">5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Cravit 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#c49f76" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#c49f76"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#c49f76" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Cravit</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.5%</text></svg>
       </div>
       <div><b>Cravit</b><div class="meta">5 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="lev-cravit">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#1d6a3b"></span>Pilocarpine 2%<span class="meta">縮瞳劑 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Isopto Carpine 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#1d6a3b"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Isopto Carpine</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Pilocarpine 2%</text><text x="20" y="86" font-size="8" fill="#4b5b55">15 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Isopto Carpine 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#1d6a3b" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#1d6a3b"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#1d6a3b" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Isopto Carp</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">2%</text></svg>
       </div>
       <div><b>Isopto Carpine</b><div class="meta">15 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="pil-isopto">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#8fc3e6"></span>Polyethylene glycol + Propylene glycol <span class="meta">潤滑眼藥水 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Systane 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#8fc3e6"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Systane</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Polyethylene glycol + Propyl</text><text x="20" y="86" font-size="8" fill="#4b5b55">10 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Systane 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#8fc3e6" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#8fc3e6"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#8fc3e6" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Systane</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55"></text></svg>
       </div>
       <div><b>Systane</b><div class="meta">10 mL · 成本暫用 11 元 · 換算表 SYST01</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="peg-systane">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#e5739a"></span>Prednisolone acetate 1%<span class="meta">類固醇 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Pred Forte 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#e5739a"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Pred Forte</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Prednisolone acetate 1%</text><text x="20" y="86" font-size="8" fill="#4b5b55">5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Pred Forte 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#e5739a" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#e5739a"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#e5739a" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Pred Forte</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">1%</text></svg>
       </div>
       <div><b>Pred Forte</b><div class="meta">5 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="pred-predforte">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#8fc3e6"></span>Sodium hyaluronate <span class="meta">潤滑眼藥水 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Artelac Rebalance 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#8fc3e6"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Artelac Rebala</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Sodium hyaluronate </text><text x="20" y="86" font-size="8" fill="#4b5b55"></text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Artelac Rebalance 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#8fc3e6" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#8fc3e6"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#8fc3e6" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Artelac Reb</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55"></text></svg>
       </div>
       <div><b>Artelac Rebalance</b><div class="meta">未填容量 · 成本暫用 11 元 · 換算表 ARTE06</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="ha-artelac">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#8fc3e6"></span>Sodium hyaluronate 0.1%<span class="meta">潤滑眼藥水 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Hialid 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#8fc3e6"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Hialid</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Sodium hyaluronate 0.1%</text><text x="20" y="86" font-size="8" fill="#4b5b55">5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Hialid 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#8fc3e6" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#8fc3e6"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#8fc3e6" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Hialid</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.1%</text></svg>
       </div>
       <div><b>Hialid</b><div class="meta">5 mL · 成本暫用 11 元</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="ha-hialid">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#f0bf2c"></span>Timolol 0.5%<span class="meta">β 阻斷劑 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Timoptol 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#f0bf2c"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Timoptol</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Timolol 0.5%</text><text x="20" y="86" font-size="8" fill="#4b5b55">5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Timoptol 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#f0bf2c" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#f0bf2c"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#f0bf2c" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Timoptol</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.5%</text></svg>
       </div>
       <div><b>Timoptol</b><div class="meta">5 mL · 成本暫用 11 元 · 換算表 TIMO02</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="tim-timoptol">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#17a39a"></span>Travoprost 0.004%<span class="meta">前列腺素類似物 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Travatan 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#17a39a"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Travatan</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Travoprost 0.004%</text><text x="20" y="86" font-size="8" fill="#4b5b55">2.5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Travatan 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#17a39a" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#17a39a"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#17a39a" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Travatan</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.004%</text></svg>
       </div>
       <div><b>Travatan</b><div class="meta">2.5 mL · 成本暫用 11 元 · 換算表 TRAV03</div>
       </div>
       <button class="btn ghost sm" data-a="editDrug" data-id="tra-travatan">編輯</button>
      </div>
     </div>
     <div class="grp">
      <h3>
       <span class="cap" style="background:#26437c"></span>Travoprost + Timolol 0.004% / 0.5%<span class="meta">複方 · 1 個包裝</span>
      </h3>
      <div class="bc">
       <div class="mini">
        <svg class="art" viewBox="0 0 140 100" role="img" aria-label="Duotrav 藥盒示意圖"><path d="M12 24l14-12h104l-14 12z" fill="#e8eeeb"></path><path d="M116 24l14-12v72l-14 12z" fill="#d2dbd7"></path><rect x="12" y="24" width="104" height="72" fill="#fbfcfc" stroke="#c4cfca"></rect><rect x="12" y="24" width="104" height="13" fill="#26437c"></rect><text x="20" y="57" font-size="12.5" font-weight="800" fill="#13221c">Duotrav</text><text x="20" y="72" font-size="8.4" fill="#4b5b55">Travoprost + Timolol 0.004% </text><text x="20" y="86" font-size="8" fill="#4b5b55">2.5 mL</text></svg>
        <svg class="art" viewBox="0 0 60 100" role="img" aria-label="Duotrav 瓶身示意圖"><path d="M26 3h8l3 9H23z" fill="#26437c" opacity=".6"></path><rect x="17" y="10" width="26" height="20" rx="4" fill="#26437c"></rect><rect x="17" y="24" width="26" height="6" fill="#000" opacity=".12"></rect><rect x="22" y="30" width="16" height="7" fill="#dfe6e3"></rect><rect x="8" y="36" width="44" height="60" rx="12" fill="#f4f7f6" stroke="#c4cfca"></rect><rect x="12" y="50" width="36" height="30" rx="3" fill="#fff" stroke="#26437c" stroke-width="1.6"></rect><text x="30" y="63" text-anchor="middle" font-size="6.6" font-weight="700" fill="#14231d">Duotrav</text><text x="30" y="73" text-anchor="middle" font-size="5.6" fill="#4b5b55">0.004% / 0.5%</text></svg>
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