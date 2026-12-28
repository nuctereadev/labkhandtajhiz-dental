@extends('layouts.app')

@section('title', $title.' | '.setting('site_name'))
@section('description', $subtitle ?? $title)

@section('content')
<div class="page-head">
  <div class="crumbs">
    @foreach ($crumbs as $crumb)
      @if (! empty($crumb['url']))
        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a> <span>/</span>
      @else
        <span>{{ $crumb['label'] }}</span>
      @endif
    @endforeach
  </div>
  <div class="en" style="text-align:right">LABKHAND · SHOP</div>
  <h1>{{ $title }}</h1>
  @if (! empty($subtitle))<p>{{ $subtitle }}</p>@endif
</div>

<section class="page-sec">
  @if ($products->count())
    <div class="prod-grid">
      @foreach ($products as $product)
        <x-product-card :product="$product" />
      @endforeach
    </div>
  @else
    <div class="empty">
      <h2>محصولی پیدا نشد</h2>
      <p>عبارت دیگری امتحان کنید یا از دسته‌بندی‌ها یکی را انتخاب کنید.</p>
      <a class="btn blue" href="{{ route('home') }}" style="margin-top:14px">بازگشت به خانه</a>
    </div>
  @endif
</section>
@endsection
