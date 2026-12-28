<!-- brands -->
<section class="blk" id="brands">
<div class="secHead">
<div><h2>{!! setting('brands_title') !!}</h2>
<p class="sub">{{ setting('brands_sub') }}</p></div>
<div style="display:flex;align-items:center;gap:16px">
<div style="text-align:center"><div class="bigNum">{{ setting('brands_count', '۴۰+') }}</div><div style="font-size:12px;color:var(--mut);font-weight:700">{!! setting('brands_count_label') !!}</div></div>
<a class="allLink" href="#brands">{{ setting('brands_all_label') }}</a></div>
</div>
<div class="brandGrid" id="brandGrid">
@foreach ($brands as $brand)
  <a class="brandCard{{ $brand->is_featured ? ' on' : '' }}" href="{{ route('brand', $brand) }}"><b>{{ $brand->name }}</b><span>{{ $brand->products_label }}</span></a>
@endforeach
</div>
</section>
