<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Kas PSHT Rayon Kemuning</title>
<meta name="description" content="Sistem uang kas PSHT Rayon Kemuning, Ranting Cisoka, Cabang Kabupaten Tangerang">
<link rel="icon" href="assets/icon-192.png">
<meta name="theme-color" content="#111111">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<link rel="manifest" href="manifest.json">
<link rel="apple-touch-icon" href="assets/icon-192.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=UnifrakturMaguntia&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/lucide@1.89.0/dist/umd/lucide.min.js"></script>
<style>
#kpsht{
  --bg:#F8F8F7;--ink:#111111;--ink2:#3F3F46;--muted:#8A8A8A;
  --gold:#E5C100;--gold-soft:#FFF7CC;--gold-ink:#6B5800;
  --green:#2E8B3A;--green-soft:#E8F5EA;--red:#D7141A;--red-soft:#FDECEC;
  --line:rgba(17,17,17,.08);--line2:rgba(17,17,17,.14);--glass:rgba(255,255,255,.74);
  --r-lg:16px;--r-md:12px;--shadow:0 1px 2px rgba(17,17,17,.04),0 8px 24px rgba(17,17,17,.06);
  position:fixed;inset:0;z-index:999999;display:flex;overflow:hidden;
  background:var(--bg);color:var(--ink);
  font-family:'Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;
  font-size:14px;line-height:1.5;text-align:left;-webkit-font-smoothing:antialiased;
}
#kpsht *,#kpsht *::before,#kpsht *::after{box-sizing:border-box;margin:0;padding:0}
#kpsht button,#kpsht input,#kpsht select,#kpsht textarea{font:inherit;color:inherit}
#kpsht img{max-width:100%;display:block}
#kpsht a{color:inherit;text-decoration:none}
#kpsht svg.lucide{width:18px;height:18px;stroke-width:2;flex-shrink:0}
#kpsht .num{font-variant-numeric:tabular-nums}
#kpsht .k-bg{position:absolute;inset:0;pointer-events:none;
  background:radial-gradient(ellipse at 50% 0%,transparent 0 30%,var(--bg) 72%),
  repeating-conic-gradient(from 0deg at 50% -10%,rgba(17,17,17,.045) 0 3deg,transparent 3deg 6deg)}

/* ---------- Sidebar ---------- */
#kpsht .k-sidebar{position:relative;z-index:2;width:264px;flex-shrink:0;display:flex;flex-direction:column;
  background:rgba(17,17,17,.94);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);color:#fff;padding:24px 16px 20px 20px}
#kpsht .k-sidebar::before{content:'';position:absolute;left:0;top:0;bottom:0;width:4px;background:linear-gradient(var(--red) 50%,#fff 50%)}
#kpsht .k-side-brand{display:flex;gap:12px;align-items:center;padding:0 4px 20px;border-bottom:1px solid rgba(255,255,255,.08);margin-bottom:16px}
#kpsht .k-side-brand img{width:46px;height:59px;object-fit:cover;border-radius:6px;box-shadow:0 0 0 1px rgba(229,193,0,.5)}
#kpsht .k-blackletter{font-family:'UnifrakturMaguntia','Old English Text MT',serif;font-weight:400;letter-spacing:.2px}
#kpsht .k-side-brand .k-blackletter{font-size:21px;line-height:1.1;color:#fff}
#kpsht .k-side-brand small{display:block;font-size:11px;color:rgba(255,255,255,.6);margin-top:4px;line-height:1.35}
#kpsht .k-nav{display:flex;flex-direction:column;gap:4px;flex:1;overflow-y:auto}
#kpsht .k-nav-label{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.4);padding:8px 12px 6px}
#kpsht .k-nav button{display:flex;align-items:center;gap:12px;width:100%;padding:10px 12px;border:0;border-radius:10px;background:transparent;
  color:rgba(255,255,255,.72);font-weight:500;cursor:pointer;text-align:left;position:relative;transition:background .15s,color .15s}
#kpsht .k-nav button:hover{background:rgba(255,255,255,.06);color:#fff}
#kpsht .k-nav button.active{background:rgba(229,193,0,.14);color:#fff;font-weight:600}
#kpsht .k-nav button.active svg{color:var(--gold)}
#kpsht .k-nav button.active::before{content:'';position:absolute;left:-8px;top:10px;bottom:10px;width:3px;border-radius:3px;background:var(--gold)}
#kpsht .k-side-foot{border-top:1px solid rgba(255,255,255,.08);padding-top:16px;display:flex;flex-direction:column;gap:10px}
#kpsht .k-side-user{font-size:12px;color:rgba(255,255,255,.6);padding:0 4px;word-break:break-all}
#kpsht .k-side-user b{display:block;color:#fff;font-weight:600;font-size:13px}
#kpsht .k-btn-side{display:flex;align-items:center;justify-content:center;gap:8px;height:40px;border-radius:10px;border:1px solid rgba(255,255,255,.16);
  background:rgba(255,255,255,.04);color:#fff;font-weight:600;cursor:pointer;transition:background .15s}
#kpsht .k-btn-side:hover{background:rgba(255,255,255,.1)}

/* ---------- Main ---------- */
#kpsht .k-main{position:relative;z-index:1;flex:1;min-width:0;display:flex;flex-direction:column;overflow:hidden}
#kpsht .k-topbar{height:68px;flex-shrink:0;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:0 32px;
  background:rgba(248,248,247,.7);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border-bottom:1px solid var(--line)}
#kpsht .k-topbar h1{font-size:20px;font-weight:700;letter-spacing:-.01em}
#kpsht .k-topbar .k-sub{font-size:12px;color:var(--muted)}
#kpsht .k-top-brand{display:none;align-items:center;gap:10px;min-width:0}
#kpsht .k-top-brand img{width:30px;height:38px;object-fit:cover;border-radius:5px}
#kpsht .k-top-brand .k-blackletter{font-size:18px;line-height:1.05;white-space:nowrap}
#kpsht .k-top-brand small{display:block;font-size:11px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
#kpsht .k-top-actions{display:flex;align-items:center;gap:8px}
#kpsht .k-content{flex:1;overflow-y:auto;overflow-x:hidden;padding:28px 32px 48px;-webkit-overflow-scrolling:touch}
#kpsht .k-wrap{max-width:1180px;margin:0 auto;display:flex;flex-direction:column;gap:20px}

/* ---------- Bottom nav (HP) ---------- */
#kpsht .k-bottomnav{display:none}

/* ---------- Komponen ---------- */
#kpsht .k-card{position:relative;overflow:hidden;background:var(--glass);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
  border:1px solid var(--line);border-radius:var(--r-lg);box-shadow:var(--shadow);padding:20px}
#kpsht .k-card.k-accent::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--gold)}
#kpsht .k-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px;flex-wrap:wrap}
#kpsht .k-card-head h2{font-size:16px;font-weight:700}
#kpsht .k-card-head p{font-size:12px;color:var(--muted)}
#kpsht .k-page-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap}
#kpsht .k-page-head h2{font-size:24px;font-weight:800;letter-spacing:-.02em}
#kpsht .k-page-head p{color:var(--ink2);font-size:13px;margin-top:2px}
#kpsht .k-saldo{background:#111;color:#fff;border:0;padding:24px 24px 22px}
#kpsht .k-saldo::after{content:'';position:absolute;inset:0;pointer-events:none;
  background:repeating-conic-gradient(from 0deg at 88% 130%,rgba(255,255,255,.07) 0 4deg,transparent 4deg 8deg)}
#kpsht .k-saldo::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--gold)}
#kpsht .k-saldo .k-saldo-label{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.65)}
#kpsht .k-saldo .k-saldo-label svg{color:var(--gold)}
#kpsht .k-saldo .k-saldo-val{font-size:clamp(28px,5vw,40px);font-weight:800;letter-spacing:-.02em;margin:8px 0 4px;position:relative;z-index:1}
#kpsht .k-saldo .k-saldo-sub{font-size:12px;color:rgba(255,255,255,.6);position:relative;z-index:1}
#kpsht .k-saldo .k-saldo-row{display:flex;gap:24px;margin-top:18px;flex-wrap:wrap;position:relative;z-index:1}
#kpsht .k-saldo .k-saldo-row div{font-size:12px;color:rgba(255,255,255,.6)}
#kpsht .k-saldo .k-saldo-row b{display:block;font-size:15px;color:#fff;font-weight:700}
#kpsht .k-grid{display:grid;gap:16px}
#kpsht .k-grid-4{grid-template-columns:repeat(4,minmax(0,1fr))}
#kpsht .k-grid-2{grid-template-columns:minmax(0,1.6fr) minmax(0,1fr)}
#kpsht .k-stat{display:flex;flex-direction:column;gap:6px;padding:18px}
#kpsht .k-stat .k-stat-ico{width:36px;height:36px;border-radius:10px;display:grid;place-items:center;background:#f1f1f0;color:var(--ink)}
#kpsht .k-stat .k-stat-ico.in{background:var(--green-soft);color:var(--green)}
#kpsht .k-stat .k-stat-ico.out{background:var(--red-soft);color:var(--red)}
#kpsht .k-stat .k-stat-ico.gold{background:var(--gold-soft);color:var(--gold-ink)}
#kpsht .k-stat span{font-size:12px;font-weight:600;color:var(--ink2)}
#kpsht .k-stat b{font-size:20px;font-weight:800;letter-spacing:-.01em}
#kpsht .k-stat small{font-size:12px;color:var(--muted)}

#kpsht .k-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:40px;padding:0 16px;border-radius:12px;border:1px solid transparent;
  font-weight:600;font-size:14px;cursor:pointer;white-space:nowrap;transition:background .15s,border-color .15s,opacity .15s,transform .1s}
#kpsht .k-btn:active{transform:scale(.98)}
#kpsht .k-btn:disabled{opacity:.55;cursor:not-allowed}
#kpsht .k-btn-primary{background:var(--ink);color:#fff}
#kpsht .k-btn-primary:hover:not(:disabled){background:#2b2b2b}
#kpsht .k-btn-ghost{background:#fff;border-color:var(--line2);color:var(--ink)}
#kpsht .k-btn-ghost:hover:not(:disabled){border-color:var(--ink)}
#kpsht .k-btn-danger{background:var(--red);color:#fff}
#kpsht .k-btn-danger:hover:not(:disabled){background:#b81116}
#kpsht .k-btn-gold{background:var(--gold);color:var(--ink)}
#kpsht .k-btn-sm{height:32px;padding:0 12px;font-size:13px;border-radius:10px}
#kpsht .k-icon-btn{width:36px;height:36px;display:inline-grid;place-items:center;border-radius:10px;border:1px solid var(--line2);background:#fff;cursor:pointer;color:var(--ink2);transition:border-color .15s,color .15s}
#kpsht .k-icon-btn:hover:not(:disabled){border-color:var(--ink);color:var(--ink)}
#kpsht .k-icon-btn.danger:hover:not(:disabled){border-color:var(--red);color:var(--red)}
#kpsht .k-icon-btn:disabled{opacity:.4;cursor:not-allowed}
#kpsht .k-icon-btn svg.lucide{width:16px;height:16px}
#kpsht .k-link{background:none;border:0;color:var(--ink);font-weight:600;font-size:13px;cursor:pointer;display:inline-flex;align-items:center;gap:4px;text-decoration:underline;text-underline-offset:3px;text-decoration-color:var(--gold)}

#kpsht .k-field{display:flex;flex-direction:column;gap:6px;min-width:0}
#kpsht .k-label{font-size:12px;font-weight:600;color:var(--ink2)}
#kpsht .k-hint{font-size:12px;color:var(--muted)}
#kpsht .k-input{width:100%;height:42px;padding:0 12px;border:1px solid var(--line2);border-radius:12px;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s}
#kpsht textarea.k-input{height:auto;min-height:80px;padding:10px 12px;resize:vertical}
#kpsht select.k-input{appearance:none;-webkit-appearance:none;padding-right:34px;cursor:pointer;
  background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' stroke='%233F3F46' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 12px center}
#kpsht .k-input:focus{border-color:var(--ink);box-shadow:0 0 0 3px rgba(229,193,0,.35)}
#kpsht .k-input.err{border-color:var(--red)}
#kpsht .k-err{font-size:12px;color:var(--red);font-weight:500}
#kpsht .k-form{display:grid;gap:14px}
#kpsht .k-form-2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
#kpsht .k-toolbar{display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end}
#kpsht .k-toolbar .k-field{flex:1 1 150px}
#kpsht .k-search{position:relative;flex:2 1 220px}
#kpsht .k-search svg{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--muted);pointer-events:none}
#kpsht .k-search .k-input{padding-left:38px}
#kpsht .k-seg{display:grid;grid-template-columns:1fr 1fr;gap:6px;padding:4px;background:#f1f1f0;border-radius:12px}
#kpsht .k-seg button{height:36px;border:0;border-radius:9px;background:transparent;font-weight:600;cursor:pointer;color:var(--ink2);display:flex;align-items:center;justify-content:center;gap:6px}
#kpsht .k-seg button.on-in{background:#fff;color:var(--green);box-shadow:0 1px 3px rgba(0,0,0,.08)}
#kpsht .k-seg button.on-out{background:#fff;color:var(--red);box-shadow:0 1px 3px rgba(0,0,0,.08)}

#kpsht .k-badge{display:inline-flex;align-items:center;gap:4px;padding:2px 9px;border-radius:999px;font-size:12px;font-weight:600;white-space:nowrap}
#kpsht .k-badge svg.lucide{width:13px;height:13px}
#kpsht .k-badge.in{background:var(--green-soft);color:var(--green)}
#kpsht .k-badge.out{background:var(--red-soft);color:var(--red)}
#kpsht .k-badge.gold{background:var(--gold-soft);color:var(--gold-ink)}
#kpsht .k-badge.muted{background:#f1f1f0;color:var(--ink2)}
#kpsht .k-chips{display:flex;flex-wrap:wrap;gap:8px}
#kpsht .k-chip{display:inline-flex;align-items:center;gap:6px;height:32px;padding:0 12px;border-radius:999px;border:1px solid var(--line2);background:#fff;font-size:13px;font-weight:500}
#kpsht button.k-chip{cursor:pointer}
#kpsht button.k-chip:hover{border-color:var(--ink)}
#kpsht .k-sum{display:flex;gap:10px;flex-wrap:wrap}
#kpsht .k-sum div{flex:1 1 150px;padding:12px 14px;border-radius:12px;background:#fff;border:1px solid var(--line)}
#kpsht .k-sum span{display:block;font-size:12px;color:var(--muted);font-weight:500}
#kpsht .k-sum b{font-size:16px;font-weight:800}

/* tabel */
#kpsht .k-table-wrap{overflow-x:auto;margin:0 -20px;padding:0 20px}
#kpsht .k-table{width:100%;border-collapse:collapse}
#kpsht .k-table th{text-align:left;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);padding:10px 12px;border-bottom:1px solid var(--line);white-space:nowrap}
#kpsht .k-table td{padding:12px;border-bottom:1px solid var(--line);vertical-align:middle}
#kpsht .k-table tr:last-child td{border-bottom:0}
#kpsht .k-table tbody tr{transition:background .12s}
#kpsht .k-table tbody tr:hover{background:rgba(17,17,17,.02)}
#kpsht .k-table .r{text-align:right}
#kpsht .k-table .k-main-txt{font-weight:600}
#kpsht .k-table .k-sub-txt{font-size:12px;color:var(--muted)}
#kpsht .k-actions{display:flex;gap:6px;justify-content:flex-end}
#kpsht .amt-in{color:var(--green);font-weight:700}
#kpsht .amt-out{color:var(--red);font-weight:700}
#kpsht .k-cards{display:none;flex-direction:column}
#kpsht .k-li{display:flex;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid var(--line)}
#kpsht .k-li:last-child{border-bottom:0}
#kpsht .k-li-ico{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;flex-shrink:0}
#kpsht .k-li-ico.in{background:var(--green-soft);color:var(--green)}
#kpsht .k-li-ico.out{background:var(--red-soft);color:var(--red)}
#kpsht .k-li-body{flex:1;min-width:0}
#kpsht .k-li-body b{display:block;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
#kpsht .k-li-body small{font-size:12px;color:var(--muted)}
#kpsht .k-li-amt{text-align:right;flex-shrink:0}
#kpsht .k-li-amt .k-actions{margin-top:6px}

/* iuran */
#kpsht .k-iuran-wrap{overflow-x:auto;margin:0 -20px;padding:0 20px 4px}
#kpsht .k-iuran{border-collapse:separate;border-spacing:0;min-width:860px;width:100%}
#kpsht .k-iuran th{font-size:11px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--muted);padding:8px 4px;text-align:center;border-bottom:1px solid var(--line)}
#kpsht .k-iuran th:first-child,#kpsht .k-iuran td:first-child{text-align:left;position:sticky;left:0;background:#fff;z-index:1;padding-left:4px;min-width:180px;box-shadow:6px 0 8px -8px rgba(0,0,0,.15)}
#kpsht .k-iuran td{padding:7px 4px;text-align:center;border-bottom:1px solid var(--line)}
#kpsht .k-iuran tr:last-child td{border-bottom:0}
#kpsht .k-iuran td.tot{font-weight:700;white-space:nowrap;padding-left:10px;text-align:right}
#kpsht .k-iuran th.cur{color:var(--ink)}
#kpsht .k-cell{width:32px;height:32px;border-radius:10px;display:inline-grid;place-items:center;border:1px solid transparent;background:#f3f3f2;color:#c4c4c4}
#kpsht .k-cell svg.lucide{width:15px;height:15px;stroke-width:2.6}
#kpsht .k-cell.paid{background:var(--green-soft);color:var(--green);border-color:rgba(46,139,58,.25)}
#kpsht .k-cell.due{background:#fff;color:var(--red);border-color:rgba(215,20,26,.3)}
#kpsht .k-cell.wait{background:var(--gold-soft);color:var(--gold-ink);border-color:rgba(229,193,0,.6)}
#kpsht button.k-cell{cursor:pointer;transition:transform .1s,border-color .15s}
#kpsht button.k-cell:hover{transform:scale(1.08);border-color:var(--ink)}
#kpsht .k-legend{display:flex;gap:14px;flex-wrap:wrap;font-size:12px;color:var(--ink2);align-items:center}
#kpsht .k-legend span{display:inline-flex;align-items:center;gap:6px}
#kpsht .k-legend i{width:14px;height:14px;border-radius:4px;display:inline-block;border:1px solid transparent}
#kpsht .k-year{display:flex;align-items:center;gap:6px}
#kpsht .k-year b{min-width:56px;text-align:center;font-size:16px;font-weight:800}
#kpsht .k-months{display:grid;grid-template-columns:repeat(4,1fr);gap:8px}
#kpsht .k-months label{position:relative;display:flex;align-items:center;justify-content:center;height:40px;border-radius:10px;border:1px solid var(--line2);background:#fff;cursor:pointer;font-weight:600;font-size:13px;user-select:none;transition:all .12s}
#kpsht .k-months input{position:absolute;opacity:0;pointer-events:none}
#kpsht .k-months label:has(input:checked){background:var(--ink);color:#fff;border-color:var(--ink)}
#kpsht .k-months label:has(input:focus-visible){box-shadow:0 0 0 3px rgba(229,193,0,.45)}
#kpsht .k-months label.paid{background:var(--green-soft);color:var(--green);border-color:transparent;cursor:not-allowed}
#kpsht .k-months label.wait{background:var(--gold-soft);color:var(--gold-ink);border-color:transparent;cursor:not-allowed}
#kpsht .k-months label.na{opacity:.4;cursor:not-allowed}

/* chart */
#kpsht .k-chart svg{width:100%;height:auto;display:block}
#kpsht .k-chart-legend{display:flex;gap:14px;font-size:12px;color:var(--ink2)}
#kpsht .k-chart-legend span{display:inline-flex;align-items:center;gap:6px}
#kpsht .k-chart-legend i{width:10px;height:10px;border-radius:3px;display:inline-block}

/* empty, skeleton */
#kpsht .k-empty{display:flex;flex-direction:column;align-items:center;text-align:center;gap:8px;padding:36px 16px;color:var(--ink2)}
#kpsht .k-empty .k-empty-ico{width:52px;height:52px;border-radius:16px;background:#f1f1f0;display:grid;place-items:center;color:var(--muted);margin-bottom:4px}
#kpsht .k-empty b{font-size:15px;color:var(--ink)}
#kpsht .k-empty p{font-size:13px;max-width:340px}
#kpsht .k-skel{border-radius:12px;background:linear-gradient(90deg,#ececeb 0%,#f6f6f5 50%,#ececeb 100%);background-size:200% 100%;animation:kshimmer 1.2s ease-in-out infinite}
@keyframes kshimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}

/* modal & toast */
#kpsht .k-modal-bg{position:absolute;inset:0;z-index:50;background:rgba(17,17,17,.42);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);
  display:flex;align-items:center;justify-content:center;padding:16px;animation:kfade .15s ease-out}
#kpsht .k-modal{width:100%;max-width:520px;max-height:calc(100% - 32px);overflow-y:auto;background:rgba(255,255,255,.96);border:1px solid var(--line);
  border-radius:20px;box-shadow:0 24px 64px rgba(0,0,0,.22);animation:kpop .18s ease-out}
#kpsht .k-modal-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:20px 24px 0}
#kpsht .k-modal-head h3{font-size:18px;font-weight:700}
#kpsht .k-modal-body{padding:16px 24px 8px}
#kpsht .k-modal-foot{display:flex;justify-content:flex-end;gap:8px;padding:12px 24px 22px;flex-wrap:wrap}
#kpsht .k-modal p.k-msg{color:var(--ink2)}
@keyframes kfade{from{opacity:0}to{opacity:1}}
@keyframes kpop{from{opacity:0;transform:translateY(8px) scale(.98)}to{opacity:1;transform:none}}
#kpsht .k-toasts{position:absolute;right:24px;bottom:24px;z-index:60;display:flex;flex-direction:column;gap:8px;align-items:flex-end;pointer-events:none}
#kpsht .k-toast{display:flex;align-items:center;gap:10px;max-width:360px;padding:12px 16px;border-radius:14px;background:#111;color:#fff;font-weight:500;font-size:13px;
  box-shadow:0 10px 30px rgba(0,0,0,.25);animation:kpop .18s ease-out;pointer-events:auto}
#kpsht .k-toast.ok svg{color:#6BD47A}
#kpsht .k-toast.err{background:var(--red)}

/* login */
#kpsht .k-login-wrap{min-height:100%;display:grid;place-items:center;padding:12px 0}
#kpsht .k-login{width:100%;max-width:400px;padding:32px 28px}
#kpsht .k-login .k-login-logo{width:72px;height:92px;object-fit:cover;border-radius:10px;margin:0 auto 14px;box-shadow:0 0 0 2px var(--gold),0 10px 24px rgba(0,0,0,.18)}
#kpsht .k-login h2{text-align:center;font-size:22px;font-weight:800}
#kpsht .k-login .k-login-sub{text-align:center;color:var(--ink2);font-size:13px;margin:4px 0 22px}
#kpsht .k-pw{position:relative}
#kpsht .k-pw .k-input{padding-right:44px}
#kpsht .k-pw button{position:absolute;right:4px;top:3px;width:36px;height:36px;border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center;border-radius:8px}
#kpsht .k-divider{display:flex;align-items:center;gap:10px;color:var(--muted);font-size:12px;margin:18px 0 12px}
#kpsht .k-divider::before,#kpsht .k-divider::after{content:'';flex:1;height:1px;background:var(--line2)}
#kpsht .k-fatal{max-width:520px;margin:40px auto}
#kpsht .k-fatal code{background:#f1f1f0;padding:1px 6px;border-radius:6px;font-size:12px}

/* laporan */
#kpsht .k-report h3{font-size:14px;font-weight:700;margin:18px 0 8px}
#kpsht .k-report .k-kop{display:flex;gap:14px;align-items:center;padding-bottom:14px;border-bottom:2px solid var(--ink);margin-bottom:6px}
#kpsht .k-report .k-kop img{width:48px;height:62px;object-fit:cover;border-radius:4px}
#kpsht .k-report .k-kop .k-blackletter{font-size:20px;line-height:1.1}
#kpsht .k-report .k-kop small{display:block;font-size:12px;color:var(--ink2)}
#kpsht .k-report .k-title{text-align:center;margin:14px 0 4px;font-size:16px;font-weight:800;text-transform:uppercase;letter-spacing:.04em}
#kpsht .k-report .k-period{text-align:center;color:var(--ink2);font-size:13px;margin-bottom:8px}
#kpsht .k-report .k-table td,#kpsht .k-report .k-table th{padding:8px 10px}
#kpsht .k-report .k-total td{font-weight:800;border-top:2px solid var(--ink)}
#kpsht .k-sign{display:flex;justify-content:flex-end;margin-top:32px}
#kpsht .k-sign div{text-align:center;min-width:200px;font-size:13px}
#kpsht .k-sign .k-sign-space{height:64px}
#kpsht .k-sign b{text-decoration:underline}

#kpsht .k-cat-list{display:flex;flex-direction:column}
#kpsht .k-cat-item{display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--line)}
#kpsht .k-cat-item:last-child{border-bottom:0}
#kpsht .k-cat-item span{flex:1;font-weight:500}

/* pembayaran QRIS */
#kpsht .k-nav-badge{margin-left:auto;min-width:20px;height:20px;padding:0 6px;border-radius:999px;background:var(--gold);color:#111;font-size:11px;font-weight:800;display:inline-grid;place-items:center}
#kpsht .k-bottomnav button{position:relative}
#kpsht .k-bn-badge{position:absolute;top:4px;left:calc(50% + 4px);min-width:17px;height:17px;padding:0 4px;border-radius:999px;background:var(--red);color:#fff;font-size:10px;font-weight:800;display:grid;place-items:center}
#kpsht .k-modal.wide{max-width:600px}
#kpsht .k-step{display:flex;align-items:center;gap:10px;font-weight:700;font-size:14px;margin-top:6px}
#kpsht .k-step b{width:24px;height:24px;border-radius:50%;background:var(--ink);color:var(--gold);display:grid;place-items:center;font-size:12px;flex-shrink:0}
#kpsht .k-total{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:14px 16px;border-radius:14px;background:#111;color:#fff}
#kpsht .k-total span{font-size:13px;color:rgba(255,255,255,.8)}
#kpsht .k-total small{display:block;font-size:12px;color:rgba(255,255,255,.55)}
#kpsht .k-total b{font-size:22px;font-weight:800;color:var(--gold)}
#kpsht .k-qris{display:flex;flex-direction:column;align-items:center;gap:10px;padding:16px;border:1px dashed var(--line2);border-radius:16px;background:#fff;text-align:center}
#kpsht .k-qris img{width:100%;max-width:280px;border-radius:10px;border:1px solid var(--line)}
#kpsht .k-qris p{font-size:13px;font-weight:600}
#kpsht .k-file{height:auto;padding:9px 10px;cursor:pointer}
#kpsht .k-file-prev{max-height:180px;max-width:100%;width:auto;border-radius:12px;border:1px solid var(--line);margin-top:8px;object-fit:contain}
#kpsht .k-hp{position:absolute;left:-9999px;width:1px;height:1px;opacity:0}
#kpsht .k-verif{display:grid;grid-template-columns:64px minmax(0,1fr) auto;gap:14px;align-items:center;padding:12px 0;border-bottom:1px solid var(--line)}
#kpsht .k-verif:last-child{border-bottom:0}
#kpsht .k-thumb{width:64px;height:64px;border-radius:12px;overflow:hidden;border:1px solid var(--line2);background:#f1f1f0;cursor:zoom-in;padding:0}
#kpsht .k-thumb img{width:100%;height:100%;object-fit:cover}
#kpsht .k-verif-body{display:flex;flex-direction:column;gap:2px;min-width:0}
#kpsht .k-verif-body b{font-weight:700}
#kpsht .k-verif-body small{font-size:12px;color:var(--ink2)}
#kpsht .k-note{color:var(--muted) !important;font-style:italic}
#kpsht .k-verif-act{display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end}
#kpsht .k-tabs{display:inline-flex;gap:4px;padding:4px;background:#f1f1f0;border-radius:12px}
#kpsht .k-tabs button{height:32px;padding:0 12px;border:0;border-radius:9px;background:transparent;font-weight:600;font-size:13px;color:var(--ink2);cursor:pointer}
#kpsht .k-tabs button.on{background:#fff;color:var(--ink);box-shadow:0 1px 3px rgba(0,0,0,.08)}
#kpsht .k-alert{display:flex;align-items:center;gap:14px;flex-wrap:wrap;background:var(--gold-soft);border-color:rgba(229,193,0,.5)}
#kpsht .k-alert .k-alert-ico{width:40px;height:40px;border-radius:12px;background:var(--gold);color:#111;display:grid;place-items:center;flex-shrink:0}
#kpsht .k-alert .k-alert-txt{flex:1;min-width:200px}
#kpsht .k-alert .k-alert-txt b{display:block}
#kpsht .k-alert .k-alert-txt small{color:var(--gold-ink)}
#kpsht .k-check{display:flex;align-items:center;gap:10px;font-weight:600;cursor:pointer}
#kpsht .k-check input{width:18px;height:18px;accent-color:#111;flex-shrink:0}
#kpsht .k-qris-set{display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap}
#kpsht .k-qris-mini{width:150px;border-radius:12px;border:1px solid var(--line)}
#kpsht .k-bukti-big{display:block;width:100%;max-height:58vh;object-fit:contain;border-radius:12px;background:#f1f1f0;border:1px solid var(--line)}
#kpsht .k-dl{display:grid;grid-template-columns:auto 1fr;gap:6px 14px;font-size:13px}
#kpsht .k-dl dt{color:var(--muted)}
#kpsht .k-dl dd{font-weight:600;min-width:0;overflow-wrap:anywhere}
#kpsht .k-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}

#kpsht :focus-visible{outline:2px solid var(--gold);outline-offset:2px}
#kpsht .k-input:focus-visible{outline:none}

/* ---------- Responsif ---------- */
@media (max-width:1100px){
  #kpsht .k-grid-4{grid-template-columns:repeat(2,minmax(0,1fr))}
  #kpsht .k-grid-2{grid-template-columns:1fr}
}
@media (max-width:860px){
  #kpsht .k-sidebar{display:none}
  #kpsht .k-topbar{height:60px;padding:0 16px}
  #kpsht .k-topbar .k-top-title{display:none}
  #kpsht .k-top-brand{display:flex}
  #kpsht .k-content{padding:16px 16px 112px}
  #kpsht .k-page-head h2{font-size:20px}
  #kpsht .k-bottomnav{display:grid;grid-auto-flow:column;grid-auto-columns:1fr;position:absolute;left:12px;right:12px;bottom:calc(12px + env(safe-area-inset-bottom));z-index:20;
    height:66px;padding:6px;border-radius:22px;background:rgba(255,255,255,.82);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);
    border:1px solid var(--line);box-shadow:0 10px 30px rgba(17,17,17,.14)}
  #kpsht .k-bottomnav button{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;border:0;background:transparent;border-radius:16px;
    font-size:10.5px;font-weight:600;color:var(--muted);cursor:pointer;min-width:0;padding:0 2px}
  #kpsht .k-bottomnav button span{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
  #kpsht .k-bottomnav button svg.lucide{width:20px;height:20px}
  #kpsht .k-bottomnav button.active{background:var(--ink);color:#fff}
  #kpsht .k-bottomnav button.active svg{color:var(--gold)}
  #kpsht .k-toasts{left:16px;right:16px;bottom:96px;align-items:center}
  #kpsht .k-modal-bg{align-items:flex-end;padding:0}
  #kpsht .k-modal{max-width:none;border-radius:22px 22px 0 0;max-height:92%}
  #kpsht .k-hide-m{display:none !important}
  #kpsht .k-table.k-resp{display:none}
  #kpsht .k-cards{display:flex}
}
@media (max-width:520px){
  #kpsht .k-grid-4{gap:10px}
  #kpsht .k-stat{padding:14px}
  #kpsht .k-stat b{font-size:16px}
  #kpsht .k-form-2{grid-template-columns:1fr}
  #kpsht .k-months{grid-template-columns:repeat(3,1fr)}
  #kpsht .k-card{padding:16px}
  #kpsht .k-table-wrap,#kpsht .k-iuran-wrap{margin:0 -16px;padding:0 16px}
  #kpsht .k-page-head .k-btn{width:100%}
  #kpsht .k-verif{grid-template-columns:56px minmax(0,1fr)}
  #kpsht .k-verif-act{grid-column:1/-1}
  #kpsht .k-verif-act .k-btn{flex:1}
  #kpsht .k-thumb{width:56px;height:56px}
  #kpsht .k-qris-mini{width:120px}
}
@media (prefers-reduced-motion:reduce){
  #kpsht *,#kpsht *::before,#kpsht *::after{animation-duration:.01ms !important;transition-duration:.01ms !important}
}
@media print{
  @page{size:A4;margin:14mm}
  html,body{overflow:visible !important;height:auto !important;background:#fff !important}
  body>*:not(#kpsht){display:none !important}
  #kpsht{position:static !important;display:block !important;overflow:visible !important;background:#fff !important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
  #kpsht .k-sidebar,#kpsht .k-topbar,#kpsht .k-bottomnav,#kpsht .k-bg,#kpsht .k-toasts,#kpsht #k-modal-root,#kpsht .k-wrap>*:not(#k-print){display:none !important}
  #kpsht .k-main,#kpsht .k-content{position:static !important;display:block !important;overflow:visible !important;padding:0 !important}
  #kpsht .k-wrap{display:block !important;max-width:none !important}
  #k-print{box-shadow:none !important;border:0 !important;background:#fff !important;padding:0 !important;backdrop-filter:none !important;-webkit-backdrop-filter:none !important;overflow:visible !important}
  #k-print::before{display:none !important}
  #k-print .k-table-wrap{overflow:visible !important;margin:0 !important;padding:0 !important}
  #k-print .k-table tr{break-inside:avoid}
}
</style>
</head>
<body>
<div id="kpsht" role="application" aria-label="Sistem Uang Kas PSHT">
  <div class="k-bg" aria-hidden="true"></div>
  <aside class="k-sidebar" id="k-sidebar" aria-label="Navigasi utama"></aside>
  <div class="k-main">
    <header class="k-topbar" id="k-topbar"></header>
    <main class="k-content" id="k-content" tabindex="-1"></main>
  </div>
  <nav class="k-bottomnav" id="k-bottomnav" aria-label="Navigasi bawah"></nav>
  <div id="k-modal-root"></div>
  <div class="k-toasts" id="k-toasts" role="status" aria-live="polite"></div>
</div>

<script type="module">
// =====================================================================
// KONFIGURASI
const API_URL = 'api.php';          // lokasi API PHP (satu folder dengan file ini)
const LOGO = 'assets/logo.jpg';
// =====================================================================

const BULAN = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const BULAN_PANJANG = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const TINGKATAN = ['Polos','Jambon','Hijau','Putih','Warga'];

// ---------------------------------------------------------------- Helper
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
const ROOT = $('#kpsht');
const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const RP = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
const rp = n => RP.format(Number(n) || 0);
const pad = n => String(n).padStart(2, '0');
const todayStr = () => { const d = new Date(); return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`; };
const NOW = new Date();
const CUR_Y = NOW.getFullYear(), CUR_M = NOW.getMonth() + 1;
const periodeStr = (y, m) => `${y}-${pad(m)}-01`;
const fmtTgl = s => { if (!s) return '-'; const [y, m, d] = String(s).slice(0, 10).split('-'); return `${+d} ${BULAN[+m - 1]} ${y}`; };
const fmtTglPanjang = s => { if (!s) return '-'; const [y, m, d] = String(s).slice(0, 10).split('-'); return `${+d} ${BULAN_PANJANG[+m - 1]} ${y}`; };
const uid = () => (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : 'id-' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10);
const icons = () => { if (window.lucide && lucide.createIcons) { try { lucide.createIcons(); } catch (e) { /* ikon opsional */ } } };
const ico = (name) => `<i data-lucide="${name}" aria-hidden="true"></i>`;

function friendlyError(e) {
  const msg = String((e && e.message) || e || '');
  if (/Failed to fetch|NetworkError|Load failed/i.test(msg)) return 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.';
  return msg || 'Terjadi kesalahan. Silakan coba lagi.';
}

// ---------------------------------------------------------------- State
const S = {
  mode: 'public',          // 'public' (anggota, tanpa login) | 'admin'
  page: 'beranda',
  session: null,           // { username } bila admin login
  needsSetup: false,       // true bila belum ada akun admin sama sekali
  loading: true,
  fatal: null,
  data: { pengaturan: null, kategori: [], anggota: [], transaksi: [], iuran: [], bayar: null, menunggu: [], pembayaran: [] },
  verifTab: 'menunggu',
  trx: { tahun: String(CUR_Y), bulan: '', jenis: '', q: '' },
  iuranTahun: CUR_Y,
  anggotaQ: '',
  lap: { tipe: 'bulan', tahun: CUR_Y, bulan: CUR_M }
};

// ---------------------------------------------------------------- Data layer: API PHP + MySQL
function createPhpAPI() {
  let csrf = '';
  async function call(action, payload) {
    const isForm = payload instanceof FormData;
    const opt = payload === undefined
      ? { method: 'GET', credentials: 'same-origin', headers: { 'Accept': 'application/json' } }
      : isForm
        ? { method: 'POST', credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-CSRF-Token': csrf }, body: payload }
        : { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-Token': csrf }, body: JSON.stringify(payload) };
    const res = await fetch(`${API_URL}?action=${encodeURIComponent(action)}`, opt);
    let j;
    try { j = await res.json(); }
    catch (_) { throw new Error(res.status === 404 ? 'File api.php tidak ditemukan di server.' : `Server mengirim respons tidak valid (HTTP ${res.status}). Periksa error PHP di server.`); }
    if (j && j.csrf) csrf = j.csrf;
    if (!res.ok || !j.ok) {
      if (res.status === 401 && action !== 'login') window.dispatchEvent(new Event('kas:expired'));
      const err = new Error((j && j.error) || 'Terjadi kesalahan.'); err.status = res.status; throw err;
    }
    return j;
  }
  const sid = v => (v === null || v === undefined || v === '') ? null : String(v);
  function norm(d) {
    if (d.pengaturan) d.pengaturan.nominal_iuran_default = Number(d.pengaturan.nominal_iuran_default) || 0;
    d.kategori = (d.kategori || []).map(k => ({ ...k, id: sid(k.id), sistem: Number(k.sistem) === 1 }));
    d.anggota = (d.anggota || []).map(a => ({ ...a, id: sid(a.id) }));
    d.transaksi = (d.transaksi || []).map(t => ({ ...t, id: sid(t.id), kategori_id: sid(t.kategori_id), anggota_id: sid(t.anggota_id), nominal: Number(t.nominal) }));
    d.iuran = (d.iuran || []).map(i => ({ ...i, id: sid(i.id), anggota_id: sid(i.anggota_id), transaksi_id: sid(i.transaksi_id), nominal: Number(i.nominal) }));
    const daftarBulan = v => String(v || '').split(',').filter(Boolean);
    d.bayar = d.bayar || null;
    d.menunggu = (d.menunggu || []).map(w => ({ anggota_id: sid(w.anggota_id), periode: daftarBulan(w.periode) }));
    d.pembayaran = (d.pembayaran || []).map(p => ({ ...p, id: sid(p.id), anggota_id: sid(p.anggota_id), periode: daftarBulan(p.periode), total: Number(p.total), nominal_per_bulan: Number(p.nominal_per_bulan) }));
    return d;
  }
  return {
    getSession: () => call('session'),
    async setup(nama, username, password) { const j = await call('setup', { nama, username, password }); return { username: j.username }; },
    async signIn(username, password) { const j = await call('login', { username, password }); return { username: j.username }; },
    async signOut() { await call('logout', {}); },
    async loadAll() { const j = await call('data'); return { admin: !!j.admin, data: norm(j.data) }; },
    save: (table, row) => call('save', { table, row }),
    remove: (table, id) => call('delete', { table, id }),
    savePengaturan: row => call('pengaturan', row),
    bayarIuran: obj => call('bayar_iuran', obj),
    gantiPassword: (lama, baru) => call('ganti_password', { lama, baru }),
    konfirmasi: form => call('konfirmasi', form),
    verifikasi: (id, keputusan, alasan) => call('verifikasi', { id, keputusan, alasan }),
    simpanBayar: form => call('pengaturan_bayar', form)
  };
}

let API = null;

// ---------------------------------------------------------------- Turunan data
const P = () => S.data.pengaturan || { nama_organisasi: 'Persaudaraan Setia Hati Terate', cabang: '', ranting: '', rayon: '', nominal_iuran_default: 0, nama_bendahara: '' };
const isAdmin = () => S.mode === 'admin';
const katById = id => S.data.kategori.find(k => k.id === id);
const angById = id => S.data.anggota.find(a => a.id === id);
function totals(list) { let masuk = 0, keluar = 0; for (const t of list) { if (t.jenis === 'pemasukan') masuk += +t.nominal; else keluar += +t.nominal; } return { masuk, keluar, saldo: masuk - keluar }; }
const inMonth = (t, y, m) => t.tanggal && t.tanggal.slice(0, 7) === `${y}-${pad(m)}`;
const iuranMap = () => { const m = new Map(); for (const i of S.data.iuran) m.set(i.anggota_id + '|' + String(i.periode).slice(0, 10), i); return m; };
const trxIuranSet = () => new Set(S.data.iuran.map(i => i.transaksi_id).filter(Boolean));
const anggotaAktif = () => S.data.anggota.filter(a => a.status === 'aktif');
const joinPeriode = a => a && a.tanggal_gabung ? String(a.tanggal_gabung).slice(0, 7) + '-01' : '';
function belumIuran(y = CUR_Y, m = CUR_M) { const map = iuranMap(), p = periodeStr(y, m); return anggotaAktif().filter(a => !map.has(a.id + '|' + p) && !(joinPeriode(a) > p)); }
function yearsAvailable() { const ys = new Set([CUR_Y]); S.data.transaksi.forEach(t => t.tanggal && ys.add(+t.tanggal.slice(0, 4))); S.data.iuran.forEach(i => i.periode && ys.add(+String(i.periode).slice(0, 4))); return [...ys].sort((a, b) => b - a); }
const wilayah = () => { const p = P(); return [p.rayon && 'Rayon ' + p.rayon, p.ranting && 'Ranting ' + p.ranting].filter(Boolean).join(' · '); };
const cabangTxt = () => P().cabang ? 'Cabang ' + P().cabang : '';

// ---------------------------------------------------------------- Navigasi
const NAV_PUBLIC = [
  { id: 'beranda', label: 'Beranda', icon: 'house', title: 'Beranda' },
  { id: 'transaksi', label: 'Riwayat Kas', icon: 'receipt-text', title: 'Riwayat Kas' },
  { id: 'iuran', label: 'Iuran', icon: 'calendar-check', title: 'Status Iuran Anggota' }
];
const NAV_ADMIN = [
  { id: 'beranda', label: 'Dashboard', icon: 'layout-dashboard', title: 'Dashboard' },
  { id: 'transaksi', label: 'Transaksi', icon: 'arrow-left-right', title: 'Transaksi Kas' },
  { id: 'iuran', label: 'Iuran', icon: 'calendar-check', title: 'Iuran Anggota' },
  { id: 'anggota', label: 'Anggota', icon: 'users', title: 'Data Anggota' },
  { id: 'laporan', label: 'Laporan', icon: 'file-text', title: 'Laporan Kas' },
  { id: 'pengaturan', label: 'Pengaturan', icon: 'settings', title: 'Pengaturan' }
];
const navItems = () => isAdmin() ? NAV_ADMIN : NAV_PUBLIC;

function go(page) {
  if (page !== 'login' && !navItems().some(n => n.id === page)) page = 'beranda';
  S.page = page;
  render();
  const c = $('#k-content'); if (c) { c.scrollTop = 0; c.focus({ preventScroll: true }); }
}

// ---------------------------------------------------------------- Render kerangka
function renderSidebar() {
  const items = navItems();
  $('#k-sidebar').innerHTML = `
    <div class="k-side-brand">
      <img src="${LOGO}" alt="Logo PSHT">
      <div><div class="k-blackletter">Setia Hati Terate</div><small>${esc(wilayah())}${cabangTxt() ? '<br>' + esc(cabangTxt()) : ''}</small></div>
    </div>
    <nav class="k-nav">
      <div class="k-nav-label">${isAdmin() ? 'Panel Admin' : 'Kas Rayon'}</div>
      ${items.map(n => { const c = navCount(n.id); return `<button type="button" data-nav="${n.id}" class="${S.page === n.id ? 'active' : ''}" ${S.page === n.id ? 'aria-current="page"' : ''}>${ico(n.icon)}<span>${n.label}</span>${c ? `<span class="k-nav-badge" aria-label="${c} menunggu verifikasi">${c}</span>` : ''}</button>`; }).join('')}
    </nav>
    <div class="k-side-foot">
      ${isAdmin()
        ? `<div class="k-side-user"><b>Admin / Bendahara</b>${esc(S.session ? S.session.username : '')}</div>
           <button type="button" class="k-btn-side" data-act="logout">${ico('log-out')} Keluar</button>`
        : `<button type="button" class="k-btn-side" data-nav="login">${ico('shield-check')} Masuk Admin</button>`}
    </div>`;
}

function renderTopbar() {
  const cur = [...navItems(), { id: 'login', title: 'Masuk Admin' }].find(n => n.id === S.page) || { title: '' };
  $('#k-topbar').innerHTML = `
    <div class="k-top-title"><h1>${esc(cur.title)}</h1><div class="k-sub">${fmtTglPanjang(todayStr())} · ${esc(wilayah())}</div></div>
    <div class="k-top-brand"><img src="${LOGO}" alt="Logo PSHT"><div style="min-width:0"><div class="k-blackletter">Setia Hati Terate</div><small>${esc(wilayah())}</small></div></div>
    <div class="k-top-actions">
      <button type="button" class="k-icon-btn" data-act="refresh" title="Muat ulang data" aria-label="Muat ulang data">${ico('refresh-cw')}</button>
      ${isAdmin()
        ? `<button type="button" class="k-icon-btn" data-act="logout" title="Keluar" aria-label="Keluar">${ico('log-out')}</button>`
        : (S.page === 'login' ? '' : `<button type="button" class="k-btn k-btn-ghost k-btn-sm" data-nav="login" aria-label="Masuk Admin">${ico('shield-check')}<span class="k-hide-m">Masuk Admin</span></button>`)}
    </div>`;
}

const navCount = id => (id === 'iuran' && isAdmin()) ? pembayaranMenunggu().length : 0;
function renderBottomnav() {
  const items = navItems().slice();
  $('#k-bottomnav').innerHTML = items.map(n => { const c = navCount(n.id); return `<button type="button" data-nav="${n.id}" class="${S.page === n.id ? 'active' : ''}" ${S.page === n.id ? 'aria-current="page"' : ''}>${ico(n.icon)}<span>${n.label}</span>${c ? `<span class="k-bn-badge" aria-label="${c} menunggu verifikasi">${c}</span>` : ''}</button>`; }).join('');
}

function render() {
  renderSidebar(); renderTopbar(); renderBottomnav();
  const c = $('#k-content');
  if (S.fatal) c.innerHTML = viewFatal();
  else if (S.page === 'login') c.innerHTML = viewLogin();
  else if (S.loading) c.innerHTML = viewSkeleton();
  else {
    const V = { beranda: viewBeranda, transaksi: viewTransaksi, iuran: viewIuran, anggota: viewAnggota, laporan: viewLaporan, pengaturan: viewPengaturan }[S.page] || viewBeranda;
    c.innerHTML = `<div class="k-wrap">${V()}</div>`;
  }
  icons();
  // tabel iuran: geser otomatis agar bulan berjalan terlihat (terutama di HP)
  const wrap = $('.k-iuran-wrap'), cur = wrap && $('th.cur', wrap), first = wrap && $('th', wrap);
  if (cur && first) wrap.scrollLeft = Math.max(0, cur.offsetLeft - first.offsetWidth - 3 * cur.offsetWidth);
}

// ---------------------------------------------------------------- Views umum
function viewSkeleton() {
  return `<div class="k-wrap" aria-busy="true" aria-label="Memuat data">
    <div class="k-skel" style="height:150px;border-radius:16px"></div>
    <div class="k-grid k-grid-4">${'<div class="k-skel" style="height:110px;border-radius:16px"></div>'.repeat(4)}</div>
    <div class="k-skel" style="height:260px;border-radius:16px"></div></div>`;
}
function viewFatal() {
  return `<div class="k-card k-accent k-fatal"><div class="k-empty"><div class="k-empty-ico">${ico('plug-zap')}</div><b>${esc(S.fatal.title)}</b><p>${S.fatal.html}</p>
    <button type="button" class="k-btn k-btn-primary" data-act="refresh" style="margin-top:8px">${ico('refresh-cw')} Coba Lagi</button></div></div>`;
}
const empty = (icon, title, text, action = '') => `<div class="k-empty"><div class="k-empty-ico">${ico(icon)}</div><b>${title}</b><p>${text}</p>${action}</div>`;

function viewLogin() {
  const setup = S.needsSetup;
  return `<div class="k-login-wrap"><div class="k-card k-accent k-login">
    <img class="k-login-logo" src="${LOGO}" alt="Logo PSHT">
    <h2>${setup ? 'Buat Akun Admin' : 'Masuk Admin'}</h2>
    <p class="k-login-sub">${setup ? 'Belum ada akun admin. Buat akun bendahara pertama — langkah ini hanya muncul sekali.' : `Khusus bendahara / pengurus ${esc(P().rayon ? 'Rayon ' + P().rayon : '')}. Anggota tidak perlu masuk.`}</p>
    <form class="k-form" id="${setup ? 'f-setup' : 'f-login'}" novalidate>
      ${setup ? `<div class="k-field"><label class="k-label" for="l-nama">Nama bendahara</label><input class="k-input" id="l-nama" name="nama" maxlength="100" autocomplete="name"></div>` : ''}
      <div class="k-field"><label class="k-label" for="l-user">Username</label>
        <input class="k-input" id="l-user" name="username" maxlength="50" autocomplete="username" autocapitalize="none" spellcheck="false" required ${setup ? 'placeholder="cth. bendahara"' : ''}></div>
      <div class="k-field"><label class="k-label" for="l-pass">Kata sandi</label>
        <div class="k-pw"><input class="k-input" id="l-pass" name="password" type="password" autocomplete="${setup ? 'new-password' : 'current-password'}" required ${setup ? 'placeholder="minimal 8 karakter"' : ''}>
        <button type="button" data-act="toggle-pw" aria-label="Tampilkan kata sandi">${ico('eye')}</button></div></div>
      ${setup ? `<div class="k-field"><label class="k-label" for="l-pass2">Ulangi kata sandi</label><input class="k-input" id="l-pass2" name="password2" type="password" autocomplete="new-password" required></div>` : ''}
      <div class="k-err" id="l-err" role="alert"></div>
      <button class="k-btn k-btn-primary" type="submit" style="width:100%;height:44px">${ico(setup ? 'user-plus' : 'log-in')} ${setup ? 'Buat Akun &amp; Masuk' : 'Masuk'}</button>
    </form>
    <div style="text-align:center;margin-top:16px"><button type="button" class="k-link" data-nav="beranda">${ico('arrow-left')} Kembali ke halaman anggota</button></div>
  </div></div>`;
}

// ---------------------------------------------------------------- Beranda / Dashboard
function chartSVG() {
  const months = [];
  for (let i = 5; i >= 0; i--) { const d = new Date(CUR_Y, CUR_M - 1 - i, 1); months.push({ y: d.getFullYear(), m: d.getMonth() + 1 }); }
  const data = months.map(({ y, m }) => ({ y, m, ...totals(S.data.transaksi.filter(t => inMonth(t, y, m))) }));
  const max = Math.max(1, ...data.map(d => Math.max(d.masuk, d.keluar)));
  const W = 600, H = 220, padL = 8, padB = 28, padT = 12, ch = H - padB - padT, gw = (W - padL * 2) / 6, bw = Math.min(26, gw / 3.2);
  let bars = '';
  data.forEach((d, i) => {
    const x0 = padL + gw * i + gw / 2;
    const hi = Math.round(d.masuk / max * ch), ho = Math.round(d.keluar / max * ch);
    bars += `<g><title>${BULAN_PANJANG[d.m - 1]} ${d.y}: masuk ${rp(d.masuk)}, keluar ${rp(d.keluar)}</title>
      <rect x="${x0 - bw - 2}" y="${padT + ch - hi}" width="${bw}" height="${Math.max(hi, 2)}" rx="6" fill="#2E8B3A" opacity="${hi ? 1 : .25}"/>
      <rect x="${x0 + 2}" y="${padT + ch - ho}" width="${bw}" height="${Math.max(ho, 2)}" rx="6" fill="#D7141A" opacity="${ho ? 1 : .25}"/>
      <text x="${x0}" y="${H - 8}" text-anchor="middle" font-size="12" font-weight="${d.y === CUR_Y && d.m === CUR_M ? 700 : 500}" fill="${d.y === CUR_Y && d.m === CUR_M ? '#111' : '#8A8A8A'}">${BULAN[d.m - 1]}</text></g>`;
  });
  const grid = [0, .5, 1].map(f => `<line x1="0" x2="${W}" y1="${padT + ch * (1 - f)}" y2="${padT + ch * (1 - f)}" stroke="rgba(17,17,17,.07)" stroke-dasharray="${f ? '4 4' : '0'}"/>`).join('');
  const desc = data.map(d => `${BULAN[d.m - 1]}: masuk ${rp(d.masuk)}, keluar ${rp(d.keluar)}`).join('; ');
  return `<svg viewBox="0 0 ${W} ${H}" role="img" aria-label="Grafik kas 6 bulan terakhir. ${esc(desc)}">${grid}${bars}</svg>`;
}

function trxListItem(t, withActions) {
  const k = katById(t.kategori_id), a = angById(t.anggota_id), inn = t.jenis === 'pemasukan';
  return `<div class="k-li"><div class="k-li-ico ${inn ? 'in' : 'out'}">${ico(inn ? 'arrow-down-left' : 'arrow-up-right')}</div>
    <div class="k-li-body"><b>${esc(t.keterangan || (k ? k.nama : '-'))}</b><small>${fmtTgl(t.tanggal)} · ${esc(k ? k.nama : 'Tanpa kategori')}${a && !(t.keterangan || '').includes(a.nama) ? ' · ' + esc(a.nama) : ''}</small></div>
    <div class="k-li-amt"><div class="num ${inn ? 'amt-in' : 'amt-out'}">${inn ? '+' : '−'}${rp(t.nominal)}</div>${withActions ? trxActions(t) : ''}</div></div>`;
}

function viewBeranda() {
  const all = totals(S.data.transaksi);
  const bln = totals(S.data.transaksi.filter(t => inMonth(t, CUR_Y, CUR_M)));
  const aktif = anggotaAktif().length;
  const belum = belumIuran();
  const lunas = aktif - belum.length;
  const recent = S.data.transaksi.slice(0, 6);
  const head = isAdmin()
    ? `<div class="k-page-head"><div><h2>Halo, Bendahara</h2><p>Ringkasan kas ${esc(wilayah())}.</p></div>
        <div style="display:flex;gap:8px;flex-wrap:wrap"><button type="button" class="k-btn k-btn-ghost" data-act="iuran-new">${ico('calendar-plus')} Catat Iuran</button>
        <button type="button" class="k-btn k-btn-primary" data-act="trx-new">${ico('plus')} Tambah Transaksi</button></div></div>`
    : `<div class="k-page-head"><div><h2>Kas ${esc(P().rayon ? 'Rayon ' + P().rayon : 'Organisasi')}</h2><p>Laporan keuangan terbuka untuk seluruh warga ${esc(P().nama_organisasi || '')}.</p></div>
        ${bayarAktif() ? `<button type="button" class="k-btn k-btn-primary" data-act="bayar-open">${ico('qr-code')} Bayar Iuran</button>` : ''}</div>`;
  const nWait = isAdmin() ? pembayaranMenunggu().length : 0;
  const alertVerif = nWait ? `<div class="k-card k-alert"><div class="k-alert-ico">${ico('bell-ring')}</div>
      <div class="k-alert-txt"><b>${nWait} konfirmasi pembayaran QRIS menunggu verifikasi</b><small>Cocokkan dengan uang yang masuk, lalu terima atau tolak.</small></div>
      <button type="button" class="k-btn k-btn-primary k-btn-sm" data-nav="iuran">${ico('arrow-right')} Periksa</button></div>` : '';
  return `${head}${alertVerif}
  <div class="k-card k-saldo">
    <div class="k-saldo-label">${ico('wallet')} Saldo Kas Saat Ini</div>
    <div class="k-saldo-val num">${rp(all.saldo)}</div>
    <div class="k-saldo-sub">Per ${fmtTglPanjang(todayStr())}${P().nama_bendahara ? ' · Bendahara: ' + esc(P().nama_bendahara) : ''}</div>
    <div class="k-saldo-row"><div>Total pemasukan<b class="num">${rp(all.masuk)}</b></div><div>Total pengeluaran<b class="num">${rp(all.keluar)}</b></div></div>
  </div>
  <div class="k-grid k-grid-4">
    <div class="k-card k-stat"><div class="k-stat-ico in">${ico('arrow-down-left')}</div><span>Pemasukan ${BULAN_PANJANG[CUR_M - 1]}</span><b class="num">${rp(bln.masuk)}</b></div>
    <div class="k-card k-stat"><div class="k-stat-ico out">${ico('arrow-up-right')}</div><span>Pengeluaran ${BULAN_PANJANG[CUR_M - 1]}</span><b class="num">${rp(bln.keluar)}</b></div>
    <div class="k-card k-stat"><div class="k-stat-ico">${ico('users')}</div><span>Anggota aktif</span><b class="num">${aktif}</b><small>orang</small></div>
    <div class="k-card k-stat"><div class="k-stat-ico gold">${ico('calendar-check')}</div><span>Iuran ${BULAN_PANJANG[CUR_M - 1]}</span><b class="num">${lunas}/${aktif}</b><small>sudah lunas</small></div>
  </div>
  <div class="k-grid k-grid-2">
    <div class="k-card k-chart">
      <div class="k-card-head"><div><h2>Arus Kas 6 Bulan</h2><p>Pemasukan dan pengeluaran per bulan</p></div>
        <div class="k-chart-legend"><span><i style="background:#2E8B3A"></i>Masuk</span><span><i style="background:#D7141A"></i>Keluar</span></div></div>
      ${chartSVG()}
    </div>
    <div class="k-card">
      <div class="k-card-head"><div><h2>Belum Iuran ${BULAN_PANJANG[CUR_M - 1]}</h2><p>${belum.length ? belum.length + ' anggota aktif belum tercatat' : 'Semua anggota aktif sudah lunas'}</p></div>
        <button type="button" class="k-link" data-nav="iuran">Lihat semua ${ico('arrow-right')}</button></div>
      ${!aktif ? empty('users', 'Belum ada anggota', isAdmin() ? 'Tambahkan data anggota agar status iuran bisa dipantau.' : 'Data anggota belum diisi oleh bendahara.', isAdmin() ? `<button type="button" class="k-btn k-btn-primary k-btn-sm" data-nav="anggota">${ico('user-plus')} Tambah Anggota</button>` : '')
        : belum.length ? `<div class="k-chips">${belum.slice(0, 14).map(a => isAdmin()
            ? `<button type="button" class="k-chip" data-act="iuran-new" data-anggota="${a.id}" data-periode="${periodeStr(CUR_Y, CUR_M)}" title="Catat iuran ${esc(a.nama)}">${ico('circle-dashed')}${esc(a.nama)}</button>`
            : waitSet().has(a.id + '|' + periodeStr(CUR_Y, CUR_M))
              ? `<span class="k-chip" title="Menunggu verifikasi bendahara">${ico('clock')}${esc(a.nama)}</span>`
              : bayarAktif()
                ? `<button type="button" class="k-chip" data-act="bayar-open" data-anggota="${a.id}" data-periode="${periodeStr(CUR_Y, CUR_M)}" title="Bayar iuran ${esc(a.nama)}">${ico('circle-dashed')}${esc(a.nama)}</button>`
                : `<span class="k-chip">${ico('circle-dashed')}${esc(a.nama)}</span>`).join('')}${belum.length > 14 ? `<span class="k-chip">+${belum.length - 14} lainnya</span>` : ''}</div>`
        : empty('party-popper', 'Lunas semua!', 'Terima kasih atas kedisiplinannya. Salam persaudaraan.')}
    </div>
  </div>
  <div class="k-card">
    <div class="k-card-head"><div><h2>Transaksi Terbaru</h2><p>6 catatan kas terakhir</p></div><button type="button" class="k-link" data-nav="transaksi">Lihat semua ${ico('arrow-right')}</button></div>
    ${recent.length ? `<div>${recent.map(t => trxListItem(t, false)).join('')}</div>`
      : empty('receipt-text', 'Belum ada transaksi', isAdmin() ? 'Catat pemasukan atau pengeluaran pertama.' : 'Bendahara belum mencatat transaksi.', isAdmin() ? `<button type="button" class="k-btn k-btn-primary k-btn-sm" data-act="trx-new">${ico('plus')} Tambah Transaksi</button>` : '')}
  </div>`;
}

// ---------------------------------------------------------------- Transaksi / Riwayat Kas
function filteredTrx() {
  const f = S.trx, q = f.q.trim().toLowerCase();
  return S.data.transaksi.filter(t => {
    if (f.tahun && t.tanggal.slice(0, 4) !== f.tahun) return false;
    if (f.tahun && f.bulan && t.tanggal.slice(5, 7) !== pad(f.bulan)) return false;
    if (f.jenis && t.jenis !== f.jenis) return false;
    if (q) {
      const k = katById(t.kategori_id), a = angById(t.anggota_id);
      const hay = [t.keterangan, k && k.nama, a && a.nama, a && a.nia].join(' ').toLowerCase();
      if (!hay.includes(q)) return false;
    }
    return true;
  });
}
function trxActions(t) {
  if (!isAdmin()) return '';
  const linked = trxIuranSet().has(t.id);
  return `<div class="k-actions">
    <button type="button" class="k-icon-btn" data-act="trx-edit" data-id="${t.id}" ${linked ? 'disabled title="Transaksi iuran dikelola dari menu Iuran"' : 'title="Ubah"'} aria-label="Ubah transaksi">${ico('pencil')}</button>
    <button type="button" class="k-icon-btn danger" data-act="trx-del" data-id="${t.id}" title="Hapus" aria-label="Hapus transaksi">${ico('trash-2')}</button></div>`;
}
function trxListHTML() {
  const list = filteredTrx(); const tt = totals(list); const linked = trxIuranSet();
  const sum = `<div class="k-sum"><div><span>Pemasukan</span><b class="num amt-in">${rp(tt.masuk)}</b></div><div><span>Pengeluaran</span><b class="num amt-out">${rp(tt.keluar)}</b></div><div><span>Selisih</span><b class="num">${rp(tt.saldo)}</b></div><div><span>Jumlah catatan</span><b class="num">${list.length}</b></div></div>`;
  if (!list.length) {
    const none = !S.data.transaksi.length;
    return sum + `<div class="k-card" style="margin-top:16px">${empty(none ? 'receipt-text' : 'search-x', none ? 'Belum ada data' : 'Tidak ada yang cocok', none ? (isAdmin() ? 'Catat transaksi pertama untuk mulai mengisi buku kas.' : 'Bendahara belum mencatat transaksi.') : 'Coba ubah filter tahun, bulan, jenis, atau kata kunci.',
      none && isAdmin() ? `<button type="button" class="k-btn k-btn-primary k-btn-sm" data-act="trx-new">${ico('plus')} Tambah Transaksi</button>` : (!none ? `<button type="button" class="k-btn k-btn-ghost k-btn-sm" data-act="trx-reset">${ico('x')} Hapus Filter</button>` : ''))}</div>`;
  }
  return sum + `<div class="k-card" style="margin-top:16px">
    <div class="k-table-wrap"><table class="k-table k-resp"><thead><tr><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th>Jenis</th><th class="r">Nominal</th>${isAdmin() ? '<th class="r">Aksi</th>' : ''}</tr></thead><tbody>
    ${list.map(t => { const k = katById(t.kategori_id), a = angById(t.anggota_id), inn = t.jenis === 'pemasukan';
      return `<tr><td class="num" style="white-space:nowrap">${fmtTgl(t.tanggal)}</td>
        <td><div class="k-main-txt">${esc(t.keterangan || '-')}</div>${a ? `<div class="k-sub-txt">${esc(a.nama)}${a.nia ? ' · ' + esc(a.nia) : ''}</div>` : ''}</td>
        <td>${esc(k ? k.nama : '-')}${linked.has(t.id) ? ' <span class="k-badge gold">Iuran</span>' : ''}</td>
        <td><span class="k-badge ${inn ? 'in' : 'out'}">${ico(inn ? 'arrow-down-left' : 'arrow-up-right')}${inn ? 'Masuk' : 'Keluar'}</span></td>
        <td class="r num ${inn ? 'amt-in' : 'amt-out'}" style="white-space:nowrap">${inn ? '+' : '−'}${rp(t.nominal)}</td>
        ${isAdmin() ? `<td class="r">${trxActions(t)}</td>` : ''}</tr>`; }).join('')}
    </tbody></table></div>
    <div class="k-cards">${list.map(t => trxListItem(t, true)).join('')}</div></div>`;
}
function viewTransaksi() {
  const f = S.trx; const years = yearsAvailable();
  return `<div class="k-page-head"><div><h2>${isAdmin() ? 'Transaksi Kas' : 'Riwayat Kas'}</h2><p>${isAdmin() ? 'Catat dan kelola pemasukan serta pengeluaran.' : 'Seluruh pemasukan dan pengeluaran kas, terbuka untuk anggota.'}</p></div>
    ${isAdmin() ? `<button type="button" class="k-btn k-btn-primary" data-act="trx-new">${ico('plus')} Tambah Transaksi</button>` : ''}</div>
  <div class="k-card"><div class="k-toolbar">
    <div class="k-field"><label class="k-label" for="ft-tahun">Tahun</label><select class="k-input" id="ft-tahun" data-filter="tahun"><option value="">Semua tahun</option>${years.map(y => `<option value="${y}" ${f.tahun === String(y) ? 'selected' : ''}>${y}</option>`).join('')}</select></div>
    <div class="k-field"><label class="k-label" for="ft-bulan">Bulan</label><select class="k-input" id="ft-bulan" data-filter="bulan" ${f.tahun ? '' : 'disabled'}><option value="">Semua bulan</option>${BULAN_PANJANG.map((b, i) => `<option value="${i + 1}" ${String(f.bulan) === String(i + 1) ? 'selected' : ''}>${b}</option>`).join('')}</select></div>
    <div class="k-field"><label class="k-label" for="ft-jenis">Jenis</label><select class="k-input" id="ft-jenis" data-filter="jenis"><option value="">Semua jenis</option><option value="pemasukan" ${f.jenis === 'pemasukan' ? 'selected' : ''}>Pemasukan</option><option value="pengeluaran" ${f.jenis === 'pengeluaran' ? 'selected' : ''}>Pengeluaran</option></select></div>
    <div class="k-field k-search"><label class="k-label" for="ft-q">Cari</label><div style="position:relative">${ico('search')}<input class="k-input" id="ft-q" data-filter="q" type="search" placeholder="Keterangan, kategori, nama…" value="${esc(f.q)}"></div></div>
  </div></div>
  <div id="k-trx-list">${trxListHTML()}</div>`;
}

function kategoriOptions(jenis, selected) {
  const list = S.data.kategori.filter(k => k.jenis === jenis && (!k.sistem || k.id === selected));
  return list.map(k => `<option value="${k.id}" ${k.id === selected ? 'selected' : ''}>${esc(k.nama)}</option>`).join('');
}
function openTrxForm(t) {
  const edit = !!t; let jenis = t ? t.jenis : 'pemasukan';
  const body = `
    <div class="k-field"><span class="k-label">Jenis transaksi</span>
      <div class="k-seg" role="radiogroup" aria-label="Jenis transaksi">
        <button type="button" role="radio" data-jenis="pemasukan">${ico('arrow-down-left')} Pemasukan</button>
        <button type="button" role="radio" data-jenis="pengeluaran">${ico('arrow-up-right')} Pengeluaran</button></div></div>
    <div class="k-form-2">
      <div class="k-field"><label class="k-label" for="t-tgl">Tanggal</label><input class="k-input" id="t-tgl" name="tanggal" type="date" required value="${t ? t.tanggal : todayStr()}"></div>
      <div class="k-field"><label class="k-label" for="t-nom">Nominal (Rp)</label><input class="k-input num" id="t-nom" name="nominal" type="number" inputmode="numeric" min="1" step="1" required placeholder="cth. 50000" value="${t ? t.nominal : ''}"></div>
    </div>
    <div class="k-field"><label class="k-label" for="t-kat">Kategori</label><select class="k-input" id="t-kat" name="kategori_id" required></select>
      <span class="k-hint" id="t-kat-hint"></span></div>
    <div class="k-field"><label class="k-label" for="t-ket">Keterangan</label><input class="k-input" id="t-ket" name="keterangan" maxlength="200" required placeholder="cth. Beli air mineral latihan Minggu" value="${esc(t ? t.keterangan : '')}"></div>
    <div class="k-field"><label class="k-label" for="t-ang">Terkait anggota <span style="font-weight:400;color:var(--muted)">(opsional)</span></label>
      <select class="k-input" id="t-ang" name="anggota_id"><option value="">— Tidak ada —</option>${S.data.anggota.map(a => `<option value="${a.id}" ${t && t.anggota_id === a.id ? 'selected' : ''}>${esc(a.nama)}${a.nia ? ' (' + esc(a.nia) + ')' : ''}</option>`).join('')}</select></div>
    <div class="k-err" data-form-err role="alert"></div>`;
  openModal({
    title: edit ? 'Ubah Transaksi' : 'Tambah Transaksi', body, submitLabel: edit ? 'Simpan Perubahan' : 'Simpan Transaksi',
    onOpen(m) {
      const seg = $$('[data-jenis]', m), sel = $('#t-kat', m), hint = $('#t-kat-hint', m);
      const sync = () => {
        seg.forEach(b => { const on = b.dataset.jenis === jenis; b.className = on ? (jenis === 'pemasukan' ? 'on-in' : 'on-out') : ''; b.setAttribute('aria-checked', on); });
        const prev = sel.value || (t ? t.kategori_id : '');
        sel.innerHTML = kategoriOptions(jenis, prev);
        hint.textContent = sel.options.length ? '' : 'Belum ada kategori untuk jenis ini. Tambahkan di menu Pengaturan.';
      };
      seg.forEach(b => b.addEventListener('click', () => { jenis = b.dataset.jenis; sel.value = ''; sync(); }));
      sync();
    },
    async onSubmit(fd, m) {
      const nominal = Math.round(Number(fd.get('nominal')));
      if (!fd.get('tanggal')) return 'Tanggal wajib diisi.';
      if (!nominal || nominal < 1) return 'Nominal harus lebih dari 0.';
      if (!fd.get('kategori_id')) return 'Pilih kategori terlebih dahulu.';
      if (!String(fd.get('keterangan')).trim()) return 'Keterangan wajib diisi.';
      await API.save('transaksi', { ...(edit ? { id: t.id } : {}), jenis, tanggal: fd.get('tanggal'), nominal, kategori_id: fd.get('kategori_id'), keterangan: String(fd.get('keterangan')).trim(), anggota_id: fd.get('anggota_id') || null });
      toast(edit ? 'Transaksi diperbarui.' : 'Transaksi tersimpan.');
      await reload();
    }
  });
}

// ---------------------------------------------------------------- Iuran
function viewIuran() {
  const y = S.iuranTahun; const map = iuranMap();
  const rows = S.data.anggota.filter(a => a.status === 'aktif' || S.data.iuran.some(i => i.anggota_id === a.id && String(i.periode).startsWith(String(y))));
  const totY = S.data.iuran.filter(i => String(i.periode).startsWith(String(y))).reduce((s, i) => s + +i.nominal, 0);
  const curLunas = y === CUR_Y ? anggotaAktif().length - belumIuran().length : null;
  const wset = waitSet(), bisaBayar = bayarAktif();
  const cell = (a, m) => {
    const per = periodeStr(y, m), key = a.id + '|' + per, it = map.get(key);
    const wait = !it && wset.has(key);
    const before = joinPeriode(a) > per;
    const due = !before && (y < CUR_Y || (y === CUR_Y && m <= CUR_M));
    const label = `${esc(a.nama)} — ${BULAN_PANJANG[m - 1]} ${y}: ${it ? 'lunas ' + rp(it.nominal) + ' (' + fmtTgl(it.tanggal_bayar) + ')' : wait ? 'menunggu verifikasi bendahara' : (before ? 'belum bergabung' : due ? 'belum bayar' : 'belum jatuh tempo')}`;
    const cls = it ? 'paid' : wait ? 'wait' : (due ? 'due' : '');
    const inner = it ? ico('check') : wait ? ico('clock') : (due ? ico('minus') : '');
    if (isAdmin()) {
      if (wait) { const pb = pembayaranMenunggu().find(p => p.anggota_id === a.id && p.periode.includes(per));
        return `<td><button type="button" class="k-cell wait" data-act="verif-lihat" data-id="${pb ? pb.id : ''}" title="${label}" aria-label="${label}">${inner}</button></td>`; }
      return `<td><button type="button" class="k-cell ${cls}" data-act="${it ? 'iuran-cancel' : 'iuran-new'}" data-anggota="${a.id}" data-periode="${per}" ${it ? `data-id="${it.id}"` : ''} title="${label}" aria-label="${label}">${inner}</button></td>`;
    }
    if (bisaBayar && !it && !wait && !before && a.status === 'aktif') return `<td><button type="button" class="k-cell ${cls}" data-act="bayar-open" data-anggota="${a.id}" data-periode="${per}" title="${label} — klik untuk bayar" aria-label="${label}, bayar sekarang">${inner}</button></td>`;
    return `<td><span class="k-cell ${cls}" title="${label}" role="img" aria-label="${label}">${inner}</span></td>`;
  };
  return `<div class="k-page-head"><div><h2>${isAdmin() ? 'Iuran Anggota' : 'Status Iuran Anggota'}</h2><p>${isAdmin() ? 'Klik kotak bulan untuk mencatat atau membatalkan pembayaran.' : bayarAktif() ? 'Klik kotak bulan yang belum lunas, atau tombol Bayar Iuran, untuk membayar lewat QRIS.' : 'Daftar pembayaran iuran bulanan, terbuka untuk semua anggota.'}</p></div>
    ${isAdmin() ? `<button type="button" class="k-btn k-btn-primary" data-act="iuran-new">${ico('calendar-plus')} Catat Iuran</button>` : bayarAktif() ? `<button type="button" class="k-btn k-btn-primary" data-act="bayar-open">${ico('qr-code')} Bayar Iuran</button>` : ''}</div>
  ${isAdmin() ? verifCardHTML() : ''}
  <div class="k-grid k-grid-4">
    <div class="k-card k-stat"><div class="k-stat-ico gold">${ico('coins')}</div><span>Iuran masuk ${y}</span><b class="num">${rp(totY)}</b></div>
    <div class="k-card k-stat"><div class="k-stat-ico">${ico('badge-dollar-sign')}</div><span>Nominal per bulan</span><b class="num">${rp(P().nominal_iuran_default)}</b></div>
    <div class="k-card k-stat"><div class="k-stat-ico in">${ico('circle-check')}</div><span>Lunas ${BULAN_PANJANG[CUR_M - 1]}</span><b class="num">${curLunas === null ? '—' : curLunas}</b><small>${curLunas === null ? 'tahun berbeda' : 'anggota'}</small></div>
    <div class="k-card k-stat"><div class="k-stat-ico out">${ico('circle-alert')}</div><span>Belum ${BULAN_PANJANG[CUR_M - 1]}</span><b class="num">${y === CUR_Y ? belumIuran().length : '—'}</b><small>${y === CUR_Y ? 'anggota' : 'tahun berbeda'}</small></div>
  </div>
  <div class="k-card">
    <div class="k-card-head">
      <div class="k-year"><button type="button" class="k-icon-btn" data-act="iuran-year" data-d="-1" aria-label="Tahun sebelumnya">${ico('chevron-left')}</button><b class="num">${y}</b><button type="button" class="k-icon-btn" data-act="iuran-year" data-d="1" aria-label="Tahun berikutnya">${ico('chevron-right')}</button></div>
      <div class="k-legend"><span><i style="background:var(--green-soft);border-color:rgba(46,139,58,.25)"></i>Lunas</span><span><i style="background:#fff;border-color:rgba(215,20,26,.3)"></i>Belum bayar</span><span><i style="background:var(--gold-soft);border-color:rgba(229,193,0,.6)"></i>Menunggu verifikasi</span><span><i style="background:#f3f3f2"></i>Belum jatuh tempo / belum bergabung</span></div>
    </div>
    ${rows.length ? `<div class="k-iuran-wrap"><table class="k-iuran"><thead><tr><th>Anggota</th>${BULAN.map((b, i) => `<th class="${y === CUR_Y && i + 1 === CUR_M ? 'cur' : ''}">${b}</th>`).join('')}<th style="text-align:right">Total</th></tr></thead><tbody>
      ${rows.map(a => { const tot = S.data.iuran.filter(i => i.anggota_id === a.id && String(i.periode).startsWith(String(y))).reduce((s, i) => s + +i.nominal, 0);
        return `<tr><td><div style="font-weight:600">${esc(a.nama)}</div><div style="font-size:12px;color:var(--muted)">${esc([a.nia, a.tingkatan].filter(Boolean).join(' · '))}${a.status !== 'aktif' ? ' · nonaktif' : ''}</div></td>${Array.from({ length: 12 }, (_, i) => cell(a, i + 1)).join('')}<td class="tot num">${rp(tot)}</td></tr>`; }).join('')}
      </tbody></table></div>`
      : empty('users', 'Belum ada data', isAdmin() ? 'Tambahkan anggota terlebih dahulu di menu Anggota.' : 'Data anggota belum diisi oleh bendahara.', isAdmin() ? `<button type="button" class="k-btn k-btn-primary k-btn-sm" data-nav="anggota">${ico('user-plus')} Tambah Anggota</button>` : '')}
  </div>`;
}

function openIuranForm(pre = {}) {
  const aktif = anggotaAktif();
  if (!aktif.length) { toast('Belum ada anggota aktif. Tambahkan anggota terlebih dahulu.', 'err'); return; }
  let year = pre.periode ? +pre.periode.slice(0, 4) : S.iuranTahun;
  const def = Number(P().nominal_iuran_default) || 0;
  const body = `
    <div class="k-field"><label class="k-label" for="i-ang">Anggota</label>
      <select class="k-input" id="i-ang" name="anggota_id" required><option value="">— Pilih anggota —</option>${aktif.map(a => `<option value="${a.id}" ${pre.anggota === a.id ? 'selected' : ''}>${esc(a.nama)}${a.nia ? ' (' + esc(a.nia) + ')' : ''}</option>`).join('')}</select></div>
    <div class="k-field"><div style="display:flex;align-items:center;justify-content:space-between"><span class="k-label">Bulan yang dibayar</span>
      <div class="k-year"><button type="button" class="k-icon-btn" data-yr="-1" aria-label="Tahun sebelumnya">${ico('chevron-left')}</button><b class="num" id="i-year">${year}</b><button type="button" class="k-icon-btn" data-yr="1" aria-label="Tahun berikutnya">${ico('chevron-right')}</button></div></div>
      <div class="k-months" id="i-months"></div><span class="k-hint">Bulan berwarna hijau sudah lunas. Bisa pilih lebih dari satu bulan.</span></div>
    <div class="k-form-2">
      <div class="k-field"><label class="k-label" for="i-nom">Nominal per bulan (Rp)</label><input class="k-input num" id="i-nom" name="nominal" type="number" inputmode="numeric" min="1" step="1" required value="${def || ''}"></div>
      <div class="k-field"><label class="k-label" for="i-tgl">Tanggal bayar</label><input class="k-input" id="i-tgl" name="tanggal_bayar" type="date" required value="${todayStr()}"></div>
    </div>
    <div class="k-sum"><div><span>Total dibayar</span><b class="num" id="i-total">${rp(0)}</b></div></div>
    <div class="k-err" data-form-err role="alert"></div>`;
  let picked = new Set(pre.periode ? [pre.periode] : []);
  openModal({
    title: 'Catat Pembayaran Iuran', body, submitLabel: 'Simpan Iuran',
    onOpen(m) {
      const selA = $('#i-ang', m), box = $('#i-months', m), nom = $('#i-nom', m), tot = $('#i-total', m), yEl = $('#i-year', m);
      const draw = () => {
        const map = iuranMap(); yEl.textContent = year;
        box.innerHTML = BULAN.map((b, i) => { const p = periodeStr(year, i + 1); const paid = selA.value && map.has(selA.value + '|' + p); if (paid) picked.delete(p);
          return `<label class="${paid ? 'paid' : ''}" title="${BULAN_PANJANG[i]} ${year}${paid ? ' — sudah lunas' : ''}"><input type="checkbox" value="${p}" ${paid ? 'disabled' : ''} ${picked.has(p) ? 'checked' : ''}>${b}</label>`; }).join('');
        upd();
      };
      const upd = () => { tot.textContent = rp(picked.size * (Math.round(Number(nom.value)) || 0)); };
      box.addEventListener('change', e => { if (e.target.type === 'checkbox') { e.target.checked ? picked.add(e.target.value) : picked.delete(e.target.value); upd(); } });
      $$('[data-yr]', m).forEach(b => b.addEventListener('click', () => { year += +b.dataset.yr; draw(); }));
      selA.addEventListener('change', draw); nom.addEventListener('input', upd);
      draw();
    },
    async onSubmit(fd) {
      const anggota_id = fd.get('anggota_id'); const nominal = Math.round(Number(fd.get('nominal')));
      if (!anggota_id) return 'Pilih anggota terlebih dahulu.';
      if (!picked.size) return 'Pilih minimal satu bulan.';
      if (!nominal || nominal < 1) return 'Nominal harus lebih dari 0.';
      if (!fd.get('tanggal_bayar')) return 'Tanggal bayar wajib diisi.';
      await API.bayarIuran({ anggota_id, periode: [...picked].sort(), nominal, tanggal_bayar: fd.get('tanggal_bayar') });
      toast(`Iuran ${picked.size} bulan tersimpan.`);
      await reload();
    }
  });
}

async function cancelIuran(id) {
  const it = S.data.iuran.find(i => i.id === id); if (!it) return;
  const a = angById(it.anggota_id); const [y, m] = String(it.periode).split('-');
  const ok = await confirmDialog({ title: 'Batalkan iuran?', message: `Iuran <b>${esc(a ? a.nama : '')}</b> bulan <b>${BULAN_PANJANG[+m - 1]} ${y}</b> sebesar <b>${rp(it.nominal)}</b> akan dibatalkan, dan transaksi pemasukannya ikut dihapus.`, confirmLabel: 'Batalkan Iuran', danger: true });
  if (!ok) return;
  try {
    if (it.transaksi_id) await API.remove('transaksi', it.transaksi_id); else await API.remove('iuran', it.id);
    toast('Iuran dibatalkan.'); await reload();
  } catch (e) { toast(friendlyError(e), 'err'); }
}

// ---------------------------------------------------------------- Pembayaran QRIS (anggota) & verifikasi (admin)
const bayarAktif = () => !!(S.data.bayar && S.data.bayar.aktif && Number(P().nominal_iuran_default) > 0);
const pembayaranMenunggu = () => (S.data.pembayaran || []).filter(p => p.status === 'menunggu');
const buktiUrl = id => `${API_URL}?action=bukti&id=${encodeURIComponent(id)}`;
function waitSet() { const w = new Set(); for (const x of S.data.menunggu) for (const p of x.periode) w.add(x.anggota_id + '|' + p); return w; }
function fmtPeriode(list) {
  const byYear = {};
  [...list].sort().forEach(p => { const [y, m] = p.split('-'); (byYear[y] = byYear[y] || []).push(BULAN[+m - 1]); });
  return Object.keys(byYear).map(y => `${byYear[y].join(', ')} ${y}`).join('; ');
}
const fmtWaktu = s => s ? `${fmtTgl(String(s).slice(0, 10))}, ${String(s).slice(11, 16)}` : '-';

// Perkecil foto sebelum diunggah (hemat kuota & lolos batas upload hosting)
async function kompresGambar(file, maxDim = 1600, quality = 0.82) {
  if (!file || !/^image\//.test(file.type) || !window.createImageBitmap) return file;
  try {
    const bmp = await createImageBitmap(file);
    const k = Math.min(1, maxDim / Math.max(bmp.width, bmp.height));
    const c = document.createElement('canvas'); c.width = Math.round(bmp.width * k); c.height = Math.round(bmp.height * k);
    c.getContext('2d').drawImage(bmp, 0, 0, c.width, c.height);
    const blob = await new Promise(r => c.toBlob(r, 'image/jpeg', quality));
    return blob && blob.size < file.size ? new File([blob], 'bukti.jpg', { type: 'image/jpeg' }) : file;
  } catch (_) { return file; }
}

function infoDialog(title, html) {
  openModal({ title, body: `<div class="k-msg">${html}</div>`, submitLabel: 'Tutup', cancel: false, async onSubmit() {} });
}

function openBayarForm(pre = {}) {
  if (!bayarAktif()) { toast('Pembayaran online belum aktif. Silakan bayar langsung ke bendahara.', 'err'); return; }
  const aktif = anggotaAktif();
  if (!aktif.length) { toast('Data anggota belum diisi oleh bendahara.', 'err'); return; }
  const b = S.data.bayar, nom = Number(P().nominal_iuran_default);
  let year = pre.periode ? +pre.periode.slice(0, 4) : S.iuranTahun;
  const picked = new Set(pre.periode ? [pre.periode] : []);
  const body = `
    <div class="k-step"><b>1</b>Pilih nama &amp; bulan</div>
    <div class="k-field"><label class="k-label" for="b-ang">Nama anggota</label>
      <select class="k-input" id="b-ang" name="anggota_id" required><option value="">— Pilih nama Anda —</option>${aktif.map(a => `<option value="${a.id}" ${pre.anggota === a.id ? 'selected' : ''}>${esc(a.nama)}${a.nia ? ' (' + esc(a.nia) + ')' : ''}</option>`).join('')}</select></div>
    <div class="k-field"><div style="display:flex;align-items:center;justify-content:space-between;gap:8px"><span class="k-label">Bulan yang dibayar</span>
      <div class="k-year"><button type="button" class="k-icon-btn" data-yr="-1" aria-label="Tahun sebelumnya">${ico('chevron-left')}</button><b class="num" id="b-year">${year}</b><button type="button" class="k-icon-btn" data-yr="1" aria-label="Tahun berikutnya">${ico('chevron-right')}</button></div></div>
      <div class="k-months" id="b-months"></div><span class="k-hint">Hijau = sudah lunas · Kuning = menunggu verifikasi. Boleh pilih beberapa bulan.</span></div>
    <div class="k-total"><span>Total yang harus dibayar<small id="b-rinci">0 bulan × ${rp(nom)}</small></span><b class="num" id="b-total">${rp(0)}</b></div>
    <div class="k-step"><b>2</b>Scan QRIS &amp; bayar sesuai total</div>
    <div class="k-qris"><img src="${esc(b.qris_url)}" alt="Kode QRIS untuk membayar iuran">
      ${b.info ? `<p>${esc(b.info)}</p>` : ''}
      <a class="k-btn k-btn-ghost k-btn-sm" href="${esc(b.qris_url)}" download="QRIS-Kas-PSHT-Kemuning.jpg">${ico('download')} Unduh QRIS</a>
      <span class="k-hint">Bayar dari HP yang sama? Unduh gambar QRIS, lalu di aplikasi e-wallet / m-banking pilih Scan → ambil dari galeri. Masukkan nominal sesuai total di atas.</span></div>
    <div class="k-step"><b>3</b>Kirim bukti pembayaran</div>
    <div class="k-field"><label class="k-label" for="b-file">Foto / screenshot bukti bayar</label>
      <input class="k-input k-file" id="b-file" name="bukti" type="file" accept="image/*" required>
      <img id="b-prev" class="k-file-prev" alt="Pratinjau bukti pembayaran" hidden></div>
    <div class="k-form-2">
      <div class="k-field"><label class="k-label" for="b-tgl">Tanggal bayar</label><input class="k-input" id="b-tgl" name="tanggal_transfer" type="date" required max="${todayStr()}" value="${todayStr()}"></div>
      <div class="k-field"><label class="k-label" for="b-cat">Catatan <span style="font-weight:400;color:var(--muted)">(opsional)</span></label><input class="k-input" id="b-cat" name="catatan" maxlength="200" placeholder="cth. dibayar oleh orang tua"></div>
    </div>
    <input type="text" name="website" class="k-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
    <div class="k-err" data-form-err role="alert"></div>`;
  openModal({
    title: 'Bayar Iuran via QRIS', body, wide: true, submitLabel: `${ico('send')} Kirim Bukti Bayar`,
    onOpen(m) {
      const selA = $('#b-ang', m), box = $('#b-months', m), yEl = $('#b-year', m), fileIn = $('#b-file', m), prev = $('#b-prev', m);
      const upd = () => { $('#b-total', m).textContent = rp(picked.size * nom); $('#b-rinci', m).textContent = `${picked.size} bulan × ${rp(nom)}`; };
      const draw = () => {
        const map = iuranMap(), ws = waitSet(), a = angById(selA.value); yEl.textContent = year;
        box.innerHTML = BULAN.map((bl, i) => {
          const p = periodeStr(year, i + 1), key = selA.value + '|' + p;
          const st = !selA.value ? '' : map.has(key) ? 'paid' : ws.has(key) ? 'wait' : (a && joinPeriode(a) > p) ? 'na' : '';
          if (st) picked.delete(p);
          const tip = st === 'paid' ? ' — sudah lunas' : st === 'wait' ? ' — menunggu verifikasi' : st === 'na' ? ' — belum bergabung' : '';
          return `<label class="${st}" title="${BULAN_PANJANG[i]} ${year}${tip}"><input type="checkbox" value="${p}" ${st || !selA.value ? 'disabled' : ''} ${picked.has(p) ? 'checked' : ''}>${bl}</label>`;
        }).join('');
        upd();
      };
      box.addEventListener('change', e => { if (e.target.type === 'checkbox') { e.target.checked ? picked.add(e.target.value) : picked.delete(e.target.value); upd(); } });
      $$('[data-yr]', m).forEach(btn => btn.addEventListener('click', () => { year += +btn.dataset.yr; draw(); }));
      selA.addEventListener('change', draw);
      fileIn.addEventListener('change', () => {
        const f = fileIn.files && fileIn.files[0];
        if (prev.src) URL.revokeObjectURL(prev.src);
        if (f) { prev.src = URL.createObjectURL(f); prev.hidden = false; } else { prev.hidden = true; prev.removeAttribute('src'); }
      });
      draw();
    },
    async onSubmit(fd, m) {
      if (!fd.get('anggota_id')) return 'Pilih nama Anda terlebih dahulu.';
      if (!picked.size) return 'Pilih minimal satu bulan yang dibayar.';
      if (picked.size > 12) return 'Maksimal 12 bulan sekali bayar.';
      const f = $('#b-file', m).files[0];
      if (!f) return 'Unggah foto atau screenshot bukti pembayaran.';
      if (!/^image\//.test(f.type)) return 'Bukti harus berupa gambar (foto / screenshot).';
      if (!fd.get('tanggal_transfer')) return 'Isi tanggal bayar.';
      if (fd.get('tanggal_transfer') > todayStr()) return 'Tanggal bayar tidak boleh melewati hari ini.';
      const kecil = await kompresGambar(f);
      if (kecil.size > 5 * 1024 * 1024) return 'Ukuran foto terlalu besar (maks. 5 MB). Coba kirim screenshot.';
      fd.set('bukti', kecil, kecil.name || 'bukti.jpg');
      fd.set('periode', JSON.stringify([...picked].sort()));
      const jumlah = picked.size, total = jumlah * nom, nama = (angById(fd.get('anggota_id')) || {}).nama || '';
      await API.konfirmasi(fd);
      await reload();
      setTimeout(() => infoDialog('Bukti terkirim', `Terima kasih, <b>${esc(nama)}</b>. Bukti bayar iuran <b>${jumlah} bulan</b> (<b>${rp(total)}</b>) sudah terkirim.<br><br>Statusnya <b>menunggu verifikasi</b> (kuning) dan akan berubah menjadi <b>lunas</b> setelah dicek bendahara. Salam persaudaraan.`), 0);
    }
  });
}

function verifCardHTML() {
  const all = S.data.pembayaran || [];
  if (!all.length && !bayarAktif()) return '';
  const wait = all.filter(p => p.status === 'menunggu'), done = all.filter(p => p.status !== 'menunggu');
  const tab = S.verifTab === 'riwayat' ? 'riwayat' : 'menunggu';
  const list = tab === 'menunggu' ? wait : done;
  const item = p => {
    const a = angById(p.anggota_id), nama = a ? a.nama : 'Anggota';
    return `<div class="k-verif">
      <button type="button" class="k-thumb" data-act="verif-lihat" data-id="${p.id}" aria-label="Lihat bukti bayar ${esc(nama)}"><img src="${buktiUrl(p.id)}" alt="" loading="lazy"></button>
      <div class="k-verif-body"><b>${esc(nama)}</b>
        <small>${esc(fmtPeriode(p.periode))} · <span class="num" style="font-weight:700">${rp(p.total)}</span></small>
        <small>Dibayar ${fmtTgl(p.tanggal_transfer)} · dikirim ${fmtWaktu(p.created_at)}</small>
        ${p.catatan ? `<small class="k-note">“${esc(p.catatan)}”</small>` : ''}
        ${p.status === 'ditolak' && p.alasan_tolak ? `<small class="k-note">Alasan ditolak: ${esc(p.alasan_tolak)}</small>` : ''}
      </div>
      <div class="k-verif-act">${p.status === 'menunggu'
        ? `<button type="button" class="k-btn k-btn-ghost k-btn-sm" data-act="verif-tolak" data-id="${p.id}">${ico('x')} Tolak</button><button type="button" class="k-btn k-btn-primary k-btn-sm" data-act="verif-terima" data-id="${p.id}">${ico('check')} Terima</button>`
        : `<span class="k-badge ${p.status === 'diterima' ? 'in' : 'out'}">${p.status === 'diterima' ? 'Diterima' : 'Ditolak'}</span>`}</div>
    </div>`;
  };
  return `<div class="k-card k-accent" id="k-verif">
    <div class="k-card-head"><div><h2>Konfirmasi Pembayaran QRIS</h2><p>${wait.length ? `${wait.length} menunggu verifikasi. Cocokkan dengan uang yang masuk sebelum menerima.` : 'Tidak ada yang menunggu verifikasi.'}</p></div>
      <div class="k-tabs" role="tablist" aria-label="Daftar konfirmasi">
        <button type="button" role="tab" aria-selected="${tab === 'menunggu'}" class="${tab === 'menunggu' ? 'on' : ''}" data-act="verif-tab" data-tab="menunggu">Menunggu (${wait.length})</button>
        <button type="button" role="tab" aria-selected="${tab === 'riwayat'}" class="${tab === 'riwayat' ? 'on' : ''}" data-act="verif-tab" data-tab="riwayat">Riwayat</button></div></div>
    ${list.length ? `<div>${list.map(item).join('')}</div>` : empty(tab === 'menunggu' ? 'inbox' : 'history', tab === 'menunggu' ? 'Belum ada konfirmasi baru' : 'Belum ada riwayat', tab === 'menunggu' ? 'Bukti bayar QRIS dari anggota akan muncul di sini.' : 'Konfirmasi yang sudah diterima atau ditolak akan tampil di sini.')}
  </div>`;
}

async function terimaPembayaran(p, sudahDilihat = false) {
  const a = angById(p.anggota_id);
  if (!sudahDilihat) {
    const ok = await confirmDialog({ title: 'Terima pembayaran?', message: `Iuran <b>${esc(a ? a.nama : '')}</b> untuk <b>${esc(fmtPeriode(p.periode))}</b> sebesar <b>${rp(p.total)}</b> akan dicatat <b>lunas</b> dan masuk ke kas. Pastikan uangnya sudah benar-benar masuk.`, confirmLabel: 'Terima & Catat Lunas' });
    if (!ok) return;
  }
  try { await API.verifikasi(p.id, 'terima', ''); toast('Pembayaran diterima, iuran tercatat lunas.'); await reload(); }
  catch (e) { toast(friendlyError(e), 'err'); }
}
function tolakPembayaran(p) {
  const a = angById(p.anggota_id);
  openModal({
    title: 'Tolak pembayaran?', submitLabel: 'Tolak Pembayaran', danger: true,
    body: `<p class="k-msg">Konfirmasi dari <b>${esc(a ? a.nama : '')}</b> (${esc(fmtPeriode(p.periode))}, ${rp(p.total)}) akan ditolak. Bulan tersebut kembali berstatus belum bayar.</p>
      <div class="k-field"><label class="k-label" for="v-alasan">Alasan <span style="font-weight:400;color:var(--muted)">(opsional)</span></label>
      <input class="k-input" id="v-alasan" name="alasan" maxlength="200" placeholder="cth. Dana belum masuk / nominal kurang"></div>
      <div class="k-err" data-form-err role="alert"></div>`,
    async onSubmit(fd) { await API.verifikasi(p.id, 'tolak', String(fd.get('alasan') || '').trim()); toast('Konfirmasi ditolak.'); await reload(); }
  });
}
function lihatBukti(p) {
  const a = angById(p.anggota_id), wait = p.status === 'menunggu';
  openModal({
    title: 'Bukti Pembayaran', wide: true, cancelLabel: 'Tutup', cancel: wait,
    submitLabel: wait ? `${ico('check')} Terima &amp; Catat Lunas` : 'Tutup',
    body: `<a href="${buktiUrl(p.id)}" target="_blank" rel="noopener" title="Buka ukuran penuh"><img class="k-bukti-big" src="${buktiUrl(p.id)}" alt="Bukti pembayaran ${esc(a ? a.nama : '')}"></a>
      <dl class="k-dl"><dt>Nama</dt><dd>${esc(a ? a.nama : '-')}</dd><dt>Bulan</dt><dd>${esc(fmtPeriode(p.periode))}</dd>
        <dt>Total</dt><dd class="num">${rp(p.total)} <span style="font-weight:400;color:var(--muted)">(${p.periode.length} × ${rp(p.nominal_per_bulan)})</span></dd>
        <dt>Tanggal bayar</dt><dd>${fmtTglPanjang(p.tanggal_transfer)}</dd><dt>Dikirim</dt><dd>${fmtWaktu(p.created_at)}</dd>
        ${p.catatan ? `<dt>Catatan</dt><dd>${esc(p.catatan)}</dd>` : ''}
        <dt>Status</dt><dd>${wait ? 'Menunggu verifikasi' : p.status === 'diterima' ? 'Diterima' : 'Ditolak' + (p.alasan_tolak ? ' — ' + esc(p.alasan_tolak) : '')}</dd></dl>
      ${wait ? '<p class="k-hint">Cocokkan nominal dan waktu dengan mutasi QRIS / rekening sebelum menerima.</p>' : ''}`,
    async onSubmit() { if (wait) setTimeout(() => terimaPembayaran(p, true), 0); }
  });
}
async function doSimpanBayar(form) {
  const err = $('#q-err'); err.textContent = '';
  const fd = new FormData(form);
  fd.set('aktif', form.aktif.checked ? '1' : '0');
  const f = form.qris.files[0];
  if (f) { if (!/^image\/(png|jpe?g|webp)$/.test(f.type)) { err.textContent = 'Gambar QRIS harus JPG, PNG, atau WEBP.'; return; } if (f.size > 5 * 1024 * 1024) { err.textContent = 'Ukuran gambar QRIS maksimal 5 MB.'; return; } }
  else fd.delete('qris');
  const btn = $('button[type=submit]', form); setBusy(btn, true, 'Menyimpan…');
  try { await API.simpanBayar(fd); toast('Pengaturan pembayaran tersimpan.'); await reload(); }
  catch (e) { err.textContent = friendlyError(e); }
  finally { setBusy(btn, false); }
}

// ---------------------------------------------------------------- Anggota
function anggotaListHTML() {
  const q = S.anggotaQ.trim().toLowerCase();
  const list = S.data.anggota.filter(a => !q || [a.nama, a.nia, a.tingkatan, a.no_hp].join(' ').toLowerCase().includes(q));
  if (!list.length) {
    const none = !S.data.anggota.length;
    return empty(none ? 'users' : 'search-x', none ? 'Belum ada data' : 'Tidak ditemukan', none ? 'Tambahkan anggota pertama untuk mulai mencatat iuran.' : 'Coba kata kunci lain.', none ? `<button type="button" class="k-btn k-btn-primary k-btn-sm" data-act="ang-new">${ico('user-plus')} Tambah Anggota</button>` : '');
  }
  const st = a => a.status === 'aktif' ? '<span class="k-badge in">Aktif</span>' : '<span class="k-badge muted">Nonaktif</span>';
  const act = a => `<div class="k-actions"><button type="button" class="k-icon-btn" data-act="ang-edit" data-id="${a.id}" title="Ubah" aria-label="Ubah ${esc(a.nama)}">${ico('pencil')}</button><button type="button" class="k-icon-btn danger" data-act="ang-del" data-id="${a.id}" title="Hapus" aria-label="Hapus ${esc(a.nama)}">${ico('trash-2')}</button></div>`;
  return `<div class="k-table-wrap"><table class="k-table k-resp"><thead><tr><th>NIA</th><th>Nama</th><th>Tingkatan</th><th>No. HP</th><th>Bergabung</th><th>Status</th><th class="r">Aksi</th></tr></thead><tbody>
    ${list.map(a => `<tr><td class="num">${esc(a.nia || '-')}</td><td class="k-main-txt">${esc(a.nama)}</td><td>${esc(a.tingkatan || '-')}</td><td class="num">${esc(a.no_hp || '-')}</td><td class="num">${fmtTgl(a.tanggal_gabung)}</td><td>${st(a)}</td><td class="r">${act(a)}</td></tr>`).join('')}
    </tbody></table></div>
    <div class="k-cards">${list.map(a => `<div class="k-li"><div class="k-li-ico" style="background:#f1f1f0">${ico('user')}</div><div class="k-li-body"><b>${esc(a.nama)}</b><small>${esc([a.nia, a.tingkatan, a.no_hp].filter(Boolean).join(' · ') || '-')}</small></div><div class="k-li-amt">${st(a)}${act(a)}</div></div>`).join('')}</div>`;
}
function viewAnggota() {
  const aktif = anggotaAktif().length;
  return `<div class="k-page-head"><div><h2>Data Anggota</h2><p>${S.data.anggota.length} anggota terdaftar · ${aktif} aktif. Nomor HP hanya terlihat oleh admin.</p></div>
    <button type="button" class="k-btn k-btn-primary" data-act="ang-new">${ico('user-plus')} Tambah Anggota</button></div>
  <div class="k-card">
    <div class="k-toolbar" style="margin-bottom:12px"><div class="k-field k-search"><label class="k-label k-sr" for="fa-q">Cari anggota</label><div style="position:relative">${ico('search')}<input class="k-input" id="fa-q" type="search" placeholder="Cari nama, NIA, tingkatan…" value="${esc(S.anggotaQ)}"></div></div></div>
    <div id="k-ang-list">${anggotaListHTML()}</div>
  </div>`;
}
function openAnggotaForm(a) {
  const edit = !!a;
  const body = `
    <div class="k-form-2">
      <div class="k-field"><label class="k-label" for="a-nia">NIA / No. Anggota</label><input class="k-input" id="a-nia" name="nia" maxlength="40" required placeholder="cth. KMN-001" value="${esc(a ? a.nia : '')}"></div>
      <div class="k-field"><label class="k-label" for="a-ting">Tingkatan</label><input class="k-input" id="a-ting" name="tingkatan" list="dl-ting" maxlength="40" placeholder="Pilih atau ketik" value="${esc(a ? a.tingkatan : '')}"><datalist id="dl-ting">${TINGKATAN.map(t => `<option value="${t}">`).join('')}</datalist></div>
    </div>
    <div class="k-field"><label class="k-label" for="a-nama">Nama lengkap</label><input class="k-input" id="a-nama" name="nama" maxlength="100" required value="${esc(a ? a.nama : '')}"></div>
    <div class="k-form-2">
      <div class="k-field"><label class="k-label" for="a-hp">No. HP / WhatsApp</label><input class="k-input" id="a-hp" name="no_hp" type="tel" inputmode="tel" maxlength="20" placeholder="08xxxxxxxxxx" value="${esc(a ? a.no_hp : '')}"></div>
      <div class="k-field"><label class="k-label" for="a-tgl">Tanggal bergabung</label><input class="k-input" id="a-tgl" name="tanggal_gabung" type="date" value="${a && a.tanggal_gabung ? a.tanggal_gabung : todayStr()}"></div>
    </div>
    <div class="k-field"><label class="k-label" for="a-st">Status</label><select class="k-input" id="a-st" name="status"><option value="aktif" ${!a || a.status === 'aktif' ? 'selected' : ''}>Aktif</option><option value="nonaktif" ${a && a.status === 'nonaktif' ? 'selected' : ''}>Nonaktif</option></select>
      <span class="k-hint">Anggota nonaktif tidak dihitung dalam tagihan iuran.</span></div>
    <div class="k-err" data-form-err role="alert"></div>`;
  openModal({
    title: edit ? 'Ubah Anggota' : 'Tambah Anggota', body, submitLabel: edit ? 'Simpan Perubahan' : 'Simpan Anggota',
    async onSubmit(fd) {
      const nia = String(fd.get('nia')).trim(), nama = String(fd.get('nama')).trim();
      if (!nia) return 'NIA wajib diisi.';
      if (!nama) return 'Nama wajib diisi.';
      await API.save('anggota', { ...(edit ? { id: a.id } : {}), nia, nama, tingkatan: String(fd.get('tingkatan')).trim() || null, no_hp: String(fd.get('no_hp')).trim() || null, tanggal_gabung: fd.get('tanggal_gabung') || null, status: fd.get('status') });
      toast(edit ? 'Data anggota diperbarui.' : 'Anggota ditambahkan.');
      await reload();
    }
  });
}

// ---------------------------------------------------------------- Laporan
function laporanData() {
  const L = S.lap; let start, end, judul;
  if (L.tipe === 'bulan') { start = periodeStr(L.tahun, L.bulan); const e = new Date(L.tahun, L.bulan, 0); end = `${L.tahun}-${pad(L.bulan)}-${pad(e.getDate())}`; judul = `Bulan ${BULAN_PANJANG[L.bulan - 1]} ${L.tahun}`; }
  else { start = `${L.tahun}-01-01`; end = `${L.tahun}-12-31`; judul = `Tahun ${L.tahun}`; }
  const before = totals(S.data.transaksi.filter(t => t.tanggal < start));
  const list = S.data.transaksi.filter(t => t.tanggal >= start && t.tanggal <= end).slice().sort((a, b) => a.tanggal.localeCompare(b.tanggal));
  const per = jenis => { const m = new Map(); list.filter(t => t.jenis === jenis).forEach(t => { const k = katById(t.kategori_id); const n = k ? k.nama : 'Tanpa kategori'; m.set(n, (m.get(n) || 0) + +t.nominal); }); return [...m.entries()].sort((a, b) => b[1] - a[1]); };
  const tt = totals(list);
  return { start, end, judul, saldoAwal: before.saldo, list, masuk: per('pemasukan'), keluar: per('pengeluaran'), tt, saldoAkhir: before.saldo + tt.saldo };
}
function viewLaporan() {
  const L = S.lap, d = laporanData(), p = P(), years = yearsAvailable();
  return `<div class="k-page-head"><div><h2>Laporan Kas</h2><p>Rekap per periode, siap dicetak atau diunduh.</p></div>
    <div style="display:flex;gap:8px;flex-wrap:wrap"><button type="button" class="k-btn k-btn-ghost" data-act="lap-csv">${ico('download')} Ekspor CSV</button><button type="button" class="k-btn k-btn-primary" data-act="lap-print">${ico('printer')} Cetak / PDF</button></div></div>
  <div class="k-card"><div class="k-toolbar">
    <div class="k-field"><label class="k-label" for="lp-tipe">Periode</label><select class="k-input" id="lp-tipe" data-lap="tipe"><option value="bulan" ${L.tipe === 'bulan' ? 'selected' : ''}>Bulanan</option><option value="tahun" ${L.tipe === 'tahun' ? 'selected' : ''}>Tahunan</option></select></div>
    ${L.tipe === 'bulan' ? `<div class="k-field"><label class="k-label" for="lp-bulan">Bulan</label><select class="k-input" id="lp-bulan" data-lap="bulan">${BULAN_PANJANG.map((b, i) => `<option value="${i + 1}" ${L.bulan === i + 1 ? 'selected' : ''}>${b}</option>`).join('')}</select></div>` : ''}
    <div class="k-field"><label class="k-label" for="lp-tahun">Tahun</label><select class="k-input" id="lp-tahun" data-lap="tahun">${years.map(y => `<option value="${y}" ${L.tahun === y ? 'selected' : ''}>${y}</option>`).join('')}</select></div>
  </div></div>
  <div class="k-card k-report" id="k-print">
    <div class="k-kop"><img src="${LOGO}" alt=""><div><div class="k-blackletter">${esc(p.nama_organisasi || 'Persaudaraan Setia Hati Terate')}</div>
      <small>${esc([cabangTxt(), p.ranting && 'Ranting ' + p.ranting, p.rayon && 'Rayon ' + p.rayon].filter(Boolean).join(' · '))}</small></div></div>
    <div class="k-title">Laporan Uang Kas</div><div class="k-period">${esc(d.judul)} (${fmtTglPanjang(d.start)} – ${fmtTglPanjang(d.end)})</div>
    <div class="k-table-wrap"><table class="k-table"><tbody>
      <tr><td>Saldo awal periode</td><td class="r num">${rp(d.saldoAwal)}</td></tr>
      <tr><td colspan="2" style="font-weight:700;padding-top:14px">Pemasukan</td></tr>
      ${d.masuk.length ? d.masuk.map(([n, v]) => `<tr><td style="padding-left:24px">${esc(n)}</td><td class="r num amt-in">${rp(v)}</td></tr>`).join('') : '<tr><td style="padding-left:24px;color:var(--muted)">Tidak ada pemasukan</td><td class="r num">Rp 0</td></tr>'}
      <tr><td style="padding-left:24px;font-weight:700">Jumlah pemasukan</td><td class="r num" style="font-weight:700">${rp(d.tt.masuk)}</td></tr>
      <tr><td colspan="2" style="font-weight:700;padding-top:14px">Pengeluaran</td></tr>
      ${d.keluar.length ? d.keluar.map(([n, v]) => `<tr><td style="padding-left:24px">${esc(n)}</td><td class="r num amt-out">${rp(v)}</td></tr>`).join('') : '<tr><td style="padding-left:24px;color:var(--muted)">Tidak ada pengeluaran</td><td class="r num">Rp 0</td></tr>'}
      <tr><td style="padding-left:24px;font-weight:700">Jumlah pengeluaran</td><td class="r num" style="font-weight:700">${rp(d.tt.keluar)}</td></tr>
      <tr class="k-total"><td>Saldo akhir periode</td><td class="r num">${rp(d.saldoAkhir)}</td></tr>
    </tbody></table></div>
    <h3>Rincian Transaksi</h3>
    ${d.list.length ? `<div class="k-table-wrap"><table class="k-table"><thead><tr><th>No</th><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th class="r">Masuk</th><th class="r">Keluar</th></tr></thead><tbody>
      ${d.list.map((t, i) => { const k = katById(t.kategori_id); return `<tr><td class="num">${i + 1}</td><td class="num" style="white-space:nowrap">${fmtTgl(t.tanggal)}</td><td>${esc(t.keterangan || '-')}</td><td>${esc(k ? k.nama : '-')}</td><td class="r num">${t.jenis === 'pemasukan' ? rp(t.nominal) : ''}</td><td class="r num">${t.jenis === 'pengeluaran' ? rp(t.nominal) : ''}</td></tr>`; }).join('')}
      <tr class="k-total"><td colspan="4">Jumlah</td><td class="r num">${rp(d.tt.masuk)}</td><td class="r num">${rp(d.tt.keluar)}</td></tr>
    </tbody></table></div>` : empty('file-x', 'Belum ada data', 'Tidak ada transaksi pada periode ini.')}
    <div class="k-sign"><div>${esc(p.rayon || p.ranting || '')}${p.rayon || p.ranting ? ', ' : ''}${fmtTglPanjang(todayStr())}<br>Bendahara<div class="k-sign-space"></div><b>${esc(p.nama_bendahara || '(...............................)')}</b></div></div>
  </div>`;
}
function exportCSV() {
  const d = laporanData();
  const cell = v => { const s = String(v ?? ''); return /[;"\n]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s; };
  const rows = [['Tanggal', 'Jenis', 'Kategori', 'Keterangan', 'Anggota', 'Pemasukan', 'Pengeluaran']];
  d.list.forEach(t => { const k = katById(t.kategori_id), a = angById(t.anggota_id); rows.push([t.tanggal, t.jenis, k ? k.nama : '', t.keterangan || '', a ? a.nama : '', t.jenis === 'pemasukan' ? t.nominal : '', t.jenis === 'pengeluaran' ? t.nominal : '']); });
  rows.push([], ['Saldo awal', '', '', '', '', d.saldoAwal, ''], ['Total', '', '', '', '', d.tt.masuk, d.tt.keluar], ['Saldo akhir', '', '', '', '', d.saldoAkhir, '']);
  const csv = '﻿' + rows.map(r => r.map(cell).join(';')).join('\r\n');
  const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
  const a = document.createElement('a'); a.href = url; a.download = `laporan-kas-${d.judul.toLowerCase().replace(/\s+/g, '-')}.csv`;
  document.body.appendChild(a); a.click(); a.remove(); setTimeout(() => URL.revokeObjectURL(url), 1000);
  toast('File CSV diunduh.');
}

// ---------------------------------------------------------------- Pengaturan
function viewPengaturan() {
  const p = P();
  const catList = jenis => { const l = S.data.kategori.filter(k => k.jenis === jenis);
    return l.length ? `<div class="k-cat-list">${l.map(k => `<div class="k-cat-item"><span>${esc(k.nama)}</span>${k.sistem ? '<span class="k-badge gold" title="Dipakai otomatis oleh menu Iuran">Sistem</span>' : ''}
      <button type="button" class="k-icon-btn" data-act="kat-edit" data-id="${k.id}" ${k.sistem ? 'disabled' : ''} aria-label="Ubah kategori ${esc(k.nama)}">${ico('pencil')}</button>
      <button type="button" class="k-icon-btn danger" data-act="kat-del" data-id="${k.id}" ${k.sistem ? 'disabled' : ''} aria-label="Hapus kategori ${esc(k.nama)}">${ico('trash-2')}</button></div>`).join('')}</div>`
      : empty('tags', 'Belum ada kategori', 'Tambahkan kategori ' + jenis + '.'); };
  return `<div class="k-page-head"><div><h2>Pengaturan</h2><p>Identitas organisasi, iuran, dan kategori kas.</p></div></div>
  <div class="k-grid k-grid-2">
    <div class="k-card k-accent"><div class="k-card-head"><div><h2>Identitas & Iuran</h2><p>Tampil di header, halaman anggota, dan laporan.</p></div></div>
      <form class="k-form" id="f-set" novalidate>
        <div class="k-field"><label class="k-label" for="s-org">Nama organisasi</label><input class="k-input" id="s-org" name="nama_organisasi" maxlength="100" required value="${esc(p.nama_organisasi)}"></div>
        <div class="k-form-2">
          <div class="k-field"><label class="k-label" for="s-cab">Cabang</label><input class="k-input" id="s-cab" name="cabang" maxlength="60" value="${esc(p.cabang)}"></div>
          <div class="k-field"><label class="k-label" for="s-ran">Ranting</label><input class="k-input" id="s-ran" name="ranting" maxlength="60" value="${esc(p.ranting)}"></div>
          <div class="k-field"><label class="k-label" for="s-ray">Rayon</label><input class="k-input" id="s-ray" name="rayon" maxlength="60" value="${esc(p.rayon)}"></div>
          <div class="k-field"><label class="k-label" for="s-nom">Iuran per bulan (Rp)</label><input class="k-input num" id="s-nom" name="nominal_iuran_default" type="number" min="0" step="1" value="${esc(p.nominal_iuran_default)}"></div>
        </div>
        <div class="k-field"><label class="k-label" for="s-ben">Nama bendahara</label><input class="k-input" id="s-ben" name="nama_bendahara" maxlength="100" placeholder="Untuk tanda tangan laporan" value="${esc(p.nama_bendahara)}"></div>
        <div class="k-err" id="s-err" role="alert"></div>
        <div><button class="k-btn k-btn-primary" type="submit">${ico('save')} Simpan Pengaturan</button></div>
      </form></div>
    <div class="k-card"><div class="k-card-head"><div><h2>Kategori Kas</h2><p>Kelompok untuk pemasukan & pengeluaran.</p></div>
      <button type="button" class="k-btn k-btn-ghost k-btn-sm" data-act="kat-new">${ico('plus')} Tambah</button></div>
      <div class="k-label" style="margin:4px 0 2px;color:var(--green)">Pemasukan</div>${catList('pemasukan')}
      <div class="k-label" style="margin:16px 0 2px;color:var(--red)">Pengeluaran</div>${catList('pengeluaran')}
    </div>
  </div>
  <div class="k-card"><div class="k-card-head"><div><h2>Pembayaran QRIS</h2><p>Anggota bisa membayar iuran lewat QRIS lalu mengirim bukti. Iuran baru tercatat lunas setelah Anda menerimanya di menu Iuran.</p></div></div>
    <form id="f-bayar" novalidate><div class="k-qris-set">
      <img class="k-qris-mini" src="${esc(S.data.bayar ? S.data.bayar.qris_url : 'assets/qris.jpg')}" alt="QRIS yang sedang dipakai">
      <div class="k-form" style="flex:1;min-width:240px">
        <label class="k-check"><input type="checkbox" name="aktif" value="1" ${!S.data.bayar || S.data.bayar.aktif ? 'checked' : ''}> Tampilkan tombol "Bayar Iuran" untuk anggota</label>
        <div class="k-field"><label class="k-label" for="q-file">Ganti gambar QRIS <span style="font-weight:400;color:var(--muted)">(opsional)</span></label>
          <input class="k-input k-file" id="q-file" name="qris" type="file" accept="image/png,image/jpeg,image/webp">
          <span class="k-hint">Pakai gambar asli dari aplikasi QRIS (jangan foto layar yang buram) agar mudah dipindai.</span></div>
        <div class="k-field"><label class="k-label" for="q-info">Petunjuk untuk anggota</label>
          <input class="k-input" id="q-info" name="info" maxlength="255" placeholder="cth. Pastikan nama penerima: PENCAK SILAT - ART" value="${esc(S.data.bayar ? S.data.bayar.info : '')}"></div>
        <div class="k-err" id="q-err" role="alert"></div>
        <div><button class="k-btn k-btn-primary" type="submit">${ico('save')} Simpan Pembayaran</button></div>
      </div></div></form></div>
  <div class="k-card"><div class="k-card-head"><div><h2>Akun Admin</h2><p>Masuk sebagai <b>${esc(S.session ? S.session.username : '')}</b>. Ganti kata sandi secara berkala.</p></div></div>
    <form class="k-form" id="f-pass" novalidate style="max-width:620px">
      <div class="k-field"><label class="k-label" for="p-lama">Kata sandi lama</label><input class="k-input" id="p-lama" name="lama" type="password" autocomplete="current-password" required></div>
      <div class="k-form-2">
        <div class="k-field"><label class="k-label" for="p-baru">Kata sandi baru</label><input class="k-input" id="p-baru" name="baru" type="password" autocomplete="new-password" placeholder="minimal 8 karakter" required></div>
        <div class="k-field"><label class="k-label" for="p-baru2">Ulangi kata sandi baru</label><input class="k-input" id="p-baru2" name="baru2" type="password" autocomplete="new-password" required></div>
      </div>
      <div class="k-err" id="p-err" role="alert"></div>
      <div><button class="k-btn k-btn-ghost" type="submit">${ico('key-round')} Ganti Kata Sandi</button></div>
    </form></div>`;
}
function openKategoriForm(k) {
  const edit = !!k;
  openModal({
    title: edit ? 'Ubah Kategori' : 'Tambah Kategori', submitLabel: edit ? 'Simpan Perubahan' : 'Simpan Kategori',
    body: `<div class="k-field"><label class="k-label" for="k-nama">Nama kategori</label><input class="k-input" id="k-nama" name="nama" maxlength="60" required placeholder="cth. Perlengkapan Latihan" value="${esc(k ? k.nama : '')}"></div>
      <div class="k-field"><label class="k-label" for="k-jenis">Jenis</label><select class="k-input" id="k-jenis" name="jenis"><option value="pemasukan" ${k && k.jenis === 'pemasukan' ? 'selected' : ''}>Pemasukan</option><option value="pengeluaran" ${!k || k.jenis === 'pengeluaran' ? 'selected' : ''}>Pengeluaran</option></select></div>
      <div class="k-err" data-form-err role="alert"></div>`,
    async onSubmit(fd) {
      const nama = String(fd.get('nama')).trim(); if (!nama) return 'Nama kategori wajib diisi.';
      if (edit && k.jenis !== fd.get('jenis') && S.data.transaksi.some(t => t.kategori_id === k.id)) return 'Jenis tidak bisa diubah karena kategori sudah dipakai transaksi.';
      await API.save('kategori', { ...(edit ? { id: k.id } : {}), nama, jenis: fd.get('jenis') });
      toast(edit ? 'Kategori diperbarui.' : 'Kategori ditambahkan.'); await reload();
    }
  });
}

// ---------------------------------------------------------------- Modal, konfirmasi, toast
let lastFocus = null, modalKeys = null;
function closeModal() {
  if (modalKeys) { document.removeEventListener('keydown', modalKeys); modalKeys = null; }
  const r = $('#k-modal-root'); r.innerHTML = ''; if (lastFocus && document.contains(lastFocus)) lastFocus.focus();
}
function openModal({ title, body, submitLabel = 'Simpan', danger = false, cancel = true, cancelLabel = 'Batal', wide = false, onOpen, onSubmit }) {
  lastFocus = document.activeElement;
  const r = $('#k-modal-root');
  r.innerHTML = `<div class="k-modal-bg" data-modal-bg><div class="k-modal${wide ? ' wide' : ''}" role="dialog" aria-modal="true" aria-labelledby="k-m-title" tabindex="-1">
    <form novalidate id="k-m-form"><div class="k-modal-head"><h3 id="k-m-title">${title}</h3><button type="button" class="k-icon-btn" data-close aria-label="Tutup">${ico('x')}</button></div>
    <div class="k-modal-body k-form">${body}</div>
    <div class="k-modal-foot">${cancel ? `<button type="button" class="k-btn k-btn-ghost" data-close>${cancelLabel}</button>` : ''}<button type="submit" class="k-btn ${danger ? 'k-btn-danger' : 'k-btn-primary'}" data-submit>${submitLabel}</button></div></form></div></div>`;
  icons();
  const m = $('.k-modal', r), form = $('#k-m-form', r), errEl = $('[data-form-err]', r), btn = $('[data-submit]', r);
  $$('[data-close]', r).forEach(b => b.addEventListener('click', closeModal));
  $('[data-modal-bg]', r).addEventListener('mousedown', e => { if (e.target.hasAttribute('data-modal-bg')) closeModal(); });
  if (modalKeys) document.removeEventListener('keydown', modalKeys);
  modalKeys = e => {
    if (e.key === 'Escape') { e.preventDefault(); closeModal(); return; }
    if (!m.contains(document.activeElement) && e.key === 'Tab') { e.preventDefault(); const f0 = $('input,select,button', m); if (f0) f0.focus(); return; }
    if (e.key === 'Tab') { const f = $$('button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea', m).filter(x => x.offsetParent !== null); if (!f.length) return;
      if (e.shiftKey && document.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); } else if (!e.shiftKey && document.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); } }
  };
  document.addEventListener('keydown', modalKeys);
  form.addEventListener('input', () => { if (errEl) errEl.textContent = ''; });
  form.addEventListener('submit', async e => {
    e.preventDefault(); if (errEl) errEl.textContent = '';
    const orig = btn.innerHTML; btn.disabled = true; btn.innerHTML = 'Menyimpan…';
    try { const msg = await onSubmit(new FormData(form), m); if (typeof msg === 'string') { if (errEl) errEl.textContent = msg; else toast(msg, 'err'); } else closeModal(); }
    catch (err) { const t = friendlyError(err); if (errEl) errEl.textContent = t; else toast(t, 'err'); }
    finally { if (document.contains(btn)) { btn.disabled = false; btn.innerHTML = orig; if (!m.contains(document.activeElement)) btn.focus(); } }
  });
  if (onOpen) onOpen(m);
  icons();
  const first = $('input:not([type=hidden]):not([disabled]),select,textarea', m);
  if (first && window.matchMedia && matchMedia('(pointer:fine)').matches) first.focus(); else m.focus({ preventScroll: true });
}
function confirmDialog({ title, message, confirmLabel = 'Ya, lanjutkan', danger = false }) {
  return new Promise(resolve => {
    let done = false; const fin = v => { if (!done) { done = true; resolve(v); } };
    openModal({ title, body: `<p class="k-msg">${message}</p>`, submitLabel: confirmLabel, danger, async onSubmit() { fin(true); } });
    const obs = new MutationObserver(() => { if (!$('#k-modal-root').children.length) { obs.disconnect(); fin(false); } });
    obs.observe($('#k-modal-root'), { childList: true });
  });
}
function toast(msg, type = 'ok') {
  const el = document.createElement('div'); el.className = 'k-toast ' + type;
  el.innerHTML = `${ico(type === 'ok' ? 'circle-check' : 'circle-alert')}<span>${esc(msg)}</span>`;
  $('#k-toasts').appendChild(el); icons();
  setTimeout(() => { el.style.transition = 'opacity .2s'; el.style.opacity = '0'; setTimeout(() => el.remove(), 220); }, type === 'ok' ? 2600 : 4500);
}

// ---------------------------------------------------------------- Muat data & auth
async function reload() {
  try {
    const r = await API.loadAll();
    S.data = r.data;
    if (isAdmin() && !r.admin) {
      S.session = null; S.mode = 'public';
      if (!NAV_PUBLIC.some(n => n.id === S.page)) S.page = 'beranda';
      toast('Sesi admin berakhir. Silakan masuk lagi.', 'err');
    }
    S.fatal = null;
  } catch (e) {
    if (!S.data.pengaturan && !S.data.transaksi.length) S.fatal = { title: 'Gagal memuat data', html: esc(friendlyError(e)) };
    else toast(friendlyError(e), 'err');
  }
  S.loading = false;
  if (!yearsAvailable().includes(S.lap.tahun)) S.lap.tahun = CUR_Y;
  render();
}
async function setSession(session) {
  const wasAdmin = isAdmin();
  S.session = session; S.mode = session ? 'admin' : 'public';
  if (wasAdmin !== isAdmin()) {
    if (!isAdmin() && S.page !== 'login' && !NAV_PUBLIC.some(n => n.id === S.page)) S.page = 'beranda';
    if (isAdmin() && S.page === 'login') S.page = 'beranda';
    S.loading = true; render(); await reload();
  }
}
function setBusy(btn, busy, label) {
  if (!btn) return;
  if (busy) { btn.dataset.orig = btn.innerHTML; btn.disabled = true; btn.innerHTML = label; }
  else if (document.contains(btn)) { btn.disabled = false; btn.innerHTML = btn.dataset.orig || btn.innerHTML; }
}
async function doLogin(form) {
  const username = form.username.value.trim(), password = form.password.value, err = $('#l-err');
  err.textContent = '';
  form.username.classList.toggle('err', !username); form.password.classList.toggle('err', !password);
  if (!username || !password) { err.textContent = 'Username dan kata sandi wajib diisi.'; return; }
  const btn = $('button[type=submit]', form); setBusy(btn, true, 'Memeriksa…');
  try { const session = await API.signIn(username, password); S.page = 'beranda'; await setSession(session); toast('Berhasil masuk sebagai admin.'); }
  catch (e) { err.textContent = friendlyError(e); }
  finally { setBusy(btn, false); }
}
async function doSetup(form) {
  const nama = form.nama.value.trim(), username = form.username.value.trim(), p1 = form.password.value, p2 = form.password2.value, err = $('#l-err');
  err.textContent = '';
  if (!/^[A-Za-z0-9_.-]{3,50}$/.test(username)) { err.textContent = 'Username minimal 3 karakter: huruf, angka, titik, garis bawah, atau strip.'; form.username.classList.add('err'); return; }
  if (p1.length < 8) { err.textContent = 'Kata sandi minimal 8 karakter.'; form.password.classList.add('err'); return; }
  if (p1 !== p2) { err.textContent = 'Ulangi kata sandi tidak sama.'; form.password2.classList.add('err'); return; }
  const btn = $('button[type=submit]', form); setBusy(btn, true, 'Membuat akun…');
  try { const session = await API.setup(nama, username, p1); S.needsSetup = false; S.page = 'beranda'; await setSession(session); toast('Akun admin dibuat. Selamat datang!'); }
  catch (e) { err.textContent = friendlyError(e); if (/sudah dibuat/.test(err.textContent)) { S.needsSetup = false; render(); } }
  finally { setBusy(btn, false); }
}
async function doGantiPassword(form) {
  const err = $('#p-err'); err.textContent = '';
  const lama = form.lama.value, baru = form.baru.value, baru2 = form.baru2.value;
  if (!lama) { err.textContent = 'Isi kata sandi lama.'; return; }
  if (baru.length < 8) { err.textContent = 'Kata sandi baru minimal 8 karakter.'; return; }
  if (baru !== baru2) { err.textContent = 'Ulangi kata sandi baru tidak sama.'; return; }
  const btn = $('button[type=submit]', form); setBusy(btn, true, 'Menyimpan…');
  try { await API.gantiPassword(lama, baru); form.reset(); toast('Kata sandi berhasil diganti.'); }
  catch (e) { err.textContent = friendlyError(e); }
  finally { setBusy(btn, false); }
}
async function doLogout() {
  const ok = await confirmDialog({ title: 'Keluar dari admin?', message: 'Anda akan kembali ke halaman anggota (hanya lihat).', confirmLabel: 'Keluar' });
  if (!ok) return;
  try { await API.signOut(); } catch (e) { toast(friendlyError(e), 'err'); }
  S.page = 'beranda'; await setSession(null); toast('Anda sudah keluar.');
}
window.addEventListener('kas:expired', async () => {
  if (!isAdmin()) return;
  closeModal(); toast('Sesi admin berakhir. Silakan masuk lagi.', 'err');
  S.page = 'login'; await setSession(null);
});

// ---------------------------------------------------------------- Event delegation
ROOT.addEventListener('click', async e => {
  const nav = e.target.closest('[data-nav]');
  if (nav && ROOT.contains(nav) && !nav.closest('#k-modal-root')) { go(nav.dataset.nav); return; }
  const el = e.target.closest('[data-act]'); if (!el || el.disabled) return;
  const act = el.dataset.act, id = el.dataset.id;
  switch (act) {
    case 'refresh': if (!API || S.fatal) { location.reload(); break; } S.loading = !S.data.pengaturan; if (S.fatal) { S.fatal = null; S.loading = true; render(); } await reload(); if (!S.fatal) toast('Data diperbarui.'); break;
    case 'logout': doLogout(); break;
    case 'toggle-pw': { const i = $('#l-pass'); const show = i.type === 'password'; i.type = show ? 'text' : 'password'; el.innerHTML = ico(show ? 'eye-off' : 'eye'); el.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'); icons(); break; }
    case 'trx-new': if (isAdmin()) openTrxForm(null); break;
    case 'trx-edit': if (isAdmin()) openTrxForm(S.data.transaksi.find(t => t.id === id)); break;
    case 'trx-del': {
      if (!isAdmin()) break; const t = S.data.transaksi.find(x => x.id === id); if (!t) break;
      const linked = trxIuranSet().has(t.id);
      const ok = await confirmDialog({ title: 'Hapus transaksi?', message: `<b>${esc(t.keterangan || '-')}</b> (${t.jenis === 'pemasukan' ? '+' : '−'}${rp(t.nominal)}, ${fmtTgl(t.tanggal)}) akan dihapus permanen.${linked ? ' Catatan iuran yang terkait juga ikut dibatalkan.' : ''}`, confirmLabel: 'Hapus Transaksi', danger: true });
      if (!ok) break;
      try { await API.remove('transaksi', id); toast('Transaksi dihapus.'); await reload(); } catch (err) { toast(friendlyError(err), 'err'); }
      break;
    }
    case 'trx-reset': S.trx = { tahun: '', bulan: '', jenis: '', q: '' }; render(); break;
    case 'iuran-year': S.iuranTahun += +el.dataset.d; render(); break;
    case 'iuran-new': if (isAdmin()) openIuranForm({ anggota: el.dataset.anggota, periode: el.dataset.periode }); break;
    case 'iuran-cancel': if (isAdmin()) cancelIuran(id); break;
    case 'bayar-open': if (!isAdmin()) openBayarForm({ anggota: el.dataset.anggota, periode: el.dataset.periode }); break;
    case 'verif-tab': S.verifTab = el.dataset.tab; render(); break;
    case 'verif-lihat': { const p = (S.data.pembayaran || []).find(x => x.id === id); if (p) lihatBukti(p); break; }
    case 'verif-terima': { const p = pembayaranMenunggu().find(x => x.id === id); if (p) terimaPembayaran(p); break; }
    case 'verif-tolak': { const p = pembayaranMenunggu().find(x => x.id === id); if (p) tolakPembayaran(p); break; }
    case 'ang-new': openAnggotaForm(null); break;
    case 'ang-edit': openAnggotaForm(S.data.anggota.find(a => a.id === id)); break;
    case 'ang-del': {
      const a = S.data.anggota.find(x => x.id === id); if (!a) break;
      const ok = await confirmDialog({ title: 'Hapus anggota?', message: `Data <b>${esc(a.nama)}</b> (${esc(a.nia || '-')}) akan dihapus permanen. Jika anggota sudah punya riwayat iuran, ubah statusnya menjadi <b>Nonaktif</b> saja.`, confirmLabel: 'Hapus Anggota', danger: true });
      if (!ok) break;
      try { await API.remove('anggota', id); toast('Anggota dihapus.'); await reload(); }
      catch (err) { const m = friendlyError(err); toast(/dipakai/.test(m) ? 'Anggota ini sudah punya riwayat iuran. Ubah statusnya menjadi Nonaktif saja.' : m, 'err'); }
      break;
    }
    case 'lap-print': window.print(); break;
    case 'lap-csv': exportCSV(); break;
    case 'kat-new': openKategoriForm(null); break;
    case 'kat-edit': openKategoriForm(S.data.kategori.find(k => k.id === id)); break;
    case 'kat-del': {
      const k = S.data.kategori.find(x => x.id === id); if (!k || k.sistem) break;
      const ok = await confirmDialog({ title: 'Hapus kategori?', message: `Kategori <b>${esc(k.nama)}</b> akan dihapus.`, confirmLabel: 'Hapus Kategori', danger: true });
      if (!ok) break;
      try { await API.remove('kategori', id); toast('Kategori dihapus.'); await reload(); }
      catch (err) { const m = friendlyError(err); toast(/dipakai/.test(m) ? 'Kategori masih dipakai transaksi, jadi tidak bisa dihapus.' : m, 'err'); }
      break;
    }
  }
});
ROOT.addEventListener('change', e => {
  const f = e.target.dataset.filter, l = e.target.dataset.lap;
  if (f && f !== 'q') { S.trx[f] = e.target.value; if (f === 'tahun' && !e.target.value) S.trx.bulan = ''; render(); }
  if (l) { S.lap[l] = l === 'tipe' ? e.target.value : +e.target.value; render(); }
});
ROOT.addEventListener('input', e => {
  if (e.target.id === 'ft-q') { S.trx.q = e.target.value; const box = $('#k-trx-list'); if (box) { box.innerHTML = trxListHTML(); icons(); } }
  if (e.target.id === 'fa-q') { S.anggotaQ = e.target.value; const box = $('#k-ang-list'); if (box) { box.innerHTML = anggotaListHTML(); icons(); } }
});
ROOT.addEventListener('submit', async e => {
  if (e.target.id === 'f-login') { e.preventDefault(); doLogin(e.target); }
  if (e.target.id === 'f-setup') { e.preventDefault(); doSetup(e.target); }
  if (e.target.id === 'f-pass') { e.preventDefault(); doGantiPassword(e.target); }
  if (e.target.id === 'f-bayar') { e.preventDefault(); doSimpanBayar(e.target); }
  if (e.target.id === 'f-set') {
    e.preventDefault(); const fd = new FormData(e.target), err = $('#s-err'); err.textContent = '';
    const nama_organisasi = String(fd.get('nama_organisasi')).trim(); if (!nama_organisasi) { err.textContent = 'Nama organisasi wajib diisi.'; return; }
    const nominal = Math.round(Number(fd.get('nominal_iuran_default')) || 0); if (nominal < 0) { err.textContent = 'Nominal iuran tidak boleh negatif.'; return; }
    const btn = $('button[type=submit]', e.target), orig = btn.innerHTML; btn.disabled = true; btn.innerHTML = 'Menyimpan…';
    try {
      await API.savePengaturan({ nama_organisasi, cabang: String(fd.get('cabang')).trim(), ranting: String(fd.get('ranting')).trim(), rayon: String(fd.get('rayon')).trim(), nominal_iuran_default: nominal, nama_bendahara: String(fd.get('nama_bendahara')).trim() });
      toast('Pengaturan tersimpan.'); await reload();
    } catch (er) { err.textContent = friendlyError(er); }
    finally { if (document.contains(btn)) { btn.disabled = false; btn.innerHTML = orig; } }
  }
});

// ---------------------------------------------------------------- PWA
function setupPWA() {
  if (!('serviceWorker' in navigator) || !window.isSecureContext) return; // butuh HTTPS atau localhost
  navigator.serviceWorker.register('sw.js').catch(err => console.info('[PWA] Service worker gagal didaftarkan:', err && err.message));
}

// ---------------------------------------------------------------- Inisialisasi
async function init() {
  document.documentElement.style.overflow = 'hidden';
  setupPWA();
  render();
  API = createPhpAPI();
  try {
    const s = await API.getSession();
    S.needsSetup = !!s.needs_setup;
    S.session = s.admin ? { username: s.username } : null;
    S.mode = s.admin ? 'admin' : 'public';
    await reload();
  } catch (e) {
    S.loading = false;
    S.fatal = { title: 'Gagal terhubung ke server', html: esc(friendlyError(e)) };
    render();
  }
}
init();
</script>
</body>
</html>
