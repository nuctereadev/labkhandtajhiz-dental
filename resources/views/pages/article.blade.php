@extends('layouts.app')

@section('title', $article->title.' | '.setting('site_name'))
@section('description', $article->excerpt ?: $article->title)

@section('content')
<article class="article-page">
  <div class="crumbs">
    @foreach ($crumbs as $crumb)
      @if (! empty($crumb['url']))
        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a> <span>/</span>
      @else
        <span>{{ $crumb['label'] }}</span>
      @endif
    @endforeach
  </div>
  <span class="cat-badge">{{ $article->category }}</span>
  <h1>{{ $article->title }}</h1>
  <div class="meta">
    <span><b>{{ $article->author }}</b> · {{ $article->read_label }}</span>
    <span>{{ $article->date_label }}</span>
  </div>
  <div class="article-img"><img src="{{ asset('images/'.($article->image ?: 'circle-molding.jpg')) }}" alt="{{ $article->title }}"></div>
  @if ($article->excerpt)<p class="lead">{{ $article->excerpt }}</p>@endif
  <div class="article-body">{!! nl2br(e($article->body ?: $article->excerpt)) !!}</div>
  <div style="margin-top:22px;display:flex;gap:10px;flex-wrap:wrap">
    <a class="addBtn" href="{{ route('home') }}#blog">بازگشت به مجله</a>
    <a class="allLink" href="{{ route('search') }}">دیدن همه‌ی محصولات</a>
  </div>
</article>

@if ($more->count())
<section class="blk">
  <div class="secHead"><div><h2>مطالب <span class="hl">بیشتر</span></h2></div></div>
  <div class="track blogTrack" style="margin-bottom:20px">
    @foreach ($more as $a)
      <article class="blogCard">
        <div class="ph"><a class="ph-link" href="{{ route('article', $a) }}"><img src="{{ asset('images/'.($a->image ?: 'circle-molding.jpg')) }}" alt="{{ $a->title }}"></a><span class="cat">{{ $a->category }}</span></div>
        <div class="bd"><h3><a href="{{ route('article', $a) }}">{{ $a->title }}</a></h3><p class="desc">{{ $a->excerpt }}</p>
        <div class="meta"><span><b>{{ $a->author }}</b><br>{{ $a->read_label }}</span><span>{{ $a->date_label }} ←</span></div></div>
      </article>
    @endforeach
  </div>
</section>
@endif
@endsection
