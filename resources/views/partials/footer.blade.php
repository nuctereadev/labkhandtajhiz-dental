<footer>
<div class="wrap">
<div class="fGrid">
<div>
<a class="logo" href="{{ route('home') }}" style="color:#fff">
<span class="ic" style="background:#fff;color:var(--blue)"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="#1457e6" stroke-width="1.8"><path d="M12 5.5c-1.8-1.6-4.5-2-6.3-.7C4 6 3.8 8.4 4.6 10.6c.7 2 1 4.4 1.4 6.6.2 1.3.5 3 1.8 3 1.5 0 1.5-2.2 2-3.7.4-1.2 1-2 2.2-2s1.8.8 2.2 2c.5 1.5.5 3.7 2 3.7 1.3 0 1.6-1.7 1.8-3 .4-2.2.7-4.6 1.4-6.6.8-2.2.6-4.6-1.1-5.8-1.8-1.3-4.5-.9-6.3.7Z"/></svg></span>
<span><b>{{ setting('site_name', 'لبخندتجهیز') }}</b><small style="color:#8fa0c2">{{ setting('site_en', 'LABKHAND | DENTAL SUPPLIES') }}</small></span>
</a>
<p>{{ setting('address') }}</p>
<p dir="ltr" style="text-align:right">{{ setting('email', 'support@labkhandtajhiz.ir') }}</p>
<div class="social">
<a href="{{ setting('instagram', '#') }}" aria-label="اینستاگرام">◎</a><a href="{{ setting('telegram', '#') }}" aria-label="تلگرام">➤</a><a href="{{ setting('whatsapp', '#') }}" aria-label="واتس‌اپ">☏</a><a href="{{ setting('linkedin', '#') }}" aria-label="لینکدین">in</a>
</div>
</div>
<div><h4>دسته‌بندی‌ها</h4>
@foreach (\App\Models\Category::active()->take(5)->get() as $footCat)
  <a href="{{ route('category', $footCat) }}">{{ $footCat->name }}</a>
@endforeach
</div>
<div><h4>{{ setting('site_name', 'لبخندتجهیز') }}</h4>
<a href="{{ route('home') }}#consult">درباره‌ی ما</a><a href="{{ route('home') }}#blog">مجله‌ی {{ setting('site_name', 'لبخندتجهیز') }}</a><a href="{{ route('home') }}#brands">همکاری با برندها</a><a href="{{ route('home') }}#consult">فرصت‌های شغلی</a><a href="{{ route('home') }}#consult">تماس با ما</a>
</div>
<div><h4>خدمات مشتریان</h4>
<a href="{{ route('order.track') }}">پیگیری سفارش</a><a href="{{ route('home') }}#consult">شرایط بازگشت کالا</a><a href="{{ route('home') }}#consult">روش‌های ارسال</a><a href="{{ route('home') }}#consult">پرسش‌های متداول</a><a href="{{ route('home') }}#consult">حریم خصوصی</a>
</div>
<div><h4>مجوزها</h4>
<div class="trust"><div>🛡<br>{{ setting('trust_1', 'اینماد') }}</div><div>🛡<br>{{ setting('trust_2', 'ساماندهی') }}</div></div>
<p>{{ setting('trust_text') }}</p>
</div>
</div>
<div class="copy">{{ setting('copyright', '© ۱۴۰۵ لبخندتجهیز — تمامی حقوق محفوظ است.') }}</div>
</div>
</footer>
