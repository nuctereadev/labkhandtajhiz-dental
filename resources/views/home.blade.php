@extends('layouts.app')

@section('title', setting('site_name', 'لبخندتجهیز').' | فروشگاه تجهیزات و مواد دندانپزشکی')

@section('content')
<!-- circles -->
<div class="circles"><div class="track" id="circleTrack">
@foreach ($stories as $story)
  <a class="circle" href="{{ $story->link ?: '#cats' }}"><img src="{{ asset('images/'.($story->image ?: 'circle-new.jpg')) }}" alt="{{ $story->title }}"><span>{{ $story->title }}</span></a>
@endforeach
</div></div>

@include('partials.sections.hero')
@include('partials.sections.categories')
@include('partials.sections.amazing')
@include('partials.sections.new')
@include('partials.sections.banners')
@include('partials.sections.best')
@include('partials.sections.brands')
@include('partials.sections.specialty')
@include('partials.sections.blog')
@include('partials.sections.consult')
@endsection
