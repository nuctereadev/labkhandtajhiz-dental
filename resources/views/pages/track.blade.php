@extends('layouts.app')

@section('title', 'پیگیری سفارش | '.setting('site_name'))

@section('content')
<div class="page-head">
  <div class="crumbs"><a href="{{ route('home') }}">خانه</a> <span>/</span> <span>پیگیری سفارش</span></div>
  <div class="en" style="text-align:right">LABKHAND · ORDER TRACKING</div>
  <h1>پیگیری سفارش</h1>
  <p>شماره سفارش و شماره تماس را وارد کنید.</p>
</div>

<section class="page-sec">
  <form class="form-card track-form" method="GET" action="{{ route('order.track') }}">
    <div class="form-grid">
      <div class="field">
        <label for="number">شماره سفارش</label>
        <input id="number" type="text" name="number" value="{{ old('number', $number) }}" placeholder="LB-..." dir="ltr">
      </div>
      <div class="field">
        <label for="phone">شماره تماس</label>
        <input id="phone" type="tel" name="phone" value="{{ old('phone', $phone) }}" placeholder="۰۹۱۲ ـــ ـــ ـــ">
      </div>
    </div>
    <button class="addBtn" type="submit">جست‌وجوی سفارش</button>
  </form>

  @if ($searched)
    @if ($order)
      <div class="order-box" style="max-width:720px;margin:18px auto 0">
        <div class="order-line"><span>شماره سفارش</span><b dir="ltr">{{ $order->number }}</b></div>
        <div class="order-line"><span>وضعیت</span><b>{{ $order->status_label }}</b></div>
        <div class="order-line"><span>تاریخ ثبت</span><b>{{ $order->created_at->format('Y-m-d H:i') }}</b></div>
        <div class="order-line"><span>مبلغ</span><b>{{ toman($order->total) }} تومان</b></div>
        <div class="order-line"><span>اقلام</span><b>{{ fa_num($order->items()->count()) }} قلم</b></div>
        @foreach ($order->items as $item)
          <div class="order-line"><span>{{ $item->name }} × {{ fa_num($item->qty) }}</span><b>{{ toman($item->total) }} تومان</b></div>
        @endforeach
      </div>
    @else
      <div class="alert alert-err" style="max-width:720px;margin:18px auto 0">سفارشی با این شماره و شماره تماس پیدا نشد.</div>
    @endif
  @endif
</section>
@endsection
