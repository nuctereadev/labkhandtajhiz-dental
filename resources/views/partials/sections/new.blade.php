<!-- new arrivals -->
<section class="blk" id="new">
<div class="secHead">
<div><h2>{!! setting('new_title') !!}</h2>
<p class="sub">{{ setting('new_sub') }}</p></div>
<div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
<div style="text-align:center"><div class="bigNum">{{ setting('new_count', '۲۴') }}</div><div style="font-size:12px;color:var(--mut);font-weight:700">{!! setting('new_count_label') !!}</div></div>
<div class="tabs" id="newTabs">
<button data-period="today">امروز</button>
<button class="on" data-period="week">این هفته</button>
<button data-period="month">این ماه</button>
</div></div>
</div>
<div class="track newTrack" id="newTrack">
@foreach ($newProducts as $p)
<article class="hCard" data-period="{{ $p->period }}">
<span class="newTag">● جدید</span>
<img src="{{ asset('images/'.($p->image ?: 'p-gloves.jpg')) }}" alt="{{ $p->name }}">
<div style="flex:1;min-width:0">
<div class="brandEn">{{ $p->brand?->name }}</div>
<h3><a href="{{ route('product', $p) }}">{{ $p->name }}</a></h3>
<div class="chips">@foreach ($p->chips_array as $chip)<span class="chip">{{ $chip }}</span>@endforeach</div>
<div class="avail{{ $p->is_low_stock ? ' low' : '' }}">● {{ $p->avail_label ?: 'موجود در انبار تهران' }}</div>
<div class="foot"><span class="priceNow">{{ toman($p->price) }} <small>تومان</small></span><button class="addBtn" data-add="{{ $p->name }}" data-url="{{ route('cart.add', $p) }}">افزودن ＋</button></div>
</div>
</article>
@endforeach
</div>
<div style="text-align:center;margin-top:6px"><a class="allLink" href="#new">{{ setting('new_all_label') }}</a></div>
</section>
