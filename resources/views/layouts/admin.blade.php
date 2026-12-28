<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'پنل مدیریت') | {{ setting('site_name', 'لبخندتجهیز') }}</title>
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
<style>
:root{--blue:#1457e6;--blue2:#0b46c4;--sky:#eaf2ff;--ink:#14213d;--mut:#68738c;--line:#e3e9f4;--danger:#d92d3a;--ok:#159947;--warn:#d97706;--navy:#0d1526;--r:18px}
*{box-sizing:border-box}
body{margin:0;background:#f4f7fc;color:var(--ink);font-family:Vazirmatn,Tahoma,sans-serif;font-size:14.5px;line-height:1.85}
a{color:inherit;text-decoration:none}
button{font-family:inherit}
.shell{display:flex;min-height:100vh;align-items:stretch}
/* sidebar */
.side{width:256px;flex-shrink:0;background:linear-gradient(175deg,#0d1526 0%,#0e2a5c 100%);color:#dbe6ff;padding:18px 14px 22px;display:flex;flex-direction:column;gap:14px;position:sticky;top:0;height:100vh;overflow:auto}
.side .brand{display:flex;align-items:center;gap:10px;padding:4px 6px 12px;border-bottom:1px solid rgba(255,255,255,.09)}
.side .brand .ic{width:44px;height:44px;border-radius:13px;background:#fff;display:grid;place-items:center;flex-shrink:0}
.side .brand b{display:block;color:#fff;font-size:17px;line-height:1.3}
.side .brand small{display:block;font-size:10px;letter-spacing:1.6px;color:#8fa6d6;direction:ltr;text-align:right}
.side .lbl{font-size:10.5px;font-weight:700;color:#7f96c7;letter-spacing:1px;padding:2px 8px}
.side a.nav{display:flex;align-items:center;gap:9px;padding:9px 12px;border-radius:12px;font-weight:600;font-size:13.5px;color:#c9d7f4;transition:.15s}
.side a.nav:hover{background:rgba(255,255,255,.08);color:#fff}
.side a.nav.on{background:linear-gradient(90deg,#2a6df0,#1457e6);color:#fff;box-shadow:0 8px 18px rgba(20,87,230,.35)}
.side .nav .ic{width:24px;text-align:center;font-size:15px}
.side .nav .cnt{margin-inline-start:auto;background:rgba(255,255,255,.14);border-radius:99px;font-size:11px;padding:0 8px}
.side .spacer{flex:1}
.side .foot{display:grid;gap:8px;border-top:1px solid rgba(255,255,255,.09);padding-top:12px}
.side .foot a,.side .foot button{display:flex;align-items:center;justify-content:center;gap:6px;min-height:40px;border-radius:12px;border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.06);color:#fff;font-size:13px;font-weight:700;cursor:pointer;width:100%}
.side .foot a:hover,.side .foot button:hover{background:rgba(255,255,255,.14)}
/* main */
.main{flex:1;min-width:0;display:flex;flex-direction:column}
.topbarA{background:#fff;border-bottom:1px solid var(--line);padding:12px 24px;display:flex;align-items:center;gap:12px;position:sticky;top:0;z-index:15}
.topbarA .crumb{font-size:12px;color:var(--mut)}
.topbarA h1{font-size:17px;margin:0;font-weight:900;line-height:1.4}
.topbarA .spacer{flex:1}
.topbarA .time{font-size:12px;color:var(--mut);white-space:nowrap}
.content{padding:22px 24px 50px;max-width:1240px;width:100%}
h2{font-size:16px;margin:0 0 12px;font-weight:900}
h2.page{font-size:20px;margin:0}
.head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px}
.card{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:18px;box-shadow:0 1px 2px rgba(20,50,120,.03)}
.grid{display:grid;gap:14px}
.cols-4{grid-template-columns:repeat(auto-fit,minmax(200px,1fr))}
.cols-3{grid-template-columns:repeat(auto-fit,minmax(230px,1fr))}
.cols-2{grid-template-columns:repeat(auto-fit,minmax(260px,1fr))}
.stat{display:flex;align-items:center;gap:12px;position:relative;overflow:hidden}
.stat .ic{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;font-size:20px;background:var(--sky);color:var(--blue);flex-shrink:0}
.stat.green .ic{background:#e8f7ec;color:var(--ok)}
.stat.orange .ic{background:#fff5e6;color:var(--warn)}
.stat.purple .ic{background:#efeaff;color:#5b3bd6}
.stat b{display:block;font-size:21px;font-weight:900;line-height:1.3}
.stat span{font-size:12px;color:var(--mut)}
.jump{display:flex;align-items:center;gap:11px;padding:13px 14px;border-radius:15px;border:1px solid var(--line);background:#fff;font-weight:700;transition:.15s}
.jump:hover{border-color:#b9d1fb;box-shadow:0 8px 20px rgba(20,87,230,.08);transform:translateY(-1px)}
.jump .ic{width:38px;height:38px;border-radius:11px;background:var(--sky);color:var(--blue);display:grid;place-items:center;font-size:17px}
.jump small{display:block;color:var(--mut);font-weight:500;font-size:11.5px}
table{width:100%;border-collapse:separate;border-spacing:0;background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden}
th,td{text-align:right;padding:11px 13px;border-bottom:1px solid var(--line);font-size:13px;vertical-align:middle}
th{background:#f4f7fd;font-weight:800;color:#31456f;font-size:12.5px;white-space:nowrap}
tr:last-child td{border-bottom:0}
tbody tr:hover td{background:#fbfdff}
.tbl-wrap{overflow-x:auto;border-radius:16px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:40px;padding:6px 17px;border-radius:999px;border:1px solid var(--line);background:#fff;font-weight:700;font-size:13px;cursor:pointer;font-family:inherit;transition:.15s;white-space:nowrap}
.btn:hover{border-color:#a9c5fb;color:var(--blue)}
.btn-primary{background:linear-gradient(90deg,#1457e6,#2a6df0);border-color:transparent;color:#fff;box-shadow:0 8px 18px rgba(20,87,230,.22)}
.btn-primary:hover{color:#fff;filter:brightness(1.05)}
.btn-danger{color:var(--danger);border-color:#f3cdc9;background:#fff9f9}
.btn-sm{min-height:32px;padding:2px 12px;font-size:12px}
.actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
label{display:block;font-weight:700;font-size:12.5px;margin-bottom:6px;color:#31456f}
input[type=text],input[type=email],input[type=password],input[type=number],input[type=file],textarea,select{width:100%;padding:9px 12px;border:1.5px solid #dbe4f3;border-radius:12px;font:inherit;background:#fff;color:var(--ink);min-height:42px}
input:focus,textarea:focus,select:focus{outline:0;border-color:var(--blue);box-shadow:0 0 0 3px rgba(20,87,230,.1)}
textarea{min-height:96px;resize:vertical;line-height:1.9}
.field{margin-bottom:14px}
.field.full{grid-column:1/-1}
.form-grid{display:grid;gap:0 16px;grid-template-columns:repeat(auto-fit,minmax(250px,1fr))}
.status{background:#e8f7ec;border:1px solid #bfe6ca;color:#176b34;padding:10px 15px;border-radius:13px;margin-bottom:16px;font-weight:700;font-size:13.5px}
.errors{background:#fdecea;border:1px solid #f6cfcb;color:#a0231c;padding:10px 14px;border-radius:13px;margin-bottom:16px;font-size:13.5px}
.errors ul{margin:0;padding-inline-start:18px}
.muted{color:var(--mut);font-size:12px}
.pill{display:inline-block;padding:2px 10px;border-radius:20px;font-size:11.5px;font-weight:800;background:var(--sky);color:var(--blue2);white-space:nowrap}
.pill.pending{background:#fff5e0;color:#8a5a00}
.pill.paid{background:#e8f6ff;color:#005a8a}
.pill.sent{background:#efe9ff;color:#4a2a8a}
.pill.done{background:#e8f7ec;color:#1e6b31}
.pill.canceled{background:#fdecea;color:#a0231c}
.pill.off{background:#fdecea;color:#b3261e}
.pager{display:flex;gap:6px;justify-content:center;margin-top:18px;font-size:12.5px;flex-wrap:wrap}
.pager a,.pager span{padding:5px 11px;border:1px solid var(--line);border-radius:999px;background:#fff}
.pager .active span{background:var(--blue);color:#fff;border-color:var(--blue)}
.check{display:flex;align-items:center;gap:8px;font-weight:600;font-size:13.5px;padding:10px 12px;border:1.5px solid #dbe4f3;border-radius:12px;cursor:pointer}
.check input{width:auto;min-height:auto;accent-color:var(--blue)}
.thumb{width:46px;height:46px;object-fit:cover;background:var(--sky);border-radius:11px;border:1px solid var(--line)}
.img-prev{width:120px;height:84px;object-fit:cover;border-radius:12px;border:1px solid var(--line);margin-bottom:8px;background:var(--sky)}
.login-wrap{min-height:100vh;display:grid;place-items:center;padding:20px;background:radial-gradient(circle at 20% 10%,#e3edff,transparent 45%),radial-gradient(circle at 85% 85%,#dbe9ff,transparent 45%),#f4f7fc}
.login{width:min(400px,100%);background:#fff;border:1px solid var(--line);border-radius:24px;padding:28px;box-shadow:0 24px 50px rgba(20,60,140,.12)}
.login .brand{display:flex;align-items:center;gap:10px;margin-bottom:18px}
.login .brand .ic{width:48px;height:48px;border-radius:14px;background:var(--blue);display:grid;place-items:center}
.login .brand b{display:block;font-size:19px;font-weight:900;line-height:1.3}
.login .brand small{font-size:10px;color:var(--mut);letter-spacing:1.5px}
.login h1{font-size:18px;margin:0 0 14px;font-weight:900}
.login .btn{width:100%;min-height:46px;margin-top:6px}
.login .back{display:block;text-align:center;font-size:12.5px;color:var(--mut);margin-top:14px}
.nav-toggle{display:none}
@media(max-width:980px){
  .shell{flex-direction:column}
  .side{width:100%;height:auto;position:static;padding:10px 12px;flex-direction:row;flex-wrap:wrap;align-items:center;gap:8px}
  .side .brand{border-bottom:0;padding:0 4px;flex:1}
  .side .brand small{display:none}
  .side .brand .ic{width:36px;height:36px;border-radius:10px}
  .side .lbl{display:none}
  .side .spacer{display:none}
  .side nav{display:flex;flex-wrap:wrap;gap:4px;width:100%;order:3}
  .side a.nav{padding:7px 11px;font-size:12.5px}
  .side .nav .cnt{display:none}
  .side .foot{flex-direction:row;border-top:0;padding-top:0;margin-inline-start:auto;width:auto;display:flex}
  .side .foot a,.side .foot button{min-height:36px;padding:0 12px;width:auto}
  .side .foot .hide-m{display:none}
  .topbarA{padding:10px 14px;position:static}
  .content{padding:16px 14px 40px}
  .topbarA .time{display:none}
  .stat b{font-size:18px}
}
</style>
</head>
<body>
@auth
<div class="shell">
  <aside class="side">
    <a class="brand" href="{{ route('admin.dashboard') }}">
      <span class="ic"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#1457e6" stroke-width="1.8"><path d="M12 5.5c-1.8-1.6-4.5-2-6.3-.7C4 6 3.8 8.4 4.6 10.6c.7 2 1 4.4 1.4 6.6.2 1.3.5 3 1.8 3 1.5 0 1.5-2.2 2-3.7.4-1.2 1-2 2.2-2s1.8.8 2.2 2c.5 1.5.5 3.7 2 3.7 1.3 0 1.6-1.7 1.8-3 .4-2.2.7-4.6 1.4-6.6.8-2.2.6-4.6-1.1-5.8-1.8-1.3-4.5-.9-6.3.7Z"/></svg></span>
      <span><b>{{ setting('site_name', 'لبخندتجهیز') }}</b><small>LABKHAND ADMIN</small></span>
    </a>
    <div class="lbl">مدیریت فروش</div>
    <nav style="display:grid;gap:3px">
      <a class="nav {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" href="{{ route('admin.dashboard') }}"><span class="ic">▦</span> داشبورد</a>
      <a class="nav {{ request()->routeIs('admin.orders.*') ? 'on' : '' }}" href="{{ route('admin.orders.index') }}"><span class="ic">🛒</span> سفارش‌ها <span class="cnt">{{ fa_num(\App\Models\Order::where('status', 'pending')->count()) }}</span></a>
    </nav>
    <div class="lbl">محتوای سایت</div>
    <nav style="display:grid;gap:3px">
      @foreach (config('admin.resources') as $key => $res)
        <a class="nav {{ request()->is('admin/content/'.$key.'*') ? 'on' : '' }}" href="{{ route('admin.resources.index', $key) }}"><span class="ic">•</span> {{ $res['label'] }} <span class="cnt">{{ fa_num($res['model']::count()) }}</span></a>
      @endforeach
      <a class="nav {{ request()->routeIs('admin.settings.*') ? 'on' : '' }}" href="{{ route('admin.settings.edit') }}"><span class="ic">⚙</span> تنظیمات سایت</a>
    </nav>
    <div class="spacer"></div>
    <div class="foot">
      <a href="{{ route('home') }}" target="_blank"><span>↗</span> دیدن سایت</a>
      <form method="POST" action="{{ route('admin.logout') }}" style="width:100%">@csrf
        <button type="submit">خروج از حساب</button>
      </form>
    </div>
  </aside>

  <div class="main">
    <div class="topbarA">
      <div>
        <div class="crumb">پنل مدیریت / @yield('title', 'داشبورد')</div>
        <h1>@yield('title', 'داشبورد')</h1>
      </div>
      <div class="spacer"></div>
      <span class="time">{{ fa_num(now()->format('Y/m/d')) }}</span>
    </div>
    <div class="content">
      @if (session('status'))
        <div class="status">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
      @endif
      @yield('content')
    </div>
  </div>
</div>
@else
<div class="login-wrap">
  <div style="width:min(400px,100%)">
    @if ($errors->any())
      <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
  </div>
</div>
@endauth
</body>
</html>
