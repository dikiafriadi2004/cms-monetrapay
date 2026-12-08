{{-- Template: Sidebar Kiri — navigasi kiri, konten kanan --}}
@extends('frontend.layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('seo')
<x-seo-meta :title="$metaTags['title']" :description="$metaTags['description']" :keywords="$metaTags['keywords']" :canonicalUrl="$canonicalUrl" :ogTags="$ogTags" :twitterTags="$twitterTags" :structuredData="$structuredData"/>
@endsection

@section('content')
@include('frontend.page.partials.page-hero')

<div class="page-body-sbl">
    <div class="page-sbl-container">

        {{-- Sidebar Kiri --}}
        <aside class="page-sbl-aside">
            <div class="sb-widget">
                <h3 class="sb-widget-title">Navigasi</h3>
                @php
                    $navPages = \App\Models\Page::where('status','published')
                        ->whereNull('deleted_at')
                        ->whereNull('parent_id')
                        ->orderBy('title')->limit(10)->get();
                @endphp
                <ul class="sbl-nav-list">
                    @foreach($navPages as $np)
                    <li>
                        <a href="{{ url('/'.$np->slug) }}"
                           class="{{ $np->id === $page->id ? 'active' : '' }}">
                            @if($np->id === $page->id)
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                            @else
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                            @endif
                            {{ $np->title }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            @if($page->meta_keywords)
            <div class="sb-widget">
                <h3 class="sb-widget-title">Tags</h3>
                <div class="sbl-tags">
                    @foreach(explode(',', $page->meta_keywords) as $kw)
                    <span>{{ trim($kw) }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </aside>

        {{-- Main Content --}}
        <main class="page-sbl-main">
            @if($page->featured_image)
            <figure class="page-featured-image">
                <img src="{{ Storage::url($page->featured_image) }}" alt="{{ $page->title }}" loading="lazy">
            </figure>
            @endif

            <div class="prose-enhanced">
                {!! $page->content !!}
            </div>
        </main>

    </div>
</div>

<style>
.page-body-sbl{background:#f8fafc;padding:48px 24px 80px;}
.page-sbl-container{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:280px 1fr;gap:40px;align-items:start;}
@media(max-width:900px){.page-sbl-container{grid-template-columns:1fr;}}
@media(max-width:900px){.page-sbl-aside{order:2;}}
.page-sbl-aside{display:flex;flex-direction:column;gap:20px;position:sticky;top:88px;}
.sb-widget{background:#fff;border-radius:16px;padding:24px;box-shadow:0 2px 16px rgba(0,0,0,.05);}
.sb-widget-title{font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:1.2px;margin:0 0 16px;}
.sbl-nav-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:2px;}
.sbl-nav-list li a{display:flex;align-items:center;gap:8px;padding:9px 12px;border-radius:8px;font-size:13px;color:#475569;text-decoration:none;transition:all .2s;font-weight:500;}
.sbl-nav-list li a:hover{background:#f0fdf9;color:#3D9E7A;}
.sbl-nav-list li a.active{background:#3D9E7A;color:#fff;font-weight:700;}
.sbl-nav-list li a.active svg{color:rgba(255,255,255,.8);}
.sbl-tags{display:flex;flex-wrap:wrap;gap:8px;}
.sbl-tags span{font-size:12px;font-weight:500;padding:5px 12px;border-radius:999px;background:#f0fdf9;color:#3D9E7A;border:1px solid #d1fae5;}
.page-sbl-main{background:#fff;border-radius:16px;padding:40px;box-shadow:0 2px 16px rgba(0,0,0,.05);}
.page-featured-image{margin:0 0 32px;}
.page-featured-image img{width:100%;border-radius:12px;object-fit:cover;max-height:360px;}
</style>
@endsection
