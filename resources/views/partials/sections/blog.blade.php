<!-- blog -->
<section class="blk" id="blog">
<div class="secHead">
<div><h2>{!! setting('blog_title') !!}</h2>
<p class="sub">{{ setting('blog_sub') }}</p></div>
<div class="tabs" id="blogTabs" style="overflow-x:auto;max-width:100%">
<button class="on" data-bcat="all">همه مطالب</button>
@foreach (\App\Models\Article::CATEGORIES as $catKey => $catLabel)
<button data-bcat="{{ $catKey }}">{{ $catLabel }}</button>
@endforeach
</div>
</div>
<div class="track blogTrack" id="blogTrack">
@foreach ($articles as $a)
<article class="blogCard" data-bcat="{{ $a->category }}">
<div class="ph"><a class="ph-link" href="{{ route('article', $a) }}"><img src="{{ asset('images/'.($a->image ?: 'circle-molding.jpg')) }}" alt="{{ $a->title }}"></a><span class="cat">{{ $a->category }}</span></div>
<div class="bd"><h3><a href="{{ route('article', $a) }}">{{ $a->title }}</a></h3><p class="desc">{{ $a->excerpt }}</p>
<div class="meta"><span><b>{{ $a->author }}</b><br>{{ $a->read_label }}</span><span>{{ $a->date_label }} ←</span></div></div>
</article>
@endforeach
</div>
<div style="text-align:center;margin-top:6px"><a class="allLink" href="#blog">{{ setting('blog_all_label') }}</a></div>
</section>
