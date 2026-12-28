<!-- amazing -->
<section class="amazing" id="amazing">
<div class="grid">
<div>
<span class="tag" style="background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.35);padding:3px 12px;border-radius:99px;font-size:12px;font-weight:700">{{ setting('amazing_kicker', '◷ فقط تا پایان امروز') }}</span>
<h2>{!! setting('amazing_title') !!}</h2>
<p style="color:#dbe9ff;font-size:13px;text-align:right;margin:0">{{ setting('amazing_text') }}</p>
<div class="count" data-count style="margin-top:14px"></div>
<div class="lbl"><span>ثانیه</span><span>دقیقه</span><span>ساعت</span></div>
<a class="btn" href="#new">مشاهده همه ←</a>
</div>
<div class="track" id="amazingTrack" style="padding-bottom:4px">
@foreach ($amazing as $p)
<article class="pCard">
<div class="ph">
<a class="ph-link" href="{{ route('product', $p) }}"><img src="{{ asset('images/'.($p->image ?: 'p-gloves.jpg')) }}" alt="{{ $p->name }}"></a>
@if ($p->discount)<span class="off">{{ fa_num($p->discount) }}٪</span>@endif
<button class="fav" aria-label="علاقه‌مندی">♡</button>
</div>
<h3><a href="{{ route('product', $p) }}">{{ $p->name }}</a></h3>
<div class="stock"><i style="width:{{ $p->sold_percent }}%"></i></div>
<div class="stockTxt">{{ fa_num($p->sold_percent) }}٪ فروخته شده</div>
<div class="pRow">
<div>
@if ($p->old_price)<div class="old">{{ toman($p->old_price) }}</div>@endif
<div class="priceNow">{{ toman($p->price) }} <small>تومان</small></div>
</div>
<button class="addPlus" data-add="{{ $p->name }}" data-url="{{ route('cart.add', $p) }}" aria-label="افزودن به سبد">＋</button>
</div>
</article>
@endforeach
</div>
</div>
</section>
