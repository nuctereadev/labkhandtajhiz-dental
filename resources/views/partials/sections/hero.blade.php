@php($first = $slides->first())
<!-- hero -->
<div class="heroGrid">
<div class="hero">
<div class="txt">
<span class="tag" id="heroTag">{{ $first->tag ?? '＋ تازه‌های لبخندتجهیز' }}</span>
<h1 id="heroTitle">{!! $first->title ?? 'قالب‌گیری دقیق،<br>با کاوکس اوتلاین' !!}</h1>
<p id="heroText">{{ $first->text ?? '' }}</p>
<div class="price">شروع قیمت از <b id="heroPrice">{{ $first->price_from ?? '' }}</b></div>
<a class="btn" id="heroBtn" href="{{ $first->link ?: '#amazing' }}">{{ $first->button_label ?: 'مشاهده و خرید ←' }}</a>
</div>
<div class="pic"><img id="heroImg" src="{{ asset('images/'.($first->image ?? 'hero.jpg')) }}" alt="{{ $first->title ? strip_tags($first->title) : 'تازه‌های لبخندتجهیز' }}"></div>
<div class="heroNav"><button data-hero="-1" aria-label="قبلی">→</button><button data-hero="1" aria-label="بعدی">←</button><span id="heroNum">{{ fa_num(str_pad((string) max(1, $slides->count()), 2, '0', STR_PAD_LEFT)) }} / {{ fa_num(str_pad((string) max(1, $slides->count()), 2, '0', STR_PAD_LEFT)) }}</span></div>
</div>
<div class="sideCards">
<div class="card">
<div class="dealTop"><b><span class="fire">◉</span> پیشنهاد امروز</b><div class="count" data-count></div></div>
@if ($deal)
<div class="dealBody">
<img src="{{ asset('images/'.($deal->image ?: 'p-gloves.jpg')) }}" alt="{{ $deal->name }}">
<div>
<div class="brandEn">{{ $deal->brand?->name }}</div>
<h3><a href="{{ route('product', $deal) }}">{{ $deal->name }}</a> @if ($deal->discount)<span class="off">{{ fa_num($deal->discount) }}٪</span>@endif</h3>
<div>@if ($deal->old_price)<span class="old">{{ toman($deal->old_price) }}</span> @endif<span class="priceNow">{{ toman($deal->price) }} <small>تومان</small></span></div>
</div></div>
<div class="stock"><i style="width:{{ $deal->sold_percent }}%"></i></div>
<div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
<span class="stockTxt">{{ fa_num($deal->sold_percent) }}٪ ظرفیت امروز فروخته شد</span>
<button class="addBtn" data-add="{{ $deal->name }}" data-url="{{ route('cart.add', $deal) }}">افزودن ＋</button>
</div>
@endif
</div>
<div class="card">
<b>{{ setting('tier_title') }}</b>
<p class="desc" style="margin:2px 0 0;font-size:12.5px">{{ setting('tier_desc') }}</p>
<div class="bars">
<div><i><b>{{ setting('tier1_discount') }}</b></i><span dir="ltr">{{ setting('tier1_min') }}</span></div>
<div><i><b>{{ setting('tier2_discount') }}</b></i><span dir="ltr">{{ setting('tier2_min') }}</span></div>
<div><i><b>{{ setting('tier3_discount') }}</b></i><span dir="ltr">{{ setting('tier3_min') }}</span></div>
</div>
<button class="btn blue" style="margin-top:8px" data-toast="لیست خرید عمده‌ی مصرفی‌های مطب به‌زودی اینجا باز می‌شود.">{{ setting('tier_cta') }}</button>
</div>
</div>
</div>
