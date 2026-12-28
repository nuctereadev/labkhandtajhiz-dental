@props(['product'])

@php($brand = $product->brand?->name)
<article class="prod">
  <a class="ph" href="{{ route('product', $product) }}">
    <img loading="lazy" src="{{ asset('images/'.($product->image ?: 'p-gloves.jpg')) }}" alt="{{ $product->name }}">
    @if ($product->discount)<span class="off">{{ fa_num($product->discount) }}٪</span>@endif
    @if ($product->is_new)<span class="newTag">● جدید</span>@endif
  </a>
  <div class="brandEn">{{ $brand }}</div>
  <h3><a href="{{ route('product', $product) }}">{{ $product->name }}</a></h3>
  @if (count($product->chips_array))
    <div class="chips">@foreach ($product->chips_array as $chip)<span class="chip">{{ $chip }}</span>@endforeach</div>
  @endif
  <div class="avail{{ $product->is_low_stock ? ' low' : '' }}">● {{ $product->avail_label ?: 'موجود در انبار تهران' }}</div>
  <div class="foot">
    <div>
      @if ($product->old_price)<div class="old">{{ toman($product->old_price) }}</div>@endif
      <div class="priceNow">{{ toman($product->price) }} <small>تومان</small></div>
    </div>
    <button class="addBtn" data-add="{{ $product->name }}" data-url="{{ route('cart.add', $product) }}">افزودن ＋</button>
  </div>
</article>
