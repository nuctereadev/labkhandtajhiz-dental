@extends('layouts.app')

@section('title', $product->name.' | '.setting('site_name'))
@section('description', $product->description ?: $product->name)

@section('content')
<section class="page-sec">
  <div class="crumbs">
    @foreach ($crumbs as $crumb)
      @if (! empty($crumb['url']))
        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a> <span>/</span>
      @else
        <span>{{ $crumb['label'] }}</span>
      @endif
    @endforeach
  </div>

  <div class="pd">
    <div class="pd-img">
      <img src="{{ asset('images/'.($product->image ?: 'p-gloves.jpg')) }}" alt="{{ $product->name }}">
      @if ($product->discount)<span class="off pd-off">{{ fa_num($product->discount) }}٪ تخفیف</span>@endif
    </div>
    <div class="pd-info">
      <div class="brand-line">
        <b>{{ $product->brand?->name }}</b>
        <span>☆ {{ $product->rating }} ({{ fa_num($product->votes) }} نظر)</span>
        <span>کد: {{ fa_num($product->id) }}</span>
      </div>
      <h1>{{ $product->name }}</h1>
      <p class="desc">{{ $product->description ?: 'کالای اصل با ضمانت اصالت؛ ارسال بسته‌بندی ایمن به سراسر کشور.' }}</p>

      @if (count($product->chips_array))
        <div class="chips pd-chips">@foreach ($product->chips_array as $chip)<span class="chip">{{ $chip }}</span>@endforeach</div>
      @endif

      <div class="pd-price">
        <div class="now">{{ toman($product->price) }} <small>تومان</small></div>
        @if ($product->old_price)
          <s>{{ toman($product->old_price) }}</s>
        @endif
      </div>

      <div class="stock" style="max-width:280px"><i style="width:{{ $product->sold_percent }}%"></i></div>
      <div class="stockTxt">{{ fa_num($product->sold_percent) }}٪ فروخته شده</div>

      <div class="pd-meta">
        <span>دسته‌بندی: <b>{{ $product->category?->name ?? '—' }}</b></span>
        <span>موجودی: <b>{{ $product->stock > 0 ? ($product->avail_label ?: 'موجود در انبار') : 'ناموجود' }}</b></span>
      </div>

      <div class="pd-actions">
        <button class="addBtn pd-add" data-add="{{ $product->name }}" data-url="{{ route('cart.add', $product) }}" @disabled($product->stock < 1)>افزودن به سبد خرید ＋</button>
        <a class="allLink" href="{{ $product->category ? route('category', $product->category) : route('home') }}">دیدن محصولات مشابه</a>
        <a class="allLink" href="{{ route('cart.index') }}">مشاهده‌ی سبد خرید</a>
      </div>
      <div class="pd-note">{{ setting('free_shipping_note') }} · ضمانت اصالت همه کالاها</div>
    </div>
  </div>

  @if ($related->count())
    <div class="pd-related">
      <div class="secHead"><div><h2>محصولات <span class="hl">مرتبط</span></h2></div></div>
      <div class="prod-grid">
        @foreach ($related as $item)
          <x-product-card :product="$item" />
        @endforeach
      </div>
    </div>
  @endif
</section>
@endsection
