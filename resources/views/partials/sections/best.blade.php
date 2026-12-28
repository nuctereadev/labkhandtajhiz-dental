<!-- best sellers -->
<section class="blk" id="best">
<div class="secHead">
<div><h2>{!! setting('best_title') !!}</h2>
<p class="sub">{{ setting('best_sub') }}</p></div>
<div class="navBtns"><span class="navArrows"><button data-scroll="bestList" data-dir="1" aria-label="قبلی">→</button><button class="fill" data-scroll="bestList" data-dir="-1" aria-label="بعدی">←</button></span></div>
</div>
<div class="bestGrid">
<div class="sideCats" id="sideCats">
@foreach ($bestCategories as $c)
  <button class="{{ $loop->first ? 'on' : '' }}" data-bc="{{ $c->id }}">▦ {{ $c->name }}<small>{{ $c->items_label }}</small></button>
@endforeach
</div>
<div class="bestList" id="bestList">
@foreach ($bestCategories as $c)
<div class="bestGroup" data-bc-group="{{ $c->id }}" @if (! $loop->first) style="display:none" @endif>
@foreach ($bestGroups[$c->id] ?? [] as $p)
<article class="hCard">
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
@endforeach
</div>
@if ($implant)
<div class="implantBanner">
<img src="{{ asset('images/'.($implant->image ?: 'banner-implant.jpg')) }}" alt="ایمپلنت دندان سه‌بعدی">
<div class="in">
<p style="margin:0;font-size:12px;color:#cfe2ff">{{ $implant->text }}</p>
<h3>{{ $implant->title }}</h3>
<div>شروع قیمت از <b style="font-size:19px">{{ $implant->price_label }}</b></div>
<div class="chips" style="margin:10px 0">@foreach ($implant->chips_array as $chip)<span class="chip">{{ $chip }}</span>@endforeach</div>
<a class="btn" href="{{ $implant->link ?: '#brands' }}" style="margin-top:2px">{{ $implant->button_label ?: 'مشاهده بیشتر ←' }}</a>
</div></div>
@endif
</div>
</section>
