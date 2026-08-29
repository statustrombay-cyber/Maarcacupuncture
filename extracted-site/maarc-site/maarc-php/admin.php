<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<title>MAARC Control Room</title>
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#0d0b08">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="MAARC Admin">
<link rel="apple-touch-icon" href="icons/icon-192.png">
<style>
  :root{
    --bg:#0d0b08; --bg2:#141009; --card:#191409; --card2:#201a0e;
    --gold:#c9a24b; --gold2:#e6cf8f; --ivory:#f3ead4; --muted:#a99c81;
    --line:rgba(201,162,75,.22); --red:#c0502f; --green:#8fae5f;
    --blue:#5d8fb5; --radius:14px;
  }
  *{box-sizing:border-box; -webkit-tap-highlight-color:transparent;}
  html,body{margin:0; padding:0; background:var(--bg); color:var(--ivory);
    font-family:'Jost','Segoe UI',system-ui,sans-serif; font-size:15px;
    overflow-x:hidden; max-width:100%;}
  body{min-height:100vh;}
  h1,h2,h3,h4,p,span,div{overflow-wrap:break-word; word-break:break-word;}
  .panel{min-width:0;}
  ::-webkit-scrollbar{width:8px;height:8px} ::-webkit-scrollbar-thumb{background:var(--gold);border-radius:4px}
  h1,h2,h3,h4{font-family:Georgia,'Times New Roman',serif; font-weight:600; margin:0 0 6px;}
  .serif{font-family:Georgia,'Times New Roman',serif;}
  .gold{color:var(--gold);} .muted{color:var(--muted);} .green{color:var(--green);} .red{color:var(--red);} .blue{color:var(--blue);}
  button{font-family:inherit; cursor:pointer; border:none; border-radius:10px; background:var(--card2);
    color:var(--ivory); padding:10px 14px; font-size:14px; border:1px solid var(--line); transition:.2s;}
  button:hover{border-color:var(--gold);} button:disabled{opacity:.5;cursor:not-allowed;}
  .btn-gold{background:linear-gradient(135deg,var(--gold2),var(--gold)); color:#141009; font-weight:600; border:none;}
  .btn-gold:hover{filter:brightness(1.08);}
  .btn-green{background:rgba(143,174,95,.15); border-color:rgba(143,174,95,.5); color:var(--green);}
  .btn-red{background:rgba(192,80,47,.15); border-color:rgba(192,80,47,.5); color:var(--red);}
  .btn-blue{background:rgba(93,143,181,.15); border-color:rgba(93,143,181,.5); color:var(--blue);}
  .btn-ghost{background:transparent;}
  input,select,textarea{width:100%; background:var(--bg); color:var(--ivory); border:1px solid var(--line);
    border-radius:10px; padding:11px 12px; font-size:15px; font-family:inherit; margin:4px 0 12px;}
  input:focus,select:focus,textarea:focus{outline:none; border-color:var(--gold);}
  label{display:block; font-size:12px; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); margin-top:6px;}
  .row{display:flex; gap:10px;} .row>*{flex:1;}
  .trow{display:grid;grid-template-columns:110px 1fr 1fr auto;gap:8px;align-items:end;margin-bottom:5px;}
  .trow input, .trow select{min-width:0;}
  .trow .tclosed{white-space:nowrap;line-height:34px;}
  @media(max-width:560px){
    .trow{grid-template-columns:1fr auto;align-items:center;gap:8px 10px;}
    .trow .tday{grid-column:1/2;grid-row:1;}
    .trow .tclosed{grid-column:2/3;grid-row:1;justify-self:end;min-width:0;overflow:hidden;text-overflow:ellipsis;line-height:34px;}
    .trow input[type=time]{width:100%;}
    .trow input[type=time]:nth-of-type(1){grid-column:1/2;grid-row:2;}
    .trow input[type=time]:nth-of-type(2){grid-column:2/3;grid-row:2;}
  }
  a{color:var(--gold2);}

  #loginView{min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;
    background:radial-gradient(1200px 600px at 50% -10%, rgba(201,162,75,.12), transparent 60%), var(--bg);}
  .login-card{width:100%; max-width:380px; text-align:center; padding:34px 26px; background:var(--card);
    border:1px solid var(--line); border-radius:18px; box-shadow:0 30px 80px rgba(0,0,0,.5);}
  .login-card img{width:84px; height:84px;}
  .login-card h1{font-size:22px; margin-top:14px;}
  .login-card p{color:var(--muted); font-size:13px; margin:4px 0 18px;}
  .err{color:var(--red); font-size:13px; min-height:18px; margin-bottom:6px;}

  #appView{display:none;}
  header{position:sticky; top:0; z-index:50; background:rgba(13,11,8,.92); backdrop-filter:blur(8px);
    border-bottom:1px solid var(--line); padding:8px 12px; display:flex; align-items:center; gap:8px;}
  header .t{min-width:0;}
  @media(max-width:560px){
    header img{width:34px;height:34px;}
    header h2{font-size:14px;}
    header .s{display:none;}
    #logoutBtn{padding:7px 10px;font-size:12px;}
    #notifBtn{padding:7px 10px;font-size:12px;}
  }
  header img{width:40px; height:40px; border-radius:50%;}
  header .t{flex:1; min-width:0;}
  header h2{font-size:16px; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;}
  header .s{font-size:11px; color:var(--muted);}
  .status-pill{font-size:12px; padding:4px 10px; border-radius:20px; border:1px solid var(--line); white-space:nowrap;}
  .pill-open{color:var(--green); border-color:rgba(143,174,95,.5);}
  .pill-closed{color:var(--red); border-color:rgba(192,80,47,.5);}

  .tabbar{position:sticky; top:var(--head-h,61px); z-index:40; display:flex; overflow-x:auto; background:rgba(13,11,8,.95);
    border-bottom:1px solid var(--line); scrollbar-width:none;}
  .tabbar::-webkit-scrollbar{display:none;}
  .tabbar button{flex:0 0 auto; min-width:92px; background:none; border:none; border-bottom:3px solid transparent;
    border-radius:0; color:var(--muted); padding:13px 12px; font-size:13px; white-space:nowrap; position:relative;}
  .tabbar button.on{color:var(--gold2); border-bottom-color:var(--gold);}
  .tabbar button.on::after{content:'';position:absolute;left:0;right:0;bottom:-3px;height:3px;background:linear-gradient(90deg,var(--gold),var(--gold2),var(--gold));border-radius:3px;}

  main{padding:16px 14px 110px; max-width:960px; margin:0 auto;}
  .cards{display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:10px; margin-bottom:18px;}
  .stat-card{background:var(--card); border:1px solid var(--line); border-radius:var(--radius); padding:14px;}
  .stat-card b{display:block; font-size:24px; font-family:Georgia,serif; color:var(--gold2);}
  .stat-card span{font-size:12px; color:var(--muted);}

  .panel{background:var(--card); border:1px solid var(--line); border-radius:var(--radius); padding:16px; margin-bottom:16px;}
  .panel h3{font-size:16px; display:flex; align-items:center; gap:8px; flex-wrap:wrap;}
  .panel h3 .cnt{font-size:12px; color:var(--gold); border:1px solid var(--line); padding:2px 8px; border-radius:12px;}

  .toolbar{display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px;}
  .toolbar input{flex:1; min-width:160px; margin:0;}
  .toolbar select{width:auto; margin:0;}

  table{width:100%; border-collapse:collapse; font-size:13px;}
  th{text-align:left; color:var(--gold); font-weight:600; letter-spacing:.05em; font-size:11px; text-transform:uppercase;
    padding:8px 6px; border-bottom:1px solid var(--line); white-space:nowrap;}
  td{padding:10px 6px; border-bottom:1px solid rgba(201,162,75,.1); vertical-align:top;}
  tr:hover td{background:rgba(201,162,75,.05);}
  .tbl-wrap{overflow-x:auto;}
  .chip{display:inline-block; font-size:11px; padding:3px 10px; border-radius:14px; border:1px solid var(--line); white-space:nowrap;}
  .chip.new{color:var(--gold2); border-color:rgba(201,162,75,.5);}
  .chip.progress{color:var(--blue); border-color:rgba(93,143,181,.5);}
  .chip.done{color:var(--green); border-color:rgba(143,174,95,.5);}
  .chip.cancel{color:var(--red); border-color:rgba(192,80,47,.5);}
  .mini-btn{font-size:11px; padding:5px 9px; border-radius:8px; margin:2px 2px 0 0; display:inline-block;}
  .actions{display:flex;flex-wrap:wrap;gap:6px;align-items:center;}
  .actions .mini-btn{margin:0;}
  .mini-btn{white-space:nowrap;display:inline-flex;align-items:center;justify-content:center;}
  @media(max-width:560px){
    .actions .mini-btn{font-size:11px;padding:6px 10px;flex:1 1 auto;}
    .actions{gap:6px;}
  }

  .item{border:1px solid var(--line); border-radius:12px; padding:12px; margin-bottom:10px; background:var(--card);}
  .item h4{margin:0 0 4px; font-size:15px;}
  .item .sub{font-size:12px; color:var(--muted); margin-bottom:8px;}
  .kv{display:grid; grid-template-columns:1fr 1fr; gap:4px 10px; font-size:13px; margin:8px 0;}
  .kv b{color:var(--gold2); font-weight:500;}

  .progressbar{height:6px; background:var(--bg2); border-radius:3px; overflow:hidden; margin:6px 0;}
  .progressbar i{display:block; height:100%; background:linear-gradient(90deg,var(--gold),var(--gold2));}

  .modal{position:fixed; inset:0; z-index:100; display:none; align-items:flex-end; justify-content:center; background:rgba(0,0,0,.7);}
  .modal.open{display:flex;}
  .modal-card{position:relative; background:var(--bg2); border:1px solid var(--gold); border-top-left-radius:18px; border-top-right-radius:18px;
    width:100%; max-width:640px; max-height:92vh; overflow-y:auto; padding:20px 18px 24px;}
  @media(min-width:700px){ .modal{align-items:center;} .modal-card{border-radius:18px;} }
  .modal-card h3{font-size:18px; border-bottom:1px solid var(--line); padding-bottom:10px; margin-bottom:12px;}
  .modal-close{position:absolute; top:14px; right:14px; background:none; border:none; font-size:22px; color:var(--muted);}

  #toast{position:fixed; left:50%; bottom:88px; transform:translateX(-50%) translateY(20px); z-index:200;
    background:#2a2312; border:1px solid var(--gold); color:var(--ivory); padding:10px 18px; border-radius:12px;
    font-size:13px; opacity:0; pointer-events:none; transition:.3s; max-width:92%; text-align:center;}
  #toast.show{opacity:1; transform:translateX(-50%) translateY(0);}

  .flex{display:flex; gap:8px; align-items:center; flex-wrap:wrap;}
  .spacer{flex:1;}
  .bar-chart{display:flex; align-items:flex-end; gap:4px; height:90px; margin-top:10px;}
  .bar-chart .bar{flex:1; background:linear-gradient(180deg,var(--gold2),var(--gold)); border-radius:3px 3px 0 0; min-width:6px; position:relative;}
  .bar-chart .bar small{position:absolute; bottom:-18px; left:50%; transform:translateX(-50%); font-size:9px; color:var(--muted); white-space:nowrap;}
  .empty{color:var(--muted); text-align:center; padding:26px 10px; font-size:13px; border:1px dashed var(--line); border-radius:12px;}
  .tagline-note{font-size:11px; color:var(--muted);}
  .sec-tip{background:rgba(201,162,75,.08); border-left:3px solid var(--gold); padding:8px 12px; border-radius:0 8px 8px 0; font-size:12px; color:var(--muted); margin:8px 0 14px;}
  .grid2{display:grid; grid-template-columns:1fr 1fr; gap:10px;} @media(max-width:560px){.grid2{grid-template-columns:1fr;}}
  .thumb{width:74px; height:56px; object-fit:cover; border-radius:8px; border:1px solid var(--line);}
</style>
</head>
<body>

<!-- ============ LOGIN ============ -->
<div id="loginView">
  <div class="login-card">
    <img src="data:image/png;base64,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" alt="MAARC">
    <h1>MAARC <span class="gold">Control Room</span></h1>
    <p class="serif">Mumbai Alternative Acupuncture Research Center<br>Admin Dashboard</p>
    <div style="background:rgba(192,80,47,.12); border:1px solid rgba(192,80,47,.45); color:#e2b8a8; font-size:12px; padding:9px 12px; border-radius:10px; margin-bottom:14px; line-height:1.5;">
      ⚠ <b>Authorized access only.</b> This dashboard is for the clinic staff of MAARC. Unauthorized access is prohibited.
    </div>
    <label>Username</label>
    <input id="loginUser" value="admin" autocomplete="username">
    <label>Password</label>
    <input type="password" id="loginPw" placeholder="Enter dashboard password" autocomplete="current-password">
    <div class="err" id="loginErr"></div>
    <button class="btn-gold" id="loginBtn" style="width:100%; padding:13px;">Log In</button>
    <p style="margin-top:16px;">Default username <b class="gold">admin</b> · password <b class="gold">maarc2026</b> — change both anytime in <b>Settings</b>.</p>
  </div>
</div>


<!-- ============ APP ============ -->
<div id="appView">
  <header>
    <img src="data:image/png;base64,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" alt="MAARC">
    <div class="t">
      <h2>MAARC Control Room</h2>
      <div class="s" id="headSub">loading…</div>
    </div>
    <button class="btn-ghost" id="notifBtn" title="Turn on appointment notifications on this phone">🔔 Notifications</button>
    <button class="btn-ghost" id="logoutBtn" title="Log out">Logout</button>
  </header>

  <nav class="tabbar" id="tabbar">
    <button data-tab="home" class="on">Home</button>
    <button data-tab="appts">Appointments <span id="apptBadge" style="display:none;background:var(--red);color:#fff;border-radius:12px;padding:1px 7px;font-size:11px;margin-left:4px;"></span></button>
    <button data-tab="patients">Patients</button>
    <button data-tab="payments">Payments</button>
    <button data-tab="reports">Reports</button>
    <button data-tab="content">Content</button>
    <button data-tab="settings">Settings</button>
  </nav>

  <main id="main"></main>
</div>

<div class="modal" id="modal"><div class="modal-card" id="modalCard"></div></div>
<div id="toast"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
'use strict';
/* ================= config & state ================= */
var LOGO = 'data:image/png;base64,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';

/* Subset font with the Indian Rupee symbol (₹) for PDF amounts */
var RUPEE_FONT = 'AAEAAAASAQAABAAgR0RFRgS2BKAAAH+wAAAARkdQT1PpsePOAAB/+AAACD5HU1VCmQio3gAAiDgAAAXET1MvMnS1AwEAAAGoAAAAYGNtYXAjKCCOAAAGIAAAAExjdnQgK6gHnQAACXQAAABUZnBnbXf4YKsAAAZsAAABvGdhc3AACAATAAB/pAAAAAxnbHlm80ADvgAAC2gAAHMcaGRteP79+sgAAAVEAAAA3GhlYWQSi7IgAAABLAAAADZoaGVhECwHUAAAAWQAAAAkaG10eGiQUCUAAAIIAAADPGxvY2F0Y5HuAAAJyAAAAaBtYXhwAugCnwAAAYgAAAAgbmFtZREfKJUAAH6EAAABAHBvc3T/bQBkAAB/hAAAACBwcmVwomb6yQAACCgAAAFJAAEAAAACAADwDxL0Xw889QAZCAAAAAAAxPARLgAAAADmplcu/7/+KggIBpwAAAAJAAIAAAAAAAAAAQAACGL91QAACK7/v//9CAgAAQAAAAAAAAAAAAAAAAAAAM8AAQAAAM8ATQAFACwAAwABAAAAAAAOAAACAAIkAAIAAQADBIYBkAAFAAAFmgUzAAABHwWaBTMAAAPRAGYCAAAAAgAAAAAAAAAAAIAAAAMAAAACAAAAAAAAAABHT09HAEAAICC5CGL91QAACGICKwAAAAEAAAAABDoFsAAgACAAAwOMAGQB+wAAAg8AoAKPAIgE7QB3BH4AbgXcAGkE+QBlAWUAZwK8AIUCyAAmA3IAHASJAE4BkgAdAjUAJQIbAJADTAASBH4AcwR+AKoEfgBdBH4AXgR+ADUEfgCaBH4AhAR+AE0EfgBwBH4AZAHwAIYBsQApBBEASARkAJgELgCGA8cASwcvAGoFOAAcBPsAqQU1AHcFPwCpBIwAqQRsAKkFcwB6BbQAqQItALcEagA1BQQAqQROAKkG/ACpBbQAqQWAAHYFDACpBYAAbQTtAKgEvwBQBMYAMQUwAIwFFwAcBxkAPQUEADkEzgAPBMoAVgIfAJIDSAAoAh8ACQNYAEADnAAEAnkAOQRaAG0EfQCMBDAAXASDAF8EPQBdAscAPAR9AGAEaACMAfEAjQHp/78EDgCNAfEAnAcDAIsEagCMBJAAWwR9AIwEjABfArUAjAQgAF8CnQAJBGkAiAPgACEGAwArA/cAKQPJABYD9wBYArUAQAHzAK8CtQATBXEAgwLvAEIC7wA+AhYAkwLvAHoFQACiBj8AkAOjADsEIgAqBJIAqATzADwEbgAfBIsAPAbUADwG1AA8BpsAXwLvAEIC7wB6Au8AUAQPAFUEDwBgBA8AQgQOAHIEDwCABA8AMAQPAE4EDwBOBA8AmAQPAGMEIwBHBCsADQRUACYGFQAxBGcAFAR8AHQEJgAoBCAAQwRKAIoEuwBZBFwAigS7AGAE4wCKBgIAigO0AIoEVACKA88AKwHoAJcE4wCKBKwAYwPLAIoEIABDAu8APgLvADYC7wBbAu8AVgLvADoC7wBPAu8ASQPmAIoEOgAeBUwAsQUkALIEEwCSBT0AsgQPAJIEgACKBHwAYARQAIoEhQATAu8AUALvADYC7wBbAu8AVgLvADoC7wBPAu8ASQWBAH4FrgB+BZMAsgXgAH4F4wB+A9UAoASCAIMEWAAPBM8APgRrAGUELgBKBLkAggW0AKkFtACpBXIAdAWQAHYIrgCpBQAAeAQgADsEfQCMBDIAXASTAFsEjABbBJ4AWgSNAIwEnABbBD0AXQR9AGADeQBXBNYAZwR+AF0EfgBeBH4ANQR+AJoEkgBkBKYAhwAAAAEAAADUCQoEAgIDBgUHBgIDAwQFAgICBAUFBQUFBQUFBQUCAgUFBQQIBgYGBgUFBgYCBQYFCAYGBgYGBQUGBggGBQUCBAIEBAMFBQUFBQMFBQICBQIIBQUFBQMFAwUEBwQEBAMCAwYDAwIDBgcEBQUGBQUICAcDAwMFBQUFBQUFBQUFBQUFBwUFBQUFBQUFBgcEBQQCBgUEBQMDAwMDAwMEBQYGBQYFBQUFBQMDAwMDAwMGBgYHBwQFBQUFBQUGBgYGCgYFBQUFBQUFBQUFBAUFBQUFBQUAAAAAAAACAAAAAwAAABQAAwABAAAAFAAEADgAAAAKAAgAAgACAH4AtyAUILn//wAAACAAtyATILn////h/6vgUd+uAAEAAAAAAAAAAAAAsAAsS7AJUFixAQGOWbgB/4WwhB2xCQNfXi2wASwgIEVpRLABYC2wAiywASohLbADLCBGsAMlRlJYI1kgiiCKSWSKIEYgaGFksAQlRiBoYWRSWCNlilkvILAAU1hpILAAVFghsEBZG2kgsABUWCGwQGVZWTotsAQsIEawBCVGUlgjilkgRiBqYWSwBCVGIGphZFJYI4pZL/0tsAUsSyCwAyZQWFFYsIBEG7BARFkbISEgRbDAUFiwwEQbIVlZLbAGLCAgRWlEsAFgICBFfWkYRLABYC2wByywBiotsAgsSyCwAyZTWLBAG7AAWYqKILADJlNYIyGwgIqKG4ojWSCwAyZTWCMhsMCKihuKI1kgsAMmU1gjIbgBAIqKG4ojWSCwAyZTWCMhuAFAioobiiNZILADJlNYsAMlRbgBgFBYIyG4AYAjIRuwAyVFIyEjIVkbIVlELbAJLEtTWEVEGyEhWS2wCiywKEUtsAsssClFLbAMLLEnAYggilNYuUAABABjuAgAiFRYuQAoA+hwWRuwI1NYsCCIuBAAVFi5ACgD6HBZWVktsA0ssECIuCAAWlixKQBEG7kAKQPoRFktsAwrsAArALIBEAIrAbIRAQIrAbcROjAlGxAACCsAtwFIOy4hFAAIK7cCWEg4KBQACCu3A1JDNCUWAAgrtwReTTwrGQAIK7cFNiwiGQ8ACCu3BnFdRjIbAAgrtweRd1w6IwAIK7cIfmdQORoACCu3CVRFNiYUAAgrtwp2YEs2HQAIK7cLg2ROOiMACCu3DNmyimM8AAgrtw0UEAwJBgAIK7cOPDInHBEACCu3D0A0KR0UAAgrtxBQQS4hFAAIKwCyEgsHK7AAIEV9aRhEsj8aAXOyXxoBc7J/GgFzsi8aAXSyTxoBdLJvGgF0so8aAXSyrxoBdLL/GgF0sh8aAXWyPxoBdbJfGgF1sn8aAXWyDx4Bc7J/HgFzsu8eAXOyHx4BdLJfHgF0so8eAXSyzx4BdLL/HgF0sj8eAXWybx4BdbIvIAFzsm8gAXMAAAAAKgCdAIAAigB4ANQAZABOAFoAhwBgAFYANAI8ALwAsgCOAMQAAAAU/mAAFAKbACADIQALBDoAFASNABAFsAAUBhgAFQGmABEGwAAOBtkABgAAAAAAAAAAAAAAMwBYANkBTQHfAnMCigK0At4DEQM3A1YDbQOPA6YD9AQiBHIE6QUtBY8F8AYdBpIG+gcPByQHQwdrB4oH6QiOCNQJNAmJCc8KEQpICrULAAsbC04LowvHDBUMUQynDPMNWQ22DiIOTQ6PDr8PFA9pD5kP0g/3EA4QNBBbEHYQlhEQEW8RwxIiEosS3hNZE58T2BQlFHwUlxUDFU4VnRYCFmQWohcOF2EXqBfYGCYYbRizGOwZLRlEGYQZzBodGpkauRrrGvUa/xsSG3YbkhueHAccWhznHVYeIx5zHp8e6R9HH74f7yBWILohASF/IdMiBSJTIowivCMFI10jjSPLI/YkXSS2JRUlYCW0Je0mPiZiJqUm2yb2JzcnlyfPKEMosyj2KVMprSnaKlcqtir7K6YsCixaLKAs4S0jLWstwC4nLmcuey6PLqEutS7HLt4u8i9OL8AwDTBtMNYxATFVMacx6zJCMmkyzDMZM2Uz5TRNNMA1DzU8NZ018DZRNsw3Fjd8N944Qji7OMM5XjlmOW45djl+OYY5jgACAKD/9QF7BbAAAwAMADAAsABFWLACLxuxAh4+WbAARViwCy8bsQsSPlmxBgWwCitYIdgb9FmyAQYCERI5MDEBIwMzAzQ2MhYUBiImAVunDcLJN2w4OGw3AZsEFfqtLT09Wjs7AAACAIgEEgIjBgAABAAJABkAsAMvsgIKAxESObACL7AH0LADELAI0DAxAQMjEzMFAyMTMwEVHm8BjAEOHm8BjAV4/poB7oj+mgHuAAIAdwAABNMFsAAbAB8AkQCwAEVYsAwvG7EMHj5ZsABFWLAQLxuxEB4+WbAARViwAi8bsQISPlmwAEVYsBovG7EaEj5Zsh0MAhESOXywHS8YsQADsAorWCHYG/RZsATQsB0QsAbQsB0QsAvQsAsvsQgDsAorWCHYG/RZsAsQsA7QsAsQsBLQsAgQsBTQsB0QsBbQsAAQsBjQsAgQsB7QMDEBIQMjEyM1IRMhNSETMwMhEzMDMxUjAzMVIwMjAyETIQL9/vhQj1DvAQlF/v4BHVKPUgEIUpBSzOdF4ftQkJ4BCEX++AGa/mYBmokBYosBoP5gAaD+YIv+non+ZgIjAWIAAAEAbv8wBBEGnAArAGkAsABFWLAJLxuxCR4+WbAARViwIi8bsSISPlmyAiIJERI5sAkQsAzQsAkQsBDQsAkQsRMBsAorWCHYG/RZsAIQsRkBsAorWCHYG/RZsCIQsB/QsCIQsCbQsCIQsSkBsAorWCHYG/RZMDEBNCYnJiY1NDY3NTMVFhYVIzQmIyIGFRQWBBYWFRQGBxUjNSYmNTMUFjMyNgNYgZnVw7+nlai7uIZyd36FATGrUcu3lLrTuZKGg5YBd1x+M0HRoaTSFNvcF+zNjaZ7bmZ5Y3eeaqnOE7+/EefGi5Z+AAAFAGn/6wWDBcUADQAaACYANAA4AHwAsABFWLADLxuxAx4+WbAARViwIy8bsSMSPlmwAxCwCtCwCi+xEQSwCitYIdgb9FmwAxCxGASwCitYIdgb9FmwIxCwHdCwHS+wIxCxKgSwCitYIdgb9FmwHRCxMQSwCitYIdgb9FmyNSMDERI5sDUvsjcDIxESObA3LzAxEzQ2MzIWFRUUBiMiJjUXFBYzMjY1NTQmIgYVATQ2IBYVFRQGICY1FxQWMzI2NTU0JiMiBhUFJwEXaaeDhaWngYKqilhKR1dWlFYCO6cBBqin/vyqilhKSFZXSUdZ/gdpAsdpBJiDqquIR4Snp4sHTmViVUlOZmZS/NGDqaiLR4Opp4sGT2VjVUpPZGNU80IEckIAAwBl/+wE8wXEAB4AJwAzAIcAsABFWLAJLxuxCR4+WbAARViwHC8bsRwSPlmwAEVYsBgvG7EYEj5ZsiIcCRESObIqCRwREjmyAyIqERI5shAqIhESObIRCRwREjmyExwJERI5shkcCRESObIWERkREjmwHBCxHwGwCitYIdgb9FmyIR8RERI5sAkQsTEBsAorWCHYG/RZMDETNDY3JiY1NDYzMhYVFAYHBwE2NTMUBxcjJwYGIyIkBTI3AQcGFRQWAxQXNzY2NTQmIyIGZXWlYULEqJbEWW9rAUREp3vQ3mFKx2fV/v4B15N6/p0hp5kidnZEMmRMUmABh2mwdXaQR6a8r4VYlVJP/n2Cn/+o+XNCReJLcAGpGHuCdo4D5WCQUzBXPkNZbwABAGcEIQD9BgAABAAQALADL7ICBQMREjmwAi8wMRMDIxMz/RWBAZUFkf6QAd8AAQCF/ioClQZrABEACQCwDi+wBC8wMRM0EhI3FwYCAwcQExYXByYnAoV58IEmkrsJAY1VdSaFeewCT+IBoAFURnpw/jT+41X+fv7kqmBxSq4BVAAAAQAm/ioCNwZrABEACQCwDi+wBC8wMQEUAgIHJzYSEzU0AgInNxYSEgI3dfGEJ5q7AlidYieE73cCRd/+Z/6mSXF2AfEBLyDSAWkBHlBxSf6q/mQAAQAcAmEDVQWwAA4AIACwAEVYsAQvG7EEHj5ZsADQGbAALxiwCdAZsAkvGDAxASU3BQMzAyUXBRMHAwMnAUr+0i4BLgmZCgEpLv7Nxny6tH0D11qXcAFY/qNumFv+8V4BIP7nWwAAAQBOAJIENAS2AAsAGwCwCS+wANCwCRCxBgGwCitYIdgb9FmwA9AwMQEhFSERIxEhNSERMwKeAZb+arr+agGWugMNr/40AcyvAakAAAEAHf7eATQA2wAIABgAsAkvsQQFsAorWCHYG/RZsADQsAAvMDETJzY3NTMVFAaGaV4EtWP+3kiDi6eRZcoAAQAlAh8CDQK2AAMAEgCwAi+xAQGwCitYIdgb9FkwMQEhNSECDf4YAegCH5cAAAEAkP/1AXYA0QAJABwAsABFWLAHLxuxBxI+WbECBbAKK1gh2Bv0WTAxNzQ2MhYVFAYiJpA5cjs7cjlhMEBAMC4+PgAAAQAS/4MDEAWwAAMAEwCwAC+wAEVYsAIvG7ECHj5ZMDEXIwEzsZ8CYJ59Bi0AAAIAc//sBAoFxAANABsAOwCwAEVYsAovG7EKHj5ZsABFWLADLxuxAxI+WbAKELERAbAKK1gh2Bv0WbADELEYAbAKK1gh2Bv0WTAxARACIyICAzUQEjMyEhMnNCYjIgYHERQWMzI2NwQK3uzp4ATe7eveA7mEj46CAomLiYUDAm3+u/7EATUBM/cBQQE4/tP+xg3r19be/tjs4dTkAAEAqgAAAtkFtwAGADoAsABFWLAFLxuxBR4+WbAARViwAC8bsQASPlmyBAAFERI5sAQvsQMBsAorWCHYG/RZsgIDBRESOTAxISMRBTUlMwLZuv6LAhIdBNGJqMcAAQBdAAAEMwXEABcATwCwAEVYsBAvG7EQHj5ZsABFWLAALxuxABI+WbEXAbAKK1gh2Bv0WbAC0LIDEBcREjmwEBCxCQGwCitYIdgb9FmwEBCwDNCyFRcQERI5MDEhITUBNjY1NCYjIgYVIzQkMzIWFRQBASEEM/xGAfhwVYpzipm5AQPZy+z+7v56AtuFAjB/n1Vykp2MyfjVsdf+1/5ZAAEAXv/sA/kFxAAmAHsAsABFWLANLxuxDR4+WbAARViwGS8bsRkSPlmyAA0ZERI5sAAvss8AAV2ynwABcbIvAAFdsl8AAXKwDRCxBgGwCitYIdgb9FmwDRCwCdCwABCxJgGwCitYIdgb9FmyEyYAERI5sBkQsBzQsBkQsR8BsAorWCHYG/RZMDEBMzY2NRAjIgYVIzQ2MzIWFRQGBxYWFRQEICQ1MxQWMzI2NTQmJyMBhouDlv94j7n9w87qe2p4g/8A/mb+/7qWfoaOnJOLAzIChnIBAIlxreXawl+yLCawf8Tm3rZzioyDf4gCAAACADUAAARQBbAACgAOAEoAsABFWLAJLxuxCR4+WbAARViwBC8bsQQSPlmyAQkEERI5sAEvsQIBsAorWCHYG/RZsAbQsAEQsAvQsggGCxESObINCQQREjkwMQEzFSMRIxEhNQEzASERBwOGysq6/WkCjMX9gQHFFgHpl/6uAVJtA/H8OQLKKAAAAQCa/+wELQWwAB0AZACwAEVYsAEvG7EBHj5ZsABFWLANLxuxDRI+WbABELEEAbAKK1gh2Bv0WbIHDQEREjmwBy+xGgGwCitYIdgb9FmyBQcaERI5sA0QsBHQsA0QsRQBsAorWCHYG/RZsAcQsB3QMDETEyEVIQM2MzISFRQCIyImJzMWFjMyNjU0JiMiBwfOSgLq/bMsa4jH6vPawfQRrxGQdoGTn4R5RTEC2gLWq/5zP/754OH+/da9fX+wm5KxNSgAAAIAhP/sBBwFsQAUACEAUQCwAEVYsAAvG7EAHj5ZsABFWLANLxuxDRI+WbAAELEBAbAKK1gh2Bv0WbIHDQAREjmwBy+xFQGwCitYIdgb9FmwDRCxHAGwCitYIdgb9FkwMQEVIwYEBzYzMhIVFAIjIgA1NRAAJQMiBgcVFBYzMjY1NCYDTyLY/wAUc8e+4/XO0f78AVcBU9JfoB+ieX2PkQWxnQT44YT+9NTh/vIBQf1HAZIBqQX9cHJWRLTcuJWWuQAAAQBNAAAEJQWwAAYAMwCwAEVYsAUvG7EFHj5ZsABFWLABLxuxARI+WbAFELEDAbAKK1gh2Bv0WbIAAwUREjkwMQEBIwEhNSEEJf2lwgJZ/OwD2AVI+rgFGJgAAwBw/+wEDgXEABcAIQArAGQAsABFWLAVLxuxFR4+WbAARViwCS8bsQkSPlmyJwkVERI5sCcvss8nAV2xGgGwCitYIdgb9FmyAxonERI5sg8nGhESObAJELEfAbAKK1gh2Bv0WbAVELEiAbAKK1gh2Bv0WTAxARQGBxYWFRQGIyImNTQ2NyYmNTQ2MzIWAzQmIgYUFjMyNgEiBhUUFjI2NCYD7HNicoX/0NL9gXJhcOzBwO2Xm/qXk4OClP7qbYeF3oWKBDRtqjAxvHe94OG8dr4xMKpsuNjY/KF6mpj4jo8EGod0b4mJ3owAAgBk//8D+AXEABcAJABbALAARViwCy8bsQsePlmwAEVYsBMvG7ETEj5ZsgMTCxESObADL7IAAwsREjmwExCxFAGwCitYIdgb9FmwAxCxGAGwCitYIdgb9FmwCxCxHwGwCitYIdgb9FkwMQEGBiMiJiY1NDY2MzISERUQAAUjNTM2NiUyNjc1NCYjIgYVFBYDPjqhYH67Zm/MiNj5/rD+rSQn5fb+7l2dJJ55epSPAoBFVHzhiJLqfP69/uk2/lf+eQWcBOf6clRKtuS7mZXB//8Ahv/1AW0ERAAmAA/2AAEHAA//9wNzABAAsABFWLANLxuxDRo+WTAx//8AKf7eAVUERAAnAA//3wNzAQYADQwAABAAsABFWLADLxuxAxo+WTAxAAEASADDA3oESgAGABYAsABFWLAFLxuxBRo+WbAC0LACLzAxAQUVATUBFQEIAnL8zgMyAoT9xAF7kgF6xAAAAgCYAY8D2gPPAAMABwAnALAHL7AD0LADL7EAAbAKK1gh2Bv0WbAHELEEAbAKK1gh2Bv0WTAxASE1IREhNSED2vy+A0L8vgNCAy6h/cCgAAABAIYAxAPcBEsABgAWALAARViwAi8bsQIaPlmwBdCwBS8wMQEBNQEVATUDG/1rA1b8qgKKAQO+/oaS/oXAAAIAS//1A3YFxAAYACEAUwCwAEVYsBAvG7EQHj5ZsABFWLAgLxuxIBI+WbEbBbAKK1gh2Bv0WbIAGxAREjmyBBAAERI5sBAQsQkBsAorWCHYG/RZsBAQsAzQshUAEBESOTAxATY2Nzc2NTQmIyIGFSM2NjMyFhUUBwcGFQM0NjIWFAYiJgFlAjJNg1RuaWZ8uQLjtr3Tom1JwTdsODhsNwGad4pUh19taXdsW6LHy7GvqmxRmP7DLT09Wjs7AAACAGr+OwbWBZcANQBCAGwAsDIvsABFWLAILxuxCBI+WbAD0LIPMggREjmwDy+yBQgPERI5sAgQsTkCsAorWCHYG/RZsBXQsDIQsRsCsAorWCHYG/RZsAgQsCrQsCovsSMCsAorWCHYG/RZsA8QsUACsAorWCHYG/RZMDEBBgIjIicGBiMiJjc2EjYzMhYXAwYzMjY3EgAhIgQCBwYSBDMyNjcXBgYjIiQCExISJDMyBBIBBhYzMjY3NxMmIyIGBsoM2LW7NTaLSo6SEw95v2lRgFA0E5NxjAYT/rn+ssn+yLQLDJABJ9FatTwlPs1p+v6YswwM3gF87/kBZK778g5RWDxvJAEuOEB1mQH28v7oqFVT6M2lAQOUKz/91ufgtAGFAZjH/oj2+P6TwSwjcycy4QGnARsBEwG37+D+Wv6QjphmXwkB9x3uAAACABwAAAUdBbAABwAKAFSyCgsMERI5sAoQsATQALAARViwBC8bsQQePlmwAEVYsAIvG7ECEj5ZsABFWLAGLxuxBhI+WbIIBAIREjmwCC+xAAGwCitYIdgb9FmyCgQCERI5MDEBIQMjATMBIwEhAwPN/Z6JxgIsqAItxf1NAe/4AXz+hAWw+lACGgKpAAMAqQAABIgFsAAOABYAHwBYALAARViwAS8bsQEePlmwAEVYsAAvG7EAEj5ZshcAARESObAXL7EPAbAKK1gh2Bv0WbIIDxcREjmwABCxEAGwCitYIdgb9FmwARCxHwGwCitYIdgb9FkwMTMRITIWFRQGBxYWFRQGIwERITI2NRAhJSEyNjU0JiMhqQHc7e90ZHaJ/uj+xwE9hpv+4v7AASJ+l4yP/uQFsMTAZp0rIbmAxOACqf30i3oBB5p+bHhtAAEAd//sBNgFxAAcAEcAsABFWLALLxuxCx4+WbAARViwAy8bsQMSPlmwCxCwD9CwCxCxEgGwCitYIdgb9FmwAxCxGQGwCitYIdgb9FmwAxCwHNAwMQEGBCMgABE1NBIkMzIAFyMmJiMiAhUVFBIzMjY3BNgb/uHu/v7+yZEBCq/oARgXwRmnlrjRxrKgqxwBzuf7AXIBNozLATSl/v3lrpz+8PuN7f7okbQAAgCpAAAExgWwAAsAFQA7ALAARViwAS8bsQEePlmwAEVYsAAvG7EAEj5ZsAEQsQwBsAorWCHYG/RZsAAQsQ0BsAorWCHYG/RZMDEzESEyBBIXFRQCBAcDETMyEjU1NAInqQGbvgEknwGf/tnE08re9+nWBbCo/srJXc7+yqYCBRL7iwEU/1X4ARMCAAABAKkAAARGBbAACwBRALAARViwBi8bsQYePlmwAEVYsAQvG7EEEj5ZsgsEBhESObALL7EAAbAKK1gh2Bv0WbAEELECAbAKK1gh2Bv0WbAGELEIAbAKK1gh2Bv0WTAxASERIRUhESEVIREhA+D9iQLd/GMDk/0tAncCof38nQWwnv4sAAABAKkAAAQvBbAACQBCALAARViwBC8bsQQePlmwAEVYsAIvG7ECEj5ZsgkCBBESObAJL7EAAbAKK1gh2Bv0WbAEELEGAbAKK1gh2Bv0WTAxASERIxEhFSERIQPM/Z3AA4b9OgJjAoP9fQWwnv4OAAEAev/sBNwFxAAfAGwAsABFWLALLxuxCx4+WbAARViwAy8bsQMSPlmwCxCwD9CwCxCxEQGwCitYIdgb9FmwAxCxGAGwCitYIdgb9FmyHgMLERI5sB4vtL8ezx4CXbQPHh8eAl20Px5PHgJdsR0BsAorWCHYG/RZMDElBgQjIiQCJzUQACEyBBcjAiEiAgMVFBIzMjY3ESE1IQTcSv73sLL+7JcCATMBFuQBFh/ANv7ewccB4L9sojX+rwIQv2pppwE0y38BSQFq6dYBIf7x/v939f7fMDkBR5wAAQCpAAAFCAWwAAsAZwCwAEVYsAYvG7EGHj5ZsABFWLAKLxuxCh4+WbAARViwAC8bsQASPlmwAEVYsAQvG7EEEj5ZsAAQsAnQsAkvsu8JAV20zwnfCQJxso8JAXGyLwkBXbKfCQFysQIBsAorWCHYG/RZMDEhIxEhESMRMxEhETMFCMH9IsDAAt7BAqH9XwWw/Y4CcgAAAQC3AAABdwWwAAMAHQCwAEVYsAIvG7ECHj5ZsABFWLAALxuxABI+WTAxISMRMwF3wMAFsAAAAQA1/+wDzAWwAA8ALwCwAEVYsAAvG7EAHj5ZsABFWLAFLxuxBRI+WbAJ0LAFELEMAbAKK1gh2Bv0WTAxATMRFAYjIiY1MxQWMzI2NwMLwfvR2fLAiYJ3kwEFsPv50ezeyH2MlocAAQCpAAAFBQWwAAsAdACwAEVYsAUvG7EFHj5ZsABFWLAHLxuxBx4+WbAARViwAi8bsQISPlmwAEVYsAsvG7ELEj5ZsgACBRESOUARSgBaAGoAegCKAJoAqgC6AAhdsjkAAV2yBgUCERI5QBM2BkYGVgZmBnYGhgaWBqYGtgYJXTAxAQcRIxEzEQEzAQEjAhuywMACh+j9wwJq5gKluf4UBbD9MALQ/X380wABAKkAAAQcBbAABQApALAARViwBC8bsQQePlmwAEVYsAIvG7ECEj5ZsQABsAorWCHYG/RZMDElIRUhETMBagKy/I3BnZ0FsAABAKkAAAZSBbAADgBZALAARViwAC8bsQAePlmwAEVYsAIvG7ECHj5ZsABFWLAELxuxBBI+WbAARViwCC8bsQgSPlmwAEVYsAwvG7EMEj5ZsgEABBESObIHAAQREjmyCgAEERI5MDEJAjMRIxETASMBExEjEQGhAdwB3PnAEv4ik/4jE8AFsPtcBKT6UAI3AmT7ZQSY/Z/9yQWwAAABAKkAAAUIBbAACQBMsgEKCxESOQCwAEVYsAUvG7EFHj5ZsABFWLAILxuxCB4+WbAARViwAC8bsQASPlmwAEVYsAMvG7EDEj5ZsgIFABESObIHBQAREjkwMSEjAREjETMBETMFCMH9I8HBAt+/BGL7ngWw+5kEZwACAHb/7AUJBcQAEQAfADsAsABFWLANLxuxDR4+WbAARViwBC8bsQQSPlmwDRCxFQGwCitYIdgb9FmwBBCxHAGwCitYIdgb9FkwMQEUAgQjIiQCJzU0EiQzMgQSFScQAiMiAgcVFBIzMhI3BQmQ/viwrP72kwKSAQusrwELkL/Qu7bRA9O5uswDAqnW/sGoqQE5zmnSAUKrqf6/1QIBAwEV/uv2a/v+4QEP/QAAAgCpAAAEwAWwAAoAEwBPsgoUFRESObAKELAM0ACwAEVYsAMvG7EDHj5ZsABFWLABLxuxARI+WbILAwEREjmwCy+xAAGwCitYIdgb9FmwAxCxEgGwCitYIdgb9FkwMQERIxEhMgQVFAQjJSEyNjU0JichAWnAAhnvAQ/+9/f+qQFZmqSkj/6cAjr9xgWw9MnU5Z2RiYKcAwACAG3/CgUGBcQAFQAiAE+yCCMkERI5sAgQsBnQALAARViwES8bsREePlmwAEVYsAgvG7EIEj5ZsgMIERESObARELEZAbAKK1gh2Bv0WbAIELEgAbAKK1gh2Bv0WTAxARQCBwUHJQYjIiQCJzU0EiQzMgQSFScQAiMiAgcVFBIgEjcFAYZ5AQSD/s1IUKz+9pMCkgELrLABC5DAzb610QPRAXTMAwKp0/7PVsx59BKpATnOadIBQquq/sHVAQEBARf+6/Zr+v7gAQ/9AAACAKgAAATJBbAADgAXAGOyBRgZERI5sAUQsBbQALAARViwBC8bsQQePlmwAEVYsAIvG7ECEj5ZsABFWLANLxuxDRI+WbIQBAIREjmwEC+xAAGwCitYIdgb9FmyCwAEERI5sAQQsRYBsAorWCHYG/RZMDEBIREjESEyBBUUBgcBFSMBITI2NTQmJyECv/6qwQHi9gEJk4MBVs79bgEnj6mhmP7aAk39swWw4NaIyjL9lgwC6pR8h5ABAAABAFD/7ARyBcQAJgBksgAnKBESOQCwAEVYsAYvG7EGHj5ZsABFWLAaLxuxGhI+WbAGELAL0LAGELEOAbAKK1gh2Bv0WbImGgYREjmwJhCxFAGwCitYIdgb9FmwGhCwH9CwGhCxIgGwCitYIdgb9FkwMQEmJjU0JDMyFhYVIzQmIyIGFRQWBBYWFRQEIyIkJjUzFBYzMjY0JgJW9+EBE9yW64HBqJmOn5cBa81j/uznlv78jcHDo5iilgKJR8+YrOF0zHmEl31vWXtme6RvsdVzyH+EmXzWdQABADEAAASXBbAABwAvALAARViwBi8bsQYePlmwAEVYsAIvG7ECEj5ZsAYQsQABsAorWCHYG/RZsATQMDEBIREjESE1IQSX/iy//i0EZgUS+u4FEp4AAAEAjP/sBKoFsAASAD2yBRMUERI5ALAARViwAC8bsQAePlmwAEVYsAkvG7EJHj5ZsABFWLAFLxuxBRI+WbEOAbAKK1gh2Bv0WTAxAREGAAcHIgAnETMRFBYzMjY1EQSqAf7/3DPv/uQCvq6ho60FsPwizv76EAIBAuID4Pwmnq+ungPbAAEAHAAABP0FsAAGADiyAAcIERI5ALAARViwAS8bsQEePlmwAEVYsAUvG7EFHj5ZsABFWLADLxuxAxI+WbIAAQMREjkwMSUBMwEjATMCiwGg0v3kqv3l0f8EsfpQBbAAAAEAPQAABu0FsAASAFkAsABFWLADLxuxAx4+WbAARViwCC8bsQgePlmwAEVYsBEvG7ERHj5ZsABFWLAKLxuxChI+WbAARViwDy8bsQ8SPlmyAQMKERI5sgYDChESObINAwoREjkwMQEXNwEzARc3EzMBIwEnBwEjATMB4xwpASCiARkoH+LB/p+v/tQXF/7Jr/6gwAHLwK0D+PwIsMQD5PpQBCVvb/vbBbAAAQA5AAAEzgWwAAsAawCwAEVYsAEvG7EBHj5ZsABFWLAKLxuxCh4+WbAARViwBC8bsQQSPlmwAEVYsAcvG7EHEj5ZsgABBBESOUAJhgCWAKYAtgAEXbIGAQQREjlACYkGmQapBrkGBF2yAwAGERI5sgkGABESOTAxAQEzAQEjAQEjAQEzAoQBXeL+NAHX5P6a/pjjAdj+M+EDggIu/S79IgI4/cgC3gLSAAABAA8AAAS7BbAACAAxALAARViwAS8bsQEePlmwAEVYsAcvG7EHHj5ZsABFWLAELxuxBBI+WbIAAQQREjkwMQEBMwERIxEBMwJlAXza/grA/grcAtUC2/xv/eECHwORAAABAFYAAAR6BbAACQBGALAARViwBy8bsQcePlmwAEVYsAIvG7ECEj5ZsQABsAorWCHYG/RZsgQAAhESObAHELEFAbAKK1gh2Bv0WbIJBQcREjkwMSUhFSE1ASE1IRUBOQNB+9wDHvzvA/ednZAEgp6NAAABAJL+yAILBoAABwAkALAEL7AHL7EAAbAKK1gh2Bv0WbAEELEDAbAKK1gh2Bv0WTAxASMRMxUhESECC7+//ocBeQXo+XiYB7gAAAEAKP+DAzgFsAADABMAsAIvsABFWLAALxuxAB4+WTAxEzMBIyiwAmCwBbD50wABAAn+yAGDBoAABwAnALACL7ABL7ACELEFAbAKK1gh2Bv0WbABELEGAbAKK1gh2Bv0WTAxEyERITUzESMJAXr+hsHBBoD4SJgGiAAAAQBAAtkDFAWwAAYAJ7IABwgREjkAsABFWLADLxuxAx4+WbAA0LIBBwMREjmwAS+wBdAwMQEDIwEzASMBqr6sASt/ASqrBLv+HgLX/SkAAQAE/2kDmAAAAAMAHACwAEVYsAMvG7EDEj5ZsQABsAorWCHYG/RZMDEFITUhA5j8bAOUl5cAAQA5BNoB2gYAAAMAIwCwAS+yDwEBXbAA0BmwAC8YsAEQsALQsAIvtA8CHwICXTAxASMBMwHan/7+3wTaASYAAAIAbf/sA+oETgAeACgAfLIXKSoREjmwFxCwINAAsABFWLAXLxuxFxo+WbAARViwBC8bsQQSPlmwAEVYsAAvG7EAEj5ZsgIXBBESObILFwQREjmwCy+wFxCxDwGwCitYIdgb9FmyEgsXERI5sAQQsR8BsAorWCHYG/RZsAsQsSMBsAorWCHYG/RZMDEhJicGIyImNTQkMzM1NCYjIgYVIzQ2NjMyFhcRFBcVJTI2NzUjIBUUFgMoEAqBs6DNAQHptHRxY4a6c8V2u9QEJv4LV5wjkf6sdCBShrWLqbtVYXNkR1GXWLuk/g6VWBCNWkjex1diAAACAIz/7AQgBgAADgAZAGayEhobERI5sBIQsAPQALAIL7AARViwDC8bsQwaPlmwAEVYsAMvG7EDEj5ZsABFWLAGLxuxBhI+WbIFCAMREjmyCgwDERI5sAwQsRIBsAorWCHYG/RZsAMQsRcBsAorWCHYG/RZMDEBFAIjIicHIxEzETYgEhEnNCYjIgcRFjMyNgQg5MDNcAmquXABiuG5kom3UFW0hZQCEfj+05F9BgD9w4v+1v79Bb3Oqv4sqs4AAQBc/+wD7AROAB0AS7IQHh8REjkAsABFWLAQLxuxEBo+WbAARViwCC8bsQgSPlmxAAGwCitYIdgb9FmwCBCwA9CwEBCwFNCwEBCxFwGwCitYIdgb9FkwMSUyNjczDgIjIgARNTQ2NjMyFhcjJiYjIgYVFRQWAj5jlAivBXbFbt3++3TZlLbxCK8Ij2mNm5qDeFpdqGQBJwEAH572iNquaYfLwCO7ygAAAgBf/+wD8AYAAA8AGgBmshgbHBESObAYELAD0ACwBi+wAEVYsAMvG7EDGj5ZsABFWLAMLxuxDBI+WbAARViwCC8bsQgSPlmyBQMMERI5sgoDDBESObAMELETAbAKK1gh2Bv0WbADELEYAbAKK1gh2Bv0WTAxEzQSMzIXETMRIycGIyICNRcUFjMyNxEmIyIGX+y/vm+5qglvxrztuZiGsFFTrIiYAib5AS+CAjT6AHSIATT4B7jQngHxmdIAAAIAXf/sA/METgAVAB0AbLIIHh8REjmwCBCwFtAAsABFWLAILxuxCBo+WbAARViwAC8bsQASPlmyGggAERI5sBovtL8azxoCXbEMAbAKK1gh2Bv0WbAAELEQAbAKK1gh2Bv0WbITCAAREjmwCBCxFgGwCitYIdgb9FkwMQUiADU1NDY2MzISERUhFhYzMjY3FwYBIgYHITUmJgJN3P7se92B0+r9IwSzimKIM3GI/tlwmBICHgiIFAEh8iKh/Y/+6v79TaDFUEJY0QPKo5MOjZsAAAEAPAAAAsoGFQAVAGWyDxYXERI5ALAARViwCC8bsQggPlmwAEVYsAMvG7EDGj5ZsABFWLARLxuxERo+WbAARViwAC8bsQASPlmwAxCxAQGwCitYIdgb9FmwCBCxDQGwCitYIdgb9FmwARCwE9CwFNAwMTMRIzUzNTQ2MzIXByYjIgYVFTMVIxHnq6u6qkA/Ci81WmLn5wOrj2+uvhGWCWlico/8VQACAGD+VgPyBE4AGQAkAIayIiUmERI5sCIQsAvQALAARViwAy8bsQMaPlmwAEVYsAYvG7EGGj5ZsABFWLALLxuxCxQ+WbAARViwFy8bsRcSPlmyBQMXERI5sg8XCxESObALELERAbAKK1gh2Bv0WbIVAxcREjmwFxCxHQGwCitYIdgb9FmwAxCxIgGwCitYIdgb9FkwMRM0EjMyFzczERQGIyImJzcWMzI2NTUGIyICNxQWMzI3ESYjIgZg6sHGbwmp+dJ14Dtgd6yHl2/Avuu6loevUlWqh5gCJv0BK4x4++DS8mRXb5OYil2AATLzt9GfAe6b0gABAIwAAAPfBgAAEQBKsgoSExESOQCwEC+wAEVYsAIvG7ECGj5ZsABFWLAFLxuxBRI+WbAARViwDi8bsQ4SPlmyAAIFERI5sAIQsQoBsAorWCHYG/RZMDEBNjMgExEjESYmIyIGBxEjETMBRXvFAVcDuQFpb1qIJrm5A7eX/n39NQLMdXBgTvz9BgAAAAIAjQAAAWgFxAADAAwAP7IGDQ4REjmwBhCwAdAAsABFWLACLxuxAho+WbAARViwAC8bsQASPlmwAhCwCtCwCi+xBgWwCitYIdgb9FkwMSEjETMDNDYyFhQGIiYBVbm5yDdsODhsNwQ6AR8tPj5aPDwAAAL/v/5LAVkFxAAMABYAS7IQFxgREjmwEBCwANAAsABFWLAMLxuxDBo+WbAARViwAy8bsQMUPlmxCAGwCitYIdgb9FmwDBCwFdCwFS+xEAWwCitYIdgb9FkwMQERECEiJzUWMzI2NREDNDYzMhYUBiImAUv+5T00IDQ+QRM3NTY4OGw2BDr7Sf7IEpQIQ1MEuwEfLD8+Wjw8AAABAI0AAAQMBgAADAB1ALAARViwBC8bsQQgPlmwAEVYsAgvG7EIGj5ZsABFWLACLxuxAhI+WbAARViwCy8bsQsSPlmyAAgCERI5QBU6AEoAWgBqAHoAigCaAKoAugDKAApdsgYIAhESOUAVNgZGBlYGZgZ2BoYGlgamBrYGxgYKXTAxAQcRIxEzETcBMwEBIwG6dLm5YwFR4f5bAdbZAfV5/oQGAPxfdwFk/jz9igABAJwAAAFVBgAAAwAdALAARViwAi8bsQIgPlmwAEVYsAAvG7EAEj5ZMDEhIxEzAVW5uQYAAAABAIsAAAZ4BE4AHQB4sgQeHxESOQCwAEVYsAMvG7EDGj5ZsABFWLAILxuxCBo+WbAARViwAC8bsQAaPlmwAEVYsAsvG7ELEj5ZsABFWLAULxuxFBI+WbAARViwGy8bsRsSPlmyAQgLERI5sgUICxESObAIELEQAbAKK1gh2Bv0WbAY0DAxARc2MzIXNjYzIBMRIxE0JiMiBgcRIxE0IyIHESMRAToFd8rjUjatdgFkBrlqfWeIC7rntkO5BDp4jK5OYP6H/SsCynRze2j9MgLF7Jv86gQ6AAABAIwAAAPfBE4AEQBUsgsSExESOQCwAEVYsAMvG7EDGj5ZsABFWLAALxuxABo+WbAARViwBi8bsQYSPlmwAEVYsA8vG7EPEj5ZsgEDBhESObADELELAbAKK1gh2Bv0WTAxARc2MyATESMRJiYjIgYHESMRATsGfMgBVwO5AWlvWogmuQQ6iJz+ff01Asx1cGBO/P0EOgACAFv/7AQ0BE4ADwAbAEWyDBwdERI5sAwQsBPQALAARViwBC8bsQQaPlmwAEVYsAwvG7EMEj5ZsRMBsAorWCHYG/RZsAQQsRkBsAorWCHYG/RZMDETNDY2MzIAFRUUBgYjIgA1FxQWMzI2NTQmIyIGW33fj90BEXnhktz+77qnjI2mqYyJqAInn/6K/s7+DZ77jAEy/Am02t3Hst3aAAIAjP5gBB4ETgAPABoAcLITGxwREjmwExCwDNAAsABFWLAMLxuxDBo+WbAARViwCS8bsQkaPlmwAEVYsAYvG7EGFD5ZsABFWLADLxuxAxI+WbIFDAMREjmyCgwDERI5sAwQsRMBsAorWCHYG/RZsAMQsRgBsAorWCHYG/RZMDEBFAIjIicRIxEzFzYzMhIRJzQmIyIHERYzMjYEHuLBxXG5qQlxycPjuZyIqFRTq4WdAhH3/tJ9/fcF2niM/tr++gS31JX9+5TTAAACAF/+YAPvBE4ADwAaAG2yGBscERI5sBgQsAPQALAARViwAy8bsQMaPlmwAEVYsAYvG7EGGj5ZsABFWLAILxuxCBQ+WbAARViwDC8bsQwSPlmyBQMMERI5sgoDDBESObETAbAKK1gh2Bv0WbADELEYAbAKK1gh2Bv0WTAxEzQSMzIXNzMRIxEGIyICNRcUFjMyNxEmIyIGX+rFwG8IqrlwusTpuZ2FpVdYooaeAib/ASmBbfomAgR4ATH8CLrUkgISj9UAAQCMAAAClwROAA0AR7IEDg8REjkAsABFWLALLxuxCxo+WbAARViwCC8bsQgaPlmwAEVYsAUvG7EFEj5ZsAsQsQIBsAorWCHYG/RZsgkLBRESOTAxASYjIgcRIxEzFzYzMhcClyoxtkG5tANbpzYcA5QHm/0ABDp9kQ4AAAEAX//sA7sETgAmAGSyCScoERI5ALAARViwCS8bsQkaPlmwAEVYsBwvG7EcEj5ZsgMcCRESObAJELAN0LAJELEQAbAKK1gh2Bv0WbADELEVAbAKK1gh2Bv0WbAcELAh0LAcELEkAbAKK1gh2Bv0WTAxATQmJCYmNTQ2MzIWFSM0JiMiBhUUFgQWFhUUBiMiJiY1MxYWMzI2AwJx/uelT+GvuOW6gWJlcmoBFaxT6LmCyHG5BYtyaX8BH0tTPFR0UIW4vpRMblhHQ0Q+VnlXka9cpWBdbVUAAAEACf/sAlYFQAAVAGGyDhYXERI5ALAARViwAS8bsQEaPlmwAEVYsBMvG7ETGj5ZsABFWLANLxuxDRI+WbABELAA0LAAL7ABELEDAbAKK1gh2Bv0WbANELEIAbAKK1gh2Bv0WbADELAR0LAS0DAxAREzFSMRFBYzMjcVBiMiJjURIzUzEQGHyso2QSA4SUV8fsXFBUD++o/9YUFBDJYUlooCn48BBgABAIj/7APcBDoAEABUsgoREhESOQCwAEVYsAYvG7EGGj5ZsABFWLANLxuxDRo+WbAARViwAi8bsQISPlmwAEVYsBAvG7EQEj5ZsgANAhESObACELEKAbAKK1gh2Bv0WTAxJQYjIiYnETMRFDMyNxEzESMDKGzRrbUBucjURrmwa3/JxQLA/UX2ngMT+8YAAQAhAAADugQ6AAYAOLIABwgREjkAsABFWLABLxuxARo+WbAARViwBS8bsQUaPlmwAEVYsAMvG7EDEj5ZsgAFAxESOTAxJQEzASMBMwHxAQy9/nyN/ni9+wM/+8YEOgAAAQArAAAF0wQ6AAwAYLIFDQ4REjkAsABFWLABLxuxARo+WbAARViwCC8bsQgaPlmwAEVYsAsvG7ELGj5ZsABFWLADLxuxAxI+WbAARViwBi8bsQYSPlmyAAsDERI5sgULAxESObIKCwMREjkwMSUTMwEjAQEjATMTEzMEStC5/sWW/vn/AJb+xrjV/JX/Azv7xgM0/MwEOvzWAyoAAQApAAADygQ6AAsAUwCwAEVYsAEvG7EBGj5ZsABFWLAKLxuxCho+WbAARViwBC8bsQQSPlmwAEVYsAcvG7EHEj5ZsgAKBBESObIGCgQREjmyAwAGERI5sgkGABESOTAxARMzAQEjAwMjAQEzAffw2P6eAW3W+vrXAW3+ntYCrwGL/en93QGV/msCIwIXAAEAFv5LA7AEOgAPAEqyABARERI5ALAARViwAS8bsQEaPlmwAEVYsA4vG7EOGj5ZsABFWLAFLxuxBRQ+WbIADgUREjmxCQGwCitYIdgb9FmwABCwDdAwMQETMwECIycnNRcyNjc3ATMB7vzG/k1l3CNFMl5pIin+fsoBDwMr+x/+8gMNlgRMZW4ELgAAAQBYAAADswQ6AAkARgCwAEVYsAcvG7EHGj5ZsABFWLACLxuxAhI+WbEAAbAKK1gh2Bv0WbIEAAIREjmwBxCxBQGwCitYIdgb9FmyCQUHERI5MDElIRUhNQEhNSEVAToCefylAlX9tAM0l5eIAxmZgwAAAQBA/pICngY9ABgAMrITGRoREjkAsA0vsAAvsgcNABESObAHL7IfBwFdsQYDsAorWCHYG/RZshMGBxESOTAxASYmNTU0IzUyNTU2NjcXBhEVFAcWFRUSFwJ4sbPU1AKvsybRp6cDzv6SMuW8x/OR8tC34TNzQ/7myuNZWuXO/u1CAAEAr/7yAUQFsAADABMAsAAvsABFWLACLxuxAh4+WTAxASMRMwFElZX+8ga+AAABABP+kgJyBj0AGAAysgUZGhESOQCwCy+wGC+yEQsYERI5sBEvsh8RAV2xEgOwCitYIdgb9FmyBRIRERI5MDEXNhM1NDcmNTUQJzcWFhcVFDMVIhUVFAYHE8sHtbXRJrGyAdTUta/7QQEK3OdUUunLARpDczLhudLvkfPKvOIyAAEAgwGSBO8DIgAXAESyERgZERI5ALAARViwDy8bsQ8YPlmwANCwDxCwFNCwFC+xAwGwCitYIdgb9FmwDxCxCAGwCitYIdgb9FmwAxCwC9AwMQEUBiMiLgIjIgYVBzQ2MzIWFhcXMjY1BO+7iUiAqUoqTlShuItMjLBAHUxfAwme2TWUJGteAqDOQKEKAnRfAAEAQgKbAqsFuwAWAFayCBcYERI5ALAARViwDi8bsQ4ePlmwAEVYsAAvG7EAFj5ZsRYCsAorWCHYG/RZsALQsgMOFhESObAOELEIArAKK1gh2Bv0WbAOELAL0LIUFg4REjkwMQEhNQE2NTQmIyIGFSM0NiAWFRQPAiECq/2pASxtQDxLR52nAQiaa1SwAY8Cm2wBGmZFMT1MOXKUf25oa0+RAAEAPgKQApoFuwAmAIyyICcoERI5ALAARViwDi8bsQ4ePlmwAEVYsBkvG7EZFj5ZsgAZDhESObAAL7ZvAH8AjwADXbI/AAFxtg8AHwAvAANdsl8AAXKwDhCxBwKwCitYIdgb9FmyCg4ZERI5sAAQsSYEsAorWCHYG/RZshQmABESObIdGQ4REjmwGRCxIAKwCitYIdgb9FkwMQEzMjY1NCYjIgYVIzQ2MzIWFRQGBxYVFAYjIiY1MxQWMzI2NTQnIwEJVEpIP0Y5S52jfImcRkKVqoiEpp5PQ0ZJnFgEZj0wLTozKWJ7eWg3Wxkpj2p9fmstPDwzcQIAAQCTAmsBeQNJAAkAF7IDCgsREjkAsAIvsAiwCitY2BvcWTAxEzQ2MhYVFAYiJpM5cjs7cjkC2TBAQDAvPz8AAAEAegKbAe8FsAAGAEGyAQcIERI5ALAARViwBS8bsQUePlmwAEVYsAAvG7EAFj5ZsgQABRESObAEL7EDArAKK1gh2Bv0WbICAwUREjkwMQEjEQc1JTMB753YAWMSApsCWTmAdf//AKMCiwSNAyIARgBo2QBMzUAA//8AkQKLBckDIgBGAGiEAGZmQAAAAQA7AG4DagUiAAMACQCwAC+wAi8wMTcnARejaALHaG5CBHJCAAABACoAAAP4BbAAGgBpALAARViwGS8bsRkePlmwAEVYsAwvG7EMEj5ZsBkQsRgBsAorWCHYG/RZsAHQsBgQsBTQsBQvsAPQsBQQsRMBsAorWCHYG/RZsAbQsBMQsA7QsA4vsQkBsAorWCHYG/RZsg0JDhESOTAxASMWFzMHIwYGIwEVIwEnMzY2NyE3ISYnITchA8rsQBHJLpgS9tsB7eP97gH5fZwV/b0uAhMw9v7nLwOdBRJRdZ6ytP3EDAJpfQFrXJ6+CJ4AAAEAqAKLA+sDIgADABwAsABFWLACLxuxAhg+WbEBAbAKK1gh2Bv0WTAxASE1IQPr/L0DQwKLlwD//wA8AAAE9gYVACYARwAAAAcARwIsAAAAAgAfAAADzQYVABUAGQCFsggaGxESObAIELAX0ACwAEVYsAgvG7EIID5ZsABFWLADLxuxAxo+WbAARViwES8bsREaPlmwAEVYsBgvG7EYGj5ZsABFWLAALxuxABI+WbAARViwFi8bsRYSPlmwAxCxAQGwCitYIdgb9FmwCBCxDQGwCitYIdgb9FmwARCwE9CwFNAwMTMRIzUzNTQ2MzIXByYjIgYVFTMVIxEhIxEzyqurz71wqx99cXdp3d0CSbq6A6uPXLXKPZwya2tej/xVBDoAAQA8AAAD6QYVABYAXgCwAEVYsBIvG7ESID5ZsABFWLAGLxuxBho+WbAARViwCS8bsQkSPlmwAEVYsBYvG7EWEj5ZsBIQsQIBsAorWCHYG/RZsAYQsQcBsAorWCHYG/RZsAvQsAYQsA7QMDEBJiMiFRUzFSMRIxEjNTM1NjYzMgURIwMwfEzI5+e5q6sBwLFlASu5BWMU0muP/FUDq492rbg9+igAAAIAPAAABjIGFQAnACsAnwCwAEVYsBYvG7EWID5ZsABFWLAILxuxCCA+WbAARViwIC8bsSAaPlmwAEVYsBIvG7ESGj5ZsABFWLAELxuxBBo+WbAARViwKi8bsSoaPlmwAEVYsCkvG7EpEj5ZsABFWLAjLxuxIxI+WbAARViwJy8bsScSPlmwIBCxIQGwCitYIdgb9FmwJdCwAdCwCBCxDQGwCitYIdgb9FmwG9AwMTMRIzUzNTQ2MzIXByYjIgYVFSE1NDYzMhcHJiMiBhUVMxUjESMRIREhIxEz56uruqpAPwovNVpiAZDPvXCrH31yd2ne3rn+cASSubkDq49vrr4RlglpYnJctco9nDJqbF6P/FUDq/xVBDoAAAEAPAAABjIGFQAoAGwAsABFWLAILxuxCCA+WbAARViwIS8bsSEaPlmwAEVYsCgvG7EoEj5ZsCEQsSIBsAorWCHYG/RZsCbQsAHQsCEQsBLQsATQsAgQsQ0BsAorWCHYG/RZsAgQsBbQsCgQsCXQsBrQsA0QsB3QMDEzESM1MzU0NjMyFwcmIyIGFRUhNTY2MzIFESMRJiMiFRUzFSMRIxEhEeerq7qqQD8KLzVaYgGQAcCxZQEruXxMyOfnuf5wA6uPb66+EZYJaWJydq24PfooBWMU0muP/FUDq/xVAAEAX//sBlQGEQBMAM2yFk1OERI5ALAARViwRy8bsUcgPlmwAEVYsA8vG7EPGj5ZsABFWLBLLxuxSxo+WbAARViwQC8bsUAaPlmwAEVYsAkvG7EJEj5ZsABFWLAsLxuxLBI+WbBLELEBAbAKK1gh2Bv0WbAJELEEAbAKK1gh2Bv0WbABELAN0LBHELEUAbAKK1gh2Bv0WbIdQCwREjmwQBCxIAGwCitYIdgb9FmyOixAERI5sDoQsSUBsAorWCHYG/RZsjEsQBESObAsELE0AbAKK1gh2Bv0WTAxASMRFDMyNxcGIyImNREjNTM1NCYjIgYVFB4CFSM0JiMiBhUUFgQWFhUUBiMiJiY1MxYWMzI2NTQmJCYmNTQ2MzIXJjU0NjMyFhUVMwZPyncjNAFNQnaEvLxmYlhcHyUeuoFiZXJqARWsU+i5gshxuQWLcml/cf7npU/hr2BWLMqbucnKA6v9fp8MlhSmlwKCj1VydVhGO2lwfExMblhHQ0Q+VnlXka9cpWBdbVVHS1M8VHRQhbgeblJ8pcfDTQAAAQBCAAACqwMgABYAVrIIFxgREjkAsABFWLAOLxuxDhg+WbAARViwAC8bsQASPlmxFQKwCitYIdgb9FmwAtCyFBUOERI5sgMOFBESObAOELEIArAKK1gh2Bv0WbAOELAL0DAxISE1ATY1NCYjIgYVIzQ2IBYVFA8CIQKr/akBLG1APEtHnacBCJprVLABj2wBGmZFMT1MOXKUf25oa0+RAAEAegAAAe8DFQAGADYAsABFWLAFLxuxBRg+WbAARViwAS8bsQESPlmyBAUBERI5sAQvsQMCsAorWCHYG/RZsALQMDEhIxEHNSUzAe+d2AFjEgJZOYB1AAACAFD/9QKdAyAADQAXAEiyAxgZERI5sAMQsBDQALAARViwCi8bsQoYPlmwAEVYsAMvG7EDEj5ZsAoQsRACsAorWCHYG/RZsAMQsRUCsAorWCHYG/RZMDEBFAYjIiYnNTQ2MzIWFyc0IyIHFRQzMjcCnZiNi5wBm4uNmAKdioUEi4QEAUWirqygjqOurJ0HwLSzwrUAAgBV//oDmgSdABMAIABUALAARViwCC8bsQgcPlmwAEVYsBAvG7EQEj5ZsgIQCBESObACL7AQELERAbAKK1gh2Bv0WbACELEUAbAKK1gh2Bv0WbAIELEbAbAKK1gh2Bv0WTAxAQYjIiY1NDYzMhYVFRAABSM1MyQDMjY3NTQmIyIGFRQWAt9lq67M5brG4P7M/tQpIwGU10+DHoRpaH98Aexu17C05P7iP/7B/sAFmAcBeE9AQoSej2xtiwADAGD/8AOtBJ0AFQAhACwAZQCwAEVYsBMvG7ETHD5ZsABFWLAJLxuxCRI+WbAq0LAqL7LfKgFdsh8qAV2xGQGwCitYIdgb9FmyAyoZERI5sg4ZKhESObAJELEfAbAKK1gh2Bv0WbATELElAbAKK1gh2Bv0WTAxARQGBxYWFRQGICY1NDY3JiY1NDYgFgM0JiMiBhUUFjMyNgM0JiMiBhUUFjI2A5BjVWJz6P6E6XFiVWDWAWLanINsa4B/bm2AHnRdXm5vvnADWlaHJiaTYpe1s5ljkicmhlaUr6/9WFZubFhbZGcCZU5kYVFQYmMAAQBCAAADwASNAAYAOrIBBwgREjkAsABFWLAFLxuxBRw+WbAARViwAS8bsQESPlmwBRCxAwGwCitYIdgb9FmyAAUDERI5MDEBASMBITUhA8D96MMCF/1GA34EJPvcA/SZAAACAHL/8AO7BJMAFQAgAGWyByEiERI5sAcQsBbQALAARViwAC8bsQAcPlmwAEVYsA4vG7EOEj5ZsAAQsQEBsAorWCHYG/RZsggOABESObAIL7IFCA4REjmxFgGwCitYIdgb9FmwDhCxHAGwCitYIdgb9FkwMQEVIwYGBzY2MzIWFRQGIyImNTUQACEDIgYHFRQWMjY0JgMAHsjgDjSWTq7J377C6gFAATzQUIMgidJ+ewSTnAO4sTk/166w3vvUSwE/AUr92E1AKIqkhdiGAAEAgP/wA8UEjQAdAGuyGh4fERI5ALAARViwAS8bsQEcPlmwAEVYsA0vG7ENEj5ZsAEQsQMBsAorWCHYG/RZsgcBDRESObAHL7EaAbAKK1gh2Bv0WbIFBxoREjmwDRCwEdCwDRCxFAGwCitYIdgb9FmwBxCwHdAwMRMTIRUhAzYzMhYVFAYjIiYnMxYWMzI2NTQmIyIHB6RFAqj99CVjc7jX38Sr6g2yDoBicHmMc2lCKQJDAkqi/t8w0rSy0rGXW1aCcWp/KhsAAgAwAAAD5ASNAAoADgBQsg4PEBESObAOELAJ0ACwAEVYsAkvG7EJHD5ZsABFWLAELxuxBBI+WbIBCQQREjmwAS+xAgGwCitYIdgb9FmwBtCwARCwC9CyDQkEERI5MDEBMxUjESMRIScBMwEhEQcDNa+vuv24AwJCw/3BAYUaAZ2X/voBBnMDFP0QAfwvAAEATv/wA58EnQAmAI+yICcoERI5ALAARViwDi8bsQ4cPlmwAEVYsBkvG7EZEj5ZsgEOGRESObABL7K/AQFdtK8BvwECcbTfAe8BAl20HwEvAQJdtG8BfwECcrAOELEHAbAKK1gh2Bv0WbAOELAK0LABELElAbAKK1gh2Bv0WbIUJQEREjmwGRCwHdCwGRCxIAGwCitYIdgb9FkwMQEzMjY1NCYjIgYVIzQ2MzIWFRQGBxYVFAYjIiY1MxQWMzI2NTQhIwFgenaBbHBif7nms7zaZVvV6cG96rmDbHB//uxxAptjVFNgW02MtK+cT4klQNGaurOWT2NiW8MAAAEATgAAA8oEnQAYAFayCRkaERI5ALAARViwEC8bsRAcPlmwAEVYsAAvG7EAEj5ZsRcBsAorWCHYG/RZsALQsgMQABESObAQELEJAbAKK1gh2Bv0WbAQELAM0LIWABAREjkwMSEhNQE2NjU0JiMiBhUjNDYzMhYVFAYHASEDyvyfAatnXXReeYW69cO21mOb/rgCfoMBnV6LQVJpcGulzrqVUa6h/ukAAAEAmAAAAp0EkAAGAEGyAQcIERI5ALAARViwBS8bsQUcPlmwAEVYsAAvG7EAEj5ZsgQABRESObAEL7EDAbAKK1gh2Bv0WbICAwUREjkwMSEjEQU1JTMCnbr+tQHrGgOvY5+lAAACAGP/8AOrBJ0ADQAYAEiyAxkaERI5sAMQsBDQALAARViwCi8bsQocPlmwAEVYsAMvG7EDEj5ZsAoQsRABsAorWCHYG/RZsAMQsRYBsAorWCHYG/RZMDEBFAIjIgInNTQSMzISFycQIyIRFRQWMzIRA6vYy8naAtnKy9cDuuvqenLpAfH4/vcBBfS2+QEF/v7vDwFJ/rPhp6gBUwABAEcAAAPgBI0ACQBGALAARViwBy8bsQccPlmwAEVYsAIvG7ECEj5ZsQABsAorWCHYG/RZsgQAAhESObAHELEFAbAKK1gh2Bv0WbIJBQcREjkwMSUhFSE1ASE1IRUBLwKx/GcCmP1xA3iXl3wDeJl5AAABAA0AAAQcBI0ACAAxALAARViwAS8bsQEcPlmwAEVYsAcvG7EHHD5ZsABFWLAELxuxBBI+WbIAAQQREjkwMQEBMwERIxEBMwIUATjQ/lK5/ljQAkoCQ/0K/mkBogLrAAABACYAAAQxBI0ACwBTALAARViwAS8bsQEcPlmwAEVYsAovG7EKHD5ZsABFWLAELxuxBBI+WbAARViwBy8bsQcSPlmyAAEEERI5sgYBBBESObIDAAYREjmyCQYAERI5MDEBATMBASMBASMBATMCKAEf3P51AZnc/tX+2NwBlv5z2wLaAbP9vv21Abv+RQJLAkIAAAEAMQAABfEEjQASAGCyDhMUERI5ALAARViwAy8bsQMcPlmwAEVYsAgvG7EIHD5ZsABFWLARLxuxERw+WbAARViwCi8bsQoSPlmwAEVYsA8vG7EPEj5ZsgEDChESObIGAwoREjmyDQMKERI5MDEBFzcTMxMXNxMzASMBJwcBIwEzAa8LD/il9A0Mxrj+1q7+/AEB/vSt/te3ASZQQAN3/IY7UANl+3MDlQUF/GsEjQAAAQAUAAAEUwSNAAgAMQCwAEVYsAMvG7EDHD5ZsABFWLAHLxuxBxw+WbAARViwBS8bsQUSPlmyAQMFERI5MDEBFzcBMwEjATMCGhkaAUDG/jet/jfHASReXANr+3MEjQAAAQB0//AECgSNABEAPbIEEhMREjkAsABFWLAALxuxABw+WbAARViwCC8bsQgcPlmwAEVYsAQvG7EEEj5ZsQ0BsAorWCHYG/RZMDEBERQGIyImJxEzERQWMzI2NREECvrR0vYDt4+Fg48Ejfz0ttvTtgMU/PR5gX97AwwAAAEAKAAAA/0EjQAHAC8AsABFWLAGLxuxBhw+WbAARViwAi8bsQISPlmwBhCxAAGwCitYIdgb9FmwBNAwMQEhESMRITUhA/3+cbn+cwPVA/T8DAP0mQAAAQBD//AD3QSdACUAXQCwAEVYsAkvG7EJHD5ZsABFWLAcLxuxHBI+WbICHAkREjmwCRCwDdCwCRCxEAGwCitYIdgb9FmwAhCxFgGwCitYIdgb9FmwHBCwINCwHBCxIwGwCitYIdgb9FkwMQE0JiQnJjU0NjMyFhUjNCYjIgYVFBYEFhYVFAYjIiQ1MxQWMzI2AyN5/tpWw/O/xPm5jXlxhnsBOLBW88fP/u+6mox+ggEqUFhKK2Kzj7LInGJrWVBBWFBliFuTqcuiZnJbAAACAIoAAAQlBI0ADQAWAGOyFRcYERI5sBUQsAXQALAARViwBC8bsQQcPlmwAEVYsAIvG7ECEj5ZsABFWLAMLxuxDBI+WbIPBAIREjmwDy+xAAGwCitYIdgb9FmyCgAEERI5sAQQsRUBsAorWCHYG/RZMDEBIREjESEyFhUUBwEVIwEzMjY1NCYjIwJa/um5AarV5+sBIMb95PZ1iYZ+8AHB/j8Ejbqq5Fn+HgoCWG1dZG4AAgBZ/zYEVwSdABMAIQBPsggiIxESObAIELAe0ACwAEVYsBAvG7EQHD5ZsABFWLAILxuxCBI+WbIDCBAREjmwEBCxFwGwCitYIdgb9FmwCBCxHgGwCitYIdgb9FkwMQEUBgcXByUGIyIAETU0EjYzMgARJzQmIyIGBxUUFjMyNjUEVXBm2Hz++TZG5P7lf+iW6gEVt6yclKwErpicqgIkpvNGoG/HDQExAQg+qQEDiv7N/vkGxtLPuVXC2NPHAAIAigAABBsEjQAKABMAT7IKFBUREjmwChCwDNAAsABFWLADLxuxAxw+WbAARViwAS8bsQESPlmyCwMBERI5sAsvsQABsAorWCHYG/RZsAMQsRIBsAorWCHYG/RZMDEBESMRITIWFRQGIyUhMjY1NCYnIQFDuQHTzPLq1v7oARp8iIh3/uEBtv5KBI3HqKq+mGpkYHcBAAIAYP/wBFoEnQANABsASLIDHB0REjmwAxCwEdAAsABFWLAKLxuxChw+WbAARViwAy8bsQMSPlmwChCxEQGwCitYIdgb9FmwAxCxGAGwCitYIdgb9FkwMQEQACMiABE1EAAzMgAXBzQmIyIGFRUUFjMyNjUEWv7s6OX+5wEX5ekBEwK3rJuWr7CXnKkCJP77/tEBMgEHPgECATT+0P8FxtLWxULD19PHAAEAigAABFgEjQAJAEUAsABFWLAFLxuxBRw+WbAARViwCC8bsQgcPlmwAEVYsAAvG7EAEj5ZsABFWLADLxuxAxI+WbICBQAREjmyBwUAERI5MDEhIwERIxEzAREzBFi4/aO5uQJduANs/JQEjfyTA20AAAEAigAABXcEjQAOAGCyAQ8QERI5ALAARViwAC8bsQAcPlmwAEVYsAIvG7ECHD5ZsABFWLAELxuxBBI+WbAARViwCC8bsQgSPlmwAEVYsAwvG7EMEj5ZsgEABBESObIHAAQREjmyCgAEERI5MDEJAjMRIxETASMBExEjEQF6AYcBhfG4E/5yiP5zE7gEjfxxA4/7cwGRAhX8WgOi/e/+bwSNAAEAigAAA4sEjQAFACkAsABFWLAELxuxBBw+WbAARViwAi8bsQISPlmxAAGwCitYIdgb9FkwMSUhFSERMwFDAkj8/7mXlwSNAAEAigAABFcEjQAMAEwAsABFWLAELxuxBBw+WbAARViwCC8bsQgcPlmwAEVYsAIvG7ECEj5ZsABFWLALLxuxCxI+WbIAAggREjmyBgIEERI5sgoCCBESOTAxAQcRIxEzETcBMwEBIwHWk7m5ggGN4/4hAgHhAgeO/ocEjf3VkAGb/fn9egAAAQAr//ADTQSNAA8ANrIFEBEREjkAsABFWLAALxuxABw+WbAARViwBS8bsQUSPlmwCdCwBRCxDAGwCitYIdgb9FkwMQEzERQGIyImNTMUFjMyNjUCkrvUscLbunFyXG4EjfzFncW3pF5mbV8AAQCXAAABUQSNAAMAHQCwAEVYsAIvG7ECHD5ZsABFWLAALxuxABI+WTAxISMRMwFRuroEjQAAAQCKAAAEWASNAAsAVACwAEVYsAYvG7EGHD5ZsABFWLAKLxuxChw+WbAARViwAC8bsQASPlmwAEVYsAQvG7EEEj5ZsgkAChESOXywCS8YsqMJAV2xAgGwCitYIdgb9FkwMSEjESERIxEzESERMwRYuf2kubkCXLkB8v4OBI39/QIDAAEAY//wBDUEnQAdAGKyCh4fERI5ALAARViwCi8bsQocPlmwAEVYsAMvG7EDEj5Zsh0KAxESObAdL7INHQoREjmwChCxEAGwCitYIdgb9FmwAxCxFwGwCitYIdgb9FmwHRCxGgOwCitYIdgb9FkwMSUGBiMiACc1EAAzMhYXIyYjIgYVFRQWMzI3NSE1IQQ1QumX7v7gAgEL8sjyG7gm9Z+muaC2Uf7nAdGWU1MBKvxaAQYBJ7y12c7HVL7XSu6QAAEAigAAA5sEjQAJAEMAsABFWLAELxuxBBw+WbAARViwAi8bsQISPlmwCdCwCS+yHwkBXbEAAbAKK1gh2Bv0WbAEELEGAbAKK1gh2Bv0WTAxASERIxEhFSERIQNL/fi5AxH9qAIIAfP+DQSNmf6YAAABAEP/EwPdBXMAKwBpALAARViwCS8bsQkcPlmwAEVYsCIvG7EiEj5ZsgIiCRESObAJELAM0LAJELAQ0LAJELETAbAKK1gh2Bv0WbACELEZAbAKK1gh2Bv0WbAiELAf0LAiELAm0LAiELEpAbAKK1gh2Bv0WTAxATQmJCcmNTQ2NzUzFRYWFSM0JiMiBhUUFgQWFhUUBgcVIzUmJjUzFBYzMjYDI3n+2lbDy6aVo8a5jXlxhnsBOLBWw6mVut+6mox+ggEqUFhKK2KzgqwQ2dsVwohia1lQQVhQZYhbgqYQ4eETwpRmclsAAQA+//UCmgMgACYAdACwAEVYsA4vG7EOGD5ZsABFWLAZLxuxGRI+WbIAGQ4REjl8sAAvGLaAAJAAoAADXbAOELEHArAKK1gh2Bv0WbIKAAcREjmwABCxJgKwCitYIdgb9FmyFCYAERI5sBkQsSACsAorWCHYG/RZsh0mIBESOTAxATMyNjU0JiMiBhUjNDYzMhYVFAYHFhUUBiMiJjUzFBYzMjY1NCcjAQlUSkg/RjlLnaN8iZxGQpWqiISmnk9DRkmcWAHLPTAtOjMpYnt5aDdbGSmPan1+ay08PDNxAgACADYAAAK7AxUACgAOAEoAsABFWLAJLxuxCRg+WbAARViwBC8bsQQSPlmyAQkEERI5sAEvsQICsAorWCHYG/RZsAbQsAEQsAvQsggLBhESObINCQQREjkwMQEzFSMVIzUhJwEzATMRBwJQa2ud/okGAXmh/oTfEQErgqmpZgIG/hYBIRwAAAEAW//1AqcDFQAbAGQAsABFWLABLxuxARg+WbAARViwDS8bsQ0SPlmwARCxBAmwCitYIdgb9FmyBw0BERI5sAcvsRkCsAorWCHYG/RZsgUHGRESObANELAR0LANELETArAKK1gh2Bv0WbAHELAb0DAxExMhFSEHNjMyFhUUBiMiJiczFjMyNjU0JiMiB3AyAd7+oxZBSoCPoIZ5pwabCoFBSE5KSTsBgwGShKodiXl8kX5lY0tEPk0rAAIAVv/1AqsDHgATAB8AUQCwAEVYsAAvG7EAGD5ZsABFWLAMLxuxDBI+WbAAELEBArAKK1gh2Bv0WbIGDAAREjmwBi+xFAKwCitYIdgb9FmwDBCxGwKwCitYIdgb9FkwMQEVIwQHNjMyFhUUBiMiJjU1NDY3AyIGBxUUFjMyNjQmAigR/vQXSHJ2h5+Ei6fezX4zTRFTPz1ORwMegwLbTZF3dJqmlzPQ5AX+biwgIlRVT3xMAAEAOgAAAqUDFQAGADMAsABFWLAFLxuxBRg+WbAARViwAi8bsQISPlmwBRCxBAKwCitYIdgb9FmyAAUEERI5MDEBASMBITUhAqX+o6YBXf47AmsCu/1FApOCAAMAT//1Ap8DIAATAB4AKAB9ALAARViwES8bsREYPlmwAEVYsAYvG7EGEj5ZsiQGERESObAkL7bfJO8k/yQDXbYPJB8kLyQDXbL/JAFxtA8kHyQCcrEXArAKK1gh2Bv0WbICJBcREjmyDBckERI5sAYQsR0CsAorWCHYG/RZsBEQsR8CsAorWCHYG/RZMDEBFAcWFRQGICY1NDY3JjU0NjMyFgM0JiMiBhUUFjI2AyIGFRQWMjY0JgKLd4ug/vCgSkB3l31+l4lOPj9LTH5MjDc/P3A/QAJDdjc7g2p5eWpCYRs3dmd2dv46NDo6NDU6OgHwNTAuODhcNwACAEn/+QKVAyAAEgAeAF0AsABFWLAILxuxCBg+WbAARViwDy8bsQ8SPlmyAg8IERI5sAIvtg8CHwIvAgNdsA8QsRACsAorWCHYG/RZsAIQsRMCsAorWCHYG/RZsAgQsRkCsAorWCHYG/RZMDEBBiMiJjU0NjMyFhcVEAUHNTI2JzI3NTQmIyIGFRQWAfZFZXaNo4GJnAP+czeWhHteKk88O0xKAUBBin55oKWUPf5kFAF/Yp5HPFNQVENBTgAAAQCKAAADrgSNAAsAVwCwAEVYsAYvG7EGHD5ZsABFWLAELxuxBBI+WbAL0LALL7LfCwFdsh8LAV2xAAGwCitYIdgb9FmwBBCxAgGwCitYIdgb9FmwBhCxCAGwCitYIdgb9FkwMQEhESEVIREhFSERIQNX/ewCa/zcAx79mwIUAg7+iZcEjZn+sgAAAwAe/koEEQROACkANwBEAJQAsABFWLAmLxuxJho+WbAARViwFi8bsRYUPlmwJhCwKdCwKS+xAAOwCitYIdgb9FmyCBYmERI5sAgvsg4IFhESObAOL7SQDqAOAl2xNwGwCitYIdgb9FmyHDcOERI5siAIJhESObAWELEwAbAKK1gh2Bv0WbAIELE7AbAKK1gh2Bv0WbAmELFCAbAKK1gh2Bv0WTAxASMWFxUUBgYjIicGFRQXMxYWFRQGBiMiJjU0NjcmNTQ3JjU1NDYzMhchAQYGFRQWMzI2NTQmJyMDFBYzMjY1NTQmIgYVBBGXOgFvw3hPSTR6t8jOjfSX0f9eVDhzrvG7UEcBb/08ODyUg5LNaGzvdIxpZ4qK0ooDp1RpGWKmXhUqQFACAZWPVKFgm3pTiiovSnxSasULncoU+/gaXTdKWXJMSkECAqVTe3pYEld4eFoAAgCxAAAE4wWvABYAHgBjshgfIBESObAYELAE0ACwAEVYsAMvG7EDHj5ZsABFWLABLxuxARI+WbAARViwDy8bsQ8SPlmyFwMBERI5sBcvsQABsAorWCHYG/RZsgkXABESObADELEdAbAKK1gh2Bv0WTAxAREjESEyFhUUBxYTFRYXFSMmJzU0JiMlITI2NRAhIQFywQIO8Pvt3gUCQcY7A4x//p4BOaKd/s/+uQJ0/YwFr9LM5WNF/vqcjT0YNqyLeI+dfIQBAAABALIAAAUdBbAADABpALAARViwBC8bsQQePlmwAEVYsAgvG7EIHj5ZsABFWLACLxuxAhI+WbAARViwCy8bsQsSPlmyBgIEERI5fLAGLxi0YwZzBgJdtDMGQwYCXbKTBgFdsQEBsAorWCHYG/RZsgoBBhESOTAxASMRIxEzETMBMwEBIwIjscDAlgH97/3UAlXrAo79cgWw/X4Cgv0+/RIAAQCSAAAEFAYAAAwAVACwAEVYsAQvG7EEID5ZsABFWLAILxuxCBo+WbAARViwAi8bsQISPlmwAEVYsAsvG7ELEj5ZsgcIAhESObAHL7EAAbAKK1gh2Bv0WbIKAAcREjkwMQEjESMRMxEzATMBASMBzIC6un4BO9v+hgGu2wH1/gsGAPyOAaz+E/2zAAABALIAAAT6BbAACwBMALAARViwAy8bsQMePlmwAEVYsAcvG7EHHj5ZsABFWLABLxuxARI+WbAARViwCi8bsQoSPlmyAAMBERI5sgUDARESObIJAAUREjkwMQERIxEzETMBMwEBIwFywMAMAmPx/WsCve0Ctf1LBbD9eQKH/Tv9FQAAAQCSAAAD8QYYAAwATACwAEVYsAQvG7EEID5ZsABFWLAILxuxCBo+WbAARViwAi8bsQISPlmwAEVYsAsvG7ELEj5ZsgAIAhESObIGCAIREjmyCgYAERI5MDEBIxEjETMRMwEzAQEjAVAEuroBAYrw/isB/+QB8/4NBhj8dQGt/g39uQAAAgCKAAAEHwSNAAoAFABIsgIVFhESObACELAU0ACwAEVYsAEvG7EBHD5ZsABFWLAALxuxABI+WbABELELAbAKK1gh2Bv0WbAAELEMAbAKK1gh2Bv0WTAxMxEhMhYWFxUUACEDETMyNjU1NCYjigFpovuMA/7J/vmepLrGvbcEjYX2n038/tYD9Pyj0MBAwM0AAQBg//AEMASdABwATrIDHR4REjkAsABFWLALLxuxCxw+WbAARViwAy8bsQMSPlmwCxCwD9CwCxCxEgGwCitYIdgb9FmwAxCxGQGwCitYIdgb9FmwAxCwHNAwMQEGBiMiABE1NDY2MzIWFyMmJiMiBgcVFBYzMjY3BDAU/NHg/vF755jM9xO5Eo1+macBn5eHjRQBebvOAScBA16k+YjTu4J0y71qvc9vgwADAIoAAAPvBI0ADgAWAB4AawCwAEVYsAEvG7EBHD5ZsABFWLAALxuxABI+WbIXAAEREjmwFy+yvxcBXbQfFy8XAl203xfvFwJdsQ8BsAorWCHYG/RZsggPFxESObAAELEQAbAKK1gh2Bv0WbABELEeAbAKK1gh2Bv0WTAxMxEhMhYVFAYHFhYVFAYHAREhMjY1NCMlMzI2NTQnI4oBltHeX1hjdNrJ/vcBBnN66/746mx85e0EjaObUX4hGJVlnq4BAhL+hWJVxI1VU6gFAAIAEwAABHAEjQAHAAoARwCwAEVYsAQvG7EEHD5ZsABFWLACLxuxAhI+WbAARViwBi8bsQYSPlmyCQQCERI5sAkvsQABsAorWCHYG/RZsgoEAhESOTAxASEDIwEzASMBIQMDRv34br0B36YB2Lz9xgGRxwEX/ukEjftzAa4B/QD//wBQAo0CnQW4AwcAcQAAApgAEwCwAEVYsAovG7EKHj5ZsBDQMDEA//8ANgKYArsFrQMHAJMAAAKYABMAsABFWLAJLxuxCR4+WbAN0DAxAP//AFsCjQKnBa0DBwCUAAACmAAQALAARViwAS8bsQEePlkwMf//AFYCjQKrBbYDBwCVAAACmAATALAARViwAC8bsQAePlmwFNAwMQD//wA6ApgCpQWtAwcAlgAAApgAEACwAEVYsAUvG7EFHj5ZMDH//wBPAo0CnwW4AwcAlwAAApgAGQCwAEVYsBEvG7ERHj5ZsBfQsBEQsB/QMDEA//8ASQKRApUFuAMHAJgAAAKYABMAsABFWLAILxuxCB4+WbAZ0DAxAAABAH7/6wUdBcUAHgBOsgwfIBESOQCwAEVYsAwvG7EMHj5ZsABFWLADLxuxAxI+WbAMELAQ0LAMELETAbAKK1gh2Bv0WbADELEbAbAKK1gh2Bv0WbADELAe0DAxAQYAIyIkAic1NBIkMzIAFyMmJiMiAhEVFBIWMzI2NwUcGP7b7rH+4aIBnQEbsu0BLxnBGL+dwOpuyH2hsBoBzt/+/LQBR8tE0wFKs/7646Oo/sv+/jeh/wCQnakAAQB+/+sFHgXEACIAcLIMIyQREjkAsABFWLAMLxuxDB4+WbAARViwAy8bsQMSPlmyEAMMERI5sBAvsAwQsRMBsAorWCHYG/RZsAMQsRsBsAorWCHYG/RZsiIMAxESObAiL7Q/Ik8iAl20DyIfIgJdsR8BsAorWCHYG/RZMDElBgQjIiQCJzU0EiQzMgQXIyYmIyICBwcUEhYzMjY3ESE1IQUeQ/7jsLv+1qgDmwEctfEBISLAHrqctewKAXjThXK1Kv6wAg++YXK0AUfSLdsBTrbl2pWM/tzyRqz+9ow6MAFGmwAAAgCyAAAFEQWwAAsAFQBIsgMWFxESObADELAV0ACwAEVYsAEvG7EBHj5ZsABFWLAALxuxABI+WbABELEMAbAKK1gh2Bv0WbAAELENAbAKK1gh2Bv0WTAxMxEhMgQSFxUUAgQHAxEzMgARNTQAI7IBscEBOLEErf7Cy+nf6gET/vfoBbCs/sTIPtD+wbECBRL7iwEqAQMk/AEoAAIAfv/rBV8FxQARACIASLIEIyQREjmwBBCwH9AAsABFWLANLxuxDR4+WbAARViwBC8bsQQSPlmwDRCxFgGwCitYIdgb9FmwBBCxHwGwCitYIdgb9FkwMQEUAgQjIiQCJzU0EiQzMgQSFwc0AiYjIgYGBxUUEhYzMhI1BV+i/uKvq/7hpgKkASGrrQEgowG/bsd9eMZyAXHJecHvAsLO/rC5uQFKyDfNAU+8uf60zAWiAQCPj/6cNaD+/pIBO/8AAAIAfv8EBV8FxQAVACYAT7IIJygREjmwCBCwI9AAsABFWLARLxuxER4+WbAARViwCC8bsQgSPlmyAwgRERI5sBEQsRoBsAorWCHYG/RZsAgQsSMBsAorWCHYG/RZMDEBFAIHFwclBiMiJAInNTQSJDMyBBIVJzQCJiMiBgYHFRQSFjMyEjUFX6mU+oP+zDk8q/7gpAOiASKsrgEhor9ux314x3EBccl5we8CwtT+rFrDefMMugFGxjrMAVC+u/6wzgGjAQGPkP+cM6D+/pIBO/8AAAEAoAAAAskEjQAGADMAsABFWLAFLxuxBRw+WbAARViwAC8bsQASPlmyBAAFERI5sAQvsQMBsAorWCHYG/RZMDEhIxEFNSUzAsm5/pACCh8DpouoygAAAQCDAAAEIASgABgAVrIJGRoREjkAsABFWLARLxuxERw+WbAARViwAC8bsQASPlmxFwGwCitYIdgb9FmwAtCyFhcRERI5sgMRFhESObARELEJAbAKK1gh2Bv0WbARELAM0DAxISE1ATY3NzQmIyIGFSM0NjYzMhYVFAcBIQQg/IcB/X0KA31mepW5eNJ+u+HF/oYCeIMByXNUNVRsjnVwv2y4mLG0/qwAAQAP/qMD3gSNABgAUQCwCy+wAEVYsAIvG7ECHD5ZsQEBsAorWCHYG/RZsATQsgULAhESObAFL7ALELEQAbAKK1gh2Bv0WbAFELEXAbAKK1gh2Bv0WbIYFwUREjkwMQEhNSEVARYWFRQAIyInNxYzMjY1NCYjIzUC5P10A3L+gLLi/sz/ytI0pbG017nAPAP0mXb+bBj2s/n+2meLWMqlq6VnAAACAD7+tgSgBI0ACgAOAEwAsABFWLAJLxuxCRw+WbAARViwAi8bsQISPlmwAEVYsAYvG7EGEj5ZsQABsAorWCHYG/RZsAYQsAXQsAUvsAAQsAzQsg0JAhESOTAxJTMVIxEjESE1ATMBIREHA9vFxbr9HQLWx/08Agoclpf+twFJbQQh/AkC/DUAAQBl/qAEBQSMABsAUQCwDS+wAEVYsAEvG7EBHD5ZsQQBsAorWCHYG/RZsgcNARESObAHL7EYAbAKK1gh2Bv0WbIFBxgREjmwDRCxEgGwCitYIdgb9FmwBxCwG9AwMRMTIRUhAzY3NhIVFAAjIic3FjMyNjU0JiMiBgeGZgMU/X42b5XI8f7g8eCvOoLTmb+lh2p1IgF0Axir/nRAAgL+9eHv/uJyi2XPpI+2OlMAAQBK/rYD8gSNAAYAJgCwAS+wAEVYsAUvG7EFHD5ZsQMBsAorWCHYG/RZsgADBRESOTAxAQEjASE1IQPy/aC6Alf9GwOoBCP6kwU/mAAAAgCC/qkEPwShABgAJQBOALAUL7AARViwDC8bsQwcPlmwFBCxAAGwCitYIdgb9FmyBRQMERI5sAUvsgMFDBESObEaAbAKK1gh2Bv0WbAMELEgAbAKK1gh2Bv0WTAxBTI2NwYjIgI1NDY2MzIAExUUAgQjIic3FhMyNjc1NCYjIgYVFBYB37HcFXe30v910oTrAQUCkv7zr592JnrgaZ8ioZJ/mKO/9NlpARTinOx+/tz+9vrc/rquPI4yAfxcUpTFxcOrlckAAQCpAAAFCAXEABMAVLIAFBUREjkAsABFWLALLxuxCx4+WbAARViwBy8bsQcePlmwAEVYsAQvG7EEEj5ZsABFWLAPLxuxDxI+WbALELEAAbAKK1gh2Bv0WbIICwQREjkwMQEiBgcRIxEzFzY2MzIWFxEjESYmAwGN3S7AtwhQ9orq5ALBAZ4FH6WF/AsFsM5udP75/DMDy6upAAEAqf/sBQgFsAATAFSyDBQVERI5ALAARViwBy8bsQcePlmwAEVYsBAvG7EQHj5ZsABFWLADLxuxAxI+WbAARViwEy8bsRMSPlmyAAcDERI5sAMQsQwBsAorWCHYG/RZMDElBgYjIgI1ETMRFBYzMjY3ETMRIwRJTfGN6+rAoauA4THBt61bZgEB/gPF/DqqsItzBCL6UAAAAgB0/+wE+QXEAB8AKQB8shEqKxESObARELAo0ACwAEVYsBgvG7EYHj5ZsABFWLAGLxuxBhI+WbAARViwAC8bsQASPlmyAhgGERI5sg0YBhESObANL7AYELERAbAKK1gh2Bv0WbIUDRgREjmwDRCxIQGwCitYIdgb9FmwBhCxJwGwCitYIdgb9FkwMSEmJwYHBiMiJDU0JCUhNTQmIyIGFSM0JDMyABURFBcVAxEhBAYVFBYgNgQyFgeEyTxB0P75ATcBTAEdtaqpubwBLPv6ARsm5f8A/wDhpQEc8jJeeCIK5bvj1gOTmKyOg8bw/vzp/SaZVBABQwFnAoCPe45nAAIAdv/rBSAFwwAUABwAZbIIHR4REjmwCBCwFdAAsABFWLAILxuxCB4+WbAARViwAC8bsQASPlmyGQgAERI5sBkvsQwBsAorWCHYG/RZsAAQsRABsAorWCHYG/RZshIIABESObAIELEVAbAKK1gh2Bv0WTAxBSAAETU0EiQXBAATFSEUEjMyNxcGASICByE1NCYC6/7a/rGdARmtARkBKwP8F+bO2bRs1/7Mst8PAybJFQF7AUtUyAFDswEC/rX+wpL2/tyubeEFNP8A3SXV4wABAKkAAAgIBcQAIwB4shckJRESOQCwAEVYsBUvG7EVHj5ZsABFWLAbLxuxGx4+WbAARViwES8bsREePlmwAEVYsAUvG7EFEj5ZsABFWLAOLxuxDhI+WbAARViwHy8bsR8SPlmwGxCxAAGwCitYIdgb9FmwCtCyEhUFERI5shgVBRESOTAxASIGBxcRIxE0JiMiBgcRIxEzFzY2MzIWFzY2MzIWFREjETQmBih+xiwBwYuUfccswLcHSNuGjMQwSvKQ2dPAjQUfl3sX/AoD2aSimHn78gWwumBubn1vfPf2/CkD2aWhAAIAeP/rBIkEoQALABkAOwCwAEVYsAgvG7EIHD5ZsABFWLADLxuxAxI+WbAIELEPAbAKK1gh2Bv0WbADELEWAbAKK1gh2Bv0WTAxARAAIAADNRAAIAATJzQmIyIGBxUUFjMyNjcEif7o/iL+5gEBGQHeARkBurKdm7ICtpuasQICPP7q/sUBPAEUFAEUAT7+xP7rDcri4MU0yeXdygAAAQA7AAAD0gWwAAYAMwCwAEVYsAUvG7EFHj5ZsABFWLABLxuxARI+WbAFELEDAbAKK1gh2Bv0WbIAAwUREjkwMQEBIwEhNSED0v2+ugJA/SUDlwVI+rgFGJgAAgCM/+wENAYAABAAGwBmshQcHRESObAUELAN0ACwCS+wAEVYsA0vG7ENGj5ZsABFWLAELxuxBBI+WbAARViwBy8bsQcSPlmyBg0EERI5sgsNBBESObANELEUAbAKK1gh2Bv0WbAEELEZAbAKK1gh2Bv0WTAxARQGBiMiJwcjETMRNjMyEhEnNCYjIgcRFjMyNgQ0b8mA0XAPoLlwxcnxuaOMt1BVtIqjAhKf/IuVgQYA/cOL/tP+/we01qr+LKvYAAABAFz/7APvBE4AHQBLsgAeHxESOQCwAEVYsBAvG7EQGj5ZsABFWLAILxuxCBI+WbEAAbAKK1gh2Bv0WbAIELAD0LAQELAU0LAQELEXAbAKK1gh2Bv0WTAxJTI2NzMOAiMiADU1NDY2MzIWFyMmJiMiBhUVFBYCQGOUCLAFeMRu3/77dtuTtvEIsAiPaI+bnYN4Wl6oYwEq/CCd+YbarmmHzr8hvMkAAgBb/+wEAAYAABEAHABmshodHhESObAaELAE0ACwBy+wAEVYsAQvG7EEGj5ZsABFWLANLxuxDRI+WbAARViwCS8bsQkSPlmyBgQNERI5sgsEDRESObANELEVAbAKK1gh2Bv0WbAEELEaAbAKK1gh2Bv0WTAxEzQ2NjMyFxEzESMnBiMiJiYnNxQWMzI3ESYjIgZbcc6Avm+5oQ5vynzLdQG5qIqvUlOsjacCJp/8jYICNPoAeIyM+5gGsdifAfGZ1gACAFv+VgQABE4AGwAmAH+yHycoERI5sB8QsAvQALAARViwAy8bsQMaPlmwAEVYsAYvG7EGGj5ZsABFWLALLxuxCxQ+WbAARViwGC8bsRgSPlmyBQMYERI5sAsQsRIBsAorWCHYG/RZshYDGBESObAYELEfAbAKK1gh2Bv0WbADELEkAbAKK1gh2Bv0WTAxEzQSMzIXNzMRBgIjIiYnNxYWMzI2NTUGIyICNRcUFjMyNxEmIyIGW/jGzG8PnQL04FbISDc/n0+Vim/Bwvq5pouvU1OtjqUCJvYBMpSA/A7v/v03MooqMrCoKIEBOPQHsNmhAeud1wACAFr/7AREBE4AEAAcADgAsABFWLAELxuxBBo+WbAARViwDC8bsQwSPlmxFAGwCitYIdgb9FmwBBCxGgGwCitYIdgb9FkwMRM0NjYzMgAVFRQGBiMiJiYnNxQWMzI2NTQmIyIGWoDjkN0BGn7lko/jgQK5r42OrrGNi68CJ5z/jP7M+w6d/IyI+ZoKsN7gxK/g3gAAAgCM/mAEMgROABAAGwBwshkcHRESObAZELAN0ACwAEVYsA0vG7ENGj5ZsABFWLAKLxuxCho+WbAARViwBy8bsQcUPlmwAEVYsAQvG7EEEj5ZsgYNBBESObILDQQREjmwDRCxFAGwCitYIdgb9FmwBBCxGQGwCitYIdgb9FkwMQEUBgYjIicRIxEzFzYzMhIXBzQmIyIHERYzMjYEMm7IgcVxuZ8PdMrB7gq4qY+oVFOrjKoCEZ78i3399wXafZH+6eonsNuV/fuU3wAAAgBb/mAD/wROAA8AGgBtshgbHBESObAYELAD0ACwAEVYsAMvG7EDGj5ZsABFWLAGLxuxBho+WbAARViwCC8bsQgUPlmwAEVYsAwvG7EMEj5ZsgUDDBESObIKAwwREjmxEwGwCitYIdgb9FmwAxCxGAGwCitYIdgb9FkwMRM0EjMyFzczESMRBiMiAjUXFBYzMjcRJiMiBlv3zMRvDqC5cLrH+rmqjKZWWKKOqgIl9QE0hnL6JgIEeAE19geu35MCEY/fAAIAXf/sA/METgAUABwAZbIIHR4REjmwCBCwFdAAsABFWLAILxuxCBo+WbAARViwAC8bsQASPlmyGQgAERI5sBkvtL8ZzxkCXbEMAbAKK1gh2Bv0WbAAELEQAbAKK1gh2Bv0WbAIELEVAbAKK1gh2Bv0WTAxBSIAJyc0NjYzMhIVFSEWFjMyNxcGASIGByE1NCYCceX+3QsBfN2A1ej9JAjCmaB4OYP+7nOYEQIgiRQBF+NOm/WK/v7wdJ3IWn9yA8qglhmDmgAAAgBg/lYD8gROABoAJQB/siMmJxESObAjELAL0ACwAEVYsAMvG7EDGj5ZsABFWLAGLxuxBho+WbAARViwCy8bsQsUPlmwAEVYsBcvG7EXEj5ZsgUDFxESObALELERAbAKK1gh2Bv0WbIVAxcREjmwFxCxHgGwCitYIdgb9FmwAxCxIwGwCitYIdgb9FkwMRM0EjMyFzczERQGIyImJzcWMzI2NTUGIyICNRcUFjMyNxEmIyIGYOjDynAQnfXhUq9BN3qPlYlvwL7rupWIr1JVqomWAiX6AS+Tf/wF6v8tKYpJp546gAEy+gi106AB7pvQAP//AFcAAAKGBbcABgASrQAAAwBn//AEkQSdAB0AJgAyAJqyLDM0ERI5sCwQsA7QsCwQsB/QALAARViwDS8bsQ0cPlmwAEVYsAAvG7EAEj5ZsABFWLAaLxuxGhI+WbIqDRoREjmyIQ0aERI5sgcqIRESObITISoREjmwABCxHgGwCitYIdgb9FmyFB4NERI5shYNABESObIcAA0REjmyGRQcERI5siAeFBESObANELEwAbAKK1gh2Bv0WTAxBSImNTQ2NzcnJjU0NjMyFhUUBwcBNjUzFAcXIycGJzI3AQcGFRQWAxQXFzc2NTQmIyIGAeir1k5oS0tdrZCGsZtJAQxFqH/H0l6X0ZFq/ttkTGsVPzZCU0hCOEgQpYFWhks2T2hsc5SWcJBvNP7jdJ3gptJhcZlLATNJO1RJXQMAOkY5MDxNNEVG//8AXQAABDMFxAIGABMAAP//AF7/7AP5BcQCBgAUAAD//wA1AAAEUAWwAgYAFQAA//8Amv/sBC0FsAIGABYAAP//AGT//wP4BcQABgAaAAD//wCH/+wEHgXEAAYAERQAAAAABgBOAAMAAQQJAAEADAAAAAMAAQQJAAIADgAMAAMAAQQJAAMANAAaAAMAAQQJAAQAHABOAAMAAQQJAAUALABqAAMAAQQJAAYAHACWAFIAbwBiAG8AdABvAFIAZQBnAHUAbABhAHIARwBvAG8AZwBsAGUAOgBSAG8AYgBvAHQAbwAgAFIAZQBnAHUAbABhAHIAOgAyADAAMQA1AFIAbwBiAG8AdABvACAAUgBlAGcAdQBsAGEAcgBWAGUAcgBzAGkAbwBuACAAMgAuADAAMAAxADAANAA3ADsAIAAyADAAMQA1AFIAbwBiAG8AdABvAC0AUgBlAGcAdQBsAGEAcgADAAAAAAAA/2oAZAAAAAAAAAAAAAAAAAAAAAAAAAAAAAEAAgAIAAL//wAPAAEAAAAMAAAAAAAAAAIACQAiADsAAQBCAFsAAQBpAG4AAgB8AJAAAQCZAJkAAQCbAJsAAQCdAJ0AAQCgAKMAAQC3ALsAAQAAAAEAAAAKADIATAAEREZMVAAaY3lybAAaZ3JlawAabGF0bgAaAAQAAAAA//8AAgAAAAEAAmNwc3AADmtlcm4AFAAAAAEAAAAAAAEAAQACAAYAKAABAAAAAQAIAAEACgAFACQASAACAAIABQAFAAAAIgA7AAEAAgAAAAMADAXuB2oAAQBkAAQAAAAtAMIAyADIAOYA9AD6AUwBWgFsAZYBwAHSAgACUgJ0Ap4CtALCAzgDQgOEA8ID7AR6BKwEtgS8BMoE0ATiBOgE9gUUBRoFLAU2BUAFSgVUBWYFeAWKBagFsgW8AAEALQABAAMACAAJABAAIgAjACQAJgAnACkALAAtADAAMQAyADMANQA2ADcAOAA5ADoAOwA8AEIAQwBGAEcATABQAFMAVQBXAFkAWwBcAIIAhACFAIcAigCLAKAAowABADX/2AAHACL/iABC/84ARP/FAE//7ABQ/8MAVP+wAFgACwADADcAFAA4ABIAOgAWAAEAEP8gABQAIP/DADD/9QA1/38ANv/vADf/qQA4/7sAOv+iAFD/9ABV/+8AVv/1AFf/zgBY/98AWwAMAH3/xAB//90AgP/NAIH/8QCC/8cAh//1AI//9QADADX/5QA3/+gAOv/JAAQACv/mADX/4wA+//QAXv/vAAoANQAUAET/7QBH/+4AUP/tAFb/7wBX/+YAWP/qAH3/8AB//+0AgP/wAAoAIv9WACv++AA1ABQAQv/eAET/6wBQ/+sAU//mAFb/6gBX/+gAo//AAAQAIgASADX/4wA5ABEAOv/kAAsAMP/hAET/5gBP/+kAUP/lAFb/6QBX/9gAWP/BAIX/5wCH/+cAj//mAKH/6AAUACIAEwAw/78ANf7tADb/ygA3/1EAOP9xADr/EQBW/9QAV/97AFj/pAB9/z8Af/+RAID/VACB/9oAgv87AIX/8QCH//IAj//xAKH/8wCjABMACAAi/+sANf/lADf/6gA5/+oAOv/VADv/6QB+//UAo//tAAoAIv92ACv/OAA5/+EAO//mAEL/9QBE//MAUP/zAFUADgBXAA8Ao//GAAUANf/VADf/5AA4/+wAOv/dAKMADgADADX/sAA3/+0AOv/QAB0AAf/YACL/sQAr/xAAMP/kADT/8AA1ABAANwAQADgADwA6ABAAQv+PAET/nQBP/5MAUP+dAFP/tQBU/4wAVv+hAFf/uABY/8cAWf+zAFv/xAB+/+0Af//xAIL/8QCD/7wAhf+5AIf/uQCP/7kAof+5AKP/rwACACL/6gCj/+sAEAAKABQAIv+1ADD/8wA+ABEAQv/SAET/1ABQ/9IAU//iAFb/5ABX//UAXgATAIX/2QCH/9kAj//ZAKH/2QCj/7QADwAKAA8AIv/VADUADgA+AAwAQv/fAET/4QBQ/+EAU//rAFb/7QBeAA4Ahf/nAIf/5wCP/+cAof/pAKP/ywAKADD/5wA3AA4ARP/mAFD/6wBW/+sAV//hAIX/6QCH/+cAj//nAKH/6QAjAAf/4gAKABQAC//PACL/ogAr/6AAMP/jADT/8AA1ABEANv+gADcAEgA4ABEAOQANADoAEgA+ABIAQv+3AET/vwBH/+oAT//YAFD/vwBT/9gAVP/GAFX/6gBW/9kAV//sAFn/6QBb/+IAXgATAH7/7wB///MAgv/zAIX/ywCH/8sAj//LAKH/zQCj/6sADAAiAA0AMP/mAET/6wBQ/+sAVv/tAFf/5QBY/+UAhf/sAIf/7ACP/+sAof/tAKMADQACACv/7gA2/+4AAQBX//EAAwBX//UAWf/xAFv/8QABAFf/8wAEAAoAFAA+ABIARP/oAF4AEwABAET/7AADAFf/8QBZ/+sAW//wAAcAQv/YAET/7QBHAA8AUP/sAFUAMgBXABIAWAARAAEAUP/sAAQAQv/xAET/8wBHAA0AUP/xAAIARP/sAFD/7AACAET/8ABQ//AAAgAr/+wANv/sAAIAfQANAIAADQAEAH3/7gB///UAgP/xAIL/8gAEAH3/5QB///EAgP/rAIL/6QAEAH3/6gB+/+wAgP/xAIL/7gAHAH3/tAB//9UAgP+3AIH/7ACC/7sAhf/wAIf/7wACAIX/6wCH/+sAAgB///UAgP/uAAkAff+/AH//2ACA/8cAgf/sAIL/wACF//IAh//yAI//8gCh//IAAQA0AAQAAAAVAGIAbAB2AIQAjgCYAKIAuADOAOQA8gEIARIBHAEmATABOgFEAU4BYAFyAAEAFQAiACcALAAtADAAMQA1ADcAOAA5ADoAQgBDAEQARgBHAE8AUABTAFcAWAACAAP/iAAI/4gAAgAN/xYAD/8WAAMADv/AAGT/wABl/8AAAgAD/rAACP6wAAIADf+aAA//mgACAA3+vAAP/rwABQAN/yYADv8YAA//JgBk/xgAZf8YAAUADf8fAA7/2wAP/x8AZP/bAGX/2wAFAA3/hQAO/8QAD/+FAGT/xABl/8QAAwAO/9IAZP/SAGX/0gAFAA3/LQAO/8wAD/8tAGT/zABl/8wAAgAD/70ACP+9AAIAA//jAAj/4wACAAP/9QAI//UAAgAD//IACP/yAAIAAwAQAAgAEAACAAP/mAAI/5gAAgAD/3gACP94AAQAAwAQAAgAEAAN/4UAD/+FAAQAAwAPAAgADwAN/5UAD/+VAAIADf+EAA//hAACACAABAAAACwAOAACAAQAAAAAAAD/lQAAAAAAAP9WAAEABAADAAgADQAPAAEADQADAAEAAAABAAIABgADAAMAAwAIAAgAAwANAA0AAgAOAA4AAQAPAA8AAgBkAGUAAQAAAAEAAAAKANIBygAEREZMVAAaY3lybAAaZ3JlawAabGF0bgAeAFgAAAAoAAZBWkUgAFRDUlQgAFRNT0wgAFROQVYgAFRST00gAFRUVVIgAH4AAP//ABMAAAABAAIAAwAEAAYABwAIAAkACgALAAwADQAOAA8AEAARABIAEwAA//8AEgAAAAEAAgADAAYABwAIAAkACgALAAwADQAOAA8AEAARABIAEwAA//8AEwAAAAEAAgADAAUABgAHAAgACQAKAAsADAANAA4ADwAQABEAEgATABRjMnNjAHpkbGlnAIBkbm9tAIZmcmFjAIxsaWdhAJZsaWdhAJ5sbnVtAKRudW1yAKpvbnVtALBwbnVtALZzYWx0ALxzbWNwAMJzczAxAMhzczAzAM5zczA0ANRzczA1ANpzczA2AOBzczA3AOZ0bnVtAOx1bmljAPIAAAABAAAAAAABAAMAAAABABQAAAADABEAEgATAAAAAgAEAAUAAAABAAUAAAABABAAAAABABUAAAABAA0AAAABAA8AAAABAAYAAAABAAEAAAABAAcAAAABAAgAAAABAAkAAAABAAoAAAABAAsAAAABAAwAAAABAA4AAAABAAIAFwAwAKYA+gFoAZYBvAHqAgQCGAIsAj4CWAKaArgC1gMIAzoDaAN8A6wDzgOsA84AAQAAAAEACAACAFIAJgCRAMgAewB6AHkAeAB3AHYAdQB0AHMAcgCjAKIAoQCgAJkAkACPAI4AjQCMAIsAigCJAIgAhwCGAIUAhACDAIIAgQCAAH8AfgB9AHwAAgAEAAUABQAAAAcABwABABEAGgACACIAOwAMAAEAAAABAAgAAgA8ABsAyACjAKIAoQCgAJkAkACPAI4AjQCMAIsAigCJAIgAhwCGAIUAhACDAIIAgQCAAH8AfgB9AHwAAgACAAcABwAAAEIAWwABAAEAAAABAAgAAgBEAB8AuQC6ALsAtwC4ALkAIwAkACUAugAnACgAKQAqACsALAAtALsAtwAwADEAMgAzADQANQC4ADcAOAA5ADoAOwACAAUAIgAiAAAAJgAmAAEALgAvAAIANgA2AAQAQgBbAAUABAAAAAEACAABAB4AAgAKABQAAQAEAGkAAgBHAAEABABuAAIAVQABAAIARwBUAAQAAAABAAgAAQBEAAIACgAUAAEABABqAAIASgABAAQAbAACAEoABAAAAAEACAABAB4AAgAKABQAAQAEAGsAAgBNAAEABABtAAIATQABAAIARwBpAAEAAAABAAgAAgAKAAIAnACaAAEAAgAsAEgAAQAAAAEACAABAAYAUgABAAEASAABAAAAAQAIAAEABgBoAAEAAQAzAAEAAAABAAgAAgAcAAIAnACdAAEAAAABAAgAAgAKAAIAngCfAAEAAgAsAEwAAQAAAAEACAACAB4ADACrAK0ArACuAK8AvgC/AMAAwQDCAMMAxAABAAwAJAAlACgAMAAyAEMARABFAEgAUABRAFIAAQAAAAEACAACAAwAAwDFAMYAxgABAAMARgBIAMEAAQAAAAEACAACAGYACAC8ALAAsQCyALMAtAC1ALYAAQAAAAEACAACABYACAAYABIAEwAUABUAFgAaABEAAQAIAL0AxwDJAMoAywDMAM0AzgABAAAAAQAIAAIAFgAIAM4AxwDJAMoAywDMAL0AzQABAAgAEQASABMAFAAVABYAGAAaAAEAAAABAAgAAgAWAAgAEgATABQAFQAWABgAGgARAAIAAgCwALYAAAC8ALwABwABAAAAAQAIAAEABgBWAAEAAQAQAAYAAAABAAgAAwABABIAAQBsAAAAAQAAABYAAgADAGYAZgAAAG8AcQABAJIAmAAEAAEAAAABAAgAAgA8AAoApABjAGAAYQClAKYApwCoAKkAqgABAAAAAQAIAAIAGgAKAHEAcABvAJIAkwCUAJUAlgCXAJgAAgABABEAGgAA';

var STATE = {
  token: sessionStorage.getItem('maarc_token') || '',
  stats: null, appts: [], patients: [], payments: [], testimonials: [],
  gallery: { categories: [], items: [] }, settings: null, visits: null
};
var ACTIVE = 'home';
var MODE = 'cloud';

function api(action, payload){
  var body = payload || {};
  return fetch('api.php?action=' + encodeURIComponent(action), {
    method: 'POST',
    headers: {'Content-Type': 'application/json;charset=utf-8'},
    body: JSON.stringify(body)
  })
  .then(function(r){ return r.json(); })
  .then(function(j){
    if(j && j.error === 'auth'){ toast('Session expired — please log in again'); showLogin(); throw new Error('auth'); }
    return j;
  })
  .catch(function(err){ if(err && err.message==='auth') throw err; toast('Network error — did you run install.php once?'); throw err; });
}

function esc(s){ return String(s==null?'':s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function money(n){
  n = parseFloat(n)||0;
  return '₹' + n.toLocaleString('en-IN', {maximumFractionDigits:2});
}
function today(){ var d=new Date(); return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0'); }

/* ================= login / logout ================= */
function showLogin(){
  document.getElementById('appView').style.display='none';
  document.getElementById('loginView').style.display='flex';
  sessionStorage.removeItem('maarc_token');
  STATE.token='';
}
function setHeadH(){
  var h = document.getElementById('appHeader') || document.querySelector('#appView header');
  if(h) document.documentElement.style.setProperty('--head-h', h.offsetHeight + 'px');
}
function showApp(){
  document.getElementById('loginView').style.display='none';
  document.getElementById('appView').style.display='block';
  setHeadH();
  window.addEventListener('resize', setHeadH);
  loadAll();
  setTimeout(function(){
    updateApptBadge();
    startLivePolling();
    var nb = document.getElementById('notifBtn');
    if(nb && 'Notification' in window && Notification.permission === 'granted'){ notifEnabled = true; nb.textContent = '\u2705 Notifications On'; }
  }, 600);
}
document.getElementById('loginBtn').addEventListener('click', doLogin);
document.getElementById('loginPw').addEventListener('keydown', function(e){ if(e.key==='Enter') doLogin(); });
function doLogin(){
  var user = document.getElementById('loginUser').value;
  var pw = document.getElementById('loginPw').value;
  var err = document.getElementById('loginErr');
  err.textContent='';
  if(!user){ err.textContent='Please enter the username'; return; }
  if(!pw){ err.textContent='Please enter the password'; return; }
  document.getElementById('loginBtn').disabled=true;
  api('login', {username:user, password:pw}).then(function(j){
    document.getElementById('loginBtn').disabled=false;
    if(j && j.ok){
      STATE.token = j.token;
      sessionStorage.setItem('maarc_token', STATE.token);
      if(j.url) sessionStorage.setItem('maarc_url', j.url);
      toast('Welcome, Dr. Gafur 👋');
      showApp();
    } else {
      err.textContent = (j && j.error) ? j.error : 'Login failed';
    }
  }).catch(function(){ document.getElementById('loginBtn').disabled=false; });
}
document.getElementById('logoutBtn').addEventListener('click', function(){ api('logout'); showLogin(); toast('Logged out'); });
document.getElementById('notifBtn').addEventListener('click', function(){ enableNotifications(); });

/* ================= data loading ================= */
/* ================= LIVE APPOINTMENT NOTIFICATIONS (PWA) ================= */
var lastNewCount = -1;
var notifEnabled = false;
function updateApptBadge(){
  var n = 0;
  STATE.appts.forEach(function(a){ if(a.status === 'New') n++; });
  var b = document.getElementById('apptBadge');
  if(b){
    if(n > 0){ b.textContent = n; b.style.display = ''; }
    else { b.style.display = 'none'; }
  }
  return n;
}
function pollAppointments(){
  api('listAppointments').then(function(j){
    if(!j || !j.ok) return;
    var n = 0;
    j.items.forEach(function(a){ if(a.status === 'New') n++; });
    if(lastNewCount === -1){ lastNewCount = n; }
    else if(n > lastNewCount){
      var added = n - lastNewCount;
      lastNewCount = n;
      toast(added + ' new appointment' + (added > 1 ? 's' : '') + ' received \u2705');
      if(notifEnabled && 'Notification' in window && Notification.permission === 'granted'){
        try{
          new Notification('MAARC \u2014 New Appointment', { body: added + ' new booking just arrived. Tap to open.', icon: 'icons/icon-192.png', tag: 'maarc-appt' });
        }catch(e){}
      }
      loadAll();
    } else {
      lastNewCount = n;
    }
    updateApptBadge();
  }).catch(function(){});
}
function enableNotifications(){
  if(!('Notification' in window)){ toast('Notifications are not supported on this browser/app'); return; }
  var done = function(p){
    if(p === 'granted'){ notifEnabled = true; toast('Notifications enabled \u2713'); }
    else if(p === 'denied'){ toast('Notification permission was blocked \u2014 allow it in your browser settings (lock icon \u2192 site settings \u2192 notifications \u2192 allow)'); }
    else { toast('Notification permission not granted yet'); }
  };
  try{
    var r = Notification.requestPermission();
    if(r && typeof r.then === 'function'){ r.then(done); } else { done(r); }
  }catch(e){ done('denied'); }
}
function startLivePolling(){
  if(window.__pollTimer) clearInterval(window.__pollTimer);
  pollAppointments();                       /* first check right away */
  window.__pollTimer = setInterval(pollAppointments, 45000);  /* every 45s */
  document.addEventListener('visibilitychange', function(){
    if(!document.hidden && window.__pollTimer) pollAppointments();
  });
}
/* register service worker (PWA app) — needs HTTPS or localhost */
if('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1')){
  window.addEventListener('load', function(){
    navigator.serviceWorker.register('sw.js').catch(function(){});
  });
}

function loadAll(){
  api('getAll').then(function(j){
    if(!j || !j.ok) return;
    STATE.stats = j.stats;
    STATE.appts = j.appointments || [];
    STATE.patients = j.patients || [];
    STATE.payments = j.payments || [];
    STATE.testimonials = j.testimonials || [];
    STATE.gallery = j.gallery || {categories:[], items:[]};
    STATE.settings = (j.settings && j.settings.today) ? j.settings : null;
    STATE.visits = j.visits || {total:0,today:0,items:[]};
    document.getElementById('headSub').textContent =
      (j.settings && j.settings.settings && j.settings.settings.clinic_name) || 'Admin Dashboard';
    var st = j.settings && j.settings.today;
    render();
    if(typeof updateApptBadge === 'function') updateApptBadge();
  }).catch(function(){});
}

/* ================= rendering ================= */
var $main = document.getElementById('main');
function render(){
  if(ACTIVE === 'appts') renderAppts();
  else if(ACTIVE === 'patients') renderPatients();
  else if(ACTIVE === 'payments') renderPayments();
  else if(ACTIVE === 'reports') renderReports();
  else if(ACTIVE === 'content') renderContent();
  else if(ACTIVE === 'settings') renderSettings();
  else renderHome();
  if(ACTIVE === 'home') checkBackend();
}

function renderHome(){
  var s = STATE.stats || {};
  var v = STATE.visits || {};
  var st = STATE.settings ? STATE.settings.today : null;
  var days = (v.items || []).slice(-14);
  var max = 1;
  days.forEach(function(d){ if(d.count>max) max=d.count; });
  var bars = days.map(function(d){
    var h = Math.max(4, Math.round(d.count/max*82));
    return '<div class="bar" style="height:'+h+'px"><small>'+esc(String(d.date).slice(5))+'</small></div>';
  }).join('');
  $main.innerHTML =
    '<div class="cards">' +
      '<div class="stat-card" style="cursor:pointer" onclick="goTab(\'appts\')"><b>'+(s.appointmentsNew||0)+'</b><span>New Appointments \u2014 tap to open</span></div>' +
      '<div class="stat-card" style="cursor:pointer" onclick="goTab(\'patients\')"><b>'+(s.activePatients||0)+'</b><span>Patients In Progress \u2014 tap to open</span></div>' +
      '<div class="stat-card" style="cursor:pointer" onclick="goTab(\'payments\')"><b>'+money(s.paidToday)+'</b><span>Collected Today \u2014 tap to open</span></div>' +
      '<div class="stat-card" style="cursor:pointer" onclick="goTab(\'payments\')"><b>'+money(s.outstanding)+'</b><span>Total Balance Due \u2014 tap to open</span></div>' +
      '<div class="stat-card"><b>'+(v.total||0)+'</b><span>Website Visits (all time)</span></div>' +
      '<div class="stat-card" style="cursor:pointer" onclick="goTab(\'patients\')"><b>'+(s.sessions||0)+'</b><span>Treatment Sessions \u2014 tap to open</span></div>' +
    '</div>' +
    '<div class="panel"><h3>Open / Closed Status</h3>' +
      (st ? '<p class="serif" style="font-size:16px;">'+esc(st.statusText)+' — today at '+esc(st.now)+' (IST)</p>' : '<p class="muted">Loading…</p>') +
      '<p class="tagline-note">You can change daily timings in Settings. The website badge updates automatically.</p></div>' +
    '<div class="panel"><h3>Website Visits <span class="cnt">last 14 days</span></h3>' +
(days.length ? '<div class="bar-chart">'+bars+'</div>' : '<div class="empty">No visits recorded yet</div>') +
          '<p class="tagline-note" style="margin-top:22px;">Counted once per device per day.</p>' +
      '</div>' +
    '<div class="panel"><h3>Quick Actions</h3><div class="flex">' +
      '<button class="btn-gold" onclick="goTab(\'appts\')">View Appointments</button>' +
      '<button class="btn-gold" onclick="openPatientModal(null,{})">+ New Patient</button>' +
      '<button class="btn-red mini-btn" onclick="clearPatients()">Delete All Patients</button>' +
      '<button class="btn-gold" onclick="goTab(\'reports\')">Generate Report / Receipt</button>' +
      '<button class="btn-gold" onclick="goTab(\'content\')">Manage Testimonials / Gallery</button>' +
    '</div>' +
    '<div class="panel"><h3>Website Connection</h3>' +
    '<p class="sec-tip" id="beStatus">Checking backend…</p>' +
    '<p class="tagline-note">If the public website still shows old data after you edit here: (1) make sure <b>assets/js/maarc-backend.js</b> on your site has the api.php URL, (2) re-upload the website files, (3) <b>hard-refresh</b> the website (pull-to-refresh on phone / Ctrl+F5 on computer).</p></div>';
}

function checkBackend(){
  api('ping').then(function(j){
    var el = document.getElementById('beStatus');
    if(!el) return;
    if(j && j.ok){ el.innerHTML = '&#10004; Backend is running (engine: <b>' + (j.engine||'') + '</b>). Your edits are saved to the database.'; }
    else { el.innerHTML = '&#10060; Backend not reachable \u2014 check the server / install.php.'; }
  }).catch(function(){ var el = document.getElementById('beStatus'); if(el) el.innerHTML = '&#10060; Backend not reachable.'; });
}
function goTab(t){
  ACTIVE = t;
  var btns = document.querySelectorAll('#tabbar button');
  for(var i=0;i<btns.length;i++){ btns[i].className = btns[i].getAttribute('data-tab')===t ? 'on' : ''; }
  var bar = document.getElementById('tabbar');
  var on = bar ? bar.querySelector('button.on') : null;
  if(on && on.scrollIntoView){ try{ on.scrollIntoView({inline:'center', block:'nearest'}); }catch(e){} }
  render();
  window.scrollTo({top:0});
}
document.getElementById('tabbar').addEventListener('click', function(e){
  var b = e.target.closest('button'); if(b) goTab(b.getAttribute('data-tab'));
});

/* ================= appointments ================= */
var apptFilter = 'All';
function renderAppts(){
  var rows = STATE.appts.filter(function(a){
    if(apptFilter==='All') return true;
    return a.status === apptFilter;
  });
  var badge = {'New':'chip new','In Progress':'chip progress','Completed':'chip done','Cancelled':'chip cancel','Converted':'chip progress'};
  var html = '<div class="panel"><h3>Appointments <span class="cnt">'+STATE.appts.length+'</span></h3>' +
'<p class="sec-tip">Bookings from your website appear here automatically. Tap <b>\u2192 Patient</b> to turn a booking into a patient \u2014 the appointment is then marked <b>Converted</b>.</p>' +
    '<div class="toolbar">' +
      '<select onchange="apptFilter=this.value;renderAppts()">' +
        '<option>All</option><option>New</option><option>In Progress</option><option>Completed</option><option>Converted</option><option>Cancelled</option>' +
      '</select>' +
      '<button class="btn-red mini-btn" onclick="clearAppointments()">Delete All Appointments</button>' +
      '<button class="btn-gold" onclick="refreshAll()">Refresh</button>' +
    '</div>' +
    (rows.length ? rows.map(function(a){
      return '<div class="item">' +
        '<div class="flex" style="flex-wrap:wrap;gap:8px;">' +
          '<div style="min-width:0;flex:1;">' +
            '<h4 style="margin:0 0 3px;">'+esc(a.name)+'</h4>' +
            '<div class="sub" style="margin:0;">'+
              '<span class="muted">'+(a.homeVisit?'\ud83c\udfe0 Home visit':'Clinic')+'</span>' +
              (a.homeVisit && a.address ? ' &middot; <span class="muted">\ud83d\udccd '+esc(a.address)+'</span>' : '') +
            '</div>' +
          '</div>' +
          '<span class="chip '+(badge[a.status]||'chip new')+'">'+esc(a.status)+'</span>' +
        '</div>' +
        '<div class="kv" style="margin:8px 0 4px;">' +
          '<span>Date: <b>'+esc(a.timestamp)+'</b></span>' +
          '<span>Phone: <b>'+esc(a.phone||'\u2014')+'</b></span>' +
          (a.email ? '<span>Email: <b>'+esc(a.email)+'</b></span>' : '') +
          '<span>Concern: <b>'+esc(a.concern||'\u2014')+'</b></span>' +
        '</div>' +
        '<div class="actions" style="margin-top:8px;">' +
          '<button class="mini-btn btn-blue" onclick="apptStatus(\''+esc(a.key)+'\',\'In Progress\')">In Progress</button>' +
          '<button class="mini-btn btn-green" onclick="apptStatus(\''+esc(a.key)+'\',\'Completed\')">Done</button>' +
          '<button class="mini-btn btn-red" onclick="apptStatus(\''+esc(a.key)+'\',\'Cancelled\')">Cancel</button>' +
          '<a class="mini-btn btn-green" style="text-decoration:none" href="tel:'+esc(a.phone)+'">Call</a>' +
          '<a class="mini-btn btn-blue" style="text-decoration:none" target="_blank" rel="noopener" href="https://wa.me/91'+esc((a.phone||'').replace(/\D/g,''))+'?text='+encodeURIComponent('Hello '+a.name+', this is MAARC clinic about your appointment on '+a.timestamp)+'">WhatsApp</a>' +
          '<button class="mini-btn btn-gold" onclick="openPatientFromAppt('+a.key+')">\u2192 Patient</button>' +
          '<button class="mini-btn btn-red" onclick="deleteAppointment('+a.key+')">\u2715</button>' +
        '</div>' +
      '</div>';
    }).join('') : '<div class="empty">No appointments match</div>') + '</div>';
  $main.innerHTML = html;
}
function apptStatus(key, status){
  api('setApptStatus', {key:key, status:status}).then(function(j){
    if(j && j.ok){ toast('Marked '+status); loadAll(); }
  });
}

function openPatientFromAppt(key){
  var a = null;
  STATE.appts.forEach(function(x){ if(String(x.key)===String(key)) a = x; });
  if(!a){ toast('Appointment not found'); return; }
  openPatientModal(null, {
    name:a.name, phone:a.phone, email:a.email, age:a.age, sex:a.sex,
    concern:a.concern, address:a.address, homeVisit:!!(a.homeVisit && a.homeVisit !== '0'),
    onCreated:function(){ api('setApptStatus', {key:key, status:'Converted'}); }
  });
}
function deleteAppointment(key){
  if(!confirm('Delete this appointment? This cannot be undone.')) return;
  api('deleteAppointment', {id:key}).then(function(j){ if(j && j.ok){ toast('Appointment deleted'); loadAll(); } else toast((j&&j.error)||'Failed'); });
}
function clearAppointments(){
  if(!confirm('Delete ALL appointments? This cannot be undone.')) return;
  api('clearAppointments').then(function(j){ if(j && j.ok){ toast('All appointments deleted'); loadAll(); } else toast((j&&j.error)||'Failed'); });
}
function undoVisit(id){
  api('undoVisit', {patientId:id}).then(function(j){
    if(j && j.ok){ toast('Visit removed'); loadAll(); }
  });
}


/* ================= patients ================= */
var patSearch = '';
function patientById(id){
  for(var i=0;i<STATE.patients.length;i++){ if(STATE.patients[i].id===id) return STATE.patients[i]; }
  return null;
}
function paidOf(id){
  var sum=0;
  STATE.payments.forEach(function(p){ if(p.patientId===id) sum += parseFloat(p.amount)||0; });
  return sum;
}
function netFee(p){ var fee=parseFloat(p.fee)||0; var disc=parseFloat(p.discountPct)||0; return fee - fee*disc/100; }

function renderPatients(){
  var rows = STATE.patients.filter(function(p){ return !patSearch || (p.name+' '+p.phone+' '+p.concern).toLowerCase().indexOf(patSearch.toLowerCase())!==-1; });
  var badge = {'New':'chip new','In Progress':'chip progress','Completed':'chip done','Cancelled':'chip cancel'};
  var html = '<div class="panel"><h3>Patients <span class="cnt">'+STATE.patients.length+'</span></h3>' +
    '<p class="sec-tip">Tap “+ New Patient” to register. For a patient In Progress you set the treatment plan (duration, visits per week) and total fee. Log each session with “+ Log Visit”, add payments, or cancel a patient mid-treatment.</p>' +
    '<div class="toolbar">' +
      '<input placeholder="Search by name / phone / concern…" value="'+esc(patSearch)+'" oninput="patSearch=this.value;renderPatients()">' +
      '<button class="btn-gold" onclick="openPatientModal()">+ New Patient</button>' +
    '</div>' +
    (rows.length ? rows.map(function(p){
      var paid = paidOf(p.id);
      var net = netFee(p);
      var bal = Math.max(0, net - paid);
      var pct = p.totalSessions ? Math.min(100, Math.round((p.visitsDone||0)/p.totalSessions*100)) : 0;
      return '<div class="item">' +
        '<div class="flex"><h4>'+esc(p.name)+'</h4>' +
        '<span class="chip '+(badge[p.status]||'chip new')+'">'+esc(p.status)+'</span>' +
        '<span class="spacer"></span>' +
        '<button class="mini-btn btn-ghost" onclick="openPatientModal(\''+p.id+'\')">Edit</button>' +
        '<button class="mini-btn btn-red" onclick="cancelPatient(\''+p.id+'\')">Cancel</button>' +
        '</div>' +
        '<div class="sub">'+esc(p.phone||'')+(p.email?' · '+esc(p.email):'')+(p.age?' · Age '+esc(p.age):'')+(p.sex?' · '+esc(p.sex):'')+(p.concern?' · '+esc(p.concern):'')+' · Started '+esc(p.startDate||'—')+'</div>' +
        (p.address ? '<div class="tagline-note">\ud83d\udccd '+esc(p.address)+'</div>' : '') +
        '<div class="kv">' +
          '<span>Plan: <b>'+(p.totalSessions?p.totalSessions+' sessions ('+(p.visitsPerWeek||'?')+'/wk)':'—')+'</b></span>' +
          '<span>Visits done: <b>'+(p.visitsDone||0)+'</b></span>' +
          '<span>Total fee: <b>'+money(net)+'</b>'+(p.discountPct? ' <span class="green">('+p.discountPct+'% off)</span>':'')+'</span>' +
          '<span>Paid: <b class="green">'+money(paid)+'</b> · Due: <b class="'+(bal>0?'red':'green')+'">'+money(bal)+'</b></span>' +
        '</div>' +
        (p.totalSessions ? '<div class="progressbar"><i style="width:'+pct+'%"></i></div><div class="tagline-note">'+pct+'% of plan completed</div>' : '') +
        '<div class="flex" style="margin-top:8px;">' +
          '<button class="mini-btn btn-green" onclick="addVisit(\''+p.id+'\')">+ Log Visit</button>' +
          '<button class="mini-btn btn-red" onclick="undoVisit(\''+p.id+'\')">\u2212 Visit</button>' +
          '<button class="mini-btn btn-blue" onclick="addPaymentModal(\''+p.id+'\')">+ Payment</button>' +
          '<button class="mini-btn btn-gold" onclick="downloadDoc(\''+p.id+'\',\'receipt\')">Download Receipt</button>' +
          '<button class="mini-btn btn-gold" onclick="downloadDoc(\''+p.id+'\',\'report\')">Download Report</button>' +
          '<button class="mini-btn btn-gold" onclick="sendBoth(\''+p.id+'\')">Send Both Files</button>' +
          '<button class="mini-btn btn-green" onclick="sendWhatsApp(\''+p.id+'\',\'both\')">Send WhatsApp</button>' +
          '<button class="mini-btn btn-blue" onclick="sendEmail(\''+p.id+'\',\'both\')">Send Email</button>' +
        '</div>' +
        (p.notes ? '<div class="tagline-note" style="margin-top:6px;">📝 '+esc(p.notes)+'</div>':'') +
        '</div>';
    }).join('') : '<div class="empty">No patients yet — tap “+ New Patient” to add the first one</div>') + '</div>';
  $main.innerHTML = html;
}

function openPatientModal(id, opts){
  var o = opts || {};
  var p = id ? patientById(id) : null;
  var f = p ? p : {
    name:o.name||'', phone:o.phone||'', email:o.email||'', age:o.age||'', sex:o.sex||'',
    concern:o.concern||'', address:o.address||'', status:'New', fee:0, discountPct:0,
    visitsDone:0, totalSessions:0, visitsPerWeek:0, notes:'', startDate:today(), homeVisit:!!o.homeVisit
  };
  openModal(
    '<div class="flex" style="margin-bottom:6px;"><button class="mini-btn btn-ghost" onclick="closeModal()">\u2190 Back</button><span class="spacer"></span></div>' +
    '<h3>'+(p?'Edit Patient':'New Patient')+'</h3>' +
    '<label>Patient Name *</label><input id="p-name" value="'+esc(f.name)+'">' +
    '<div class="row"><div><label>Phone / WhatsApp * (10 digits)</label><input id="p-phone" value="'+esc(f.phone)+'" inputmode="numeric" maxlength="10"></div>' +
    '<div><label>Email (for sending reports)</label><input id="p-email" value="'+esc(f.email||'')+'" type="email" placeholder="optional"></div></div>' +
    '<div class="row"><div><label>Age (max 3 digits)</label><input id="p-age" value="'+esc(f.age)+'" inputmode="numeric" maxlength="3"></div>' +
    '<div><label>Sex</label><select id="p-sex"><option value="">Select\u2026</option><option'+(f.sex==='Male'?' selected':'')+'>Male</option><option'+(f.sex==='Female'?' selected':'')+'>Female</option><option'+(f.sex==='Other'?' selected':'')+'>Other</option></select></div></div>' +
    '<div class="row"><div><label>Status</label><select id="p-status" onchange="planHint(this.value)"><option'+(f.status==='New'?' selected':'')+'>New</option><option'+(f.status==='In Progress'?' selected':'')+'>In Progress</option><option'+(f.status==='Completed'?' selected':'')+'>Completed</option><option'+(f.status==='Cancelled'?' selected':'')+'>Cancelled</option></select></div>' +
    '<div style="display:flex;align-items:center;gap:8px;margin-top:26px;"><input type="checkbox" id="p-homevisit" style="width:auto;" '+(f.homeVisit?'checked':'')+'><label style="margin:0;text-transform:none;">Home visit \u2013 add home-visit charges in receipt</label></div></div>' +
    '<div id="planWrap">' +
      '<div class="sec-tip">Treatment plan \u2014 fill this when the patient starts treatment (In Progress).</div>' +
      '<div class="row"><div><label>Total sessions planned</label><input id="p-sessions" type="number" value="'+esc(f.totalSessions||'')+'" placeholder="e.g. 10"></div>' +
      '<div><label>Visits per week</label><input id="p-wk" type="number" value="'+esc(f.visitsPerWeek||'')+'" placeholder="e.g. 3"></div></div>' +
    '</div>' +
    '<label>Presenting Concern</label><input id="p-concern" value="'+esc(f.concern)+'">' +
    '<label>Home Address</label><textarea id="p-address" rows="2" placeholder="Full address (auto-filled from a home-visit booking)">'+esc(f.address)+'</textarea>' +
    '<div class="row"><div><label>Total Fee (\u20b9)</label><input id="p-fee" type="number" value="'+esc(f.fee||'')+'" placeholder="e.g. 3000"></div>' +
    '<div><label>Discount %</label><input id="p-disc" type="number" value="'+esc(f.discountPct||'')+'" placeholder="e.g. 10"></div></div>' +
    '<label>Notes (doctor\u2019s notes, allergies\u2026)</label><textarea id="p-notes" rows="3">'+esc(f.notes)+'</textarea>' +
    '<div class="flex" style="margin-top:14px;"><button class="btn-gold" style="flex:1" onclick="savePatient(\''+(p?p.id:'')+'\')">Save Patient</button>' +
    (p ? '<button class="btn-red" style="flex:1" onclick="deletePatient(\''+p.id+'\')">Delete</button>' : '') + '</div>'
  );
  planHint(f.status);
  window.__apptOnCreated = o.onCreated || null;
}

function planHint(status){
  var w = document.getElementById('planWrap');
  if(w) w.style.display = (status==='In Progress' || status==='New') ? '' : 'none';
}
function savePatient(id){
  var name = document.getElementById('p-name').value.trim();
  var phone = document.getElementById('p-phone').value.trim();
  var email = document.getElementById('p-email').value.trim();
  var age = document.getElementById('p-age').value.trim();
  if(!name){ toast('Name is required'); return; }
  if(!/^[0-9]{10}$/.test(phone)){ toast('Enter a valid 10-digit mobile number'); return; }
  if(email && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)){ toast('Enter a valid email address'); return; }
  if(age && (!/^[0-9]{1,3}$/.test(age) || parseInt(age,10) < 1 || parseInt(age,10) > 120)){ toast('Age must be a number up to 3 digits (1-120)'); return; }
  var sessions = parseInt(document.getElementById('p-sessions').value,10)||0;
  var wk = parseInt(document.getElementById('p-wk').value,10)||0;
  var fee = parseFloat(document.getElementById('p-fee').value)||0;
  var disc = parseFloat(document.getElementById('p-disc').value)||0;
  var homeVisit = document.getElementById('p-homevisit').checked;
  var payload = {
    id: id, name:name, phone:phone, email:email, age:age,
    sex:document.getElementById('p-sex').value, concern:document.getElementById('p-concern').value.trim(),
    address:document.getElementById('p-address').value.trim(), status:document.getElementById('p-status').value,
    totalSessions:sessions, visitsPerWeek:wk, fee:fee, discountPct:disc, homeVisit:homeVisit,
    notes:document.getElementById('p-notes').value.trim()
  };
  api('savePatient', payload).then(function(j){
    if(j && j.ok){
      toast('Patient saved');
      closeModal();
      var cb = window.__apptOnCreated; window.__apptOnCreated = null;
      if(typeof cb === 'function') cb(j.id);
      loadAll();
    }
    else toast((j&&j.error)||'Save failed');
  });
}

function deletePatient(id){
  if(!confirm('Delete this patient permanently? This cannot be undone.')) return;
  api('deletePatient', {patientId:id}).then(function(j){ if(j&&j.ok){ toast('Patient deleted'); loadAll(); } });
}
function addVisit(id){
  api('addVisit', {patientId:id}).then(function(j){
    if(j && j.ok){ toast('Visit logged ✓'); loadAll(); }
  });
}
function cancelPatient(id){
  if(!confirm('Cancel this patient\u2019s treatment? The patient stays in the list with status Cancelled.')) return;
  api('cancelPatient', {patientId:id}).then(function(j){
    if(j && j.ok){ toast('Patient cancelled'); loadAll(); }
  });
}
function clearPatients(){
  if(!confirm('Delete ALL patients? This cannot be undone.')) return;
  api('clearPatients').then(function(j){ if(j && j.ok){ toast('All patients deleted'); loadAll(); } else toast((j&&j.error)||'Failed'); });
}

/* ================= payments ================= */
function renderPayments(){
  var s = STATE.stats || {};
  var rows = STATE.payments.slice().sort(function(a,b){ return String(b.date).localeCompare(String(a.date)); });
  var html = '<div class="panel"><h3>Collections</h3>' +
    '<div class="cards">' +
      '<div class="stat-card"><b>'+money(s.paidToday)+'</b><span>Collected Today</span></div>' +
      '<div class="stat-card"><b>'+money(s.paidMonth)+'</b><span>Collected This Month</span></div>' +
      '<div class="stat-card"><b>'+money(s.outstanding)+'</b><span>Balance Due (all patients)</span></div>' +
      '<div class="stat-card"><b>'+money(s.totalPaidAll)+'</b><span>Total Received (all time)</span></div>' +
    '</div>' +
    '<p class="sec-tip">Add a payment against any patient; the balance updates automatically. Generate a payment Receipt PDF from the patient’s card or here.</p>' +
    (rows.length ? '<div class="tbl-wrap"><table><tr><th>Date</th><th>Patient</th><th>Amount</th><th>Method</th><th>Note</th><th></th></tr>' +
      rows.map(function(p){
        var pat = patientById(p.patientId);
        return '<tr><td>'+esc(String(p.date).slice(0,10))+'</td><td>'+esc(pat?pat.name:'(deleted patient)')+'</td>' +
          '<td><b>'+money(p.amount)+'</b></td><td>'+esc(p.method||'Cash')+'</td><td>'+esc(p.note||'')+'</td>' +
          '<td><button class="mini-btn btn-red" onclick="deletePayment(\''+esc(p.id)+'\')">✕</button></td></tr>';
      }).join('')+'</table></div>' : '<div class="empty">No payments recorded yet</div>') + '</div>';
  $main.innerHTML = html;
}
function addPaymentModal(patientId){
  var p = patientById(patientId);
  var paid = paidOf(patientId);
  var bal = Math.max(0, netFee(p)-paid);
  openModal(
    '<h3>Record Payment</h3>' +
    (p ? '<p class="serif">'+esc(p.name)+' — fee '+money(netFee(p))+' · already paid '+money(paid)+' · <b class="'+(bal>0?'red':'green')+'">balance '+money(bal)+'</b></p>' : '') +
    '<label>Amount (₹) *</label><input id="pay-amount" type="number" placeholder="'+(bal||0)+'" inputmode="decimal">' +
    '<div class="row"><div><label>Date</label><input id="pay-date" type="date" value="'+today()+'"></div>' +
    '<div><label>Method</label><select id="pay-method"><option>Cash</option><option>UPI</option><option>Bank Transfer</option><option>Cheque</option></select></div></div>' +
    '<label>Note (optional)</label><input id="pay-note" placeholder="e.g. advance for 10 sessions">' +
    '<div class="flex" style="margin-top:14px;"><button class="btn-gold" style="flex:1" onclick="savePayment(\''+patientId+'\')">Save Payment</button></div>'
  );
}
function savePayment(patientId){
  var amt = parseFloat(document.getElementById('pay-amount').value);
  if(!amt || amt<=0){ toast('Enter a valid amount'); return; }
  api('addPayment', {
    patientId:patientId, amount:amt, date:document.getElementById('pay-date').value,
    method:document.getElementById('pay-method').value, note:document.getElementById('pay-note').value.trim()
  }).then(function(j){ if(j&&j.ok){ toast('Payment saved ✓'); closeModal(); loadAll(); } });
}
function deletePayment(id){
  if(!confirm('Delete this payment record?')) return;
  api('deletePayment', {paymentId:id}).then(function(j){ if(j&&j.ok){ toast('Deleted'); loadAll(); } });
}

/* ================= reports ================= */
function renderReports(){
  var s = STATE.stats || {};
  var options = STATE.patients.map(function(p){
    return '<option value="'+p.id+'">'+esc(p.name)+' · '+esc(p.phone||'')+'</option>';
  }).join('');
  var html =
    '<div class="panel"><h3>Clinic Report & Receipts (downloadable PDF)</h3>' +
    '<p class="sec-tip">Two separate PDFs, both on your MAARC letterhead (full clinic address): <b>Payment Receipt</b> (treatment fees only) and <b>Clinic Report</b> (presenting complaint, doctor’s notes & assessment, follow-up). Both are generated on your phone/computer, downloadable, and ready to share with the patient on WhatsApp or email.</p>' +
    '<label>Choose patient</label>' +
    '<select id="rep-patient"><option value="">— select a patient —</option>'+options+'</select>' +
    '<div class="flex"><button class="btn-gold" onclick="reportPdf(document.getElementById(\'rep-patient\').value)">📄 Clinic Report PDF</button>' +
    '<button class="btn-gold" onclick="receiptPdf(document.getElementById(\'rep-patient\').value)">🧾 Payment Receipt PDF</button></div>' +
    '</div>' +
    '<div class="panel"><h3>Summary Report</h3>' +
    '<div class="cards">' +
      '<div class="stat-card"><b>'+(s.sessions||0)+'</b><span>Total Sessions Logged</span></div>' +
      '<div class="stat-card"><b>'+money(s.paidToday)+'</b><span>Paid Today</span></div>' +
      '<div class="stat-card"><b>'+money(s.paidMonth)+'</b><span>Paid This Month</span></div>' +
      '<div class="stat-card"><b>'+money(s.outstanding)+'</b><span>Remaining / Balance</span></div>' +
      '<div class="stat-card"><b>'+(s.activePatients||0)+'</b><span>In Progress</span></div>' +
      '<div class="stat-card"><b>'+(s.completed||0)+'</b><span>Completed</span></div>' +
      '<div class="stat-card"><b>'+(s.cancelled||0)+'</b><span>Cancelled</span></div>' +
      '<div class="stat-card"><b>'+(s.patients||0)+'</b><span>Total Patients</span></div>' +
    '</div>' +
    '<p class="sec-tip">Discount overview: every patient’s discount % is stored on their card and reflected in the net fee.</p>' +
    '<button class="btn-gold" onclick="exportExcel()">⬇ Download Excel Sheet (patients + payments + appointments)</button>' +
    '</div>';
  $main.innerHTML = html;
}
function exportExcel(){
  if(typeof XLSX === 'undefined'){ toast('Excel builder still loading \u2014 try again in a second'); return; }
  try{
    var wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(STATE.patients.map(function(p){
      return {ID:p.id, Name:p.name, Phone:p.phone, Age:p.age, Sex:p.sex, Concern:p.concern,
              Status:p.status, 'Sessions Planned':p.totalSessions, 'Visits Done':p.visitsDone,
              Fee:p.fee, 'Discount %':p.discountPct, Notes:p.notes, 'Start Date':p.startDate};
    })), 'Patients');
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(STATE.payments.map(function(p){
      var pat = patientById(p.patientId);
      return {Date:String(p.date||'').slice(0,10), Patient: pat ? pat.name : '', Amount:p.amount, Method:p.method, Note:p.note};
    })), 'Payments');
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(STATE.appts.map(function(a){
      return {Timestamp:a.timestamp, Name:a.name, Phone:a.phone, Email:a.email, Age:a.age, Sex:a.sex,
              Concern:a.concern, 'Home Visit':a.homeVisit, Status:a.status};
    })), 'Appointments');
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(STATE.testimonials.map(function(t){
      return {Name:t.name, Text:t.text, Rating:t.rating, Condition:t.condition};
    })), 'Testimonials');
    XLSX.writeFile(wb, 'MAARC_Report_' + today() + '.xlsx');
    toast('Excel downloaded \u2713');
  }catch(e){ toast('Excel error: ' + e.message); }
}
/* ================= content: testimonials & gallery ================= */
function renderContent(){
  var tHtml = STATE.testimonials.length ? STATE.testimonials.map(function(t,i){
    return '<div class="item"><div class="flex"><h4>'+esc(t.name)+'</h4><span class="chip">'+('★'.repeat(t.rating||5))+((t.condition)?(' · '+esc(t.condition)):'')+'</span>' +
      '<span class="spacer"></span>' +
      '<button class="mini-btn btn-red" onclick="deleteTestimonial('+i+')">Delete</button></div>' +
      '<p class="muted">'+esc(t.text)+'</p></div>';
  }).join('') : '<div class="empty">No testimonials yet</div>';
  var gHtml = STATE.gallery.items.length ? '<div class="tbl-wrap"><table><tr><th>Photo</th><th>Category</th><th>Caption</th><th></th></tr>' +
    STATE.gallery.items.map(function(it,idx){
      var url = driveImg(it.url);
      return '<tr><td>'+(url?'<img class="thumb" src="'+esc(url)+'" alt="">':'<span class="muted">link</span>')+'</td>' +
        '<td>'+esc(it.category)+'</td><td>'+esc(it.caption||'')+'</td>' +
        '<td><button class="mini-btn btn-red" onclick="deleteGallery('+idx+')">✕</button></td></tr>';
    }).join('')+'</table></div>' : '<div class="empty">No gallery images yet</div>';
  $main.innerHTML =
'<div class="panel"><h3>Testimonials <span class="cnt">'+STATE.testimonials.length+'</span></h3>' +
        '<p class="sec-tip">Testimonials you add here appear on the website homepage (Patient Stories).</p>' +
        '<button class="btn-gold" onclick="openTestimonialModal()">+ Add Testimonial</button>' +
        '<button class="btn-red mini-btn" style="margin-left:8px;" onclick="clearAll(\'testimonials\')">Clear All Testimonials</button>' +
        '<div style="margin-top:12px;">'+tHtml+'</div></div>' +
        '<div class="panel"><h3>Gallery <span class="cnt">'+STATE.gallery.items.length+'</span></h3>' +
        '<p class="sec-tip">Upload photos from your phone/gallery/camera. Choose a category (Awards, Treatments, Teachings). They appear on the website Gallery page grouped by category.</p>' +
        '<button class="btn-gold" onclick="openGalleryModal()">+ Upload Photo</button>' +
        '<button class="btn-red mini-btn" style="margin-left:8px;" onclick="clearAll(\'gallery\')">Clear All Photos</button>' +
        '<div style="margin-top:12px;">'+gHtml+'</div></div>';
}
function openTestimonialModal(t){
  t = t || {};
  openModal(
    '<h3>Add Testimonial</h3>' +
    '<label>Patient Name *</label><input id="t-name" value="'+esc(t.name||'')+'" placeholder="e.g. Ramesh S.">' +
    '<label>Testimonial Text *</label><textarea id="t-text" rows="3" placeholder="Write the patient’s words…">'+esc(t.text||'')+'</textarea>' +
    '<label>Condition (optional)</label><input id="t-cond" value="'+esc(t.condition||'')+'" placeholder="e.g. Sciatica">' +
    '<label>Rating</label><select id="t-rating"><option>5</option><option>4</option><option>3</option></select>' +
    '<div class="flex" style="margin-top:14px;"><button class="btn-gold" style="flex:1" onclick="saveTestimonial()">Save Testimonial</button></div>'
  );
}
function saveTestimonial(){
  var name=document.getElementById('t-name').value.trim(), text=document.getElementById('t-text').value.trim();
  if(!name||!text){ toast('Name and text are required'); return; }
  api('saveTestimonial', {name:name, text:text, condition:document.getElementById('t-cond').value.trim(), rating:document.getElementById('t-rating').value}).then(function(j){
    if(j&&j.ok){ toast('Saved ✓'); closeModal(); loadAll(); }
  });
}
function deleteTestimonial(i){
  var t = STATE.testimonials[i];
  if(!confirm('Delete this testimonial?')) return;
  api('deleteTestimonial', {name:t.name}).then(function(j){ if(j&&j.ok){ toast('Deleted'); loadAll(); } });
}
function openGalleryModal(){
  openModal(
    '<h3>Upload Photo</h3>' +
    '<label>Category *</label><select id="g-cat"><option>Treatments</option><option>Awards</option><option>Teachings</option></select>' +
    '<label>Caption (optional)</label><input id="g-cap" placeholder="e.g. Cupping therapy session">' +
    '<label>Photo</label>' +
    '<input type="file" id="g-file" accept="image/*" onchange="previewImg(this)">' +
    '<div id="g-prev"></div>' +
    '<div class="flex" style="margin-top:14px;"><button class="btn-gold" style="flex:1" onclick="uploadImg()">Upload</button></div>'
  );
}
var gDataUrl = '';
function resizeImg(file, cb){
  var r = new FileReader();
  r.onload = function(){
    var img = new Image();
    img.onload = function(){
      var MAX = 700;
      var w = img.width, h = img.height;
      if(w > MAX){ h = Math.round(h * MAX / w); w = MAX; }
      if(h > MAX){ w = Math.round(w * MAX / h); h = MAX; }
      var c = document.createElement('canvas');
      c.width = w; c.height = h;
      c.getContext('2d').drawImage(img, 0, 0, w, h);
      cb(c.toDataURL('image/jpeg', 0.7));
    };
    img.onerror = function(){ cb(r.result); };
    img.src = r.result;
  };
  r.readAsDataURL(file);
}
function previewImg(inp){
  var f = inp.files && inp.files[0];
  if(!f) return;
  resizeImg(f, function(data){
    gDataUrl = data;
    document.getElementById('g-prev').innerHTML = '<img class="thumb" style="width:120px;height:90px;margin-top:8px;" src="'+data+'">';
  });
}
function uploadImg(){
  if(!gDataUrl){ toast('Choose a photo first'); return; }
  var cat = document.getElementById('g-cat').value;
  var cap = document.getElementById('g-cap').value.trim();
  var ext = (gDataUrl.match(/^data:image\/([a-z+]+)/)||[])[1] || 'jpg';
  toast('Uploading… (large photos take a few seconds)');
  api('uploadImage', {
    image: gDataUrl,
    ext: ext.split('+')[0],
    category: cat,
    caption: cap
  }).then(function(j){
    if(j && j.ok){ toast('Uploaded ✓'); gDataUrl=''; closeModal(); loadAll(); }
    else toast((j&&j.error)||'Upload failed');
  });
}
function deleteGallery(i){
  var it = STATE.gallery.items[i];
  if(!confirm('Remove this photo?')) return;
  api('deleteGalleryItem', {url:it.url}).then(function(j){ if(j&&j.ok){ toast('Removed'); loadAll(); } else toast('Could not delete'); });
}
function driveImg(url){
  var u = String(url||'');
  if(u.indexOf('data:') === 0) return u;
  var m = u.match(/\/d\/([A-Za-z0-9_\-]+)/);
  if(m) return 'https://lh3.googleusercontent.com/d/'+m[1]+'=w400';
  return u;
}

/* ================= settings ================= */
function renderSettings(){
  var st = STATE.settings ? STATE.settings.settings : null;
  var days = ['mon','tue','wed','thu','fri','sat','sun'];
  var names = {mon:'Monday',tue:'Tuesday',wed:'Wednesday',thu:'Thursday',fri:'Friday',sat:'Saturday',sun:'Sunday'};
  var t = (st && st.timings) || {};
  var rows = days.map(function(d){
    var dd = t[d] || {};
    return '<div class="trow">' +
      '<div class="tday" style="line-height:34px;"><b>'+names[d]+'</b></div>' +
      '<input type="time" id="t-'+d+'-open" value="'+esc(dd.open||'19:00')+'" '+(dd.closed?'disabled':'')+'>' +
      '<input type="time" id="t-'+d+'-close" value="'+esc(dd.close||'22:00')+'" '+(dd.closed?'disabled':'')+'>' +
      '<label class="tclosed"><input type="checkbox" id="t-'+d+'-closed" '+(dd.closed?'checked':'')+' onchange="document.getElementById(\'t-'+d+'-open\').disabled=this.checked;document.getElementById(\'t-'+d+'-close\').disabled=this.checked;"> Closed</label>' +
    '</div>';
  }).join('');
  $main.innerHTML =
    '<div class="panel"><h3>Clinic Open / Closed & Timings</h3>' +
    '<p class="sec-tip">These appear on the website instantly \u2014 the top bar shows Open/Closed now, and the hours change on all pages.</p>' +
    '<div style="margin-bottom:6px;"><b class="muted" style="font-size:12px;letter-spacing:.08em;">DAY &nbsp; OPENS &nbsp; CLOSES</b></div>' + rows +
    '<div class="flex" style="margin-top:10px;"><button class="btn-gold" onclick="saveTimings()">Save Timings</button></div></div>' +
    '<div class="panel"><h3>Clinic Details (shown on PDF letterhead \u2014 full address)</h3>' +
    '<label>Clinic name</label><input id="s-name" value="'+esc(st?st.clinic_name:'')+'">' +
    '<div class="row"><div><label>Phone</label><input id="s-phone" value="'+esc(st?st.phone:'')+'"></div>' +
    '<div><label>WhatsApp number</label><input id="s-wa" value="'+esc(st?st.whatsapp:'')+'"></div></div>' +
    '<label>Email</label><input id="s-email" value="'+esc(st?st.email:'')+'">' +
    '<label>Full Address (used on receipts & reports)</label><textarea id="s-address" rows="3">'+esc(st?st.address:'')+'</textarea>' +
    '<div class="flex" style="margin-top:10px;"><button class="btn-gold" onclick="saveClinic()">Save Clinic Details</button></div></div>' +
    '<div class="panel"><h3>Admin Login (username & password)</h3>' +
    '<p class="sec-tip">To change either, enter your current password first.</p>' +
    '<div class="row"><div><label>Username</label><input id="s-user" value="admin"></div>' +
    '<div><label>Current password</label><input id="pw-cur" type="password"></div></div>' +
    '<label>New password (min 6, leave empty to keep)</label><input id="pw-new" type="password">' +
    '<div class="flex" style="margin-top:10px;"><button class="btn-gold" onclick="saveAccount()">Save Username & Password</button></div></div>';
}
function saveAccount(){
  var user = document.getElementById('s-user').value.trim();
  var cur = document.getElementById('pw-cur').value;
  var neu = document.getElementById('pw-new').value;
  if(!cur){ toast('Enter your current password'); return; }
  api('saveAccount', {username:user, current:cur, password:neu}).then(function(j){
    if(j && j.ok){ toast('Saved \u2713'); document.getElementById('pw-cur').value=''; document.getElementById('pw-new').value=''; loadAll(); }
    else toast((j&&j.error)||'Failed');
  });
}
function saveTimings(){
  var days=['mon','tue','wed','thu','fri','sat','sun'];
  var timings={};
  days.forEach(function(d){
    timings[d] = {
      closed: document.getElementById('t-'+d+'-closed').checked,
      open: document.getElementById('t-'+d+'-open').value || '19:00',
      close: document.getElementById('t-'+d+'-close').value || '22:00'
    };
  });
  api('saveSettings', {timings: timings}).then(function(j){ if(j&&j.ok){ toast('Timings saved ✓'); loadAll(); } });
}
function saveClinic(){
  api('saveSettings', {
    clinic_name:document.getElementById('s-name').value.trim(),
    phone:document.getElementById('s-phone').value.trim(),
    whatsapp:document.getElementById('s-wa').value.trim(),
    email:document.getElementById('s-email').value.trim(),
    address:document.getElementById('s-address').value.trim()
  }).then(function(j){ if(j&&j.ok){ toast('Clinic details saved ✓'); loadAll(); } });
}


function clearAll(what){
  if(!confirm('Delete ALL ' + what + '? This cannot be undone.')) return;
  api(what === 'gallery' ? 'clearGallery' : 'clearTestimonials').then(function(j){
    if(j && j.ok){ toast('All ' + what + ' cleared \u2713'); loadAll(); }
    else toast((j && j.error) || 'Failed');
  });
}

/* ================= modal & toast ================= */

function openModal(html){
  document.getElementById('modalCard').innerHTML =
    '<button class="modal-close" onclick="closeModal()" aria-label="Close" title="Close">\u2715</button>' + html;
  document.getElementById('modal').classList.add('open');
}
function closeModal(){ document.getElementById('modal').classList.remove('open'); }
document.getElementById('modal').addEventListener('click', function(e){ if(e.target===this) closeModal(); });
var toastTimer=null;
function toast(msg){
  var t=document.getElementById('toast');
  t.textContent=msg; t.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer=setTimeout(function(){ t.classList.remove('show'); }, 2600);
}
function refreshAll(){ loadAll(); toast('Refreshed'); }

/* ================= PDF generation (jsPDF) ================= */
function moneyWords(amount){
  if(!amount) return 'Zero Rupees Only';
  var a = Math.floor(amount);
  var ones = ['','One','Two','Three','Four','Five','Six','Seven','Eight','Nine','Ten','Eleven','Twelve','Thirteen','Fourteen','Fifteen','Sixteen','Seventeen','Eighteen','Nineteen'];
  var tens = ['','','Twenty','Thirty','Forty','Fifty','Sixty','Seventy','Eighty','Ninety'];
  function two(n){ if(n<20) return ones[n]; return tens[Math.floor(n/10)] + (n%10 ? ' '+ones[n%10] : ''); }
  function three(n){ return (n>=100 ? ones[Math.floor(n/100)]+' Hundred' + (n%100 ? ' ' : '') : '') + (n%100 ? two(n%100) : ''); }
  function words(n){
    var str='';
    if(n>=10000000){ str += words(Math.floor(n/10000000))+' Crore '; n%=10000000; }
    if(n>=100000){ str += words(Math.floor(n/100000))+' Lakh '; n%=100000; }
    if(n>=1000){ str += three(Math.floor(n/1000))+' Thousand '; n%=1000; }
    if(n>0) str += three(n);
    return str.trim();
  }
  var s = words(a);
  var paise = Math.round((amount - a) * 100);
  if(paise>0) s += ' Rupees and ' + two(paise) + ' Paise';
  else s += ' Rupees';
  return s + ' Only';
}
function letterhead(doc){
  var W=210, H=297, M=12;
  doc.setDrawColor(201,162,75); doc.setLineWidth(0.5); doc.rect(M, M, W-2*M, H-2*M);
  doc.setDrawColor(201,162,75); doc.setLineWidth(0.15); doc.rect(M+2.2, M+2.2, W-2*M-4.4, H-2*M-4.4);
  doc.setFillColor(13,11,8); doc.rect(M+2.2, M+2.2, W-2*M-4.4, 30, 'F');
  doc.setDrawColor(201,162,75); doc.setLineWidth(0.25); doc.line(M+2.2, M+32.2, W-M-2.2, M+32.2);
  var cx = W/2;
  doc.addImage(LOGO, 'PNG', cx-8, M+4.4, 16, 16);
  doc.setTextColor(201,162,75);
  doc.setFont('times','bold'); doc.setFontSize(15);
  doc.text('MAARC', cx, M+24.5, {align:'center'});
  doc.setFont('times','normal'); doc.setFontSize(8.2);
  doc.text('MUMBAI ALTERNATIVE ACUPUNCTURE RESEARCH CENTER', cx, M+29.6, {align:'center'});
  var st = STATE.settings ? STATE.settings.settings : null;
  doc.setFont('times','italic'); doc.setFontSize(9);
  doc.setTextColor(120,105,80);
  doc.text('Dr. Abdul Gafur  ·  MD (Acu) & Homoeopathic Practitioner  ·  Founder & Chief Doctor', cx, M+38.4, {align:'center'});
  doc.setFont('helvetica','normal'); doc.setFontSize(7.6);
  var addr = (st && st.address && String(st.address).trim()) ? st.address : 'Ground Floor, Habib Manzil, Plot No. A77/78, Behind SBI Bank, Sector-20, Nerul West, Navi Mumbai, Maharashtra-400706';
  var ph = (st && st.phone) ? st.phone : '+91 92244 11644';
  doc.setTextColor(90,78,60);
  var addrLines = doc.splitTextToSize(addr, 170);
  doc.text(addrLines, cx, M+43.4, {align:'center'});
  var addrY = M+43.4 + (addrLines.length-1)*3.4;
  doc.text(ph + '   ·   ' + ((st&&st.email)||'maarcgafur@gmail.com'), cx, addrY+4.2, {align:'center'});
  doc.setDrawColor(201,162,75); doc.setLineWidth(0.2);
  doc.line(cx-40, addrY+7.4, cx+40, addrY+7.4);
  return addrY + 12;
}
function wrapText(doc, text, x, y, maxW, lh, maxH){
  var lines = doc.splitTextToSize(String(text||''), maxW);
  var used = lines.length * lh;
  if(used > maxH){
    var keep = Math.max(1, Math.floor(maxH/lh));
    lines = lines.slice(0, keep);
    lines[keep-1] = lines[keep-1].replace(/\s*\S*$/, '…');
    used = keep*lh;
  }
  doc.text(lines, x, y);
  return used;
}
function patientOf(id){
  for(var i=0;i<STATE.patients.length;i++) if(STATE.patients[i].id===id) return STATE.patients[i];
  return null;
}

/* ---- Payment Receipt PDF ---- */
function buildReceiptDoc(id){
  var p = patientOf(id);
  if(!p){ return null; }
  var paid = paidOf(id), net = netFee(p), bal = Math.max(0, net-paid);
  var lastPay = null;
  STATE.payments.forEach(function(pay){ if(pay.patientId===id && (!lastPay || pay.date>lastPay.date)) lastPay=pay; });
  var amt = lastPay ? parseFloat(lastPay.amount) : paid;
  var d = new Date();
  var datestr = d.getDate()+' '+['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'][d.getMonth()]+' '+d.getFullYear();
  try{
    var doc = new jspdf.jsPDF({unit:'mm', format:'a4'});
    try{
      doc.addFileToVFS('Rupee.ttf', RUPEE_FONT);
      doc.addFont('Rupee.ttf', 'Rupee', 'normal');
    }catch(e2){}
    var y = letterhead(doc);
    y += 6;
    doc.setFont('times','bold'); doc.setFontSize(15); doc.setTextColor(201,162,75);
    doc.text('PAYMENT RECEIPT', 105, y, {align:'center'}); y += 7;
    doc.setDrawColor(201,162,75); doc.setLineWidth(0.3); doc.line(60, y, 150, y); y += 8;
    doc.setFont('helvetica','normal'); doc.setFontSize(9.5); doc.setTextColor(30,25,15);
    var pidNum = String(p.id).replace(/[^0-9]/g,'');
    if(!pidNum) pidNum = String(p.id).replace(/[^A-Za-z0-9]/g,'').toUpperCase().slice(-4);
    var payNum = lastPay ? String(lastPay.id).replace(/[^A-Za-z0-9]/g,'').toUpperCase().slice(-3) : '';
    doc.text('Receipt No : MRC-' + d.getFullYear() + '-' + pidNum + (payNum?('-' + payNum):''), 20, y);
    doc.text('Date       : ' + datestr, 20, y+5);
    doc.setFont('times','bold'); doc.setFontSize(11);
    doc.text('Received with thanks from  ' + p.name, 20, y+14);
    doc.setFont('times','italic'); doc.setFontSize(10.5);
    doc.text('the sum of  ' + moneyWords(amt), 20, y+21);
    doc.setFont('helvetica','normal'); doc.setFontSize(10.5);
    var amtLbl = 'Amount        :  ';
    var amtVal = '₹ ' + (parseFloat(amt).toLocaleString('en-IN') || '0');
    doc.text(amtLbl, 20, y+29);
    doc.setFont('Rupee','normal');
    doc.text(amtVal, 20 + doc.getTextWidth(amtLbl) + 1, y+29);
    doc.setFont('helvetica','normal');
    doc.text('Method    :  ' + (lastPay?lastPay.method:'Cash'), 20, y+34.5);
    doc.text('For       :  Treatment Fees', 20, y+40);
    if(p.homeVisit && p.homeVisit !== '0'){ doc.text('Inclusive of home visit charges', 20, y+45.5); }
    var balLbl = 'Balance remaining :  ';
    var balVal = (bal>0 ? '₹ '+bal.toLocaleString('en-IN')+'  (to be paid)' : 'NIL — fully paid');
    doc.text(balLbl, 20, y+51);
    doc.setFont('Rupee','normal');
    doc.text(balVal, 20 + doc.getTextWidth(balLbl) + 1, y+51);
    doc.setFont('helvetica','normal');
    doc.setDrawColor(201,162,75); doc.setLineWidth(0.2);
    doc.rect(16, y-4, 178, 56);
    doc.setLineWidth(0.2); doc.line(150, 250, 190, 250);
    doc.setFont('times','italic'); doc.setFontSize(10); doc.setTextColor(30,25,15);
    doc.text('Dr. Abdul Gafur', 170, 255, {align:'center'});
    doc.setFont('helvetica','normal'); doc.setFontSize(7.5); doc.setTextColor(120,105,80);
    doc.text('MD (Acu) & Homoeopathic Practitioner', 170, 259, {align:'center'});
    doc.text('Founder & Chief Doctor, MAARC', 170, 263, {align:'center'});
    doc.setFont('times','bold'); doc.setFontSize(8.5); doc.setTextColor(201,162,75);
    doc.text('Digitally signed by Dr. Abdul Gafur', 170, 268.5, {align:'center'});
    return doc;
  }catch(e){ toast('PDF error: '+e.message); return null; }
}
function receiptPdf(id){
  var p = patientOf(id);
  if(!p){ toast('Please select a patient first'); goTab('reports'); return; }
  var doc = buildReceiptDoc(id);
  if(doc){ doc.save('MAARC_Receipt_' + p.name.replace(/\s+/g,'_') + '.pdf'); toast('Receipt PDF downloaded ✓'); }
}

/* ---- Clinic Report / Prescription PDF ---- */
function reportPdf(id){
  var p = patientOf(id);
  if(!p){ toast('Please select a patient first'); goTab('reports'); return; }
  openModal(
    '<h3>Clinic Report — '+esc(p.name)+'</h3>' +
    '<p class="sec-tip">This becomes a formal downloadable PDF on your MAARC letterhead: presenting complaint, doctor’s notes & assessment, and follow-up — ending with “Digitally signed by Dr. Abdul Gafur”.</p>' +
    '<label>1. Presenting Complaint / Problem</label><input id="r-concern" value="'+esc(p.concern||'')+'">' +
    '<label>2. Doctor’s Notes & Assessment</label><textarea id="r-notes" rows="4" placeholder="Diagnosis, observations, findings…">'+esc(p.notes||'')+'</textarea>' +
    '<label>3. Follow-up</label><textarea id="r-followup" rows="2">Next review during the next scheduled session. Please complete the full course of treatment as advised.</textarea>' +
    '<div class="flex" style="margin-top:14px;"><button class="btn-gold" style="flex:1" onclick="makeReportPdf(\''+p.id+'\')">Generate Report PDF</button></div>'
  );
}
function buildReportDoc(id, concern, notes, followup){
  var p = patientOf(id);
  if(!p) return null;
var d = new Date();
  var datestr = d.getDate()+' '+['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'][d.getMonth()]+' '+d.getFullYear();
  try{
    var doc = new jspdf.jsPDF({unit:'mm', format:'a4'});
    try{
      doc.addFileToVFS('Rupee.ttf', RUPEE_FONT);
      doc.addFont('Rupee.ttf', 'Rupee', 'normal');
    }catch(e2){}
    var y = letterhead(doc);
    y += 6;
    doc.setFont('times','bold'); doc.setFontSize(15); doc.setTextColor(201,162,75);
    doc.text('CLINIC REPORT', 105, y, {align:'center'}); y += 6;
    doc.setFont('times','normal'); doc.setFontSize(9.5); doc.setTextColor(120,105,80);
    doc.text('Acupuncture & Homoeopathy', 105, y+3, {align:'center'});
    y += 7;
    doc.setDrawColor(201,162,75); doc.setLineWidth(0.3); doc.line(30, y, 180, y); y += 9;
    doc.setFillColor(247,243,231); doc.rect(16, y-6, 178, 24, 'F');
    doc.setFont('times','bold'); doc.setFontSize(10.5); doc.setTextColor(20,16,10);
    doc.text('Patient : ' + p.name, 20, y);
    doc.text('Date      : ' + datestr, 118, y);
    doc.setFont('helvetica','normal'); doc.setFontSize(9.5);
    doc.text('Phone  : ' + (p.phone||'—') + (p.age?('      Age : ' + p.age):'') + (p.sex?('      Sex : ' + p.sex):''), 20, y+6);
    doc.text('Sessions planned : ' + (p.totalSessions||'—') + '      Visits done : ' + (p.visitsDone||0), 20, y+12);
    doc.text('Status : ' + (p.status||'—'), 118, y+12);
    doc.setDrawColor(201,162,75); doc.setLineWidth(0.2); doc.line(20, y+16, 190, y+16);
    y += 28;
    function section(title, body){
      if(!String(body||'').trim()) return;
      if(y > 228){ doc.addPage(); y = letterhead(doc) + 10; }
      doc.setFont('times','bold'); doc.setFontSize(11); doc.setTextColor(120,90,30);
      doc.text(title, 20, y); y += 2;
      doc.setDrawColor(201,162,75); doc.setLineWidth(0.2); doc.line(20, y, 70, y); y += 6;
      doc.setFont('times','normal'); doc.setFontSize(10.5); doc.setTextColor(30,25,15);
      var used = wrapText(doc, body, 20, y, 170, 5, 999);
      y += used + 6;
    }
    section('1. Presenting Complaint', concern || p.concern || '—');
    section('2. Doctor\u2019s Notes & Assessment', notes || '—');
    section('3. Follow-up', followup || 'Next review during the next scheduled session. Please complete the full course of treatment as advised.');
    if(y > 235){ doc.addPage(); y = letterhead(doc) + 10; }
    y = Math.max(y, 240);
    doc.setDrawColor(201,162,75); doc.setLineWidth(0.2);
    doc.line(120, y, 190, y);
    doc.setFont('times','italic'); doc.setFontSize(11); doc.setTextColor(20,16,10);
    doc.text('Dr. Abdul Gafur', 155, y+5, {align:'center'});
    doc.setFont('helvetica','normal'); doc.setFontSize(7.5); doc.setTextColor(120,105,80);
    doc.text('MD (Acu) & Homoeopathic Practitioner', 155, y+9, {align:'center'});
    doc.text('Founder & Chief Doctor, MAARC', 155, y+12.5, {align:'center'});
    doc.setFont('times','bold'); doc.setFontSize(9); doc.setTextColor(201,162,75);
    doc.text('Digitally signed by Dr. Abdul Gafur', 155, y+18, {align:'center'});
    return doc;
  }catch(e){ toast('PDF error: '+e.message); return null; }
}

function makeReportPdf(id){
  var concern = document.getElementById('r-concern').value.trim();
  var notes = document.getElementById('r-notes').value.trim();
  var followup = document.getElementById('r-followup').value.trim();
  closeModal();
  var p = patientOf(id);
  if(!p){ toast('Patient not found'); return; }
  var doc = buildReportDoc(id, concern, notes, followup);
  if(doc){ doc.save('MAARC_Report_' + p.name.replace(/\s+/g,'_') + '.pdf'); toast('Report PDF downloaded ✓'); }
}

/* ================= SEND / PREVIEW (WhatsApp · Email · Both files) ================= */
function clinicName(){
  return (STATE.settings && STATE.settings.settings && STATE.settings.settings.clinic_name) ? STATE.settings.settings.clinic_name : 'MAARC \u2014 Mumbai Alternative Acupuncture Research Center';
}
function clinicPhone(){
  return (STATE.settings && STATE.settings.settings && STATE.settings.settings.phone) ? STATE.settings.settings.phone : '+91 92244 11644';
}
function cleanPhone(p){ return String(p||'').replace(/\D/g,''); }
function docWord(which){
  if(which === 'receipt') return 'Payment Receipt';
  if(which === 'report') return 'Clinic Report';
  return 'Clinic Report & Payment Receipt';
}
function sendMsgBody(name, which, dateStr){
  return 'Hello ' + name + ',\n\nThis is ' + clinicName() + '.\nPlease find your ' + docWord(which) + ' for ' + dateStr + ' attached.\n\nThank you for visiting us. We look forward to seeing you again.\n\nWarm regards,\nDr. Abdul Gafur\nMAARC Acupuncture\n' + clinicPhone();
}
function docFileName(id, which){
  var p = patientOf(id);
  var nm = p ? p.name.replace(/\s+/g,'_') : 'Patient';
  return 'MAARC_' + (which === 'receipt' ? 'Receipt' : 'Report') + '_' + nm + '_' + today() + '.pdf';
}
function buildDoc(id, which){
  var p = patientOf(id);
  if(!p) return null;
  if(which === 'receipt') return buildReceiptDoc(id);
  return buildReportDoc(id, p.concern || '', p.notes || '', 'Next review during the next scheduled session. Please complete the full course of treatment as advised.');
}
function pdfFile(doc, name){
  return new File([doc.output('blob')], name, {type:'application/pdf'});
}
function downloadDoc(id, which){
  var doc = buildDoc(id, which);
  if(!doc){ toast('Could not build PDF'); return; }
  doc.save(docFileName(id, which));
  toast(docWord(which) + ' downloaded');
}
function sendWhatsApp(id, which){
  var p = patientOf(id);
  if(!p){ toast('Patient not found'); return; }
  if(!p.phone){ toast('This patient has no WhatsApp number \u2014 add one in Edit Patient'); return; }
  var msg = sendMsgBody(p.name, which, today());
  var doc = buildDoc(id, which);
  if(doc){
    var file = pdfFile(doc, docFileName(id, which));
    /* On a phone: opens the share sheet with the PDF attached \u2014 pick WhatsApp. */
    if(navigator.canShare && navigator.canShare({files:[file]})){
      navigator.share({files:[file], text: msg}).then(function(){ toast('Shared \u2713'); }).catch(function(){});
      return;
    }
  }
  /* Computer fallback: WhatsApp link (files can't be auto-attached in a browser). */
  var digits = cleanPhone(p.phone);
  var full = digits.length === 10 ? '91' + digits : digits;
  window.open('https://wa.me/' + full + '?text=' + encodeURIComponent(msg), '_blank');
  toast('Opening WhatsApp\u2026 (attach the PDF from Downloads)');
}
function sendEmail(id, which){
  var p = patientOf(id);
  if(!p){ toast('Patient not found'); return; }
  if(!p.email){ toast('This patient has no email \u2014 add one in Edit Patient'); return; }
  var subject = 'MAARC Acupuncture Clinic \u2014 ' + docWord(which) + ' for ' + p.name;
  var body = sendMsgBody(p.name, which, today());
  var doc = buildDoc(id, which);
  if(doc){
    var file = pdfFile(doc, docFileName(id, which));
    /* On a phone: opens the share sheet with the PDF attached \u2014 pick Gmail/Mail. */
    if(navigator.canShare && navigator.canShare({files:[file]})){
      navigator.share({files:[file], title: subject, text: body}).then(function(){ toast('Shared \u2713'); }).catch(function(){});
      return;
    }
  }
  /* Computer fallback: opens the email app with subject+body pre-filled. */
  window.location.href = 'mailto:' + encodeURIComponent(p.email) + '?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);
  toast('Opening email\u2026 (attach the PDF from Downloads)');
}
function sendBoth(id){
  var p = patientOf(id);
  if(!p){ toast('Patient not found'); return; }
  if(!p.phone && !p.email){ toast('Add a phone/WhatsApp number or an email to this patient first'); return; }
  openModal(
    '<div class="flex" style="margin-bottom:6px;"><button class="mini-btn btn-ghost" onclick="closeModal()">\u2190 Back</button><span class="spacer"></span></div>' +
    '<h3>Send Both Files</h3>' +
    '<p class="muted">Both the Clinic Report and the Payment Receipt will be attached, with the message template.</p>' +
    '<div class="flex" style="margin-top:12px;">' +
      '<button class="btn-green" style="flex:1" onclick="shareBoth(\'' + id + '\',\'whatsapp\')">Send via WhatsApp</button>' +
      '<button class="btn-blue" style="flex:1" onclick="shareBoth(\'' + id + '\',\'email\')">Send via Email</button>' +
    '</div>'
  );
}
function shareBoth(id, via){
  var p = patientOf(id);
  if(!p) return;
  var rdoc = buildReceiptDoc(id);
  var rep = buildReportDoc(id, p.concern || '', p.notes || '', 'Next review during the next scheduled session. Please complete the full course of treatment as advised.');
  if(!rdoc && !rep){ toast('Could not build PDFs'); return; }
  var files = [];
  if(rdoc) files.push(pdfFile(rdoc, 'MAARC_Receipt_' + p.name.replace(/\s+/g,'_') + '.pdf'));
  if(rep) files.push(pdfFile(rep, 'MAARC_Report_' + p.name.replace(/\s+/g,'_') + '.pdf'));
  var msg = sendMsgBody(p.name, 'both', today());
  /* On the doctor's phone: system share sheet with BOTH files attached
     (they tap WhatsApp or Gmail). On desktop: download both + open the app. */
  if(navigator.canShare && navigator.canShare({files: files}) && files.length){
    navigator.share({files: files, title: 'MAARC Clinic Report & Receipt', text: msg})
      .then(function(){ closeModal(); toast('Shared \u2713'); })
      .catch(function(){ /* cancelled */ });
    return;
  }
  closeModal();
  files.forEach(function(f){
    var a = document.createElement('a');
    a.href = URL.createObjectURL(f); a.download = f.name;
    document.body.appendChild(a); a.click();
    setTimeout(function(){ URL.revokeObjectURL(a.href); a.remove(); }, 400);
  });
  toast('Files downloaded \u2014 now open WhatsApp/Email and attach them');
  if(via === 'whatsapp'){ sendWhatsApp(id, 'both'); } else { sendEmail(id, 'both'); }
}

/* ================= boot ================= */
(function(){
  api('checkSession').then(function(j){
    if(j && j.ok){ showApp(); }
    else { showLogin(); }
  }).catch(function(){ showLogin(); });
  document.getElementById('loginUser').focus();
})();
</script>
</body>
</html>
