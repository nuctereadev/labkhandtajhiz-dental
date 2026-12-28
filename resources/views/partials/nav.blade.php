<div class="drawer" id="drawer"><div class="panel">
<div style="display:flex;justify-content:space-between;align-items:center"><b style="font-size:18px">{{ setting('site_name', 'لبخندتجهیز') }}</b><button id="drawerX" style="font-size:20px;width:44px">✕</button></div>
<a href="{{ route('home') }}">صفحه اصلی</a>
<a href="{{ route('home') }}#cats">دسته‌بندی کالاها</a>
@foreach (\App\Models\Category::active()->get() as $drawerCat)
  <a href="{{ route('category', $drawerCat) }}" style="padding-inline-start:22px;font-weight:600">{{ $drawerCat->name }}</a>
@endforeach
<a href="{{ route('home') }}#brands">برندها</a>
<a href="{{ route('home') }}#amazing" style="color:#d97706">پیشنهادهای ویژه</a>
<a href="{{ route('home') }}#blog">وبلاگ</a>
<a href="{{ route('order.track') }}">پیگیری سفارش</a>
<a href="{{ route('home') }}#consult">مشاوره تخصصی خرید</a>
</div></div>
