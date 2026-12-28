<!-- specialty -->
<section class="blk" id="spec">
<div class="secHead">
<div><h2>{!! setting('spec_title') !!}</h2>
<p class="sub">{{ setting('spec_sub') }}</p></div>
<a class="allLink" href="#spec">{{ setting('spec_all_label') }}</a>
</div>
<div id="specList">
@foreach ($specialties as $s)
@php($f = $s->featured)
@continue(! $f)
<article class="spec">
<div><div class="brandEn" style="text-align:right">▦ {{ $s->items_label }}</div><h3>{{ $s->title }}</h3><a class="allLink" style="margin-top:12px" href="{{ route('search', ['q' => $s->title]) }}">مشاهده‌ی همه‌ی کالاهای {{ $s->title }} ←</a></div>
<div class="feat"><img src="{{ asset('images/'.($f->image ?: 'p-paste.jpg')) }}" alt="{{ $f->name }}"><div><span class="chip">انتخاب اول دندانپزشکان</span><h3 style="font-size:16px;margin:6px 0">{{ $f->name }}</h3><div>@if ($f->old_price)<span class="old">{{ toman($f->old_price) }}</span> @endif @if ($f->discount)<span class="off">{{ fa_num($f->discount) }}٪</span>@endif</div><div class="priceNow">{{ toman($f->price) }} <small>تومان</small></div><button class="addBtn" data-add="{{ $f->name }}" data-url="{{ route('cart.add', $f) }}" style="margin-top:8px">افزودن ＋</button></div></div>
<div>
@foreach ($s->minis() as $p)
<div class="mini"><img src="{{ asset('images/'.($p->image ?: 'p-gloves.jpg')) }}" alt="{{ $p->name }}"><div><div class="brandEn">{{ $p->brand?->name }}</div><h4><a href="{{ route('product', $p) }}">{{ $p->name }}</a></h4><b style="font-size:13px">{{ toman($p->price) }} تومان</b></div><button class="addPlus" data-add="{{ $p->name }}" data-url="{{ route('cart.add', $p) }}" aria-label="افزودن">＋</button></div>
@endforeach
</div></article>
@endforeach
</div>
</section>
