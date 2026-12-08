{{-- Template: Default — artikel standar, centered, lebar sedang --}}
@extends('frontend.layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('seo')
<x-seo-meta :title="$metaTags['title']" :description="$metaTags['description']" :keywords="$metaTags['keywords']" :canonicalUrl="$canonicalUrl" :ogTags="$ogTags" :twitterTags="$twitterTags" :structuredData="$structuredData"/>
@endsection

@section('content')
@include('frontend.page.partials.page-hero')

<div class="page-body-default">
    <div class="page-body-container">

        @if($page->featured_image)
        <figure class="page-featured-image">
            <img src="{{ Storage::url($page->featured_image) }}" alt="{{ $page->title }}" loading="lazy">
        </figure>
        @endif

        <div class="prose-enhanced">
            {!! $page->content !!}
        </div>

    </div>
</div>

<style>
.page-body-default{background:#fff;padding:56px 24px 80px;}
.page-body-container{max-width:760px;margin:0 auto;}
.page-featured-image{margin:0 0 40px;}
.page-featured-image img{width:100%;border-radius:16px;object-fit:cover;max-height:420px;}
</style>
@endsection
