<!-- banners -->
<section class="blk">
<div class="banners">
@foreach ($banners as $b)
<div class="banner {{ $b->theme }}">
<img src="{{ asset('images/'.($b->image ?: 'banner-exam.jpg')) }}" alt="{{ strip_tags($b->title) }}">
<div class="in">@if ($b->tag)<span class="bTag">{{ $b->tag }}</span>@endif
<h3>{!! $b->title !!}</h3>
<p>{{ $b->text }}</p>
<a class="btn {{ $b->button_style ?: 'dark' }}" href="{{ $b->link ?: '#best' }}">{{ $b->button_label ?: 'مشاهده ←' }}</a></div>
</div>
@endforeach
</div>
</section>
