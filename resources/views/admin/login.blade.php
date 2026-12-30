@extends('layouts.admin')

@section('title', 'ورود')

@section('content')
<form class="login" method="POST" action="{{ route('admin.login.attempt') }}">
  @csrf
  <div class="brand">
    <span class="ic"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8"><path d="M12 5.5c-1.8-1.6-4.5-2-6.3-.7C4 6 3.8 8.4 4.6 10.6c.7 2 1 4.4 1.4 6.6.2 1.3.5 3 1.8 3 1.5 0 1.5-2.2 2-3.7.4-1.2 1-2 2.2-2s1.8.8 2.2 2c.5 1.5.5 3.7 2 3.7 1.3 0 1.6-1.7 1.8-3 .4-2.2.7-4.6 1.4-6.6.8-2.2.6-4.6-1.1-5.8-1.8-1.3-4.5-.9-6.3.7Z"/></svg></span>
    <span><b>{{ setting('site_name', 'لبخندتجهیز') }}</b><small>LABKHAND | DENTAL SUPPLIES</small></span>
  </div>
  <h1>ورود به پنل مدیریت</h1>
  <div class="field">
    <label for="email">ایمیل</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus dir="ltr">
  </div>
  <div class="field">
    <label for="password">رمز عبور</label>
    <input id="password" type="password" name="password" required dir="ltr">
  </div>
  <label class="check"><input type="checkbox" name="remember" value="1"> مرا به خاطر بسپار</label>
  <button class="btn btn-primary" type="submit">ورود به پنل</button>
  <a class="back" href="{{ route('home') }}">← بازگشت به فروشگاه</a>
  @if (\App\Support\DemoSandbox::enabled())
  <div dir="rtl" style="margin-top:16px;padding:14px 16px;border:1px dashed #b9a88f;border-radius:14px;background:#fbf6ee;font-size:12.5px;line-height:2;color:#4a3b2a;text-align:right">
    <b style="display:block;font-size:13px;margin-bottom:2px">ورود نمایشی (بدون دیتابیس)</b>
    هر تغییری که در پنل بدهید فقط در همین مرورگر می‌ماند و برای دیگران نمایش داده نمی‌شود.
    <div>ایمیل: <code dir="ltr">{{ \App\Support\DemoSandbox::DEMO_EMAIL }}</code> &nbsp;|&nbsp; رمز: <code dir="ltr">{{ \App\Support\DemoSandbox::DEMO_PASSWORD }}</code></div>
    <button type="button" onclick="var f=this.closest('form')||this.form||document.querySelector('.login-form form')||document.querySelector('form');f.email.value='{{ \App\Support\DemoSandbox::DEMO_EMAIL }}';f.password.value='{{ \App\Support\DemoSandbox::DEMO_PASSWORD }}';f.submit();" style="width:100%;margin-top:8px;padding:9px 12px;border:0;border-radius:10px;background:#2f2a24;color:#fff;font:inherit;font-weight:700;cursor:pointer">ورود سریع با حساب دمو</button>
  </div>
  @endif
</form>
@endsection
