<header>
<div class="wrap">
<div class="hrow">
<button class="burger" id="burger" aria-label="منو">☰</button>
<a class="logo" href="{{ route('home') }}">
<span class="ic"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8"><path d="M12 5.5c-1.8-1.6-4.5-2-6.3-.7C4 6 3.8 8.4 4.6 10.6c.7 2 1 4.4 1.4 6.6.2 1.3.5 3 1.8 3 1.5 0 1.5-2.2 2-3.7.4-1.2 1-2 2.2-2s1.8.8 2.2 2c.5 1.5.5 3.7 2 3.7 1.3 0 1.6-1.7 1.8-3 .4-2.2.7-4.6 1.4-6.6.8-2.2.6-4.6-1.1-5.8-1.8-1.3-4.5-.9-6.3.7Z"/></svg></span>
<span><b>{{ setting('site_name', 'لبخندتجهیز') }}</b><small>{{ setting('site_en', 'LABKHAND | DENTAL SUPPLIES') }}</small></span>
</a>
<form class="search" data-search action="{{ route('search') }}" method="GET" role="search"><input type="search" name="q" value="{{ request('q') }}" placeholder="جستجوی محصول یا برند..." aria-label="جستجو"><button aria-label="جستجو">⌕</button></form>
<div class="hacts">
<button class="hbtn" data-toast="ورود و ثبت‌نام در نسخه نهایی فروشگاه فعال می‌شود." aria-label="ورود یا ثبت‌نام"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c1.4-3.2 4.2-4.8 7.5-4.8s6.1 1.6 7.5 4.8"/></svg><span class="lbl">ورود | ثبت‌نام</span></button>
<a class="hbtn" id="cartBtn" href="{{ route('cart.index') }}" aria-label="سبد خرید"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2.2l2.3 11.2a1.6 1.6 0 0 0 1.6 1.3h8.4a1.6 1.6 0 0 0 1.6-1.3L20.5 8H6"/><circle cx="9.5" cy="20.3" r="1.3" fill="currentColor" stroke="none"/><circle cx="17.5" cy="20.3" r="1.3" fill="currentColor" stroke="none"/></svg><span class="lbl">سبد خرید</span><span class="badge" data-cart>{{ fa_num(\App\Support\Cart::count()) }}</span></a>
</div>
</div>
<form class="search msearch" data-search action="{{ route('search') }}" method="GET" role="search"><input type="search" name="q" value="{{ request('q') }}" placeholder="جستجوی محصول یا برند..." aria-label="جستجو"><button aria-label="جستجو">⌕</button></form>
</div>
<nav class="menu"><div class="wrap">
<a class="catbtn" href="{{ route('home') }}#cats">☰ دسته‌بندی کالاها ▾</a>
<a class="{{ request()->routeIs('home') ? 'on' : '' }}" href="{{ route('home') }}">⌂ صفحه اصلی</a>
<a href="{{ route('home') }}#cats">مواد مصرفی</a><a href="{{ route('home') }}#cats">تجهیزات</a><a href="{{ route('home') }}#cats">ارتودنسی</a><a href="{{ route('home') }}#best">ایمپلنت</a><a href="{{ route('home') }}#brands">برندها</a>
<a class="special" href="{{ route('home') }}#amazing">٪ پیشنهادهای ویژه</a>
</div></nav>
</header>
