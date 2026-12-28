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
</form>
@endsection
