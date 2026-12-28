@extends('layouts.app')

@section('title', 'سبد خرید | '.setting('site_name'))

@section('content')
<div class="page-head">
  <div class="crumbs"><a href="{{ route('home') }}">خانه</a> <span>/</span> <span>سبد خرید</span></div>
  <div class="en" style="text-align:right">LABKHAND · CART</div>
  <h1>سبد خرید</h1>
</div>

<section class="page-sec">
  @if (session('status'))
    <div class="alert alert-ok">{{ session('status') }}</div>
  @endif

  @if (count($lines) === 0)
    <div class="empty">
      <h2>سبد خرید خالی است</h2>
      <p>از فروشگاه لبخندتجهیز محصول انتخاب کنید و به سبد اضافه کنید.</p>
      <a class="btn blue" href="{{ route('home') }}" style="margin-top:14px">رفتن به فروشگاه</a>
    </div>
  @else
    <div class="cart-grid">
      <div class="cart-list">
        @foreach ($lines as $line)
          <div class="cart-row">
            <a href="{{ route('product', $line['product']) }}"><img src="{{ asset('images/'.($line['product']->image ?: 'p-gloves.jpg')) }}" alt="{{ $line['product']->name }}"></a>
            <div>
              <h3><a href="{{ route('product', $line['product']) }}">{{ $line['product']->name }}</a></h3>
              <div class="brand-row">{{ $line['product']->brand?->name }}</div>
              <form class="qty" method="POST" action="{{ route('cart.update', $line['product']) }}">
                @csrf
                <input type="number" name="qty" value="{{ $line['qty'] }}" min="1" max="20" aria-label="تعداد">
                <button type="submit">به‌روزرسانی</button>
              </form>
              <form method="POST" action="{{ route('cart.remove', $line['product']) }}">
                @csrf @method('DELETE')
                <button class="line-danger" type="submit">حذف از سبد</button>
              </form>
            </div>
            <div class="price">{{ toman($line['total']) }} <small>تومان</small></div>
          </div>
        @endforeach
      </div>

      <aside class="cart-summary">
        <h2>خلاصه سفارش</h2>
        <div class="sum-row"><span>جمع کالاها</span><b>{{ toman($subtotal) }} تومان</b></div>
        <div class="sum-row"><span>هزینه ارسال</span><b>{{ $shipping === 0 ? 'رایگان' : toman($shipping).' تومان' }}</b></div>
        <div class="sum-total"><span>مبلغ قابل پرداخت</span><span>{{ toman($total) }} تومان</span></div>
        <a class="btn blue" href="{{ route('checkout') }}">ادامه و ثبت سفارش</a>
        <div class="free-note">{{ setting('free_shipping_note') }}</div>
      </aside>
    </div>
  @endif
</section>
@endsection
