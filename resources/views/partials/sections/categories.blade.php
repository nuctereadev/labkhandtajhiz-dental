<!-- categories -->
<section class="blk" id="cats">
<div class="secHead">
<div><h2>{!! setting('cats_title') !!}</h2>
<p class="sub">{{ setting('cats_sub') }}</p></div>
<div class="navBtns"><a class="allLink" href="#cats">همه‌ی دسته‌بندی‌ها ←</a><span class="navArrows"><button data-scroll="catTrack" data-dir="1" aria-label="قبلی">→</button><button class="fill" data-scroll="catTrack" data-dir="-1" aria-label="بعدی">←</button></span></div>
</div>
<div class="track catTrack" id="catTrack">
@foreach ($categories as $cat)
  <a class="catCard{{ $loop->first ? ' on' : '' }}" href="{{ route('category', $cat) }}"><img src="{{ asset('images/'.($cat->image ?: 'cat-tools.jpg')) }}" alt="{{ $cat->name }}"><h3>{{ $cat->name }}</h3><div class="n">{{ $cat->items_label }}</div><span class="go">←</span></a>
@endforeach
</div>
</section>
