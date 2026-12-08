{{-- Template: Full Width — konten lebar penuh --}}
@extends('frontend.layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('seo')
<x-seo-meta :title="$metaTags['title']" :description="$metaTags['description']" :keywords="$metaTags['keywords']" :canonicalUrl="$canonicalUrl" :ogTags="$ogTags" :twitterTags="$twitterTags" :structuredData="$structuredData"/>
@endsection

@section('content')
@include('frontend.page.partials.page-hero')

<div class="page-body-fw">
    @if($page->featured_image)
    <div class="page-fw-banner">
        <img src="{{ Storage::url($page->featured_image) }}" alt="{{ $page->title }}" loading="lazy">
    </div>
    @endif

    <div class="page-fw-content">
        <div class="prose-enhanced max-w-none">
            {!! $page->content !!}
        </div>
    </div>
</div>

<style>
.page-body-fw{background:#fff;}
.page-fw-banner{width:100%;max-height:480px;overflow:hidden;}
.page-fw-banner img{width:100%;height:480px;object-fit:cover;display:block;}
.page-fw-content{max-width:1200px;margin:0 auto;padding:56px 24px 80px;}
</style>
@endsection
